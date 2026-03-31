<?php

namespace Modules\Accounts\App\Tables;

use Illuminate\Http\Request;
use ProtoneMedia\Splade\AbstractTable;
use ProtoneMedia\Splade\Facades\Toast;
use ProtoneMedia\Splade\SpladeTable;
use Illuminate\Database\Eloquent\Builder;

class VendorTable extends AbstractTable
{
    /**
     * Create a new instance.
     *
     * @return void
     */
    public function __construct(public $query=null)
    {
        if(!$query){
            $this->query = \Modules\Accounts\App\Models\Vendor::query();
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
                columns: ['id', 'name', 'user.phone']
            )
            ->bulkAction(
                label: trans('tomato-admin::global.crud.delete'),
                each: fn (\Modules\Accounts\App\Models\Vendor $model) => $model->delete(),
                after: fn () => Toast::danger(__('Vendor Has Been Deleted'))->autoDismiss(2),
                confirm: true
            )
            ->defaultSort('id', 'desc')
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
            ->column(
                key: 'user.phone',
                label: __('Phone'),
                 
            )
            ->column(
                key: 'user.email',
                label: __('Email'),
                sortable: true
            )
            ->column(
                key: 'type',
                label: __('Type'),
                sortable: true
            )
//            ->column(
//                key: 'lat',
//                label: __('Lat'),
//                sortable: true
//            )
//            ->column(
//                key: 'lon',
//                label: __('Lon'),
//                sortable: true
//            )
            ->column(
                key: 'tax_no',
                label: __('Tax no'),
                sortable: true
            )
            ->column(
                key: 'company_licence_no',
                label: __('Company licence no'),
                sortable: true
            )
            ->column(
                key: 'company_licence_expire_date',
                label: __('Company licence expire date'),
                sortable: true
            )
//            ->column(
//                key: 'address',
//                label: __('Address'),
//                sortable: true
//            )
            ->column(
                key: 'id_image',
                label: __('Id image')
                // removed sortable to prevent SQL errors with images
            )
            ->column(
                key: 'company_licence_image',
                label: __('Company licence image')
                // removed sortable to prevent SQL errors with images
            )
            ->column(
                key: 'driver_license_image',
                label: __('Driver license image')
                // removed sortable to prevent SQL errors with images
            )
            ->column(
                key: 'driver_license_no',
                label: __('Driver license no'),
                sortable: true
            )
            ->column(
                key: 'driver_license_expire_date',
                label: __('Driver license expire date'),
                sortable: true
            )
            ->column(
                key: 'car_license_image',
                label: __('Car license image')
                // removed sortable to prevent SQL errors with images
            )
            ->column(
                key: 'car_license_no',
                label: __('Car license no'),
                sortable: true
            )
            ->column(
                key: 'car_license_expire_date',
                label: __('Car license expire date'),
                sortable: true
            )
            ->column(
                key: 'company_code_winsh',
                label: __('Winsh company code'),
                sortable: true
            )
            ->column(
                key: 'company_code_emergency',
                label: __('Emergency company code'),
                sortable: true
            )
            ->column(key: 'actions',label: trans('tomato-admin::global.crud.actions'))
            ->export()
            ->paginate(20);
    }
}
