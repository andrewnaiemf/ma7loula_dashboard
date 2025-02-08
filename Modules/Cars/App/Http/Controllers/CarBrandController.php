<?php

namespace Modules\Cars\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class CarBrandController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Cars\App\Models\CarBrand::class;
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
            view: 'cars::car-brands.index',
            table: \Modules\Cars\App\Tables\CarBrandTable::class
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
            model: \Modules\Cars\App\Models\CarBrand::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'cars::car-brands.create',
        );
    }

    /**
     * @param \Modules\Cars\App\Http\Requests\CarBrand\CarBrandStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Cars\App\Http\Requests\CarBrand\CarBrandStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Cars\App\Models\CarBrand::class,
            message: __('CarBrand updated successfully'),
            redirect: 'admin.car-brands.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Cars\App\Models\CarBrand $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Cars\App\Models\CarBrand $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'cars::car-brands.show',
        );
    }

    /**
     * @param \Modules\Cars\App\Models\CarBrand $model
     * @return View
     */
    public function edit(\Modules\Cars\App\Models\CarBrand $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'cars::car-brands.edit',
        );
    }

    /**
     * @param \Modules\Cars\App\Http\Requests\CarBrand\CarBrandUpdateRequest $request
     * @param \Modules\Cars\App\Models\CarBrand $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Cars\App\Http\Requests\CarBrand\CarBrandUpdateRequest $request, \Modules\Cars\App\Models\CarBrand $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('CarBrand updated successfully'),
            redirect: 'admin.car-brands.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Cars\App\Models\CarBrand $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Cars\App\Models\CarBrand $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('CarBrand deleted successfully'),
            redirect: 'admin.car-brands.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
