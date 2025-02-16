<?php

namespace Modules\Orders\App\RelationManager;


use Modules\Orders\App\Tables\OrderEmergencyTable;
use Modules\Orders\App\Tables\RateTable;
use TomatoPHP\TomatoRelationManager\Contracts\RelationManagerAbstract;

class OrderEmergencyRelation extends RelationManagerAbstract
{
    public string $name = 'Emmrgency';
    public string $relation = 'emergencyOrder';

    public function render(): void
    {
        $this->showModal = 'modal';
        $this->canShow  = true;
        $this->canEdit  = false;
        $this->canDelete  = false;
        $this->table= new OrderEmergencyTable($this->ownerModel->{$this->relation}->toQuery());
    }
}
