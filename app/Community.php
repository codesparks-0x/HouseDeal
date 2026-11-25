<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Community extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'city', 'district', 'address', 'latitude', 'longitude',
        'build_year', 'developer', 'property_company', 'green_rate',
        'parking_ratio', 'total_buildings', 'total_houses',
        'description', 'cover_image', 'gallery', 'avg_price',
    ];

    protected $casts = [
        'gallery'      => 'array',
        'latitude'     => 'decimal:7',
        'longitude'    => 'decimal:7',
        'green_rate'   => 'decimal:2',
        'avg_price'    => 'integer',
    ];

    protected $dates = ['deleted_at'];

    /**
     * Houses in this community.
     */
    public function houses()
    {
        return $this->hasMany(House::class);
    }

    /**
     * Nearby facilities.
     */
    public function facilities()
    {
        return $this->hasMany(CommunityFacility::class);
    }

    /**
     * Get formatted average price.
     */
    public function getFormattedAvgPriceAttribute()
    {
        if ($this->avg_price >= 10000) {
            return number_format($this->avg_price / 10000, 2) . ' 万/㎡';
        }
        return number_format($this->avg_price) . ' 元/㎡';
    }
}
