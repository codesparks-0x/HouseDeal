<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CommunityFacility extends Model
{
    const TYPE_SUBWAY   = 'subway';
    const TYPE_SCHOOL   = 'school';
    const TYPE_HOSPITAL = 'hospital';
    const TYPE_SHOPPING = 'shopping';
    const TYPE_BUS      = 'bus';

    protected $fillable = [
        'community_id', 'type', 'name', 'distance', 'latitude', 'longitude',
    ];

    protected $casts = [
        'distance'   => 'integer',
        'latitude'   => 'decimal:7',
        'longitude'  => 'decimal:7',
    ];

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            self::TYPE_SUBWAY   => '地铁',
            self::TYPE_SCHOOL   => '学校',
            self::TYPE_HOSPITAL => '医院',
            self::TYPE_SHOPPING => '商场',
            self::TYPE_BUS      => '公交',
        ];
        return $labels[$this->type] ?? $this->type;
    }
}
