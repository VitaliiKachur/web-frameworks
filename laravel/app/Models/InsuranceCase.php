<?php

namespace App\Models;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceCase extends Model
{

    /**
     * Filterable fields: column => filter type
     */
    public const FIELDS = [
        'id'            => Controller::TYPE_EQUAL,
        'policy_id'     => Controller::TYPE_EQUAL,
        'case_date'     => Controller::TYPE_BETWEEN,
        'description'   => Controller::TYPE_LIKE,
        'claim_amount'  => Controller::TYPE_BETWEEN,
        'payout_amount' => Controller::TYPE_BETWEEN,
        'status'        => Controller::TYPE_EQUAL
    ];

    /**
     * @var string[]
     */
    protected $fillable = [
        "policy_id",
        "case_date",
        "description",
        "claim_amount",
        "payout_amount",
        "status"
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
        "case_date" => "date:Y-m-d"
    ];

    /**
     * @return BelongsTo
     */
    public function policy(): BelongsTo
    {
        return $this->belongsTo(Policy::class);
    }

}
