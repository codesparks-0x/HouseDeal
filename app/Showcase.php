<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * 开源案例：基于 HouseDeal 模板部署/改造的真实站点展示。
 */
class Showcase extends Model
{
    const STATUS_PENDING   = 'pending';
    const STATUS_PUBLISHED = 'published';
    const STATUS_REJECTED  = 'rejected';

    protected $fillable = [
        'title', 'author', 'url', 'github', 'cover', 'logo',
        'industry', 'description', 'highlights',
        'is_official', 'is_featured', 'sort', 'status',
    ];

    protected $casts = [
        'highlights'  => 'array',
        'is_official' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * 已发布的案例（案例广场列表）。
     */
    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * 精选案例（首页等位置展示）。
     */
    public function scopeFeatured($query)
    {
        return $query->published()->where('is_featured', true)->orderByDesc('sort');
    }
}
