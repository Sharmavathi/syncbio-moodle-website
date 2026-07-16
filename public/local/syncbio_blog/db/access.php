<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = array(

    'local/syncbio_blog:manage' => array(
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => array(
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_ALLOW
        )
    )

);
