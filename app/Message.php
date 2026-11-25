<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;

    const TYPE_SYSTEM    = 'system';
    const TYPE_VIEWING   = 'viewing';
    const TYPE_DEAL      = 'deal';
    const TYPE_FAVORITE  = 'favorite';

    protected $fillable = [
        'user_id', 'from_user_id', 'type', 'title', 'content', 'is_read', 'link_url',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    protected $dates = ['deleted_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    /**
     * Scope unread messages.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
