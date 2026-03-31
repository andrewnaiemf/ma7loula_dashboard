<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('Product')}}">
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <x-splade-toggle>
                    
                    <template v-if="!toggled">

    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.products.store')}}" method="post">

        <x-splade-input :label="__('Name')" name="name" type="text" :placeholder="__('Name')"/>
        <x-splade-input :label="__('sku')" name="sku" type="text"  :placeholder="__('sku')" />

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
                    </template>
                    
                    <template v-if="toggled">
            <x-splade-form action="{{ route('admin.products.import') }}" method="post" :default="['redirect' => true]" class="space-y-4" enctype="multipart/form-data">
                
                <div class="p-4 mb-4 text-sm bg-primary-50 border border-primary-200 text-primary-600 rounded">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <p class="font-medium">{{__('Import Instructions')}}</p>
                            <p class="mt-1">{{__('Your file should have the following columns:')}}</p>
                            <p class="mt-1 text-xs font-mono">Name, Category, Brand, Vendor, Price, Price before discount, Stock, Status, Description</p>
                            <p class="mt-1">{{__('You can upload CSV, Excel, or other spreadsheet file formats.')}}</p>
                            <p class="mt-1">{{__('Download a sample template:')}}</p>
                            <a href="{{ asset('samples/product_import_template.csv') }}" class="text-primary-700 underline" download>{{__('Sample Template')}}</a>
                        </div>
                    </div>
                </div>
                
                <x-splade-file filepond name="csv" label="{{__('Upload File')}}" required />
                
                <div class="flex justify-start gap-2 pt-3">
                    <x-tomato-admin-submit label="{{__('Import Products')}}" :spinner="true"/>
                    <x-tomato-admin-button secondary :href="route('admin.products.index')" label="{{__('Cancel')}}"/>
                </div>
            </x-splade-form>
                    </template>
                </x-splade-toggle>
            </div>
        </div>
    </div>
</x-tomato-admin-container>
