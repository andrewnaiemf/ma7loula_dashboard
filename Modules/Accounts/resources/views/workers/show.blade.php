<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Worker')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <x-tomato-admin-row :label="__('User')" :value="$model->User->name" type="text"/>

        <x-tomato-admin-row :label="__('Vendor')" :value="$model->Vendor->name" type="text"/>


        <x-tomato-admin-row :label="__('Car plate number')" :value="$model->car_plate_number" type="string"/>

        @if($model->workerAttributes->count())
            @foreach ($model->workerAttributes as $attribute)
                <x-tomato-admin-row :label="convertSnakeToTitle(__($attribute->key))"
                                    :value="api_image($attribute->value)" type="image" />
            @endforeach
        @endif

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
{{--        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.workers.edit', $model->id)"/>--}}
{{--        <x-tomato-admin-button danger :href="route('admin.workers.destroy', $model->id)"--}}
{{--                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"--}}
{{--                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"--}}
{{--                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"--}}
{{--                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"--}}
{{--                               method="delete" label="{{__('Delete')}}"/>--}}
{{--        <x-tomato-admin-button secondary :href="route('admin.workers.index')" label="{{__('Cancel')}}"/>--}}
{{--    </div>--}}
</x-tomato-admin-container>
