<?php

namespace Modules\Orders\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class OrderController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Orders\App\Models\Order::class;
    }

    /**
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request): View|JsonResponse
    {
        return Tomato::index(
            request: $request,
            model: $this->model,
            view: 'orders::orders.index',
            table: \Modules\Orders\App\Tables\OrderTable::class
        );
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function api(Request $request): JsonResponse
    {
        return Tomato::json(
            request: $request,
            model: \Modules\Orders\App\Models\Order::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'orders::orders.create',
        );
    }

    /**
     * @param \Modules\Orders\App\Http\Requests\Order\OrderStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Orders\App\Http\Requests\Order\OrderStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Orders\App\Models\Order::class,
            message: __('Order updated successfully'),
            redirect: 'admin.orders.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Orders\App\Models\Order $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Orders\App\Models\Order $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'orders::orders.show',
        );
    }

    /**
     * @param \Modules\Orders\App\Models\Order $model
     * @return View
     */
    public function edit(\Modules\Orders\App\Models\Order $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'orders::orders.edit',
        );
    }

    /**
     * @param \Modules\Orders\App\Http\Requests\Order\OrderUpdateRequest $request
     * @param \Modules\Orders\App\Models\Order $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Orders\App\Http\Requests\Order\OrderUpdateRequest $request, \Modules\Orders\App\Models\Order $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Order updated successfully'),
            redirect: 'admin.orders.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Orders\App\Models\Order $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Orders\App\Models\Order $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('Order deleted successfully'),
            redirect: 'admin.orders.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
