<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Vendor')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <x-tomato-admin-row :label="__('Name')" :value="$model->name" type="string"/>

        <x-tomato-admin-row :label="__('User')" :value="$model->User->id" type="text"/>


        <x-tomato-admin-row :label="__('Lat')" :value="$model->lat" type="string"/>

        <x-tomato-admin-row :label="__('Lon')" :value="$model->lon" type="string"/>

        <x-tomato-admin-row :label="__('Tax no')" :value="$model->tax_no" type="string"/>

        <x-tomato-admin-row :label="__('Company licence no')" :value="$model->company_licence_no" type="string"/>

        <x-tomato-admin-row :label="__('Company licence expire date')" :value="$model->company_licence_expire_date"
                            type="string"/>

        <x-tomato-admin-row :label="__('Address')" :value="$model->address" type="string"/>

        <x-tomato-admin-row :label="__('Id Image')" :value="api_image('storage/bt-vendor/'.$model->id_image)" type="image"/>

        <x-tomato-admin-row :label="__('Company licence image')" :value="api_image('storage/bt-vendor/'.$model->company_licence_image)" type="image"/>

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
