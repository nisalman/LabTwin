<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $id
 * @property string $name
 * @property string $lname
 * @property string $email
 * @property string $age
 * @property string $position
 * @property string $address
 * @property string $phone
 * @property string $about
 * @property string $image
 * @property UserRole $type
 * @property string $password
 * @property string|null $two_factor_secret
 * @property Carbon|null $two_factor_confirmed_at
 */
#[Fillable(['name', 'lname', 'email', 'age', 'position', 'address', 'phone', 'about', 'image', 'password'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, TwoFactorAuthenticatable;

    public const string PHOTO_DIRECTORY = 'uploads/profile';

    /** The profile columns are NOT NULL without database defaults. */
    protected $attributes = [
        'lname' => '',
        'age' => '',
        'position' => '',
        'address' => '',
        'phone' => '',
        'about' => '',
        'image' => 'default.png',
        'type' => UserRole::User->value,
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'password' => 'hashed',
            'type' => UserRole::class,
        ];
    }

    public function fullName(): string
    {
        return trim("{$this->name} {$this->lname}");
    }

    public function initials(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1).mb_substr($this->lname, 0, 1));
    }

    public function isAdmin(): bool
    {
        return $this->type === UserRole::Admin;
    }
}
