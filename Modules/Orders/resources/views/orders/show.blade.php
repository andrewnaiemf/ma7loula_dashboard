<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Order')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        
          <x-tomato-admin-row :label="__('User')" :value="$model->User->id" type="text" />

          <x-tomato-admin-row :label="__('User car')" :value="$model->User_car->id" type="text" />

          <x-tomato-admin-row :label="__('Car')" :value="$model->Car->id" type="text" />

          <x-tomato-admin-row :label="__('Address')" :value="$model->Address->id" type="text" />

          <x-tomato-admin-row :label="__('Status')" :value="$model->status" type="string" />

          <x-tomato-admin-row :label="__('Has service')" :value="$model->has_service" type="bool" />

          <x-tomato-admin-row :label="__('Payment method')" :value="$model->payment_method" type="string" />

          
          
          <x-tomato-admin-row :label="__('Products price')" :value="$model->products_price" type="string" />

          <x-tomato-admin-row :label="__('Services price')" :value="$model->services_price" type="string" />

          <x-tomato-admin-row :label="__('Tax price')" :value="$model->tax_price" type="string" />

          <x-tomato-admin-row :label="__('Delivery price')" :value="$model->delivery_price" type="string" />

          <x-tomato-admin-row :label="__('Total')" :value="$model->total" type="string" />

          <x-tomato-admin-row :label="__('Payment code')" :value="$model->payment_code" type="string" />

    </div>
    <div class="flex justify-start gap-2 pt-3">
        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.orders.edit', $model->id)"/>
        <x-tomato-admin-button danger :href="route('admin.orders.destroy', $model->id)"
                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                               method="delete"  label="{{__('Delete')}}" />
        <x-tomato-admin-button secondary :href="route('admin.orders.index')" label="{{__('Cancel')}}"/>
    </div>
</x-tomato-admin-container>
