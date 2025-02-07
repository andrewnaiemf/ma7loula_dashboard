<?php

namespace Modules\Products\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $name
 * @property \Modules\Products\App\Models\ProductCategory $product_category_id
 */
class ProductBrand extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'product_category_id'
    ];


    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class);
    }
}
