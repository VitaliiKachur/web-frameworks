<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PolicyType extends Model
{

    /**
     * @var string[]
     */
    protected $fillable = [
        "name",
        "description",
        "base_price"
    ];

    /**
     * @var string[]
     */
    protected $hidden = [
        "created_at",
        "updated_at"
    ];

    /**
     * @return HasMany
     */
    public function policies(): HasMany
    {
        return $this->hasMany(Policy::class);
    }

}
