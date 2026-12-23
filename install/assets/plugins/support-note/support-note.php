<?php

require_once INCLUDE_DIR . 'class.signal.php';
require_once INCLUDE_DIR . 'class.plugin.php';
require_once __DIR__ . '/config.php';

/**
 * A mail that opens a ticket can carry an X-Support-Reference header, in which the service that sent the mail says,
 * signed, who the customer is. This plugin hands that header to the configured URL and stores the answer as an
 * internal note. Agents see internal notes; the customer does not, neither in the portal nor by mail.
 *
 * Anybody can mail the helpdesk with a header of their own, so the service has to check the signature.
 */
class SupportNotePlugin extends Plugin
{
    const REFERENCE_HEADER = 'X-Support-Reference';
    const KEY_HEADER = 'X-Support-Note-Key';
    const CONNECT_SECONDS = 5;
    /** The mails after this one wait for the answer. */
    const TOTAL_SECONDS = 30;

    var $config_class = 'SupportNoteConfig';

    function isMultiInstance()
    {
        return false;
    }

    function bootstrap()
    {
        // osTicket takes the configuration off the plugin after this call, so the handler keeps it.
        $config = $this->getConfig();
        Signal::connect('ticket.created', function ($ticket) use ($config) {
            // The ticket is already there. Nothing that goes wrong here may stop the mail from being filed.
            try {
                self::addNote($ticket, $config);
            } catch (Throwable $e) {
                error_log('Support Note: ' . get_class($e) . ': ' . $e->getMessage());
            }
        });
    }

    private static function addNote($ticket, $config)
    {
        $reference = self::reference($ticket);
        if ($reference === null) {
            return;
        }
        try {
            $note = self::fetch($config->get('url'), $config->get('key'), $reference);
        } catch (RuntimeException $e) {
            error_log(sprintf('Support Note: ticket %s: %s', $ticket->getNumber(), $e->getMessage()));
            $note = array(
                'title' => 'Customer details not loaded',
                'html' => '<p>' . Format::htmlchars($e->getMessage()) . '</p>',
            );
        }
        // No alert: the agents were just told about the ticket itself.
        $ticket->logNote($note['title'], $note['html'], 'SYSTEM', false);
    }

    /** The header of the mail that opened the ticket. Null for a ticket from the web form or an agent. */
    private static function reference($ticket)
    {
        $message = $ticket->getLastMessage();
        $headers = $message ? $message->getEmailHeaderArray() : null;
        $value = is_array($headers) ? ($headers[strtolower(self::REFERENCE_HEADER)] ?? null) : null;
        if (!is_string($value)) {
            return null;
        }
        // It goes into a request header, so only characters that cannot start another one.
        $value = trim($value);
        return preg_match('/^[A-Za-z0-9._~+\/=-]{1,1000}$/D', $value) ? $value : null;
    }

    /** @return array title and html. The service escapes its HTML, and osTicket cleans it like every other note. */
    private static function fetch($url, $key, $reference)
    {
        if (!$url || !$key) {
            throw new RuntimeException('The Support Note plugin has no URL or no key.');
        }
        $curl = curl_init($url);
        curl_setopt_array($curl, array(
            CURLOPT_RETURNTRANSFER => true,
            // A redirect would hand the key to another address.
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_CONNECTTIMEOUT => self::CONNECT_SECONDS,
            CURLOPT_TIMEOUT => self::TOTAL_SECONDS,
            CURLOPT_USERAGENT => 'osTicket-support-note/1.0',
            CURLOPT_HTTPHEADER => array(
                'Accept: application/json',
                self::KEY_HEADER . ': ' . $key,
                self::REFERENCE_HEADER . ': ' . $reference,
            ),
        ));
        $body = curl_exec($curl);
        if ($body === false) {
            throw new RuntimeException('The service did not answer: ' . curl_error($curl) . '.');
        }
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        if ($status !== 200) {
            throw new RuntimeException("The service answered with HTTP status $status.");
        }
        $answer = json_decode($body, true);
        $note = is_array($answer) ? ($answer['data'] ?? $answer) : null;
        if (!is_array($note) || !is_string($note['html'] ?? null) || trim($note['html']) === '') {
            throw new RuntimeException('The service answered without a note.');
        }
        $title = is_string($note['title'] ?? null) ? trim($note['title']) : '';
        return array('title' => $title === '' ? 'Customer details' : $title, 'html' => $note['html']);
    }
}
