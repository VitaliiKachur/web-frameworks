<?php

namespace App\Models;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_CLIENT = 'client';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_ADMIN = 'admin';

    /**
     * Role => access level: a higher role has all rights of the lower ones
     */
    public const ROLES = [
        self::ROLE_CLIENT  => 1,
        self::ROLE_MANAGER => 2,
        self::ROLE_ADMIN   => 3
    ];

    /**
     * Filterable fields: column => filter type
     */
    public const FIELDS = [
        'id'    => Controller::TYPE_EQUAL,
        'name'  => Controller::TYPE_LIKE,
        'email' => Controller::TYPE_LIKE,
        'role'  => Controller::TYPE_EQUAL
    ];

    /**
     * The attributes that are mass assignable.
     * "role" is not here on purpose: it can be changed only explicitly by an admin.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
        'created_at',
        'updated_at'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * @param string $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return (self::ROLES[$this->role] ?? 0) >= self::ROLES[$role];
    }

    /**
     * @return mixed
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * @return array
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'role'  => $this->role,
            'email' => $this->email
        ];
    }

}
