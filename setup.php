<?php

use Glpi\Plugin\Hooks;

if (!defined('GLPI_ROOT')) {
    die("Sorry");
}

function plugin_init_ticketflow() {
    global $PLUGIN_HOOKS;

    // Básico
    $PLUGIN_HOOKS['csrf_compliant']['ticketflow'] = true;

    // // Registra a classe que adiciona a aba em Profile
    // Plugin::registerClass('PluginTicketflowProfile', ['addtabon' => 'Profile']);

    // Hook chamado quando um perfil é salvo (Profile::save chama Plugin::doHook('profileUpdate', ...))
    $PLUGIN_HOOKS['profileUpdate']['ticketflow'] = 'plugin_ticketflow_profileUpdate';

    // // Hook para expor direitos ao core (opcional: o core usa isso para montar telas nativamente)
    // $PLUGIN_HOOKS['getRights']['ticketflow'] = 'plugin_ticketflow_getRights';

    // $PLUGIN_HOOKS['change_profile']['ticketflow'] = 'PluginTicketflowProfile::changeProfile';
    Plugin::registerClass('PluginTicketflowProfile', [
        'addtabon' => ['Profile']
    ]);
}

function plugin_version_ticketflow() {
    return [
        'name'           => 'TicketFlow',
        'version'        => '1.0.0',
        'author'         => 'You',
        'license'        => 'GPLv2+',
        'homepage'       => '',
        'minGlpiVersion' => '10.0.0'
    ];
}

function plugin_ticketflow_check_prerequisites() {
    if (version_compare(GLPI_VERSION, '10.0.0', '<')) {
        echo "Esse plugin requer GLPI 10 ou superior";
        return false;
    }
    return true;
}

function plugin_ticketflow_check_config() {
    return true;
}

/**
 * Declara os direitos do plugin. O GLPI utiliza isso para montar a aba de Perfis
 * Cada item deve conter: itemtype, label e field (nome único)
 */
function plugin_ticketflow_getRights($interface = 'central') {
    return [
        [
            'itemtype' => 'PluginTicketflow',
            'label'    => __('Flow Manager', 'ticketflow'),
            'field'    => 'plugin_ticketflow_flowmanager',
            'rights'   => [READ => _("Read"), UPDATE => _('Update'), CREATE => _('Create'), DELETE => _('Delete')]
        ]
    ];
}

