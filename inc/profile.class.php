<?php

use Glpi\Debug\Toolbar;

if (!defined('GLPI_ROOT')) {
    die("Acesso não permitido");
}

class PluginTicketflowProfile extends Profile
{

    /**
     * Retorna o nome da aba a ser exibida em Profiles
     */
    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if ($item->getType() === 'Profile') {
            return __('TicketFlow', 'ticketflow');
        }
        return '';
    }

    //Ok
    public static function getAllRights()
    {
        return [
            [
                'itemtype' => 'PluginTicketflowFlow',
                'field' => 'plugin_ticketflow_flowmanager',
                'label' => __('Flow Manager', 'ticketflow')
            ]
        ];
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        
        if ($item->getType() == 'Profile') {
            $profile_obj = new Profile;
        
            echo "<form action='" . Profile::getFormUrl() . "' method='post'>";
            echo "<table class='tab_cadre_fixe'>";
            
            $profile_obj->getFromDB($item->getID());
            
            $options = [
                'title'         => __('General', 'ticketflow'),
                'canedit'       => true,
                'default_class' => 'tab_bg_2'
            ];

            $profile_obj->displayRightsChoiceMatrix(plugin_ticketflow_getRights(), $options);

            echo "<div class='center'>";
            $profile_obj->showLegend();
            echo Html::hidden('id', ['value' => $item->getID()]);
            echo Html::submit(_sx('button', 'Save'), ['name' => 'update', 'class' => 'btn btn-primary']);
            echo "</div>\n";
            Html::closeForm();
            echo "</div>";

            return true;
        }

        return false;
    }
}
