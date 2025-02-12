<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('Address')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.addresses.store')}}" method="post">
        
          <x-splade-input :label="__('Name')" name="name" type="text"  :placeholder="__('Name')" />
          <x-splade-input :label="__('Lat')" name="lat" type="text"  :placeholder="__('Lat')" />
          <x-splade-input :label="__('Lon')" name="lon" type="text"  :placeholder="__('Lon')" />
          
          <x-splade-select :label="__('User id')" :placeholder="__('User id')" name="user_id" :remote-url="route('admin.users.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('Client id')" :placeholder="__('Client id')" name="client_id" :remote-url="route('admin.clients.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('State id')" :placeholder="__('State id')" name="state_id" :remote-url="route('admin.states.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('City id')" :placeholder="__('City id')" name="city_id" :remote-url="route('admin.cities.api')" remote-root="data" option-label="name" option-value="id" choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button secondary :href="route('admin.addresses.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
