<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.edit')}} {{__('Worker')}} #{{$model->id}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.workers.update', $model->id)}}" method="post" :default="$model">

{{--          <x-splade-select :label="__('User id')" :placeholder="__('User id')" name="user_id" :remote-url="route('admin.users.api')" remote-root="data" option-label="name" option-value="id" choices/>--}}
          <x-splade-select :label="__('Vendor')" :placeholder="__('Vendor id')" name="vendor_id" :remote-url="route('admin.vendors.api')" remote-root="data" option-label="name" option-value="id" choices/>

        <GoogleMapMarker
            v-model="form"
            :lat="form.lat"
            :lng="form.lon"
        />

        <x-splade-input :label="__('Lat')" name="lat" type="hidden" :placeholder="__('Lat')"/>
        <x-splade-input :label="__('Lon')" name="lon" type="hidden" :placeholder="__('Lon')"/>

        <x-splade-input :label="__('Car plate number')" name="car_plate_number" type="text"  :placeholder="__('Car plate number')" />


        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button danger :href="route('admin.workers.destroy', $model->id)"
                                   confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                                   confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                                   confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                                   cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                                   method="delete"  label="{{__('Delete')}}" />
            <x-tomato-admin-button secondary :href="route('admin.workers.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
