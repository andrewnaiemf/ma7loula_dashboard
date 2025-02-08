<?php

namespace Modules\Products\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class ServiceController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Products\App\Models\Service::class;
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
            view: 'products::services.index',
            table: \Modules\Products\App\Tables\ServiceTable::class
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
            model: \Modules\Products\App\Models\Service::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'products::services.create',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\Service\ServiceStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Products\App\Http\Requests\Service\ServiceStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Products\App\Models\Service::class,
            message: __('Service updated successfully'),
            redirect: 'admin.services.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\Service $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Products\App\Models\Service $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'products::services.show',
        );
    }

    /**
     * @param \Modules\Products\App\Models\Service $model
     * @return View
     */
    public function edit(\Modules\Products\App\Models\Service $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'products::services.edit',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\Service\ServiceUpdateRequest $request
     * @param \Modules\Products\App\Models\Service $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Products\App\Http\Requests\Service\ServiceUpdateRequest $request, \Modules\Products\App\Models\Service $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Service updated successfully'),
            redirect: 'admin.services.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\Service $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Products\App\Models\Service $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('Service deleted successfully'),
            redirect: 'admin.services.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
