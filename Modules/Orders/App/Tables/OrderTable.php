<?php

namespace Modules\Orders\App\Tables;

use Illuminate\Http\Request;
use ProtoneMedia\Splade\AbstractTable;
use ProtoneMedia\Splade\Facades\Toast;
use ProtoneMedia\Splade\SpladeTable;
use Illuminate\Database\Eloquent\Builder;

class OrderTable extends AbstractTable
{
    /**
     * Create a new instance.
     *
     * @return void
     */
    public function __construct(public $query=null)
    {
        if(!$query){
            $this->query = \Modules\Orders\App\Models\Order::query();
        }

        if (request()->has('status') && !empty(request()->get('status')) && request()->get('status') != 'all') {
            $this->query->where('status', request()->get('status'));
        }

        if(request()->has('from') && !empty(request()->get('from'))){
            $this->query->whereDate('created_at', '>=', request()->get('from'));
        }

        if (request()->has('to') && !empty(request()->get('to'))) {
            $this->query->whereDate('created_at', '<=', request()->get('to'));
        }

        if (request()->has('type') && !empty(request()->get('type')) && request()->get('type') != 'all') {
            $this->query->where('type', request()->get('type'));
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
                columns: ['id', 'user.name']
            )
            ->bulkAction(
                label: trans('tomato-admin::global.crud.delete'),
                each: fn (\Modules\Orders\App\Models\Order $model) => $model->delete(),
                after: fn () => Toast::danger(__('Order Has Been Deleted'))->autoDismiss(2),
                confirm: true
            )
            ->defaultSort('id', 'desc')
            ->column(
                key: 'id',
                label: __('Id'),
                sortable: true
            )
            ->column(
                key: 'user.name',
                label: __('User'),
                sortable: true
            )
//            ->column(
//                key: 'user.car',
//                label: __('User car'),
//                sortable: true
//            )
            ->column(
                key: 'car',
                label: __('Car'),
                sortable: true
            )
//            ->column(
//                key: 'address_id',
//                label: __('Address id'),
//                sortable: true
//            )
            ->column(
                key: 'created_at',
                label: __('Created At'),
                sortable: true
            )
            ->column(
                key: 'status',
                label: __('Status'),
                sortable: true
            )
//            ->column(
//                key: 'has_service',
//                label: __('Is service'),
//                sortable: true
//            )
//            ->column(
//                key: 'payment_method',
//                label: __('Payment method'),
//                sortable: true
//            )
            ->column(
                key: 'type',
                label: __('Type'),
                sortable: true
            )
//            ->column(
//                key: 'delivery_time',
//                label: __('Delivery time'),
//                sortable: true
//            )
//            ->column(
//                key: 'products_price',
//                label: __('Products price'),
//                sortable: true
//            )
//            ->column(
//                key: 'services_price',
//                label: __('Services price'),
//                sortable: true
//            )
//            ->column(
//                key: 'tax_price',
//                label: __('Tax price'),
//                sortable: true
//            )
//            ->column(
//                key: 'delivery_price',
//                label: __('Delivery price'),
//                sortable: true
//            )
            ->column(
                key: 'total',
                label: __('Total'),
                sortable: true
            )
            ->column(
                key: 'delivery_time',
                label: __('Delivered Time'),
                sortable: true
            )
//            ->column(
//                key: 'payment_code',
//                label: __('Payment code'),
//                sortable: true
//            )
            ->column(key: 'actions',label: trans('tomato-admin::global.crud.actions'))
            ->export()
            ->paginate(20);
    }
}
