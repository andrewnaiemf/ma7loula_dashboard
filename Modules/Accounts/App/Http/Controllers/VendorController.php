<?php

namespace Modules\Accounts\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Accounts\App\Models\User;
use Modules\Accounts\App\Models\Vendor;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class VendorController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Accounts\App\Models\Vendor::class;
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
            view: 'accounts::vendors.index',
            table: \Modules\Accounts\App\Tables\VendorTable::class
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
            model: \Modules\Accounts\App\Models\Vendor::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'accounts::vendors.create',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\Vendor\VendorStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Accounts\App\Http\Requests\Vendor\VendorStoreRequest $request): RedirectResponse|JsonResponse
    {
        $userData = $request->all(['name', 'email', 'phone', 'password']);
        $userData['role_id'] = 4;
        // Create User
        $user = User::create($userData);
        $user->auth_token = $user->createToken('auth', ['*'], Carbon::now()->addDays(120))->plainTextToken;


        $response = Tomato::store(
            request: $request,
            model: \Modules\Accounts\App\Models\Vendor::class,
            message: __('Vendor updated successfully'),
            redirect: 'admin.vendors.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\Vendor $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Accounts\App\Models\Vendor $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::vendors.show',
        );
    }

    /**
     * @param \Modules\Accounts\App\Models\Vendor $model
     * @return View
     */
    public function edit(\Modules\Accounts\App\Models\Vendor $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::vendors.edit',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\Vendor\VendorUpdateRequest $request
     * @param \Modules\Accounts\App\Models\Vendor $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Accounts\App\Http\Requests\Vendor\VendorUpdateRequest $request, \Modules\Accounts\App\Models\Vendor $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Vendor updated successfully'),
            redirect: 'admin.vendors.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        if ($request->has('user')) {
            $model->user()->update($request->input('user'));
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\Vendor $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Accounts\App\Models\Vendor $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('Vendor deleted successfully'),
            redirect: 'admin.vendors.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }
}
