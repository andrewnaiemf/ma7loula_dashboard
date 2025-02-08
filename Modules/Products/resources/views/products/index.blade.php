<x-tomato-admin-layout>
    <x-slot:header>
        {{ __('Product') }}
    </x-slot:header>
    <x-slot:buttons>
        <x-tomato-admin-button  :href="route('admin.products.create')" type="link">
            {{trans('tomato-admin::global.crud.create-new')}} {{__('Product')}}
        </x-tomato-admin-button>
    </x-slot:buttons>

    <div class="pb-12">
        <div class="mx-auto">
            <x-splade-table :for="$table" striped>
                <x-splade-cell stock>
    <x-tomato-admin-row table type="number" :value="$item->stock" />
</x-splade-cell>
                <x-splade-cell status>
                    @if($item->status == 'published')
                        <span class="px-2 py-1 font-medium rounded-full text-white bg-emerald-500">{{__('Published')}}</span>
                    @else
                        <span class="px-2 py-1 font-medium rounded-full text-black bg-yellow-500">{{__('Pending')}}</span>
                    @endif
                </x-splade-cell>

                <x-splade-cell media>
                    <ImageLightBox
                        imagePath="{{display_image($item->media)}}"
                        width="40px"
                    />
                </x-splade-cell>

                <x-splade-cell actions>
                    <div class="flex justify-start">
                        <x-tomato-admin-button success type="icon" title="{{trans('tomato-admin::global.crud.view')}}" modal :href="route('admin.products.show', $item->id)">
                            <x-heroicon-s-eye class="h-6 w-6"/>
                        </x-tomato-admin-button>
                        <x-tomato-admin-button warning type="icon" title="{{trans('tomato-admin::global.crud.edit')}}" :href="route('admin.products.edit', $item->id)">
                            <x-heroicon-s-pencil class="h-6 w-6"/>
                        </x-tomato-admin-button>
                        <x-tomato-admin-button danger type="icon" title="{{trans('tomato-admin::global.crud.delete')}}" :href="route('admin.products.destroy', $item->id)"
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
