<?php
if (!defined('GLPI_ROOT')) {
    die("Sorry");
}

/**
 * Hook chamado pelo core quando um perfil é salvo.
 * $profiles_id é o ID do perfil salvo.
 */
function plugin_ticketflow_profileUpdate($profiles_id) {
    // só processa se o formulário veio da aba do plugin (flag no form)
    if (!empty($_POST['_plugin_ticketflow_rights'])) {
        $rights_array = [];

        // monta o array de rights usando as chaves declaradas em getRights()
        foreach (plugin_ticketflow_getRights() as $r) {
            $field = $r['field'];
            // o valor enviado costuma ser 0 ou o número da flag (READ|UPDATE| ...)
            $rights_array[$field] = isset($_POST[$field]) ? (int)$_POST[$field] : 0;
        }

        // salva/cria todos os rights para esse profile
        ProfileRight::updateProfileRights((int)$profiles_id, $rights_array);
    }
}

function plugin_ticketflow_install() {
    // Registra os direitos no core (metadados) e aplica defaults nos perfis existentes
    // $rights = plugin_ticketflow_getRights();

    // // Garante que os campos de direitos existam no core
    // foreach ($rights as $r) {
    //     // ProfileRight::addProfileRights aceita um array de names (interno)
    //     // Alguns GLPIs esperam outro comportamento, mas essa chamada é segura
    //     ProfileRight::addProfileRights([$r['field']]);
    // }

    // // Valores padrão para novos perfis / perfis existentes
    // $defaults = [
    //     'plugin_ticketflow_read'   => READ,
    //     'plugin_ticketflow_update' => 0,
    //     'plugin_ticketflow_delete' => 0,
    // ];

    // $profile = new Profile();
    // $profiles = $profile->find();
    // foreach ($profiles as $p) {
    //     ProfileRight::updateProfileRights((int)$p['id'], $defaults);
    // }

    return true;
}

function plugin_ticketflow_uninstall() {
    // Remove metadados de rights (opcional)
    $rights = plugin_ticketflow_getRights();
    $names = array_map(function($r){ return $r['field']; }, $rights);

    // Apaga direitos (se disponível na sua versão GLPI)
    try {
        ProfileRight::deleteProfileRights($names);
    } catch (Exception $e) {
        // se não existir, ignore
    }

    return true;
}
