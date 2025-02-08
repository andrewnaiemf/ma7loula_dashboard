<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('Car')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.cars.store')}}" method="post">

        <x-splade-input :label="__('Year')" name="year" type="text" :placeholder="__('Year')"/>
        <x-splade-input :label="__('Engine')" name="engine" type="text" :placeholder="__('Engine')"/>
        <x-splade-select :label="__('Car brand id')" :placeholder="__('Car brand')" name="car_brand_id"
                         :remote-url="route('admin.car-brands.api')" remote-root="data" option-label="name"
                         option-value="id" choices/>
        <x-splade-select :label="__('Car model id')" :placeholder="__('Car model')" name="car_model_id"
                         :remote-url="route('admin.car-models.api')" remote-root="data" option-label="name"
                         option-value="id" choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit label="{{__('Save')}}" :spinner="true"/>
            <x-tomato-admin-button secondary :href="route('admin.cars.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
