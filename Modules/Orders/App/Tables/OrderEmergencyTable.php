<?php

namespace Modules\Orders\App\Tables;

use Illuminate\Http\Request;
use Modules\Orders\App\Models\OrderEmergency;
use Modules\Orders\App\Models\OrderRate;
use ProtoneMedia\Splade\AbstractTable;
use ProtoneMedia\Splade\SpladeTable;

class OrderEmergencyTable extends AbstractTable
{
    public function __construct(public $query = null)
    {
        if (!$query) {
            $this->query = OrderEmergency::query();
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
                key: 'worker.user.name',
                label: __('Worker'),
            )
            ->column(
                key: 'description',
                label: __('Description'),
            )
            ->column(
            key: 'location',
            label: __('Location'),
        );

    }
}
