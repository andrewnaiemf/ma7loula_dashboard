<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Car')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <x-tomato-admin-row :label="__('Year')" :value="$model->year" type="string"/>

        <x-tomato-admin-row :label="__('Engine')" :value="$model->engine" type="string"/>

        <x-tomato-admin-row :label="__('Car brand')" :value="$model->brand->name" type="text"/>

        <x-tomato-admin-row :label="__('Car model')" :value="$model->carModel->name" type="text"/>

    </div>
    <div class="flex justify-start gap-2 pt-3">
        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.cars.edit', $model->id)"/>
        <x-tomato-admin-button danger :href="route('admin.cars.destroy', $model->id)"
                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                               method="delete" label="{{__('Delete')}}"/>
        <x-tomato-admin-button secondary :href="route('admin.cars.index')" label="{{__('Cancel')}}"/>
    </div>
</x-tomato-admin-container>
