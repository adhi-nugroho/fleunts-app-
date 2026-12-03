<?php

namespace App\Models;

use App\Enums\RoleAllow;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'password'])]
#[Hidden(['password', 'password_v2'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'm_account';

    protected $authPasswordName = 'password_v2';

    protected $rememberTokenName = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'status' => 'integer',
        ];
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'username', 'username');
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class, 'username', 'username');
    }

    public function getEmailAttribute(): ?string
    {
        return $this->student?->email ?? $this->teacher?->email;
    }

    public function isActive(): bool
    {
        return (int) $this->status < 3;
    }

    public function verifyPassword(string $password): bool
    {
        return hash_equals((string) $this->password_v2, hash('sha256', $password));
    }

    public function getRoleAttribute(): ?string
    {
        return $this->roleAllow()?->value;
    }

    public function roleAllow(): ?RoleAllow
    {
        return RoleAllow::fromLevel($this->level);
    }
}
