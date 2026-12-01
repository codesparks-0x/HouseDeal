<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Viewing extends Model
{
    use SoftDeletes;

    const STATUS_PENDING   = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELED  = 'canceled';

    protected $fillable = [
        'house_id', 'user_id', 'agent_id', 'appointment_time',
        'status', 'name', 'phone', 'remark',
    ];

    protected $casts = [
        'appointment_time' => 'datetime',
        'deleted_at'       => 'datetime',
    ];

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            self::STATUS_PENDING   => '待确认',
            self::STATUS_CONFIRMED => '已确认',
            self::STATUS_COMPLETED => '已完成',
            self::STATUS_CANCELED  => '已取消',
        ];
        return $labels[$this->status] ?? $this->status;
    }
}
