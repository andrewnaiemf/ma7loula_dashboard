<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Address')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

          <x-tomato-admin-row :label="__('Name')" :value="$model->name" type="string" />

          <x-tomato-admin-row :label="__('Lat')" :value="$model->lat" type="string" />

          <x-tomato-admin-row :label="__('Lon')" :value="$model->lon" type="string" />


          <x-tomato-admin-row :label="__('User')" :value="$model->User->id" type="text" />

          <x-tomato-admin-row :label="__('Client')" :value="$model->Client->id" type="text" />

          <x-tomato-admin-row :label="__('State')" :value="$model->State->id" type="text" />

          <x-tomato-admin-row :label="__('City')" :value="$model->City->id" type="text" />

    </div>
{{--    <div class="flex justify-start gap-2 pt-3">--}}
{{--        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.addresses.edit', $model->id)"/>--}}
{{--        <x-tomato-admin-button danger :href="route('admin.addresses.destroy', $model->id)"--}}
{{--                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"--}}
{{--                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"--}}
{{--                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"--}}
{{--                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"--}}
{{--                               method="delete"  label="{{__('Delete')}}" />--}}
{{--        <x-tomato-admin-button secondary :href="route('admin.addresses.index')" label="{{__('Cancel')}}"/>--}}
{{--    </div>--}}
</x-tomato-admin-container>
