<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceCase extends Model
{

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
