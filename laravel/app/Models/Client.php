<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{

    /**
     * @var string[]
     */
    protected $fillable = [
        "first_name",
        "last_name",
        "email",
        "phone",
        "birth_date"
    ];

    /**
     * @var string[]
     */
    protected $hidden = [
        "created_at",
        "updated_at"
    ];

    /**
     * @var string[]
     */
    protected $casts = [
        "birth_date" => "date:Y-m-d"
    ];

    /**
     * @return HasMany
     */
    public function policies(): HasMany
    {
        return $this->hasMany(Policy::class);
    }

}
