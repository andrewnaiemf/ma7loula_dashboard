<?php

namespace Modules\Locations\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class CityController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Locations\App\Models\City::class;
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
            view: 'locations::cities.index',
            table: \Modules\Locations\App\Tables\CityTable::class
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
            model: \Modules\Locations\App\Models\City::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'locations::cities.create',
        );
    }

    /**
     * @param \Modules\Locations\App\Http\Requests\City\CityStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Locations\App\Http\Requests\City\CityStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Locations\App\Models\City::class,
            message: __('City Created successfully'),
            redirect: 'admin.cities.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Locations\App\Models\City $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Locations\App\Models\City $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'locations::cities.show',
        );
    }

    /**
     * @param \Modules\Locations\App\Models\City $model
     * @return View
     */
    public function edit(\Modules\Locations\App\Models\City $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'locations::cities.edit',
        );
    }

    /**
     * @param \Modules\Locations\App\Http\Requests\City\CityUpdateRequest $request
     * @param \Modules\Locations\App\Models\City $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Locations\App\Http\Requests\City\CityUpdateRequest $request, \Modules\Locations\App\Models\City $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('City updated successfully'),
            redirect: 'admin.cities.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Locations\App\Models\City $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Locations\App\Models\City $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('City deleted successfully'),
            redirect: 'admin.cities.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
