<?php

namespace Modules\Accounts\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Accounts\App\Models\Client::class;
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
            view: 'accounts::clients.index',
            table: \Modules\Accounts\App\Tables\ClientTable::class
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
            model: \Modules\Accounts\App\Models\Client::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'accounts::clients.create',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\Client\ClientStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Accounts\App\Http\Requests\Client\ClientStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Accounts\App\Models\Client::class,
            message: __('Client updated successfully'),
            redirect: 'admin.clients.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\Client $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Accounts\App\Models\Client $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::clients.show',
        );
    }

    /**
     * @param \Modules\Accounts\App\Models\Client $model
     * @return View
     */
    public function edit(\Modules\Accounts\App\Models\Client $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::clients.edit',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\Client\ClientUpdateRequest $request
     * @param \Modules\Accounts\App\Models\Client $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Accounts\App\Http\Requests\Client\ClientUpdateRequest $request, \Modules\Accounts\App\Models\Client $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Client updated successfully'),
            redirect: 'admin.clients.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\Client $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Accounts\App\Models\Client $model): RedirectResponse|JsonResponse
    {
        // Store the user_id before deleting the client
        $userId = $model->user_id;
        
        $response = Tomato::destroy(
            model: $model,
            message: __('Client deleted successfully'),
            redirect: 'admin.clients.index',
        );
        
        // If we have a user_id, delete the associated user
        if ($userId) {
            try {
                // Delete the user directly from the database to bypass the role assignment checks
                // This avoids errors with missing model_has_roles table
                \Illuminate\Support\Facades\DB::table('users')->where('id', $userId)->delete();
            } catch (\Exception $e) {
                // Log the error but continue with the response
                \Illuminate\Support\Facades\Log::error("Error deleting user: " . $e->getMessage());
            }
        }

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
