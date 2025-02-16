<?php

namespace Modules\Orders\App\RelationManager;


use Modules\Orders\App\Models\OrderVendor;
use Modules\Orders\App\Tables\OrderEmergencyTable;
use Modules\Orders\App\Tables\OrderVendorsTable;
use Modules\Orders\App\Tables\RateTable;
use TomatoPHP\TomatoRelationManager\Contracts\RelationManagerAbstract;

class OrderVendorsRelation extends RelationManagerAbstract
{
    public string $name = 'Vendor';
    public string $relation = 'vendorOrders';

    public function render(): void
    {
        $this->showModal = 'modal';
        $this->canShow  = true;
        $this->canEdit  = false;
        $this->canDelete  = false;
        $this->path = '/admin/vendors/';
        $this->relatedKey = 'vendor_id';
        $this->table= new OrderVendorsTable($this->ownerModel->{$this->relation}->toQuery());
    }
}
