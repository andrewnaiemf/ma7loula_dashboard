<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.edit')}} {{__('CarModel')}} #{{$model->id}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.car-models.update', $model->id)}}"
                   method="post" :default="$model">

        <x-splade-input :label="__('Name')" name="name" type="text" :placeholder="__('Name')"/>
        <x-splade-select :label="__('Car brand')" :placeholder="__('Car brand')" name="car_brand_id"
                         :remote-url="route('admin.car-brands.api')" remote-root="data" option-label="name"
                         option-value="id" choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit label="{{__('Save')}}" :spinner="true"/>
            <x-tomato-admin-button danger :href="route('admin.car-models.destroy', $model->id)"
                                   confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                                   confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                                   confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                                   cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                                   method="delete" label="{{__('Delete')}}"/>
            <x-tomato-admin-button secondary :href="route('admin.car-models.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
