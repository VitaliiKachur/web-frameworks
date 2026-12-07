<?php

namespace App\Models;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PolicyType extends Model
{

    /**
     * Filterable fields: column => filter type
     */
    public const FIELDS = [
        'id'          => Controller::TYPE_EQUAL,
        'name'        => Controller::TYPE_LIKE,
        'description' => Controller::TYPE_LIKE,
        'base_price'  => Controller::TYPE_BETWEEN
    ];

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
