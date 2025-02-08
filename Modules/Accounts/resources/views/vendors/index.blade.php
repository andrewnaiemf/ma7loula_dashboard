<x-tomato-admin-layout>
    <x-slot:header>
        {{ __('Vendor') }}
    </x-slot:header>
{{--    <x-slot:buttons>--}}
{{--        <x-tomato-admin-button :href="route('admin.vendors.create')" type="link">--}}
{{--            {{trans('tomato-admin::global.crud.create-new')}} {{__('Vendor')}}--}}
{{--        </x-tomato-admin-button>--}}
{{--    </x-slot:buttons>--}}

    <div class="pb-12">
        <div class="mx-auto">
            <x-splade-table :for="$table" striped>
                <x-splade-cell id_image>
                    <ImageLightBox
                        imagePath="{{vendor_image($item->id_image)}}"
                        width="40px"
                    />
                </x-splade-cell>
                <x-splade-cell company_licence_image>
                    <ImageLightBox
                        imagePath="{{vendor_image($item->company_licence_image)}}"
                        width="40px"
                    />
                </x-splade-cell>

                <x-splade-cell actions>
                    <div class="flex justify-start">
                        <x-tomato-admin-button success type="icon" title="{{trans('tomato-admin::global.crud.view')}}" modal :href="route('admin.vendors.show', $item->id)">
                            <x-heroicon-s-eye class="h-6 w-6"/>
                        </x-tomato-admin-button>
                        <x-tomato-admin-button warning type="icon" title="{{trans('tomato-admin::global.crud.edit')}}"  :href="route('admin.vendors.edit', $item->id)">
                            <x-heroicon-s-pencil class="h-6 w-6"/>
                        </x-tomato-admin-button>
                        <x-tomato-admin-button danger type="icon" title="{{trans('tomato-admin::global.crud.delete')}}" :href="route('admin.vendors.destroy', $item->id)"
                           confirm="{{trans('tomato-admin::global.crud.delete-confirm')}}"
                           confirm-text="{{trans('tomato-admin::global.crud.delete-confirm-text')}}"
                           confirm-button="{{trans('tomato-admin::global.crud.delete-confirm-button')}}"
                           cancel-button="{{trans('tomato-admin::global.crud.delete-confirm-cancel-button')}}"
                           method="delete"
                        >
                            <x-heroicon-s-trash class="h-6 w-6"/>
                        </x-tomato-admin-button>
                    </div>
                </x-splade-cell>
            </x-splade-table>
        </div>
    </div>
</x-tomato-admin-layout>
