<?php

include('../../../inc/includes.php');

Session::checkRight("config", UPDATE);

$flow = new PluginTicketflowFlow();

if (isset($_POST["add"])) {
    $flow->check(-1, CREATE, $_POST);
    $newID = $flow->add($_POST);
    Html::back();
} else if (isset($_POST["update"])) {
    $flow->check($_POST['id'], UPDATE);
    $flow->update($_POST);
    Html::back();
} else if (isset($_POST["delete"])) {
    $flow->check($_POST['id'], DELETE);
    $flow->delete($_POST);
    Html::back();
}

Html::header(
    PluginTicketflowFlow::getTypeName(1),
    $_SERVER['PHP_SELF'],
    'admin',
    'pluginticketflowmenu'
);

$flow->display($_GET);

Html::footer();
