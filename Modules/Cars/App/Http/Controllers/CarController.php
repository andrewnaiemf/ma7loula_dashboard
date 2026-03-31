<?php

namespace Modules\Cars\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use TomatoPHP\TomatoAdmin\Facade\Tomato;

class CarController extends Controller
{
    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Cars\App\Models\Car::class;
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
            view: 'cars::cars.index',
            table: \Modules\Cars\App\Tables\CarTable::class
        );
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function api(Request $request): JsonResponse
    {
        $query = \Modules\Cars\App\Models\Car::query()
            ->with(['brand', 'carModel'])
            ->select(['id', 'year', 'engine', 'car_brand_id', 'car_model_id'])
            ->limit(20); // Add limit to improve performance
        
        if($request->has('search') && !empty($request->get('search'))){
            $search = $request->get('search');
            $query->where(function($q) use ($search){
                $q->whereHas('brand', function($subq) use ($search){
                    $subq->where('name', 'like', '%'.$search.'%');
                })->orWhereHas('carModel', function($subq) use ($search){
                    $subq->where('name', 'like', '%'.$search.'%');
                })->orWhere('year', 'like', '%'.$search.'%');
            });
        }
        
        $data = $query->get()->map(function($car) {
            $car->name = ($car->brand ? $car->brand->name . ' - ' : '') . 
                        ($car->carModel ? $car->carModel->name . ' - ' : '') . 
                        $car->year;
            return $car;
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
            view: 'cars::cars.create',
        );
    }

    /**
     * @param \Modules\Cars\App\Http\Requests\Car\CarStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Cars\App\Http\Requests\Car\CarStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Cars\App\Models\Car::class,
            message: __('Car updated successfully'),
            redirect: 'admin.cars.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Cars\App\Models\Car $model
     * @return View|JsonResponse
     */
    public function show(\Modules\Cars\App\Models\Car $model): View|JsonResponse
    {
        return Tomato::get(
            model: $model,
            view: 'cars::cars.show',
        );
    }

    /**
     * @param \Modules\Cars\App\Models\Car $model
     * @return View
     */
    public function edit(\Modules\Cars\App\Models\Car $model): View
    {
        return Tomato::get(
            model: $model,
            view: 'cars::cars.edit',
        );
    }

    /**
     * @param \Modules\Cars\App\Http\Requests\Car\CarUpdateRequest $request
     * @param \Modules\Cars\App\Models\Car $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Cars\App\Http\Requests\Car\CarUpdateRequest $request, \Modules\Cars\App\Models\Car $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Car updated successfully'),
            redirect: 'admin.cars.index',
        );

         if($response instanceof JsonResponse){
             return $response;
         }

         return $response->redirect;
    }

    /**
     * @param \Modules\Cars\App\Models\Car $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Cars\App\Models\Car $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('Car deleted successfully'),
            redirect: 'admin.cars.index',
        );

        if($response instanceof JsonResponse){
            return $response;
        }

        return $response->redirect;
    }
}
