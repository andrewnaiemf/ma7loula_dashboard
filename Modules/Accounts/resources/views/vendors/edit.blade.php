<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.edit')}} {{__('Vendor')}} #{{$model->id}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.vendors.update', $model->id)}}" method="post" :default="$model">
        
          <x-splade-input :label="__('Name')" name="name" type="text"  :placeholder="__('Name')" />
          <x-splade-select :label="__('User id')" :placeholder="__('User id')" name="user_id" :remote-url="route('admin.users.api')" remote-root="data" option-label="name" option-value="id" choices/>
          
          <x-splade-input :label="__('Lat')" name="lat" type="text"  :placeholder="__('Lat')" />
          <x-splade-input :label="__('Lon')" name="lon" type="text"  :placeholder="__('Lon')" />
          <x-splade-input :label="__('Tax no')" name="tax_no" type="text"  :placeholder="__('Tax no')" />
          <x-splade-input :label="__('Company licence no')" name="company_licence_no" type="text"  :placeholder="__('Company licence no')" />
          <x-splade-input :label="__('Company licence expire date')" name="company_licence_expire_date" type="text"  :placeholder="__('Company licence expire date')" />
          <x-splade-input :label="__('Address')" name="address" type="text"  :placeholder="__('Address')" />
          <x-splade-input :label="__('Id image')" name="id_image" type="text"  :placeholder="__('Id image')" />
          <x-splade-input :label="__('Company licence image')" name="company_licence_image" type="text"  :placeholder="__('Company licence image')" />

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button danger :href="route('admin.vendors.destroy', $model->id)"
                                   confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                                   confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                                   confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                                   cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                                   method="delete"  label="{{__('Delete')}}" />
            <x-tomato-admin-button secondary :href="route('admin.vendors.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
