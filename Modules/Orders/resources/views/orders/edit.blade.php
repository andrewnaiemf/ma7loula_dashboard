<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.edit')}} {{__('Order')}} #{{$model->id}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.orders.update', $model->id)}}" method="post" :default="$model">
        
          <x-splade-select :label="__('User id')" :placeholder="__('User id')" name="user_id" :remote-url="route('admin.users.api')" remote-root="data" option-label="name" option-value="id" choices min-search-length="1"/>
          <!-- Using cars.api route instead of non-existent user_car.api -->
          <x-splade-input :label="__('User car id')" name="user_car_id" type="text"  :placeholder="__('User car id')" />
          <x-splade-select :label="__('Car id')" :placeholder="__('Car id')" name="car_id" :remote-url="route('admin.cars.api')" remote-root="data" option-label="name" option-value="id" choices min-search-length="1"/>
          <x-splade-select :label="__('Address id')" :placeholder="__('Address id')" name="address_id" :remote-url="route('admin.addresses.api')" remote-root="data" option-label="name" option-value="id" choices min-search-length="1"/>
          <x-splade-input :label="__('Status')" name="status" type="text"  :placeholder="__('Status')" />
          <x-splade-checkbox :label="__('Has service')" name="has_service" />
          <x-splade-input :label="__('Payment method')" name="payment_method" type="text"  :placeholder="__('Payment method')" />
          
          
          <x-splade-input :label="__('Products price')" name="products_price" type="text"  :placeholder="__('Products price')" />
          <x-splade-input :label="__('Services price')" name="services_price" type="text"  :placeholder="__('Services price')" />
          <x-splade-input :label="__('Tax price')" name="tax_price" type="text"  :placeholder="__('Tax price')" />
          <x-splade-input :label="__('Delivery price')" name="delivery_price" type="text"  :placeholder="__('Delivery price')" />
          <x-splade-input :label="__('Total')" name="total" type="text"  :placeholder="__('Total')" />
          <x-splade-input :label="__('Payment code')" name="payment_code" type="text"  :placeholder="__('Payment code')" />

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button danger :href="route('admin.orders.destroy', $model->id)"
                                   confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                                   confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                                   confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                                   cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                                   method="delete"  label="{{__('Delete')}}" />
            <x-tomato-admin-button secondary :href="route('admin.orders.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
