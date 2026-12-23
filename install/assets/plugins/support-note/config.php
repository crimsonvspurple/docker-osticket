<?php

require_once INCLUDE_DIR . 'class.plugin.php';
require_once INCLUDE_DIR . 'class.forms.php';

class SupportNoteConfig extends PluginConfig
{
    function getOptions()
    {
        return array(
            'url' => new TextboxField(array(
                'label' => 'Service URL',
                'required' => true,
                'hint' => 'Called with GET for a new ticket whose mail has an X-Support-Reference header.',
                'configuration' => array('size' => 80, 'length' => 500),
            )),
            'key' => new PasswordField(array(
                'label' => 'Key',
                // The default applies osTicket's rules for a staff password.
                'validator' => 'noop',
                'hint' => 'Sent to the service in the X-Support-Note-Key header. Leave empty to keep the saved key.',
                'configuration' => array('size' => 80, 'length' => 500),
            )),
        );
    }

    function pre_save(&$config, &$errors)
    {
        $form = $this->getForm();
        $config['url'] = trim((string) $config['url']);
        if (!preg_match('~^https?://[^\s/?#]+~i', $config['url'])) {
            $form->getField('url')->addError('Enter a full http or https address');
            $errors['err'] = 'The service URL is not valid';
        }
        $key = (string) ($config['key'] ?? '');
        if ($key === '' && !$this->get('key')) {
            $form->getField('key')->addError('Enter the key');
            $errors['err'] = 'The key is missing';
        } elseif (preg_match('/[^\x21-\x7E]/', $key)) {
            $form->getField('key')->addError('The key may not have spaces or special characters');
            $errors['err'] = 'The key is not valid';
        }
        return !$errors;
    }
}
