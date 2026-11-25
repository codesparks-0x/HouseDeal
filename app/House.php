<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class House extends Model
{
    use SoftDeletes;

    const STATUS_SALE    = 'sale';
    const STATUS_SOLD    = 'sold';
    const STATUS_RENT    = 'rent';
    const STATUS_RENTED  = 'rented';
    const STATUS_OFFLINE = 'offline';

    const TYPE_NEW      = 'new';
    const TYPE_SECOND   = 'second';
    const TYPE_RENT     = 'rent';

    protected $fillable = [
        'user_id', 'community_id', 'agent_id', 'title', 'description', 'price', 'rent_price',
        'type', 'status', 'city', 'district', 'address', 'latitude', 'longitude',
        'area', 'bedrooms', 'living_rooms', 'bathrooms', 'floor', 'total_floor',
        'orientation', 'decoration', 'images', 'is_featured', 'tags', 'view_count',
    ];

    protected $casts = [
        'images'      => 'array',
        'tags'        => 'array',
        'is_featured' => 'boolean',
        'latitude'    => 'decimal:7',
        'longitude'   => 'decimal:7',
        'view_count'  => 'integer',
    ];

    protected $dates = ['deleted_at'];

    /**
     * The community (楼盘) this house belongs to.
     */
    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    /**
     * Get the lister of this house.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the agent of this house.
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    /**
     * Viewings scheduled for this house.
     */
    public function viewings()
    {
        return $this->hasMany(Viewing::class);
    }

    /**
     * Get the deals associated with this house.
     */
    public function deals()
    {
        return $this->hasMany(Deal::class);
    }

    /**
     * Users who favorited this house.
     */
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    /**
     * Scope a query to only include houses of a given status.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include featured houses.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Get the cover image.
     */
    public function getCoverAttribute()
    {
        if (!empty($this->images) && is_array($this->images)) {
            return $this->images[0];
        }
        return '/img/default-house.png';
    }

    /**
     * Get formatted price.
     */
    public function getFormattedPriceAttribute()
    {
        if ($this->price >= 10000) {
            return number_format($this->price / 10000, 2) . ' 万';
        }
        return number_format($this->price) . ' 元';
    }

    /**
     * Get unit price (per square meter).
     */
    public function getUnitPriceAttribute()
    {
        if ($this->area > 0) {
            return number_format($this->price / $this->area) . ' 元/㎡';
        }
        return '-';
    }

    /**
     * Get house type label.
     */
    public function getTypeLabelAttribute()
    {
        $labels = [
            self::TYPE_NEW    => '新房',
            self::TYPE_SECOND => '二手房',
            self::TYPE_RENT   => '租房',
        ];
        return $labels[$this->type] ?? $this->type;
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            self::STATUS_SALE    => '在售',
            self::STATUS_SOLD    => '已售',
            self::STATUS_RENT    => '在租',
            self::STATUS_RENTED  => '已租',
            self::STATUS_OFFLINE => '已下架',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Get formatted room layout.
     */
    public function getRoomLayoutAttribute()
    {
        return $this->bedrooms . '室' . $this->living_rooms . '厅' . $this->bathrooms . '卫';
    }

    /**
     * Increment view count.
     */
    public function incrementViewCount()
    {
        $this->increment('view_count');
    }
}
