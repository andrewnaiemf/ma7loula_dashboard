<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('Vendor')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.vendors.store')}}" method="post" :default="['type' => 'winch']" enctype="multipart/form-data">

        <x-splade-input :label="__('Name')" name="name" type="text" :placeholder="__('Name')" required/>

        <x-splade-input :label="__('Email')" name="email" type="email" :placeholder="__('Email')" required/>

        <x-splade-input :label="__('Phone')" name="phone" type="text" :placeholder="__('Phone')" required/>
        
        <x-splade-input :label="__('Password')" name="password" type="password" :placeholder="__('Password')" required/>
        
        <x-splade-select :label="__('Type')" name="type" :placeholder="__('Type')" required>
            <option value="winch">{{ __('Winch') }}</option>
            <option value="emergency">{{ __('Emergency') }}</option>
        </x-splade-select>
        
        <x-splade-input :label="__('Tax No')" name="tax_no" type="text" :placeholder="__('Tax No')" required/>
        
        <x-splade-input :label="__('Company Licence No')" name="company_licence_no" type="text"
                        :placeholder="__('Company Licence No')" required/>
                        
        <x-splade-input :label="__('Company Licence Expire Date')" name="company_licence_expire_date" type="date"
                        :placeholder="__('Company Licence Expire Date')" required/>
        
        <x-splade-file :label="__('ID Image')" name="id_image" filepond preview accept="image/png,image/jpeg,image/jpg" required/>
        
        <x-splade-file :label="__('Company Licence Image')" name="company_licence_image" filepond preview accept="image/png,image/jpeg,image/jpg" required/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit label="{{__('Save')}}" :spinner="true"/>
            <x-tomato-admin-button secondary :href="route('admin.vendors.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
