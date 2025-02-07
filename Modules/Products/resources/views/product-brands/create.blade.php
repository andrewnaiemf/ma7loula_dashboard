<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('ProductBrand')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.product-brands.store')}}" method="post">

          <x-splade-input :label="__('Name')" name="name" type="text"  :placeholder="__('Name')" />
          <x-splade-select :label="__('Product category')" :placeholder="__('Product category')" name="product_category_id" :remote-url="route('admin.product-categories.api')" remote-root="data" option-label="name" option-value="id" choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button secondary :href="route('admin.product-brands.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
