<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Client')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <x-tomato-admin-row :label="__('User')" :value="$model->User->name" type="text"/>
        
        <x-tomato-admin-row :label="__('Phone')" :value="$model->User->phone" type="tel"/>


        <x-tomato-admin-row :label="__('Default address')"
                            :value="$model->defaultAddress?->name"
                            type="text"/>

        <x-tomato-admin-row :label="__('Default Car')"
                            :value="$model->defaultCar ? $model->defaultCar?->brand->name . '-' . $model->defaultCar?->carModel->name  . '-' . $model->defaultCar?->year : ''"
                            type="text"/>

    </div>
    {{--    <div class="flex justify-start gap-2 pt-3">--}}
    {{--        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.clients.edit', $model->id)"/>--}}
    {{--        <x-tomato-admin-button danger :href="route('admin.clients.destroy', $model->id)"--}}
    {{--                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"--}}
    {{--                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"--}}
    {{--                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"--}}
    {{--                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"--}}
    {{--                               method="delete"  label="{{__('Delete')}}" />--}}
    {{--        <x-tomato-admin-button secondary :href="route('admin.clients.index')" label="{{__('Cancel')}}"/>--}}
    {{--    </div>--}}
</x-tomato-admin-container>
