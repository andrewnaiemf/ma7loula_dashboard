<?php

namespace Modules\Orders\App\RelationManager;


use Modules\Products\App\Tables\ServiceTable;
use TomatoPHP\TomatoRelationManager\Contracts\RelationManagerAbstract;

class ServicesRelation extends RelationManagerAbstract
{
    public string $name = 'Services';
    public string $relation = 'services';

    public function render(): void
    {
        $this->showModal = 'modal';
        $this->canShow = true;
        $this->path = '/admin/services/';
        $this->table = new ServiceTable($this->ownerModel->{$this->relation}->toQuery());
    }
}
