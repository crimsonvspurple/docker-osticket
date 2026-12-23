<?php

return array(
    'id' => 'docker-osticket:support-note',
    'version' => '1.0.0',
    'ost_version' => '1.18',
    'name' => 'Support Note',
    'author' => 'crimsonvspurple',
    'description' => 'Adds an internal note to a new ticket with what your own service knows about the customer. '
        . 'The ticket\'s mail says who that is in a signed X-Support-Reference header.',
    'url' => 'https://github.com/crimsonvspurple/docker-osticket#support-note-plugin',
    'plugin' => 'support-note.php:SupportNotePlugin',
);
