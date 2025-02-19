<x-tomato-admin-layout>
    <x-slot:header>
        {{ __('Order') }}
    </x-slot:header>
{{--    <x-slot:buttons>--}}
{{--        <x-tomato-admin-button :modal="true" :href="route('admin.orders.create')" type="link">--}}
{{--            {{trans('tomato-admin::global.crud.create-new')}} {{__('Order')}}--}}
{{--        </x-tomato-admin-button>--}}
{{--    </x-slot:buttons>--}}

    <div class="pb-12">
        <div class="mx-auto">
            <x-splade-table :for="$table" striped>
                <x-splade-cell has_service>
                  <x-tomato-admin-row table type="bool" :value="$item->has_service" />
                </x-splade-cell>

                <x-splade-cell car>
                    <span>
                        {{  $item->car?->brand?->name }} - {{ $item->car?->carModel?->name  }}
                    </span>
                </x-splade-cell>

                <x-splade-cell has_service>
                    <span>
                        {{ $item->services_price > 0 ? 'Yes' : 'No' }}
                    </span>
                </x-splade-cell>

                <x-splade-cell delivery_time>
                  @if($item->delivery_time) {{ $item->delivery_time->format('Y-m-d H:i A') }} @endif
                </x-splade-cell>

                <x-splade-cell status>
                    @if($item->status == 'new')
                    <span class="bg-yellow-200 text-neutral-800 px-2 rounded-lg">{{  __('New') }}</span>
                    @endif
                    @if($item->status == 'completed')
                    <span class="bg-green-600 text-white px-2 rounded-lg">{{  __('Completed') }}</span>
                    @endif
                    @if($item->status == 'cancelled')
                        <span class="bg-red-500 text-white px-2 rounded-lg">{{  __('Cancelled') }}</span>
                    @endif
                </x-splade-cell>
                <x-splade-cell actions>
                    <div class="flex justify-start qts_tooltip">
                        <x-tomato-admin-button success type="icon" title="{{trans('tomato-admin::global.crud.view')}}" :href="route('admin.orders.show', $item->id)">
                            <x-heroicon-s-eye class="h-6 w-6"/>
                        </x-tomato-admin-button>
                        <x-tomato-admin-button warning type="icon" title="{{trans('tomato-admin::global.crud.edit')}}" modal :href="route('admin.orders.edit', $item->id)">
                            <x-heroicon-s-pencil class="h-6 w-6"/>
                        </x-tomato-admin-button>
                        <x-tomato-admin-button danger type="icon" title="{{trans('tomato-admin::global.crud.delete')}}" :href="route('admin.orders.destroy', $item->id)"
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
