<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Vendor')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <x-tomato-admin-row :label="__('Name')" :value="$model->name" type="string"/>

        <x-tomato-admin-row :label="__('User')" :value="$model->User->id" type="text"/>

        <x-tomato-admin-row :label="__('Tax no')" :value="$model->tax_no" type="string"/>

        <x-tomato-admin-row :label="__('Company licence no')" :value="$model->company_licence_no" type="string"/>

        <x-tomato-admin-row :label="__('Company licence expire date')" :value="$model->company_licence_expire_date"
                            type="string"/>

        <x-tomato-admin-row :label="__('Address')" :value="$model->address" type="string"/>

        @if(isset($model->id_image) && $model->id_image)
            @php
                // Debug information
                $imagePath = asset('images/vendors/'.$model->id_image);
                \Illuminate\Support\Facades\Log::info('ID Image path in view (new location): ' . $imagePath);
            @endphp
            <div class="space-y-2">
                <x-tomato-admin-row :label="__('Id Image')" :value="$imagePath" type="image"/>
                <a href="{{ $imagePath }}" target="_blank" class="text-blue-500 hover:underline text-sm">View full size image</a>
            </div>
        @else
            <x-tomato-admin-row :label="__('Id Image')" value="No image available" type="text"/>
        @endif

        @if(isset($model->company_licence_image) && $model->company_licence_image)
            @php
                // Debug information
                $imagePath = asset('images/vendors/'.$model->company_licence_image);
                \Illuminate\Support\Facades\Log::info('Company licence image path in view (new location): ' . $imagePath);
            @endphp
            <div class="space-y-2">
                <x-tomato-admin-row :label="__('Company licence image')" :value="$imagePath" type="image"/>
                <a href="{{ $imagePath }}" target="_blank" class="text-blue-500 hover:underline text-sm">View full size image</a>
            </div>
        @else
            <x-tomato-admin-row :label="__('Company licence image')" value="No image available" type="text"/>
        @endif

    </div>
    
    <!-- Driver License Information Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 p-4 mt-4 bg-gray-50 rounded-lg dark:bg-gray-800">
        <div class="col-span-2">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-3">{{ __('Driver License Information') }}</h3>
        </div>
        
        @if(isset($model->driver_license_image) && $model->driver_license_image && !str_contains($model->driver_license_image, 'Temp'))
            <div class="space-y-2">
                <x-tomato-admin-row :label="__('Driver License Image')" :value="asset('images/vendors/' . $model->driver_license_image)" type="image"/>
                <a href="{{ asset('images/vendors/' . $model->driver_license_image) }}" target="_blank" class="text-blue-500 hover:underline text-sm">View full size image</a>
            </div>
        @else
            <x-tomato-admin-row :label="__('Driver License Image')" value="No valid image available" type="text"/>
        @endif
        
        <x-tomato-admin-row :label="__('Driver License Number')" :value="$model->driver_license_no" type="string"/>
        
        <x-tomato-admin-row :label="__('Driver License Expire Date')" :value="$model->driver_license_expire_date" type="date"/>
    </div>
    
    <!-- Car License Information Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 p-4 mt-4 bg-gray-50 rounded-lg dark:bg-gray-800">
        <div class="col-span-2">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-3">{{ __('Car License Information') }}</h3>
        </div>
        
        @if(isset($model->car_license_image) && $model->car_license_image && !str_contains($model->car_license_image, 'Temp'))
            <div class="space-y-2">
                <x-tomato-admin-row :label="__('Car License Image')" :value="asset('images/vendors/' . $model->car_license_image)" type="image"/>
                <a href="{{ asset('images/vendors/' . $model->car_license_image) }}" target="_blank" class="text-blue-500 hover:underline text-sm">View full size image</a>
            </div>
        @else
            <x-tomato-admin-row :label="__('Car License Image')" value="No valid image available" type="text"/>
        @endif
        
        <x-tomato-admin-row :label="__('Car License Number')" :value="$model->car_license_no" type="string"/>
        
        <x-tomato-admin-row :label="__('Car License Expire Date')" :value="$model->car_license_expire_date" type="date"/>
    </div>
    
    <!-- Company Codes Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 p-4 mt-4 bg-gray-50 rounded-lg dark:bg-gray-800">
        <div class="col-span-2">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-3">{{ __('Company Codes') }}</h3>
        </div>
        
        <x-tomato-admin-row :label="__('Winsh Company Code')" :value="$model->company_code_winsh" type="string"/>
        
        <x-tomato-admin-row :label="__('Emergency Company Code')" :value="$model->company_code_emergency" type="string"/>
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
{{--        <x-tomato-admin-button warning label="{{__('Edit')}}" :href="route('admin.vendors.edit', $model->id)"/>--}}
{{--        <x-tomato-admin-button danger :href="route('admin.vendors.destroy', $model->id)"--}}
{{--                               confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"--}}
{{--                               confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"--}}
{{--                               confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"--}}
{{--                               cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"--}}
{{--                               method="delete" label="{{__('Delete')}}"/>--}}
{{--        <x-tomato-admin-button secondary :href="route('admin.vendors.index')" label="{{__('Cancel')}}"/>--}}
{{--    </div>--}}
</x-tomato-admin-container>
