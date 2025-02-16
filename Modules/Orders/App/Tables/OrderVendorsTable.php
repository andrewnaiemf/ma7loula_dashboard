<?php

namespace Modules\Orders\App\Tables;

use Illuminate\Http\Request;
use Modules\Orders\App\Models\OrderRate;
use Modules\Orders\App\Models\OrderVendor;
use ProtoneMedia\Splade\AbstractTable;
use ProtoneMedia\Splade\SpladeTable;

class OrderVendorsTable extends AbstractTable
{
    public function __construct(public $query = null)
    {
        if (!$query) {
            $this->query = OrderVendor::query();
        }
    }

    public function authorize(Request $request)
    {
        return true;
    }

    public function for()
    {
        return $this->query;
    }

    public function configure(SpladeTable $table)
    {
        $table->column(
            key: 'vendor.name',
            label: __('Vendor'),
        )
            ->column(
                key: 'worker.name',
                label: __('Worker'),
            )
            ->column(key: 'actions',label: trans('tomato-admin::global.crud.actions'));

    }
}
