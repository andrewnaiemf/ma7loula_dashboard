<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Vendor')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <x-tomato-admin-row :label="__('Name')" :value="$model->name" type="string"/>

        <x-tomato-admin-row :label="__('User')" :value="$model->User->id" type="text"/>

        <x-tomato-admin-row :label="__('Tax no')" :value="$model->tax_no" type="string"/>

        <x-tomato-admin-row :label="__('Company licence no')" :value="$model->company_licence_no" type="string"/>

        <x-tomato-admin-row :label="__('Company licence expire date')" :value="$model->company_licence_expire_date"
                            type="string"/>

        <x-tomato-admin-row :label="__('Address')" :value="$model->address" type="string"/>

        <x-tomato-admin-row :label="__('Id Image')" :value="api_image('storage/bt-vendor/'.$model->id_image)" type="image"/>

        <x-tomato-admin-row :label="__('Company licence image')" :value="api_image('storage/bt-vendor/'.$model->company_licence_image)" type="image"/>

    </div>

    <div class="w-full mt-4">
        <div class="flex items-center justify-between gap-x-3 bg-gray-200 py-1 px-2 mb-2 dark:bg-zinc-700">
            <dt class="inline-flex items-center gap-x-3"><span
                    class="text-sm font-medium leading-6 text-zinc-950 dark:text-white"> Lat/Lng </span></dt>
        </div>
        <GoogleMapMarker
            :lat="{{$model->lat}}"
            :lng="{{$model->lon}}"
            :disableDrag="true"
        />
    </div>
{{--    <div class="flex justify-start gap-2 pt-3">--}}
{{--        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.vendors.edit', $model->id)"/>--}}
{{--        <x-tomato-admin-button danger :href="route('admin.vendors.destroy', $model->id)"--}}
{{--                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"--}}
{{--                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"--}}
{{--                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"--}}
{{--                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"--}}
{{--                               method="delete" label="{{__('Delete')}}"/>--}}
{{--        <x-tomato-admin-button secondary :href="route('admin.vendors.index')" label="{{__('Cancel')}}"/>--}}
{{--    </div>--}}
</x-tomato-admin-container>
