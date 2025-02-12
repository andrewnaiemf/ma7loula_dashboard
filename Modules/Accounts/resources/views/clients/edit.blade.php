<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.edit')}} {{__('Client')}} #{{$model->id}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.clients.update', $model->id)}}" method="post" :default="$model">
        
          <x-splade-select :label="__('User id')" :placeholder="__('User id')" name="user_id" :remote-url="route('admin.users.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('Default address id')" :placeholder="__('Default address id')" name="default_address_id" :remote-url="route('admin.addresses.api')" remote-root="data" option-label="name" option-value="id" choices/>
          <x-splade-select :label="__('Default car id')" :placeholder="__('Default car id')" name="default_car_id" :remote-url="route('admin.cars.api')" remote-root="data" option-label="name" option-value="id" choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button danger :href="route('admin.clients.destroy', $model->id)"
                                   confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                                   confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                                   confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                                   cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                                   method="delete"  label="{{__('Delete')}}" />
            <x-tomato-admin-button secondary :href="route('admin.clients.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
