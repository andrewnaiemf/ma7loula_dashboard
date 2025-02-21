<?php

namespace Modules\Products\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Base\App\Traits\MediaTrait;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class ProductController extends Controller
{
    use MediaTrait;

    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Products\App\Models\Product::class;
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
            view: 'products::products.index',
            table: \Modules\Products\App\Tables\ProductTable::class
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
            model: \Modules\Products\App\Models\Product::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'products::products.create',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\Product\ProductStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Products\App\Http\Requests\Product\ProductStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Products\App\Models\Product::class,
            message: __('Product updated successfully'),
            redirect: 'admin.products.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

//        $this->handleUploadFile($request, $response->record, 'default_media_id');

        return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\Product $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Products\App\Models\Product $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'products::products.show',
        );
    }

    /**
     * @param \Modules\Products\App\Models\Product $model
     * @return View
     */
    public function edit(\Modules\Products\App\Models\Product $model): View
    {
        if ($model->media && $model->media->path) {
            $model->media = display_image($model->media);
        }

        return Tomato::get(
            model: $model,
            view: 'products::products.edit',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\Product\ProductUpdateRequest $request
     * @param \Modules\Products\App\Models\Product $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Products\App\Http\Requests\Product\ProductUpdateRequest $request, \Modules\Products\App\Models\Product $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Product updated successfully'),
            redirect: 'admin.products.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

//        $this->handleUploadFile($request, $response->record, 'default_media_id');

        return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\Product $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Products\App\Models\Product $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('Product deleted successfully'),
            redirect: 'admin.products.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }
}
