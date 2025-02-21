<x-tomato-admin-layout>
    <x-slot:header>
        {{ __('Orders') }}
    </x-slot:header>

    <div>

        <x-splade-form :default="[
                'vendor_id' => request()->get('vendor_id'),
                'from' => request()->get('from'),
                'to' => request()->get('to'),
                'status' => request()->get('status') ?? 'all',
                'type' => request()->get('type') ?? 'all',
            ]" method="GET" action="{{url()->current()}}" class="">

            <div class="flex gap-2 px-4 py-2 bg-white mb-5 dark:bg-zinc-800">
                <x-splade-input  date name="from" :label="__('From Date')"
                                :placeholder="__('Set From Date')" type="date"/>
                <x-splade-input date name="to" :label="__('To Date')" :placeholder="__('Set To Date')"
                                type="date"/>
                <x-splade-select name="type" :label="__('Type')">
                    <option value="all">{{ __('All') }}</option>
                    <option value="winch">{{ __('Winch') }}</option>
                    <option value="emergency">{{ __('Emergency') }}</option>
                    <option value="battery">{{ __('Batteries') }}</option>
                    <option value="car-parts">{{ __('Car Parts') }}</option>
                    <option value="tire">{{ __('Tires') }}</option>

                </x-splade-select>
                <x-splade-select name="status" :label="__('Status')">
                    <option value="all">{{ __('All') }}</option>
                    <option value="new">{{ __('New') }}</option>
                    <option value="completed">{{ __('Completed') }}</option>
                    <option value="cancelled">{{ __('Cancelled') }}</option>

                </x-splade-select>

                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded h-[40px] mt-6 ml-2" type="submit">{{ __('Filter') }}</button>
                <a href="{{ route('admin.orders.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded h-[40px] mt-6 ml-2" type="submit">{{ __('Reset') }}</a>
            </div>
        </x-splade-form>
    </div>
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
                    <div class="flex justify-start">
                        <x-tomato-admin-button success type="icon" title="{{trans('tomato-admin::global.crud.view')}}" :href="route('admin.orders.show', $item->id)">
                            <x-heroicon-s-eye class="h-6 w-6"/>
                        </x-tomato-admin-button>
{{--                        <x-tomato-admin-button warning type="icon" title="{{trans('tomato-admin::global.crud.edit')}}" modal :href="route('admin.orders.edit', $item->id)">--}}
{{--                            <x-heroicon-s-pencil class="h-6 w-6"/>--}}
{{--                        </x-tomato-admin-button>--}}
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
