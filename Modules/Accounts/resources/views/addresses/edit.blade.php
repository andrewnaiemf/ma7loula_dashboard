<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.edit')}} {{__('Address')}} #{{$model->id}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.addresses.update', $model->id)}}" method="post" :default="$model">
        
          <x-splade-input :label="__('Name')" name="name" type="text"  :placeholder="__('Name')" />
          <x-splade-input :label="__('Lat')" name="lat" type="text"  :placeholder="__('Lat')" />
          <x-splade-input :label="__('Lon')" name="lon" type="text"  :placeholder="__('Lon')" />
          
          <x-splade-select :label="__('User id')" :placeholder="__('User id')" name="user_id" :remote-url="route('admin.users.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('Client id')" :placeholder="__('Client id')" name="client_id" :remote-url="route('admin.clients.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('State id')" :placeholder="__('State id')" name="state_id" :remote-url="route('admin.states.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('City id')" :placeholder="__('City id')" name="city_id" :remote-url="route('admin.cities.api')" remote-root="data" option-label="name" option-value="id" choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button danger :href="route('admin.addresses.destroy', $model->id)"
                                   confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                                   confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                                   confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                                   cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                                   method="delete"  label="{{__('Delete')}}" />
            <x-tomato-admin-button secondary :href="route('admin.addresses.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
