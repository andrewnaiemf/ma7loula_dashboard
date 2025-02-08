<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.create')}} {{__('User')}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.users.store')}}" method="post">

        <x-splade-input :label="__('Name')" name="name" type="text" :placeholder="__('Name')"/>


        <x-splade-select :label="__('Role id')" :placeholder="__('Role id')" name="role_id"
                         :remote-url="route('admin.roles.api')" remote-root="data" option-label="name" option-value="id"
                         choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit label="{{__('Save')}}" :spinner="true"/>
            <x-tomato-admin-button secondary :href="route('admin.users.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
