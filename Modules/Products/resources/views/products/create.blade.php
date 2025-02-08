<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('Product')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.products.store')}}" method="post">

        <x-splade-input :label="__('Name')" name="name" type="text" :placeholder="__('Name')"/>

        <x-splade-select :label="__('Category')" :placeholder="__('Category id')" name="category_id"
                         :remote-url="route('admin.product-categories.api')" remote-root="data" option-label="name"
                         option-value="id" choices/>
        <x-splade-select :label="__('Brand')" :placeholder="__('Brand id')" name="brand_id"
                         :remote-url="route('admin.product-brands.api')" remote-root="data" option-label="name"
                         option-value="id" choices/>
        <x-splade-select :label="__('Vendor')" :placeholder="__('Vendor id')" name="vendor_id"
                         :remote-url="route('admin.vendors.api')" remote-root="data" option-label="name"
                         option-value="id" choices/>
        <x-splade-input :label="__('Price')" name="price" type="text" :placeholder="__('Price')"/>
        <x-splade-input :label="__('Price before discount')" name="price_before_discount" type="text"
                        :placeholder="__('Price before discount')"/>
        <x-splade-input :label="__('Stock')" :placeholder="__('Stock')" type='number' name="stock"/>
        <x-splade-select name="status" placeholder="{{__('Status')}}" :label="__('Status')">
            <option value="pending">{{ __('Pending') }}</option>
            <option value="published">{{ __('Published') }}</option>
        </x-splade-select>

        <x-splade-file :label="__('Default Image')" name="media" filepond preview/>

        <x-tomato-admin-rich
            id="description"
            name="description"
            label="Description"
            required
        />

        {{--          <x-splade-select :label="__('Default media id')" :placeholder="__('Default media id')" name="default_media_id" :remote-url="route('admin.media.api')" remote-root="data" option-label="name" option-value="id" choices/>--}}

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit label="{{__('Save')}}" :spinner="true"/>
            <x-tomato-admin-button secondary :href="route('admin.products.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
