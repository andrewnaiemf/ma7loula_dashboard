<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Product')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <x-tomato-admin-row :label="__('Name')" :value="$model->name" type="string"/>


        <x-tomato-admin-row :label="__('Category')" :value="$model->category->name" type="text"/>

        <x-tomato-admin-row :label="__('Brand')" :value="$model->brand->name" type="text"/>

        <x-tomato-admin-row :label="__('Vendor')" :value="$model->Vendor->name" type="text"/>

        <x-tomato-admin-row :label="__('Price')" :value="$model->price" type="string"/>

        <x-tomato-admin-row :label="__('Price before discount')" :value="$model->price_before_discount" type="string"/>

        <x-tomato-admin-row :label="__('Stock')" :value="$model->stock" type="number"/>


        <div>
            <div class="flex items-center justify-between gap-x-3">
                <dt class="inline-flex items-center gap-x-3"><span
                        class="text-sm font-medium leading-6 text-zinc-950 dark:text-white"> {{ __('Status') }} </span></dt>
            </div>
            <div class="grid gap-y-2">
                <div class="flex fi-in-text">
                    <div class="min-w-0 flex-1 mt-2">

                        @if($model->status == 'published')
                            <span class="px-2 py-1 font-medium rounded-full text-white bg-emerald-500">{{__('Published')}}</span>
                        @else
                            <span class="px-2 py-1 font-medium rounded-full text-black bg-yellow-500">{{__('Pending')}}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>


        <x-tomato-admin-row :label="__('Description')" :value="$model->description" type="text"/>

        <div class="flex flex-col gap-4">
            <h3 class="text-lg font-medium">{{ __('Default Image') }}</h3>
            
            @if($model->image_url)
                <img src="{{ $model->image_url }}" alt="{{ $model->name }}" class="max-w-md rounded-lg shadow-sm" onerror="this.onerror=null; this.src='{{ asset('images/placeholder.jpg') }}'" />
            @else
                <p class="text-gray-500">{{ __('No image available') }}</p>
            @endif
        </div>

    </div>
{{--    <div class="flex justify-start gap-2 pt-3">--}}
{{--        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.products.edit', $model->id)"/>--}}
{{--        <x-tomato-admin-button danger :href="route('admin.products.destroy', $model->id)"--}}
{{--                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"--}}
{{--                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"--}}
{{--                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"--}}
{{--                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"--}}
{{--                               method="delete" label="{{__('Delete')}}"/>--}}
{{--        <x-tomato-admin-button secondary :href="route('admin.products.index')" label="{{__('Cancel')}}"/>--}}
{{--    </div>--}}
</x-tomato-admin-container>
