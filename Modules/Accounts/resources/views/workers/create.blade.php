<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('Worker')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.workers.store')}}" method="post">
        
          <x-splade-select :label="__('User id')" :placeholder="__('User id')" name="user_id" :remote-url="route('admin.users.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('Vendor id')" :placeholder="__('Vendor id')" name="vendor_id" :remote-url="route('admin.vendors.api')" remote-root="data" option-label="name" option-value="id" choices/>
          
          <x-splade-input :label="__('Lat')" name="lat" type="text"  :placeholder="__('Lat')" />
          <x-splade-input :label="__('Lon')" name="lon" type="text"  :placeholder="__('Lon')" />
          <x-splade-input :label="__('Car plate number')" name="car_plate_number" type="text"  :placeholder="__('Car plate number')" />
          

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button secondary :href="route('admin.workers.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
