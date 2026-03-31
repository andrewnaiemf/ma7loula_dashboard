<x-tomato-admin-container label="{{trans('tomato-admin::global.crud.view')}} {{__('Order')}} #{{$model->id}}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <x-tomato-admin-row :label="__('User')" :value="$model->user->name" type="text"/>

        {{--          <x-tomato-admin-row :label="__('User car')" :value="$model->userCar->id" type="text" />--}}

        <x-tomato-admin-row :label="__('Car')"
                            :value="$model->car?->brand?->name  . '-' .  $model->car?->carModel?->name" type="text"/>

        {{--          <x-tomato-admin-row :label="__('Address')" :value="$model->address->id" type="text" />--}}

        <x-tomato-admin-row :label="__('Status')" :value="$model->status" type="string"/>
        @if ($model->reason != NULL)
                <x-tomato-admin-row :label="__('reason')" :value="$model->reason" type="text"/>
        @endif

        <x-tomato-admin-row :label="__('Created At')" :value="$model->created_at" type="date"/>

        <x-tomato-admin-row :label="__('Delivery Time')" :value="$model->delivery_time" type="date"/>

        @if ($model->address)
            <x-tomato-admin-row :label="__('Address')" :value="$model->address->name" type="string"/>
        @endif

        <x-tomato-admin-row :label="__('Payment method')" :value="$model->payment_method" type="string"/>


        <x-tomato-admin-row :label="__('Products price')" :value="$model->products_price" type="string" format="EGP"/>

        <x-tomato-admin-row :label="__('Services price')" :value="$model->services_price" type="string" format="EGP"/>

        <x-tomato-admin-row :label="__('Tax price')" :value="$model->tax_price" type="string" format="EGP"/>

        <x-tomato-admin-row :label="__('Delivery price')" :value="$model->delivery_price" type="string" format="EGP"/>

        <x-tomato-admin-row :label="__('Total')" :value="$model->total" type="string" format="EGP"/>

        <x-tomato-admin-row :label="__('Payment code')" :value="$model->payment_code" type="string"/>

        <x-tomato-admin-row :label="__('Order Type')" :value="$model->type" type="string"/>

        <div>
            <div class="flex items-center justify-between gap-x-3 bg-gray-200 py-1 px-2 mb-1 dark:bg-zinc-700">
                <dt class="inline-flex items-center gap-x-3"><span
                        class="text-sm font-medium leading-6 text-zinc-950 dark:text-white"> Services </span></dt>
            </div>
            <div class="grid gap-y-2 px-2">
                <div class="flex fi-in-text">
                    <div class="min-w-0 flex-1">
                        <div
                            class="inline-flex items-center gap-1.5 text-sm leading-6 text-zinc-950 dark:text-white capitalize">
                            @if ($model->services->count())
                                @foreach ($model->services as $i => $service)
                                    <span class="text-blue-600">{{$i > 0 ? '-' : ''}} <x-splade-link
                                            href="{{route('admin.services.show', $service->id)}}"
                                            modal>{{ $service->name  }}</x-splade-link> </span>
                                @endforeach
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between gap-x-3 bg-gray-200 py-1 px-2 mb-1 dark:bg-zinc-700">
                <dt class="inline-flex items-center gap-x-3"><span
                        class="text-sm font-medium leading-6 text-zinc-950 dark:text-white"> Vendor(s) </span></dt>
            </div>
            <div class="grid gap-y-2 px-2">
                <div class="flex fi-in-text">
                    <div class="min-w-0 flex-1">
                        <div
                            class="inline-flex items-center gap-1.5 text-sm leading-6 text-zinc-950 dark:text-white capitalize">
                            @if ($model->vendors->count())
                                @foreach ($model->vendors as $i => $vendor)
                                    <span class="text-blue-600">{{$i > 0 ? '-' : ''}} <x-splade-link
                                            href="{{route('admin.vendors.show', $vendor->id)}}"
                                            modal>{{ $vendor->name  }}</x-splade-link> </span>
                                @endforeach
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($model->emergencyOrder)
            <div>
                <div class="flex items-center justify-between gap-x-3 bg-gray-200 py-1 px-2 mb-1 dark:bg-zinc-700">
                    <dt class="inline-flex items-center gap-x-3"><span
                            class="text-sm font-medium leading-6 text-zinc-950 dark:text-white"> Worker </span></dt>
                </div>
                <div class="grid gap-y-2 px-2">
                    <div class="flex fi-in-text">
                        <div class="min-w-0 flex-1">
                            <div
                                class="inline-flex items-center gap-1.5 text-sm leading-6 text-zinc-950 dark:text-white capitalize">
                                @if ($model->emergencyOrder->worker)
                                    <span class="text-blue-600"> <x-splade-link
                                            href="{{route('admin.workers.show', $model->emergencyOrder->worker->id) }}"
                                            modal>
                                            {{ $model->emergencyOrder->worker->user->name }}
                                        </x-splade-link> </span>
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between gap-x-3 bg-gray-200 py-1 px-2 mb-1 dark:bg-zinc-700">
                    <dt class="inline-flex items-center gap-x-3"><span
                            class="text-sm font-medium leading-6 text-zinc-950 dark:text-white"> Emergency Description </span>
                    </dt>
                </div>
                <div class="grid gap-y-2 px-2">
                    <div class="flex fi-in-text">
                        <div class="min-w-0 flex-1">
                            <div
                                class="inline-flex items-center gap-1.5 text-sm leading-6 text-zinc-950 dark:text-white capitalize">
                                @if ($model->emergencyOrder->description)
                                    <span>{{ $model->emergencyOrder->description }}</span>
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between gap-x-3 bg-gray-200 py-1 px-2 mb-1 dark:bg-zinc-700">
                    <dt class="inline-flex items-center gap-x-3"><span
                            class="text-sm font-medium leading-6 text-zinc-950 dark:text-white"> Emergency Location </span>
                    </dt>
                </div>
                <div class="grid gap-y-2 px-2">
                    <div class="flex fi-in-text">
                        <div class="min-w-0 flex-1">
                            <div
                                class="inline-flex items-center gap-1.5 text-sm leading-6 text-zinc-950 dark:text-white capitalize">
                                @if ($model->emergencyOrder->location)
                                    <span>{{ $model->emergencyOrder->location }}</span>
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        {{-- End Emergency Order Condition --}}


        {{--   Rate Section     --}}
        <div>
            <div class="flex items-center justify-between gap-x-3 bg-gray-200 py-1 px-2 mb-1 dark:bg-zinc-700">
                <dt class="inline-flex items-center gap-x-3"><span
                        class="text-sm font-medium leading-6 text-zinc-950 dark:text-white"> Rate </span></dt>
            </div>
            <div class="grid gap-y-2 px-2">
                <div class="flex fi-in-text">
                    <div class="min-w-0 flex-1">
                        <div
                            class="inline-flex items-center gap-1.5 text-sm leading-6 text-zinc-950 dark:text-white capitalize">
                            @if ($model->rate)
                                <span>{{ $model->rate->comment }}</span>
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--  End Rate --}}
    </div>

    @if ($model->products->count())
        <h2 class="text-center text-2xl mt-2 mb-2 bg-gray-200 dark:bg-zinc-700 p-2">{{ __('Order Products') }}</h2>



        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        {{ __('Product') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('Vendor') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('QTY') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('Unit Price') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('Total') }}
                    </th>
                </tr>
                </thead>
                <tbody>
                @foreach ($model->products as $orderProduct)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            <x-splade-link
                                href="{{route('admin.products.show',  $orderProduct->pivot->product_id) }}" modal>
                                {{ $orderProduct->name  }}
                            </x-splade-link>
                        </th>
                        <td class="px-6 py-4">
                            <x-splade-link
                                href="{{route('admin.vendors.show',  $orderProduct->pivot->vendor_id) }}" modal>
                                {{ $orderProduct->vendor->name  }}
                            </x-splade-link>
                        </td>
                        <td class="px-6 py-4">
                            {{ $orderProduct->pivot->qty }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $orderProduct->pivot->unit_price }} {{ __('EGP') }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $orderProduct->pivot->total }} {{ __('EGP') }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    @endif

    @if ($model->winchOrder->count())
        <h2 class="text-center text-2xl mt-2 mb-2 bg-gray-200 dark:bg-zinc-700 p-2">{{ __('Order Winch Info') }}</h2>



        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        {{ __('Vendor') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('Worker') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('From') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('To') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('Distance') }}
                    </th>
                    <th scope="col" class="px-6 py-3">
                        {{ __('Duration') }}
                    </th>
                </tr>
                </thead>
                <tbody>
                @foreach ($model->winchOrder as $winchOrder)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            @if ($winchOrder->vendor)
                            <x-splade-link
                                href="{{route('admin.vendors.show',  $winchOrder->vendor_id) }}" modal>
                                {{ $winchOrder->vendor->name  }}
                            </x-splade-link>
                            @else
                                -
                            @endif
                        </th>
                        <td class="px-6 py-4">
                            @if ($winchOrder->worker)
                            <x-splade-link
                                href="{{route('admin.workers.show',  $winchOrder->worker_id) }}" modal>
                                {{ $winchOrder->worker->user->name  }}
                            </x-splade-link>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{$winchOrder->from_text}}
                        </td>
                        <td class="px-6 py-4">
                            {{$winchOrder->to_text}}
                        </td>
                        <td class="px-6 py-4">
                            {{$winchOrder->distance_in_meters}} {{__(' Meter')}}
                        </td>
                        <td class="px-6 py-4">
                            {{$winchOrder->duration_in_minutes}} {{__(' Minute')}}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <div>
                                <RouteMap
                                    :start-location="{{ json_encode(['lat' => (float) $winchOrder->from_lat, 'lng' => (float) $winchOrder->from_lon]) }}"
                                    :end-location="{{ json_encode(['lat' => (float) $winchOrder->to_lat, 'lng' => (float) $winchOrder->to_lon]) }}"
                                />
                            </div>

                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>


    @endif

    {{--    <div class="mt-4">--}}
    {{--        <x-tomato-relation-manager :model="$model" :relations="[--}}
    {{--        \Modules\Orders\App\RelationManager\ProductsRelation::class,--}}
    {{--//        \Modules\Orders\App\RelationManager\OrderEmergencyRelation::class,--}}
    {{--//        \Modules\Orders\App\RelationManager\OrderVendorsRelation::class,--}}
    {{--        \Modules\Orders\App\RelationManager\OrderWinchRelation::class,--}}
    {{--//        \Modules\Orders\App\RelationManager\ServicesRelation::class,--}}
    {{--//        \Modules\Orders\App\RelationManager\RateRelation::class,--}}
    {{--    ]"/>--}}
    {{--    </div>--}}


</x-tomato-admin-container>
