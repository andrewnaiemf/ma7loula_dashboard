<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.edit')}} {{__('ProductCategory')}} #{{$model->id}}">
    <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.product-categories.update', $model->id)}}" method="post" :default="$model">

          <x-splade-input :label="__('Name')" name="name" type="text"  :placeholder="__('Name')" />
{{--          <x-splade-select :label="__('Media id')" :placeholder="__('Media id')" name="media_id" :remote-url="route('admin.media.api')" remote-root="data" option-label="name" option-value="id" choices/>--}}
          <x-splade-select :label="__('Parent id')" :placeholder="__('Parent id')" name="parent_id" :remote-url="route('admin.product-categories.api')" remote-root="data" option-label="name" option-value="id" choices/>

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit  label="{{__('Save')}}" :spinner="true" />
            <x-tomato-admin-button danger :href="route('admin.product-categories.destroy', $model->id)"
                                   confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                                   confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                                   confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                                   cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                                   method="delete"  label="{{__('Delete')}}" />
            <x-tomato-admin-button secondary :href="route('admin.product-categories.index')" label="{{__('Cancel')}}"/>
        </div>
    </x-splade-form>
</x-tomato-admin-container>
