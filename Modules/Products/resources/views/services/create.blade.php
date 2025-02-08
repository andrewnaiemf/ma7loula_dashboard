<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('Service')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.services.store')}}" method="post">
        
          <x-splade-input :label="__('Name')" name="name" type="text"  :placeholder="__('Name')" />
          <x-splade-input :label="__('Price')" name="price" type="text"  :placeholder="__('Price')" />

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button secondary :href="route('admin.services.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
