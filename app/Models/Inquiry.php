<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $table = 'inquiries';
    protected $primaryKey = 'id';
    protected $guarded = [];
    protected $appends = ['verification_status'];

    /** 1 once someone in the admin has opened or marked the message. Stored in the `mark` column. */
    public function getVerificationStatusAttribute(): int
    {
        return (int) ($this->attributes['mark'] ?? 0);
    }

    public function scopeUnread($q)
    {
        return $q->where('status', 1)->where('mark', 0);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
