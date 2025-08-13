<?php

use CommonDBTM;

use Glpi\Flow\Steps;
use Glpi\Flow\Utils;
use Toolbox;
use ITILCategory;
use Entity;




class PluginTicketflowFlow extends CommonDBTM {
    
    static $rightname = 'plugin_ticketflow'; // nome para controle de permissão

    static function getTypeName($nb = 0) {
        return _n('Fluxo', 'Fluxos', $nb, 'ticketflow');
    }

    static function getMenuName() {
        return self::getTypeName(1);
    }

    static function getMenuContent() {
        return [
            'title' => self::getMenuName(),
            'page'  => '/plugins/ticketflow/front/flow.php',
            'icon'  => 'fas fa-random'
        ];
    }

    function defineTabs($options = []) {
        $ong = [];
        $this->addDefaultFormTab($ong);
        return $ong;
    }

    function showForm($ID, array $options = []) {
        global $CFG_GLPI;

        $this->initForm($ID, $options);
        $this->showFormHeader($options);

        echo "<tr class='tab_bg_1'>";
        echo "<td>".__('Nome', 'ticketflow')."</td>";
        echo "<td><input type='text' name='name' value='".$this->fields['name']."'></td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>".__('Entidade', 'ticketflow')."</td>";
        echo "<td>";
        Entity::dropdown([
            'name'  => 'entities_id',
            'value' => $this->fields['entities_id']
        ]);
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>".__('Categoria', 'ticketflow')."</td>";
        echo "<td>";
        ITILCategory::dropdown([
            'name'  => 'itilcategories_id',
            'value' => $this->fields['itilcategories_id']
        ]);
        echo "</td>";
        echo "</tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>".__('Fluxo (JSON)', 'ticketflow')."</td>";
        echo "<td><textarea name='flow' rows='10' cols='80'>".Html::clean($this->fields['flow'])."</textarea></td>";
        echo "</tr>";

        $this->showFormButtons($options);
        return true;
    }
    
    public function verifyIfExistFlowForTicket($ticketId, $categorie) {

        $entity = $this->requestEntityTicketDBQuery($ticketId);

        $flowReturned = $this->getFlowDBQuery($entity[0]['entity'], $categorie);

        return $flowReturned;
    }

    private function getFlowDBQuery ($entity, $categorie) {
        /** @var \DBmysql $DB */
        global $DB;

        $criteria = [
            'FROM' => 'glpi_flows',
            'WHERE' => [
                'glpi_flows.entities_id' => $entity,
                'glpi_flows.itilcategories_id' => $categorie
            ]
        ];

        $requestFlow = $DB->request($criteria);

        return iterator_to_array($requestFlow, false);
    }



    private function requestEntityTicketDBQuery($ticketId) {
        /** @var \DBmysql $DB */
        global $DB;
        
        $criteria = [
            'SELECT' => ['entities_id as entity'],
            'FROM' => 'glpi_tickets',
            'WHERE' => ['id' => $ticketId]
        ];

        $entity = $DB->request($criteria);

        return iterator_to_array($entity, false);
    }

    public function processFlow($data) {
        $steps = new Steps();
        $utils = new Utils();

        //Verifica se para o ticket, tem fluxo a ser seguido de acordo 
        $flowRequest = $this->verifyIfExistFlowForTicket($data['id'], $data['itilcategories_id']);
        
        if(empty($flowRequest)) {
            return $data;
        }

        $flowData = $utils->treatFlowData($flowRequest);

        $verifyStepsPerTicket = $steps->getSteps($data['id']);
        
        //Se não houver registro de etapa, registra a primeira etapa
        if(empty($verifyStepsPerTicket)) {

            $stepInitial = $utils->findInArrayValueExpected($flowData['flow'], 'stepType', 'initial');
      
            $steps->registerStep($data['id'], $flowData['id'], $stepInitial[0]);
        }

        
        $verifyStepsPerTicket = $steps->getSteps($data['id']);

        //Se estiver no step End, não executa nenhuma ação e retorna o $_POST
        $stepEnd = $utils->findInArrayValueExpected($verifyStepsPerTicket, 'step_type', 'end');

        if(!empty($stepEnd)) {
            return $data;
        }


        //Se houver etapa pendente de validação, processa a mesma
        $stepPendingValidation = $utils->findInArrayValueExpected($verifyStepsPerTicket, 'valid_steps', 0);
        
        $nextStep = '';

        $stepCurrent = [];

        if(!empty($stepPendingValidation)) {

            $stepCurrent = $utils->findInArrayValueExpected($flowData['flow'], 'stepName', $stepPendingValidation[0]['flow_step']);
            
            if($stepCurrent[0]['stepType'] != 'condition') {
                $validationsPassed[] = $steps->runValidationsSteps($stepCurrent[0], $data);
                // Se alguma validação falhar, irá retornar erro em tela e não irá prosseguir    
                
                if($validationsPassed[0]['failedValidations'] == 'true' && $stepCurrent[0]['stepType'] != 'condition') {
                    
                    $utils->alertValidationsRecused($validationsPassed[0]['validations'], $data);
                }

                $nextStep = $stepCurrent[0]['nextStep'];
            }
        }

        
        $stepCurrent = $utils->findInArrayValueExpected($flowData['flow'], 'stepName', $nextStep);

        if($stepCurrent[0]['stepType'] == 'condition') {

            $steps->registerStep($data['id'], $flowData['id'], $stepCurrent[0]);
            $validationsProcesseds[] = $steps->runValidationsSteps($stepCurrent[0], $data);
            
            if($validationsProcesseds[0]['failedValidations'] == "false") {
                $nextStep = $stepCurrent[0]['nextStepCasePositive'];
            } else {
                $nextStep = $stepCurrent[0]['nextStepCaseNegative'];
            }   
        }
        
        // caso não houver pendente de validação, verifica se há etapas pendentes de serem processadas  
        
        $stepCurrent = $utils->findInArrayValueExpected($flowData['flow'], 'stepName', $nextStep);

        $steps->registerStep($data['id'], $flowData['id'], $stepCurrent[0]);
    
        $dataAltered = $steps->runActionsStep($stepCurrent[0], $data);
    
        return $dataAltered;
    }
    
}