<x-tomato-admin-layout>
    <x-slot:header>
        {{ __('Product') }}
    </x-slot:header>
    <x-slot:buttons>
        <div class="flex gap-2">
            <x-tomato-admin-button :href="route('admin.products.import.form')" type="link">
                {{ __('Import from CSV') }}
            </x-tomato-admin-button>
            <x-tomato-admin-button  :href="route('admin.products.create')" type="link">
                {{trans('tomato-admin::global.crud.create-new')}} {{__('Product')}}
            </x-tomato-admin-button>
        </div>
    </x-slot:buttons>

    <div class="pb-12">
        <div class="mx-auto">
            <x-splade-table :for="$table" striped>
                <x-splade-cell stock>
                    {{$item->stock}}
                </x-splade-cell>
                <x-splade-cell status>
                    @if($item->status == 'published')
                        <span class="px-2 py-1 font-medium rounded-full text-white bg-emerald-500">{{__('Published')}}</span>
                    @else
                        <span class="px-2 py-1 font-medium rounded-full text-black bg-yellow-500">{{__('Pending')}}</span>
                    @endif
                </x-splade-cell>

                <x-splade-cell media>
                    @if($item->image_url)
                        <ImageLightBox
                            imagePath="{{ $item->image_url }}"
                            width="40px"
                        />
                    @else
                        <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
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
