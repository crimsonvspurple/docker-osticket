<?php

/**
 * Adds and enables the Support Note plugin with SUPPORT_NOTE_URL and SUPPORT_NOTE_KEY, as an admin would in the
 * Admin Panel. The entrypoint runs it on every start when one of them is set, with the webroot as its argument.
 */

$webroot = rtrim($argv[1] ?? '', '/');
$values = array('url' => getenv('SUPPORT_NOTE_URL') ?: '', 'key' => getenv('SUPPORT_NOTE_KEY') ?: '');
if ($values['url'] === '' || $values['key'] === '') {
    fwrite(STDERR, "SUPPORT_NOTE_URL and SUPPORT_NOTE_KEY are both needed\n");
    exit(1);
}

chdir($webroot);
require_once $webroot . '/bootstrap.php';
require_once CLI_DIR . 'cli.inc.php';
require_once INCLUDE_DIR . 'class.plugin.php';
Bootstrap::loadConfig();
Bootstrap::defineTables(TABLE_PREFIX);
Bootstrap::loadCode();
Bootstrap::connect();
$ost = osTicket::start();
$cfg = $ost->getConfig();

$path = 'plugins/support-note';
$plugin = Plugin::objects()->filter(array('install_path' => $path))->first();
if (!$plugin) {
    $plugin = (new PluginManager())->install($path);
}
$plugin = $plugin ? $plugin->getImpl() : null;
if (!$plugin) {
    fwrite(STDERR, "the plugin could not be installed\n");
    exit(1);
}

$errors = array();
$instance = $plugin->getInstances()->first();
$vars = $values + array('name' => $instance ? $instance->getName() : 'Support Note', 'notes' => '', 'isactive' => 1);
// The form of a saved instance keeps the saved values unless it is a submitted one.
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = $vars;
if ($instance) {
    $vars['notes'] = (string) $instance->get('notes');
    $instance->update($vars, $errors);
} else {
    $instance = $plugin->addInstance($vars, $errors);
}
if ($errors || !$instance || !$instance->isEnabled()) {
    fwrite(STDERR, implode('; ', $errors ?: array('the settings were not accepted')) . "\n");
    exit(1);
}
// Read again from the database, because osTicket can leave a value out without an error.
$saved = new SupportNoteConfig($instance->getNamespace());
if ($saved->get('url') !== $values['url'] || $saved->get('key') !== $values['key']) {
    fwrite(STDERR, "osTicket did not save the settings\n");
    exit(1);
}
if (!$plugin->isActive() && !$plugin->update(array('isactive' => 1, 'notes' => $plugin->get('notes')), $errors)) {
    fwrite(STDERR, "the plugin could not be enabled\n");
    exit(1);
}
echo "enabled\n";
