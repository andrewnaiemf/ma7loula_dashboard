<?php

namespace Modules\Products\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Base\App\Models\Media;
use Modules\Base\App\Traits\MediaTrait;
use Modules\Products\App\Models\ProductCategory;
use ProtoneMedia\Splade\Facades\Toast;
use ProtoneMedia\Splade\FileUploads\SpladeFile;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class ProductCategoryController extends Controller
{
    use MediaTrait;

    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Products\App\Models\ProductCategory::class;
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
            view: 'products::product-categories.index',
            table: \Modules\Products\App\Tables\ProductCategoryTable::class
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
            model: \Modules\Products\App\Models\ProductCategory::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'products::product-categories.create',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\ProductCategory\ProductCategoryStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Products\App\Http\Requests\ProductCategory\ProductCategoryStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Products\App\Models\ProductCategory::class,
            message: __('ProductCategory updated successfully'),
            redirect: 'admin.product-categories.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }


        $this->handleUploadFile($request, $response->record);

        return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\ProductCategory $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Products\App\Models\ProductCategory $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'products::product-categories.show',
        );
    }

    /**
     * @param \Modules\Products\App\Models\ProductCategory $model
     * @return View
     */
    public function edit(\Modules\Products\App\Models\ProductCategory $model): View
    {
        if ($model->media && $model->media->path) {
            $model->media = display_image($model->media);
        }

        return Tomato::get(
            model: $model,
            view: 'products::product-categories.edit',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\ProductCategory\ProductCategoryUpdateRequest $request
     * @param \Modules\Products\App\Models\ProductCategory $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Products\App\Http\Requests\ProductCategory\ProductCategoryUpdateRequest $request, \Modules\Products\App\Models\ProductCategory $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('ProductCategory updated successfully'),
            redirect: 'admin.product-categories.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        $this->handleUploadFile($request, $response->record);

        return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\ProductCategory $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Products\App\Models\ProductCategory $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('ProductCategory deleted successfully'),
            redirect: 'admin.product-categories.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }
}
