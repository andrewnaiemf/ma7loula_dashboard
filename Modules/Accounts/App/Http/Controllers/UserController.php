<?php

namespace Modules\Accounts\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class UserController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Accounts\App\Models\User::class;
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
            view: 'accounts::users.index',
            table: \Modules\Accounts\App\Tables\UserTable::class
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
            model: \Modules\Accounts\App\Models\User::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'accounts::users.create',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\User\UserStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Accounts\App\Http\Requests\User\UserStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Accounts\App\Models\User::class,
            message: __('User updated successfully'),
            redirect: 'admin.users.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\User $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Accounts\App\Models\User $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::users.show',
        );
    }

    /**
     * @param \Modules\Accounts\App\Models\User $model
     * @return View
     */
    public function edit(\Modules\Accounts\App\Models\User $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::users.edit',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\User\UserUpdateRequest $request
     * @param \Modules\Accounts\App\Models\User $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Accounts\App\Http\Requests\User\UserUpdateRequest $request, \Modules\Accounts\App\Models\User $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('User updated successfully'),
            redirect: 'admin.users.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\User $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Accounts\App\Models\User $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('User deleted successfully'),
            redirect: 'admin.users.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
