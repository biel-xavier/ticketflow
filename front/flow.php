<?php
include('../../../inc/includes.php');

Session::checkRight('plugin_ticketflow_flow', READ); // ou use 'plugin_ticketflow_flow', READ se já tiver direito no Perfil

Html::header(PluginTicketflowFlow::getTypeName(1), '', 'tools', 'plugin_ticketflow_flow');

$flow = new PluginTicketflowFlow();

// Botão "Adicionar" manual (fallback) – aparece se puder criar
if ($flow->canCreate()) {
   echo "<div class='m-2'>";
   echo Html::link(
      __('Add'),
      PluginTicketflowFlow::getFormURL(true),
      ['class' => 'vsubmit']
   );
   echo "</div>";
}

// Lista nativa com paginação/filtros
Search::show('PluginTicketflowFlow');

Html::footer();
