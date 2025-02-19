<?php

namespace Modules\Orders\App\Tables;

use Illuminate\Http\Request;
use Modules\Orders\App\Models\OrderWinch;
use ProtoneMedia\Splade\AbstractTable;
use ProtoneMedia\Splade\SpladeTable;

class OrderWinchTable extends AbstractTable
{
    public function __construct(public $query = null)
    {
        if (!$query) {
            $this->query = OrderWinch::query();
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
                key: 'from_text',
                label: __('From'),
            )
            ->column(
                key: 'to_text',
                label: __('To'),
            )
            ->column(
                key: 'distance_in_meters',
                label: __('Distance in meters'),
            )
            ->column(
                key: 'duration_in_minutes',
                label: __('Duration in minutes'),
            );

    }
}
