<?php

namespace Modules\Products\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Kirschbaum\PowerJoins\PowerJoins;
use Modules\Accounts\App\Models\Vendor;
use Modules\Base\App\Models\Media;

/**
 * @property string $id
 * @property string $name
 * @property string $description
 * @property \Modules\Products\App\Models\ProductCategory $category_id
 * @property \Modules\Products\App\Models\ProductBrand $brand_id
 * @property \Modules\Products\App\Models\Vendor $vendor_id
 * @property string $price
 * @property string $price_before_discount
 * @property int $stock
 * @property string $status
 * @property \Modules\Products\App\Models\Medium $default_media_id
 */
class Product extends Model
{
    use PowerJoins;
    
    /**
     * @var array
     */
    protected $fillable = [
        'id',
        'sku',
        'name',
        'description',
        'category_id',
        'brand_id',
        'vendor_id',
        'price',
        'price_before_discount',
        'stock',
        'status',
        'default_media_id'
    ];


    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(ProductBrand::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function media()
    {
        return $this->belongsTo(\Modules\Base\App\Models\Media::class, 'default_media_id');
    }
    
    /**
     * Get the image URL for the product
     *
     * @return string|null
     */
    public function getImageUrlAttribute()
    {
        if ($this->media) {
            return display_image($this->media);
        }
        return null;
    }
}
