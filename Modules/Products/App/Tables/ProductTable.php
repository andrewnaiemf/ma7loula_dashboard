<?php

namespace Modules\Products\App\Tables;

use Illuminate\Http\Request;
use ProtoneMedia\Splade\AbstractTable;
use ProtoneMedia\Splade\Facades\Toast;
use ProtoneMedia\Splade\SpladeTable;
use Illuminate\Database\Eloquent\Builder;

class ProductTable extends AbstractTable
{
    /**
     * Create a new instance.
     *
     * @return void
     */
    public function __construct(public $query = null)
    {
        if (!$query) {
            $this->query = \Modules\Products\App\Models\Product::query();
        }
    }
    /**
     * Determine if the user is authorized to perform bulk actions and exports.
     *
     * @return bool
     */
    public function authorize(Request $request)
    {
        return true;
    }

    /**
     * The resource or query builder.
     *
     * @return mixed
     */
    public function for()
    {
        return $this->query;
    }

    /**
     * Configure the given SpladeTable.
     *
     * @param \ProtoneMedia\Splade\SpladeTable $table
     * @return void
     */
    public function configure(SpladeTable $table)
    {
        $table
            ->withGlobalSearch(
                label: trans('tomato-admin::global.search'),
                columns: ['id', 'name',]
            )
            ->bulkAction(
                label: trans('tomato-admin::global.crud.delete'),
                each: fn(\Modules\Products\App\Models\Product $model) => $model->delete(),
                after: fn() => Toast::danger(__('Product Has Been Deleted'))->autoDismiss(2),
                confirm: true
            )
            ->defaultSort('products.id', 'desc')
            ->column(
                key: 'id',
                label: __('Id'),
                sortable: true
            )
            ->column(
                key: 'name',
                label: __('Name'),
                sortable: true
            )
//            ->column(
//                key: 'description',
//                label: __('Description'),
//            )
            ->column(
                key: 'category.name',
                label: __('Category'),
            )
            ->column(
                key: 'brand.name',
                label: __('Brand'),
            )
            ->column(
                key: 'vendor.name',
                label: __('Vendor'),
                sortable: true
            )
            ->column(
                key: 'price',
                label: __('Price'),
                sortable: true
            )
            ->column(
                key: 'price_before_discount',
                label: __('Price before discount'),
                sortable: true
            )
            ->column(
                key: 'stock',
                label: __('Stock'),
                sortable: true
            )
            ->column(
                key: 'status',
                label: __('Status'),
                sortable: true
            )
            ->column(
                key: 'media',
                label: __('Default Image')
                // sortable removed to prevent SQL errors
            )
            ->column(key: 'actions', label: trans('tomato-admin::global.crud.actions'))
            ->export()
            ->paginate(20);
    }
}
