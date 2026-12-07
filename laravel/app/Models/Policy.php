<?php

namespace App\Models;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Policy extends Model
{

    /**
     * Filterable fields: column => filter type
     */
    public const FIELDS = [
        'id'              => Controller::TYPE_EQUAL,
        'policy_number'   => Controller::TYPE_LIKE,
        'client_id'       => Controller::TYPE_EQUAL,
        'agent_id'        => Controller::TYPE_EQUAL,
        'policy_type_id'  => Controller::TYPE_EQUAL,
        'start_date'      => Controller::TYPE_BETWEEN,
        'end_date'        => Controller::TYPE_BETWEEN,
        'premium'         => Controller::TYPE_BETWEEN,
        'coverage_amount' => Controller::TYPE_BETWEEN,
        'status'          => Controller::TYPE_EQUAL
    ];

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
