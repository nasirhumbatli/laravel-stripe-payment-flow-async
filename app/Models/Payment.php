<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payment extends Model
{
    public $incrementing = false;
    protected $fillable = [
        'id',
        'user_id',
        'provider',
        'provider_txn_id',
        'amount',
        'currency',
        'status',
        'failure_message',
    ];

    protected static function booted(): void
    {
        static::creating(function ($model) {
            return $model->id ??= (string)Str::uuid();
        });
    }
}
