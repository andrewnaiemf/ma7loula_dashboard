<?php

namespace Modules\Cars\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class CarModelController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Cars\App\Models\CarModel::class;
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
            view: 'cars::car-models.index',
            table: \Modules\Cars\App\Tables\CarModelTable::class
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
            model: \Modules\Cars\App\Models\CarModel::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'cars::car-models.create',
        );
    }

    /**
     * @param \Modules\Cars\App\Http\Requests\CarModel\CarModelStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Cars\App\Http\Requests\CarModel\CarModelStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Cars\App\Models\CarModel::class,
            message: __('CarModel updated successfully'),
            redirect: 'admin.car-models.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Cars\App\Models\CarModel $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Cars\App\Models\CarModel $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'cars::car-models.show',
        );
    }

    /**
     * @param \Modules\Cars\App\Models\CarModel $model
     * @return View
     */
    public function edit(\Modules\Cars\App\Models\CarModel $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'cars::car-models.edit',
        );
    }

    /**
     * @param \Modules\Cars\App\Http\Requests\CarModel\CarModelUpdateRequest $request
     * @param \Modules\Cars\App\Models\CarModel $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Cars\App\Http\Requests\CarModel\CarModelUpdateRequest $request, \Modules\Cars\App\Models\CarModel $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('CarModel updated successfully'),
            redirect: 'admin.car-models.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Cars\App\Models\CarModel $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Cars\App\Models\CarModel $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('CarModel deleted successfully'),
            redirect: 'admin.car-models.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
