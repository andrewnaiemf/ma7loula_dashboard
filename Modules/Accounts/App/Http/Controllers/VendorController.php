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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        try {
            // Log the form submission for debugging
            Log::info('Vendor creation form submitted', [
                'has_id_image' => $request->hasFile('id_image') ? 'yes' : 'no',
                'has_company_licence_image' => $request->hasFile('company_licence_image') ? 'yes' : 'no',
                'fields' => $request->except(['id_image', 'company_licence_image'])
            ]);
            
            // Start a database transaction
            DB::beginTransaction();
            
            // Create a user record first
            $user = new User();
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone');
            $user->password = bcrypt($request->input('password') ?: 'password123'); // Default password
            $user->role_id = 4; // Vendor role
            $user->save();
            
            // Create the vendor record
            $vendor = new Vendor();
            $vendor->name = $request->input('name');
            $vendor->user_id = $user->id;
            $vendor->type = $request->input('type');
            $vendor->tax_no = $request->input('tax_no');
            $vendor->company_licence_no = $request->input('company_licence_no');
            $vendor->company_licence_expire_date = $request->input('company_licence_expire_date');
            
            // Handle the ID Image
            if ($request->hasFile('id_image')) {
                try {
                    $file = $request->file('id_image');
                    $fileName = 'id_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    
                    // Store directly in the public directory for immediate access
                    $publicPath = public_path('images/vendors');
                    
                    // Ensure directory exists
                    if (!file_exists($publicPath)) {
                        mkdir($publicPath, 0755, true);
                    }
                    
                    // Move the uploaded file to public directory
                    if ($file->move($publicPath, $fileName)) {
                        $vendor->id_image = $fileName;
                        Log::info('ID Image saved successfully in public path: ' . $fileName);
                    } else {
                        Log::error('Failed to move ID image file to public path');
                    }
                } catch (\Exception $e) {
                    Log::error('Error uploading ID image: ' . $e->getMessage());
                }
            }
            
            // Handle the Company Licence Image
            if ($request->hasFile('company_licence_image')) {
                try {
                    $file = $request->file('company_licence_image');
                    $fileName = 'licence_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    
                    // Store directly in the public directory for immediate access
                    $publicPath = public_path('images/vendors');
                    
                    // Ensure directory exists
                    if (!file_exists($publicPath)) {
                        mkdir($publicPath, 0755, true);
                    }
                    
                    // Move the uploaded file to public directory
                    if ($file->move($publicPath, $fileName)) {
                        $vendor->company_licence_image = $fileName;
                        Log::info('Company licence image saved successfully in public path: ' . $fileName);
                    } else {
                        Log::error('Failed to move company licence image file to public path');
                    }
                } catch (\Exception $e) {
                    Log::error('Error uploading company licence image: ' . $e->getMessage());
                }
            }
            
            // Save the vendor
            $vendor->save();
            
            // Commit the transaction
            DB::commit();
            
            // Log success
            Log::info('Vendor created successfully with ID: ' . $vendor->id);
            
            // Redirect with success message
            return redirect()
                ->route('admin.vendors.index')
                ->with('success', __('Done add and vendor id = ') . $vendor->id);
                
        } catch (\Exception $e) {
            // Roll back the transaction if something fails
            DB::rollBack();
            
            // Log the error
            Log::error('Error creating vendor: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            // Redirect with error message
            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('Error creating vendor: ') . $e->getMessage());
        }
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
        // Get the request data minus the files that need special handling
        $data = $request->except(['driver_license_image', 'car_license_image']);
        
        // Process Driver License Image upload
        if ($request->hasFile('driver_license_image')) {
            // Get the uploaded file
            $file = $request->file('driver_license_image');
            // Create a unique filename
            $fileName = 'driver_license_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            // Store in public storage
            $file->storeAs('public/bt-vendor', $fileName);
            // Add to data array
            $data['driver_license_image'] = $fileName;
        }
        
        // Process Car License Image upload
        if ($request->hasFile('car_license_image')) {
            // Get the uploaded file
            $file = $request->file('car_license_image');
            // Create a unique filename
            $fileName = 'car_license_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            // Store in public storage
            $file->storeAs('public/bt-vendor', $fileName);
            // Add to data array
            $data['car_license_image'] = $fileName;
        }
        
        // Manually update the model
        $model->fill($data);
        $model->save();
        
        // Process user data if present
        if ($request->has('user')) {
            $model->user()->update($request->input('user'));
        }
        
        // Create a response
        return redirect()
            ->route('admin.vendors.index')
            ->with('success', __('Vendor updated successfully'));
    }

    /**
     * @param \Modules\Accounts\App\Models\Vendor $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Accounts\App\Models\Vendor $model): RedirectResponse|JsonResponse
    {
        // Store the user_id before deleting the vendor
        $userId = $model->user_id;
        
        $response = Tomato::destroy(
            model: $model,
            message: __('Vendor deleted successfully'),
            redirect: 'admin.vendors.index',
        );
        
        // If we have a user_id, delete the associated user
        if ($userId) {
            try {
                // Delete the user directly from the database to bypass the role assignment checks
                // This avoids errors with missing model_has_roles table
                DB::table('users')->where('id', $userId)->delete();
            } catch (\Exception $e) {
                // Log the error but continue with the response
                Log::error("Error deleting user: " . $e->getMessage());
            }
        }

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }
}
