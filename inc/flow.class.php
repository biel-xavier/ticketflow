<?php
if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access this file directly");
}

class PluginTicketflowFlow extends CommonDBTM
{

    public static $rightname = 'plugin_ticketflow_flow';
    public static $table     = 'glpi_plugin_ticketflow_flows';
    public $type  = 'PluginTicketflowFlow';

    public $dohistory        = true;

    static function getTypeName($nb = 0)
    {
        return _n('Fluxo', 'Fluxos', $nb, 'ticketflow');
    }

    // Fallback de direitos: aceita 'config' enquanto você não cria direitos próprios no Perfil
    public static function canView()
    {
        return Session::haveRight(self::$rightname, READ)   || Session::haveRight('config', READ);
    }
    public static function canCreate()
    {
        return Session::haveRight(self::$rightname, CREATE) || Session::haveRight('config', UPDATE);
    }
    public static function canUpdate()
    {
        return Session::haveRight(self::$rightname, UPDATE) || Session::haveRight('config', UPDATE);
    }
    public static function canDelete()
    {
        return Session::haveRight(self::$rightname, DELETE) || Session::haveRight('config', UPDATE);
    }

    // Ícone bonitinho no menu/pesquisa
    static function getIcon()
    {
        return 'ti ti-git-branch'; // usa Tabler Icons embutidos no GLPI 10
    }

    // Campos exibidos na busca (lista)
    function rawSearchOptions()
    {
        $tab = [];

        $tab[] = [
            'id'            => 'common',
            'name'          => self::getTypeName(2)
        ];

        $tab[] = [
            'id'            => 1,
            'table'         => self::$table,
            'field'         => 'name',
            'name'          => __('Name'),
            'datatype'      => 'itemlink',
        ];

        $tab[] = [
            'id'            => 2,
            'table'         => self::$table,
            'field'         => 'comment',
            'name'          => __('Comments'),
            'datatype'      => 'text',
        ];

        $tab[] = [
            'id'            => 3,
            'table'         => self::$table,
            'field'         => 'is_active',
            'name'          => __('Active'),
            'datatype'      => 'bool',
        ];

        $tab[] = [
            'id'            => 4,
            'table'         => self::$table,
            'field'         => 'entities_id',
            'name'          => Entity::getTypeName(1),
            'datatype'      => 'dropdown',
        ];

        $tab[] = [
            'id'            => 5,
            'table'         => self::$table,
            'field'         => 'date_mod',
            'name'          => __('Last update'),
            'datatype'      => 'datetime',
        ];
        $tab[] = [
            'id'            => 6,
            'table'         => 'glpi_itilcategories',
            'field'         => 'completename',
            'name'          => ITILCategory::getTypeName(1),
            'datatype'      => 'dropdown'
        ];

        return $tab;
    }

    // URL corretas (marketplace/plugins)
    static function getFormURL($full = false)
    {
        return Plugin::getWebDir('ticketflow', $full) . '/front/flow.form.php';
    }

    static function getSearchURL($full = false)
    {
        return Plugin::getWebDir('ticketflow', $full) . '/front/flow.php';
    }


    public function getSearchOptionsNew() {
        $tab = [];

        $tab['common'] = _n('Fluxo', 'Fluxos', 1);

        $tab[1]['table']     = $this->getTable();
        $tab[1]['field']     = 'name';
        $tab[1]['name']      = __('Nome');
        $tab[1]['datatype']  = 'itemlink';

        return $tab;
    }


    // Formulário (detalhe + inclusão)
    function showForm($ID, array $options = [])
    {
        if (!self::canView()) {
            return false;
        }

        $this->initForm($ID, $options);
        $this->showFormHeader($options);
        echo Html::hidden('_glpi_csrf_token', ['value' => Session::getNewCSRFToken()]);


        // Campo Nome
        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Nome', 'ticketflow') . "</td>";
        echo "<td>";
        Html::autocompletionTextField($this, "name");
        echo "</td>";
        echo "</tr>";
    
        echo "<td class='left'>" . ITILCategory::getTypeName(1) . "</td><td>";
        ITILCategory::dropdown([
            'name'  => 'itilcategories_id',
            'value' => $this->fields['itilcategories_id'] ?? 0
        ]);
        echo "</td>";

        echo "<td class='left'>" . __('Active') . "</td><td>";
        Dropdown::showYesNo('is_active', $this->fields['is_active'] ?? 1);
        echo "</td>";
        echo "</tr>";

        echo "<td class='left'>" . __('Active') . "</td><td>";
        Dropdown::showYesNo('is_active', $this->fields['is_active'] ?? 1);
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td class='left'>" . Entity::getTypeName(1) . "</td><td>";
        Entity::dropdown([
            'name'  => 'entities_id',
            'value' => $this->fields['entities_id'] ?? $_SESSION['glpiactive_entity'],
        ]);
        echo "</td>";

        echo "<td class='left'>" . __('Recursive') . "</td><td>";
        Dropdown::showYesNo('is_recursive', $this->fields['is_recursive'] ?? 0);
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td class='left'>" . __('Comments') . "</td><td colspan='3'>";
        Html::textarea([
            'name'  => 'comment',
            'value' => $this->fields['comment'] ?? '',
            'rows'  => 5,
            'cols'  => 100
        ]);
        echo "</td></tr>";

        $this->showFormButtons($options);

        return true;
    }
}
