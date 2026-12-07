<?php

namespace App\Models;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{

    /**
     * Filterable fields: column => filter type
     */
    public const FIELDS = [
        'id'         => Controller::TYPE_EQUAL,
        'first_name' => Controller::TYPE_LIKE,
        'last_name'  => Controller::TYPE_LIKE,
        'email'      => Controller::TYPE_LIKE,
        'phone'      => Controller::TYPE_LIKE,
        'birth_date' => Controller::TYPE_BETWEEN
    ];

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
