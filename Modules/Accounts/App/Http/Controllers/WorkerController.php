<?php

namespace Modules\Accounts\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class WorkerController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Accounts\App\Models\Worker::class;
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
            view: 'accounts::workers.index',
            table: \Modules\Accounts\App\Tables\WorkerTable::class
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
            model: \Modules\Accounts\App\Models\Worker::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'accounts::workers.create',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\Worker\WorkerStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Accounts\App\Http\Requests\Worker\WorkerStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Accounts\App\Models\Worker::class,
            message: __('Worker updated successfully'),
            redirect: 'admin.workers.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\Worker $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Accounts\App\Models\Worker $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::workers.show',
        );
    }

    /**
     * @param \Modules\Accounts\App\Models\Worker $model
     * @return View
     */
    public function edit(\Modules\Accounts\App\Models\Worker $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::workers.edit',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\Worker\WorkerUpdateRequest $request
     * @param \Modules\Accounts\App\Models\Worker $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Accounts\App\Http\Requests\Worker\WorkerUpdateRequest $request, \Modules\Accounts\App\Models\Worker $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Worker updated successfully'),
            redirect: 'admin.workers.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\Worker $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Accounts\App\Models\Worker $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('Worker deleted successfully'),
            redirect: 'admin.workers.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }
}
