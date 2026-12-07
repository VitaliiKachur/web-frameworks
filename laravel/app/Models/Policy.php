<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Policy extends Model
{

    /**
     * @var string[]
     */
    protected $fillable = [
        "policy_number",
        "client_id",
        "agent_id",
        "policy_type_id",
        "start_date",
        "end_date",
        "premium",
        "coverage_amount",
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
        "start_date" => "date:Y-m-d",
        "end_date"   => "date:Y-m-d"
    ];

    /**
     * @return BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return BelongsTo
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    /**
     * @return BelongsTo
     */
    public function policyType(): BelongsTo
    {
        return $this->belongsTo(PolicyType::class);
    }

    /**
     * @return HasMany
     */
    public function insuranceCases(): HasMany
    {
        return $this->hasMany(InsuranceCase::class);
    }

}
