<?php

namespace Modules\Orders\App\Tables;

use Illuminate\Http\Request;
use Modules\Orders\App\Models\OrderRate;
use ProtoneMedia\Splade\AbstractTable;
use ProtoneMedia\Splade\SpladeTable;

class RateTable extends AbstractTable
{
    public function __construct(public $query = null)
    {
        if (!$query) {
            $this->query = OrderRate::query();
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
            key: 'comment',
            label: __('Comment'),
            sortable: false,
        );

    }
}
