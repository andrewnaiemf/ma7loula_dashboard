<?php

namespace Modules\Locations\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class StateController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Locations\App\Models\State::class;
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
            view: 'locations::states.index',
            table: \Modules\Locations\App\Tables\StateTable::class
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
            model: \Modules\Locations\App\Models\State::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'locations::states.create',
        );
    }

    /**
     * @param \Modules\Locations\App\Http\Requests\State\StateStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Locations\App\Http\Requests\State\StateStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Locations\App\Models\State::class,
            message: __('State Created successfully'),
            redirect: 'admin.states.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Locations\App\Models\State $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Locations\App\Models\State $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'locations::states.show',
        );
    }

    /**
     * @param \Modules\Locations\App\Models\State $model
     * @return View
     */
    public function edit(\Modules\Locations\App\Models\State $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'locations::states.edit',
        );
    }

    /**
     * @param \Modules\Locations\App\Http\Requests\State\StateUpdateRequest $request
     * @param \Modules\Locations\App\Models\State $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Locations\App\Http\Requests\State\StateUpdateRequest $request, \Modules\Locations\App\Models\State $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('State updated successfully'),
            redirect: 'admin.states.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Locations\App\Models\State $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Locations\App\Models\State $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('State deleted successfully'),
            redirect: 'admin.states.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
