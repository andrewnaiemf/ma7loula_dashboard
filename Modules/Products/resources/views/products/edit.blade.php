<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.edit')}} {{__('Product')}} #{{$model->id}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.products.update', $model->id)}}" method="post" :default="$model">

          <x-splade-input :label="__('Name')" name="name" type="text"  :placeholder="__('Name')" />
          <x-splade-input :label="__('sku')" name="sku" type="text"  :placeholder="__('sku')" />

          <x-splade-select :label="__('Category id')" :placeholder="__('Category id')" name="category_id" :remote-url="route('admin.product-categories.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('Brand id')" :placeholder="__('Brand id')" name="brand_id" :remote-url="route('admin.product-brands.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('Vendor id')" :placeholder="__('Vendor id')" name="vendor_id" :remote-url="route('admin.vendors.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-input :label="__('Price')" name="price" type="text"  :placeholder="__('Price')" />
          <x-splade-input :label="__('Price before discount')" name="price_before_discount" type="text"  :placeholder="__('Price before discount')" />
          <x-splade-input :label="__('Stock')" :placeholder="__('Stock')" type='number' name="stock" />

          <x-splade-select name="status" :label="__('Status')">
            <option value="pending">{{ __('Pending') }}</option>
            <option value="published">{{ __('Published') }}</option>
          </x-splade-select>

         <x-splade-file :label="__('Default Image')" name="media" filepond preview/>
         
         
                 <div class="flex flex-col gap-4">

            @if($model->media && $model->media->path)
                <img src="{{ display_image($model->media) }}" alt="{{ $model->name }}" class="max-w-md rounded-lg shadow-sm" onerror="this.onerror=null; this.src='{{ asset('images/placeholder.jpg') }}'" />
            @else
                <p class="text-gray-500">{{ __('No image available') }}</p>
            @endif
        </div>
         
         

          <x-tomato-admin-rich
                id="description"
                name="description"
                label="Description"
                required
          />

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button danger :href="route('admin.products.destroy', $model->id)"
                                   confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                                   confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                                   confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                                   cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                                   method="delete"  label="{{__('Delete')}}" />
            <x-tomato-admin-button secondary :href="route('admin.products.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
