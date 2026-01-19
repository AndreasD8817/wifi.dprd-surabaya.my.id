<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RadCheck extends Model
{
    protected $table = 'radcheck';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'attribute',
        'op',
        'value',
    ];

    /**
     * Get the latest usage data for this user
     */
    public function latestUsage(): HasOne
    {
        return $this->hasOne(RadAcct::class, 'username', 'username')
                    ->latestOfMany('acctstarttime');
    }
}