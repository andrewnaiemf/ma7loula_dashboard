<?php

namespace Modules\Accounts\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class AddressController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Accounts\App\Models\Address::class;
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
            view: 'accounts::addresses.index',
            table: \Modules\Accounts\App\Tables\AddressTable::class
        );
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function api(Request $request): JsonResponse
    {
        $query = \Modules\Accounts\App\Models\Address::query();
        
        // Limit results to improve performance
        $query->limit(20);
        
        if($request->has('search') && !empty($request->get('search'))){
            $query->where('name', 'like', '%'.$request->get('search').'%')
                  ->orWhere('street', 'like', '%'.$request->get('search').'%')
                  ->orWhere('city', 'like', '%'.$request->get('search').'%');
        }
        
        $data = $query->get()->map(function($address) {
            // Add a more informative label if name doesn't exist or is empty
            if (empty($address->name)) {
                $address->name = $address->street . ', ' . $address->city;
            }
            return $address;
        });
        
        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'accounts::addresses.create',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\Address\AddressStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Accounts\App\Http\Requests\Address\AddressStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Accounts\App\Models\Address::class,
            message: __('Address updated successfully'),
            redirect: 'admin.addresses.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\Address $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Accounts\App\Models\Address $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::addresses.show',
        );
    }

    /**
     * @param \Modules\Accounts\App\Models\Address $model
     * @return View
     */
    public function edit(\Modules\Accounts\App\Models\Address $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'accounts::addresses.edit',
        );
    }

    /**
     * @param \Modules\Accounts\App\Http\Requests\Address\AddressUpdateRequest $request
     * @param \Modules\Accounts\App\Models\Address $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Accounts\App\Http\Requests\Address\AddressUpdateRequest $request, \Modules\Accounts\App\Models\Address $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Address updated successfully'),
            redirect: 'admin.addresses.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Accounts\App\Models\Address $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Accounts\App\Models\Address $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('Address deleted successfully'),
            redirect: 'admin.addresses.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
