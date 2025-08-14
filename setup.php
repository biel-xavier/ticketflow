<?php

use Glpi\Plugin\Hooks;

if (!defined('GLPI_ROOT')) {
    die("Sorry");
}

define('PLUGIN_TICKETFLOW_VERSION', '1.0.0');
// Minimal GLPI version, inclusive
define("PLUGIN_TICKETFLOW_MIN_GLPI", "10.0.11");
// Maximum GLPI version, exclusive
define("PLUGIN_TICKETFLOW_MAX_GLPI", "10.0.99");

if (!defined("PLUGIN_TICKETFLOW_DIR")) {
    define("PLUGIN_TICKETFLOW_DIR", Plugin::getPhpDir("ticketflow"));
}

function plugin_init_ticketflow()
{
    global $PLUGIN_HOOKS;

    plugin_ticketflow_hook();

    plugin_ticketflow_registerClasses();
}


function plugin_ticketflow_hook(): void
{
    global $PLUGIN_HOOKS;
    $PLUGIN_HOOKS['csrf_compliant']['ticketflow'] = true;

    if (Plugin::isPluginActive("ticketflow")) {
        // Hook chamado quando um perfil é salvo (Profile::save chama Plugin::doHook('profileUpdate', ...))
        $PLUGIN_HOOKS['profileUpdate']['ticketflow'] = 'plugin_ticketflow_profileUpdate';

        // Adiciona ao menu Administração
        $PLUGIN_HOOKS['menu_toadd']['ticketflow'] = [
            'admin' => PluginTicketflowFlow::class
        ];

        $PLUGIN_HOOKS['add_classes']['ticketflow'] = [
            'PluginTicketflowFlow' => 'inc/flow.class.php'
        ];
    }
}

function plugin_ticketflow_registerClasses()
{
    global $PLUGIN_HOOKS;


    // Registra as classes do plugin para que o GLPI possa carregá-las
    Plugin::registerClass('PluginTicketflowProfile', [
        'addtabon' => ['Profile']
    ]);

    Plugin::registerClass('PluginTicketflowStep', ['addtabon' => 'PluginTicketflowFlow']);

}

function plugin_version_ticketflow()
{
    return [
        'name'       => __('Ticket Flow'),
        'version'        => PLUGIN_TICKETFLOW_VERSION,
        'author'         => '<a href="">Gabriel Xavier\'</a>',
        'homepage'       => '',
        'license'        => '<a href="' . Plugin::getWebDir('tag') . '/LICENSE" target="_blank">GPLv3+</a>',
        'requirements'   => [
            'glpi' => [
                'min' => PLUGIN_TICKETFLOW_MIN_GLPI,
                'max' => PLUGIN_TICKETFLOW_MAX_GLPI,
                'dev' => true, //Required to allow 9.2-dev
            ],
        ],
    ];
}


function plugin_ticketflow_check_prerequisites()
{
    if (version_compare(GLPI_VERSION, '10.0.0', '<')) {
        echo "Esse plugin requer GLPI 10 ou superior";
        return false;
    }
    return true;
}

function plugin_ticketflow_check_config()
{
    return true;
}

/**
 * Declara os direitos do plugin. O GLPI utiliza isso para montar a aba de Perfis
 * Cada item deve conter: itemtype, label e field (nome único)
 */
function plugin_ticketflow_getRights($interface = 'central')
{
    return [
        [
            'itemtype' => 'PluginTicketflow',
            'label'    => __('Flow Manager', 'ticketflow'),
            'field'    => 'plugin_ticketflow_flow',
            'rights'   => [READ => _("Read"), UPDATE => _('Update'), CREATE => _('Create'), DELETE => _('Delete')]
        ]
    ];
}
