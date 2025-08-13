<?php

include('../../../inc/includes.php');

Session::checkRight("config", READ);

Html::header(
    PluginTicketflowFlow::getTypeName(2),
    $_SERVER['PHP_SELF'],
    'admin',
    'pluginticketflowmenu'
);

Search::show('PluginTicketflowFlow');

Html::footer();