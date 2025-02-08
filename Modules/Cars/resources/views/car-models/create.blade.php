<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('CarModel')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.car-models.store')}}" method="post">

        <x-splade-input :label="__('Name')" name="name" type="text" :placeholder="__('Name')"/>
        <x-splade-select :label="__('Car brand')" :placeholder="__('Car brand')" name="car_brand_id"
                         :remote-url="route('admin.car-brands.api')" remote-root="data" option-label="name"
                         option-value="id" choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit label="{{__('Save')}}" :spinner="true"/>
            <x-tomato-admin-button secondary :href="route('admin.car-models.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
