<?php

namespace Modules\Orders\App\RelationManager;


use Modules\Orders\App\Tables\RateTable;
use TomatoPHP\TomatoRelationManager\Contracts\RelationManagerAbstract;

class RateRelation extends RelationManagerAbstract
{
    public string $name = 'Rate';
    public string $relation = 'rate';

    public function render(): void
    {
        $this->showModal = 'modal';
        $this->canShow  = true;
        $this->canEdit  = false;
        $this->canDelete  = false;
        $this->table= new RateTable($this->ownerModel->{$this->relation}->toQuery());
    }
}
