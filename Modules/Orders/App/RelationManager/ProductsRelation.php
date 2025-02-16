<?php

namespace Modules\Orders\App\RelationManager;


use Modules\Orders\App\Tables\RateTable;
use Modules\Products\App\Tables\ProductTable;
use TomatoPHP\TomatoRelationManager\Contracts\RelationManagerAbstract;

class ProductsRelation extends RelationManagerAbstract
{
    public string $name = 'Products';
    public string $relation = 'products';

    public function render(): void
    {
        $this->showModal = 'modal';
        $this->canShow  = true;
        $this->path = '/admin/products/';
        $this->table= new ProductTable($this->ownerModel->{$this->relation}->toQuery());
    }
}
