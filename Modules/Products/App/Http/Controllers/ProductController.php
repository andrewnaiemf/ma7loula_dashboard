<?php

namespace Modules\Products\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Base\App\Traits\MediaTrait;
use TomatoPHP\TomatoAdmin\Facade\Tomato;
use Modules\Products\App\Models\Product;
use Modules\Products\App\Models\ProductCategory;
use Modules\Products\App\Models\ProductBrand;

class ProductController extends Controller
{
    /**
     * Show the import products form
     * @return \Illuminate\View\View
     */
    public function importForm(): \Illuminate\View\View
    {
        return view('products::products.import');
    }
    use MediaTrait;

    public string $model;

    public function __construct()
    {
        $this->model = \Modules\Products\App\Models\Product::class;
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
            view: 'products::products.index',
            table: \Modules\Products\App\Tables\ProductTable::class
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
            model: \Modules\Products\App\Models\Product::class,
        );
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return Tomato::create(
            view: 'products::products.create',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\Product\ProductStoreRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function store(\Modules\Products\App\Http\Requests\Product\ProductStoreRequest $request): RedirectResponse|JsonResponse
    {
        $response = Tomato::store(
            request: $request,
            model: \Modules\Products\App\Models\Product::class,
            message: __('Product created successfully'),
            redirect: 'admin.products.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        // Handle media upload if a file is present in the request
        if ($request->hasFile('media')) {
            $this->handleUploadFile($request, $response->record, 'default_media_id');
        }

        return $response->redirect;
    }

    /**
     * @param int $id
     * @return View|JsonResponse
     */
    public function show($id): View|JsonResponse
    {
        // Eager load the media relationship
        $model = \Modules\Products\App\Models\Product::with('media')->findOrFail($id);
        
        // The image_url will be automatically available via the accessor
        return view('products::products.show', compact('model'));
    }

    /**
     * @param \Modules\Products\App\Models\Product $model
     * @return View
     */
    public function edit(\Modules\Products\App\Models\Product $model): View
    {
        //if ($model->media && $model->media->path) {
         //   $model->media = display_image($model->media);
        //}

        return Tomato::get(
            model: $model,
            view: 'products::products.edit',
        );
    }

    /**
     * @param \Modules\Products\App\Http\Requests\Product\ProductUpdateRequest $request
     * @param \Modules\Products\App\Models\Product $model
     * @return RedirectResponse|JsonResponse
     */
    public function update(\Modules\Products\App\Http\Requests\Product\ProductUpdateRequest $request, \Modules\Products\App\Models\Product $model): RedirectResponse|JsonResponse
    {
        // First update the product
        $response = Tomato::update(
            request: $request,
            model: $model,
            message: __('Product updated successfully'),
            redirect: 'admin.products.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        // Handle file upload if a new image was provided
        if ($request->hasFile('media')) {
            $this->handleUploadFile($request, $response->record, 'default_media_id');
        }

        return $response->redirect;
    }

    /**
     * @param \Modules\Products\App\Models\Product $model
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(\Modules\Products\App\Models\Product $model): RedirectResponse|JsonResponse
    {
        $response = Tomato::destroy(
            model: $model,
            message: __('Product deleted successfully'),
            redirect: 'admin.products.index',
        );

        if ($response instanceof JsonResponse) {
            return $response;
        }

        return $response->redirect;
    }

    /**
     * Import products from CSV file
     * @param Request $request
     * @return RedirectResponse
     */
    public function import(Request $request): RedirectResponse
    {
        // Accept any file the user uploads and try to process it as CSV
        if (!$request->hasFile('csv')) {
            return redirect()->back()
                ->with('error', __('Please select a file to upload.'))
                ->withInput();
        }
        
        $file = $request->file('csv');
        $path = $file->getRealPath();
        
        try {
            // Try to open the file as CSV - we don't care about extension or mime type
            $handle = fopen($path, 'r');
            if (!$handle) {
                throw new \Exception("Unable to open the file.");
            }
            
            // Read the header row to get column names
            $headers = fgetcsv($handle, 0, ',');
            if (!$headers || !is_array($headers)) {
                throw new \Exception("Unable to parse CSV headers. Please check file format.");
            }
            
            // Map CSV headers to DB field names (case insensitive)
            $fieldMap = [
                'name' => 'name',
                'category' => 'category_id', // Will be resolved from name
                'brand' => 'brand_id', // Will be resolved from name
                'vendor' => 'vendor_id', // Will be resolved from name
                'price' => 'price',
                'price before discount' => 'price_before_discount',
                'stock' => 'stock',
                'status' => 'status',
                'description' => 'description',
            ];
            
            // Convert headers to lowercase for case-insensitive matching
            $headerMap = [];
            foreach ($headers as $index => $header) {
                $header = trim(strtolower($header));
                foreach ($fieldMap as $csvField => $dbField) {
                    if ($header === strtolower($csvField)) {
                        $headerMap[$index] = $dbField;
                        break;
                    }
                }
            }
            
            $successCount = 0;
            $errorCount = 0;
            $errors = [];
            
            // Process the file line by line
            DB::beginTransaction();
            $rowNumber = 1; // Start at 1 since we've already read the header
            
            while (($data = fgetcsv($handle, 0, ',')) !== false) {
                $rowNumber++;
                $productData = [];
                
                // Map CSV data to product fields
                foreach ($data as $index => $value) {
                    if (isset($headerMap[$index])) {
                        $field = $headerMap[$index];
                        $productData[$field] = trim($value);
                    }
                }
                
                // Skip empty rows
                if (empty(array_filter($productData))) {
                    continue;
                }
                
                // Resolve category by name
                if (isset($productData['category_id']) && !is_numeric($productData['category_id'])) {
                    $category = ProductCategory::where('name', $productData['category_id'])->first();
                    $productData['category_id'] = $category ? $category->id : null;
                }
                
                // Resolve brand by name
                if (isset($productData['brand_id']) && !is_numeric($productData['brand_id'])) {
                    $brand = ProductBrand::where('name', $productData['brand_id'])->first();
                    $productData['brand_id'] = $brand ? $brand->id : null;
                }
                
                // Resolve vendor by name (assuming Vendor model exists)
                if (isset($productData['vendor_id']) && !is_numeric($productData['vendor_id'])) {
                    // Check if the vendor model and namespace exist
                    if (class_exists('\Modules\Accounts\App\Models\Vendor')) {
                        $vendor = \Modules\Accounts\App\Models\Vendor::where('name', $productData['vendor_id'])->first();
                        $productData['vendor_id'] = $vendor ? $vendor->id : null;
                    } else {
                        // If vendor module doesn't exist, set to null
                        $productData['vendor_id'] = null;
                    }
                }
                
                // Validate product data
                $rowValidator = Validator::make($productData, [
                    'name' => 'required|string|max:255',
                    'price' => 'required|numeric|min:0',
                    'stock' => 'nullable|integer|min:0',
                    'status' => 'nullable|in:pending,published',
                ]);
                
                if ($rowValidator->fails()) {
                    $errorCount++;
                    $errors[] = "Row {$rowNumber}: " . implode(', ', $rowValidator->errors()->all());
                    continue;
                }
                
                try {
                    // Debug info and log to help debugging
                    $debugData = json_encode($productData);
                    \Log::info("Importing product data: {$debugData}");
                    
                    // Ensure we have the minimum required fields
                    if (empty($productData['name'])) {
                        throw new \Exception("Product name is required");
                    }
                    
                    // Set defaults for missing fields
                    $productData['status'] = $productData['status'] ?? 'pending';
                    $productData['price'] = $productData['price'] ?? 0;
                    $productData['stock'] = $productData['stock'] ?? 0;
                    
                    // Create the product
                    $product = new Product();
                    foreach ($productData as $key => $value) {
                        $product->$key = $value;
                    }
                    
                    // Log before saving
                    \Log::info("About to save product: " . $product->name);
                    
                    // Try to save and capture any database errors
                    try {
                        DB::enableQueryLog();
                        $saveResult = $product->save();
                        $queries = DB::getQueryLog();
                        \Log::info("Save result: " . ($saveResult ? 'Success' : 'Failed'));
                        \Log::info("Queries: " . json_encode($queries));
                        
                        if (!$saveResult) {
                            throw new \Exception("Database refused to save the product without error");
                        }
                        
                        $successCount++;
                        \Log::info("Successfully saved product {$product->id}: {$product->name}");
                    } catch (\Exception $dbException) {
                        \Log::error("Database error: " . $dbException->getMessage());
                        throw new \Exception("Database error: " . $dbException->getMessage());
                    }
                } catch (\Exception $saveException) {
                    \Log::error("Import error row {$rowNumber}: " . $saveException->getMessage());
                    $errorCount++;
                    $errors[] = "Row {$rowNumber}: Error saving product - " . $saveException->getMessage();
                }
            }
            
            DB::commit();
            
            // Send response message
            if ($errorCount > 0) {
                // Some products were imported, but there were errors
                return redirect()->route('admin.products.index')
                    ->with('warning', __('Products import completed with issues. :success products imported successfully. :errors products failed.', [
                        'success' => $successCount,
                        'errors' => $errorCount
                    ]))
                    ->with('importErrors', $errors);
            } else {
                // All products were imported successfully
                return redirect()->route('admin.products.index')
                    ->with('success', __(':count products imported successfully.', ['count' => $successCount]));
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', __('Error importing products: :message', ['message' => $e->getMessage()]));
        } finally {
            fclose($handle);
        }
    }
}
