<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Order')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

          <x-tomato-admin-row :label="__('User')" :value="$model->user->name" type="text" />

{{--          <x-tomato-admin-row :label="__('User car')" :value="$model->userCar->id" type="text" />--}}

          <x-tomato-admin-row :label="__('Car')" :value="$model->car?->brand?->name  . '-' .  $model->car?->carModel?->name" type="text" />

{{--          <x-tomato-admin-row :label="__('Address')" :value="$model->address->id" type="text" />--}}

          <x-tomato-admin-row :label="__('Status')" :value="$model->status" type="string" />

          <x-tomato-admin-row :label="__('Has service')" :value="$model->has_service ? __('Yes') : __('No')" type="string" />

          <x-tomato-admin-row :label="__('Payment method')" :value="$model->payment_method" type="string" />



          <x-tomato-admin-row :label="__('Products price')" :value="$model->products_price" type="string" format="EGP" />

          <x-tomato-admin-row :label="__('Services price')" :value="$model->services_price" type="string" format="EGP" />

          <x-tomato-admin-row :label="__('Tax price')" :value="$model->tax_price" type="string" format="EGP" />

          <x-tomato-admin-row :label="__('Delivery price')" :value="$model->delivery_price" type="string" format="EGP" />

          <x-tomato-admin-row :label="__('Total')" :value="$model->total" type="string" format="EGP" />

        <x-tomato-admin-row :label="__('Payment code')" :value="$model->payment_code" type="string" />

        <x-tomato-admin-row :label="__('Order Type')" :value="$model->type" type="string" />

    </div>


{{--    <div class="flex justify-start gap-2 pt-3">--}}
{{--        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.orders.edit', $model->id)"/>--}}
{{--        <x-tomato-admin-button danger :href="route('admin.orders.destroy', $model->id)"--}}
{{--                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"--}}
{{--                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"--}}
{{--                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"--}}
{{--                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"--}}
{{--                               method="delete"  label="{{__('Delete')}}" />--}}
{{--        <x-tomato-admin-button secondary :href="route('admin.orders.index')" label="{{__('Cancel')}}"/>--}}
{{--    </div>--}}


{{--    <x-tomato-admin-relations-group :relations="['products', 'rate']">--}}
{{--        <x-tomato-admin-relations--}}
{{--            :model="$model"--}}
{{--            name="Products"--}}
{{--            :table="\Modules\Products\App\Tables\ProductTable::class"--}}
{{--            :show="false"--}}
{{--        >--}}

{{--        <x-tomato-admin-relations--}}
{{--            :model="$model"--}}
{{--             name="Rate"--}}
{{--            :table="\Modules\Orders\App\Tables\RateTable::class"--}}
{{--            :show="false"--}}
{{--        >--}}

{{--        </x-tomato-admin-relations>--}}

{{--        </x-tomato-admin-relations>--}}
{{--    </x-tomato-admin-relations-group>--}}
    <x-tomato-relation-manager :model="$model" :relations="[
        \Modules\Orders\App\RelationManager\ProductsRelation::class,
        \Modules\Orders\App\RelationManager\OrderEmergencyRelation::class,
        \Modules\Orders\App\RelationManager\OrderVendorsRelation::class,
        \Modules\Orders\App\RelationManager\RateRelation::class,
    ]" />


</x-tomato-admin-container>
