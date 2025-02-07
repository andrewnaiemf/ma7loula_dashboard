<?php

namespace Modules\Products\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class ProductBrandController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Products\App\Models\ProductBrand::class;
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
            view: 'products::product-brands.index',
            table: \Modules\Products\App\Tables\ProductBrandTable::class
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
            model: \Modules\Products\App\Models\ProductBrand::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'products::product-brands.create',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\ProductBrand\ProductBrandStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Products\App\Http\Requests\ProductBrand\ProductBrandStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Products\App\Models\ProductBrand::class,
            message: __('ProductBrand updated successfully'),
            redirect: 'admin.product-brands.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\ProductBrand $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Products\App\Models\ProductBrand $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'products::product-brands.show',
        );
    }

    /**
     * @param \Modules\Products\App\Models\ProductBrand $model
     * @return View
     */
    public function edit(\Modules\Products\App\Models\ProductBrand $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'products::product-brands.edit',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\ProductBrand\ProductBrandUpdateRequest $request
     * @param \Modules\Products\App\Models\ProductBrand $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Products\App\Http\Requests\ProductBrand\ProductBrandUpdateRequest $request, \Modules\Products\App\Models\ProductBrand $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('ProductBrand updated successfully'),
            redirect: 'admin.product-brands.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\ProductBrand $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Products\App\Models\ProductBrand $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('ProductBrand deleted successfully'),
            redirect: 'admin.product-brands.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
