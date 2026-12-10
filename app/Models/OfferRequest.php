<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A visitor's request for an offer on a product we don't list yet.
 */
class OfferRequest extends Model
{
    protected $fillable = [
        'product_name',
        'details',
        'links',
        'name',
        'phone',
        'email',
        'locale',
        'ip_address',
    ];

    protected $casts = [
        'links' => 'array',
    ];
}
