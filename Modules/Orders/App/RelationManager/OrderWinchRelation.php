<?php

namespace Modules\Orders\App\RelationManager;


use Modules\Orders\App\Tables\OrderWinchTable;
use Modules\Products\App\Tables\ServiceTable;
use TomatoPHP\TomatoRelationManager\Contracts\RelationManagerAbstract;

class OrderWinchRelation extends RelationManagerAbstract
{
    public string $name = 'Winch';
    public string $relation = 'winchOrder';

    public function render(): void
    {
        $this->showModal = 'modal';
        $this->canShow = false;
        $this->table = new OrderWinchTable($this->ownerModel->{$this->relation}->toQuery());
    }
}
