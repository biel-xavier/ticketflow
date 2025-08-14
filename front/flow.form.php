<?php

use Glpi\Debug\Toolbar;

include('../../../inc/includes.php');

$flow = new PluginTicketflowFlow();

   Toolbox::logInFile(
       'php-errors',
       'Ticket Flow: ' . print_r($_POST, true)
   );

if (isset($_POST['add'])) {
   $flow->check(-1, CREATE, $_POST);
   $newID = $flow->add($_POST);
   Html::redirect($flow->getFormURL(true) . "?id=" . (int)$newID);
}

if (isset($_POST['update'])) {
   $flow->check($_POST['id'], UPDATE);
   $flow->update($_POST);
   Html::back();
}

if (isset($_POST['delete'])) {
   $flow->check($_POST['id'], DELETE);
   $flow->delete($_POST);
   Html::redirect(PluginTicketflowFlow::getSearchURL(true));
}

$id = (int)($_GET['id'] ?? 0);

Html::header(PluginTicketflowFlow::getTypeName(1), '', 'tools', 'plugin_ticketflow_flow');

$options = [
    'formtitle' => PluginTicketflowFlow::getTypeName(1), // título opcional
    'target'    => PluginTicketflowFlow::getFormURL(true), // URL de destino do POST
    'id'        => $id                                    // ID atual (0 para novo)
];


$flow->showForm($id, $options);
Html::footer();
