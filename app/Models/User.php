<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const JURUSAN_OPTIONS = [
        'Teknik Informatika',
        'Sistem Informasi',
    ];

    protected $fillable = [
        'nim',
        'name',
        'kelas',
        'jurusan',
        'password',
        'role',
        'has_voted',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'has_voted' => 'boolean',
        ];
    }

    public function vote()
    {
        return $this->hasOne(Vote::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public static function normalizeJurusan(?string $value): ?string
    {
        $clean = trim((string) $value);
        if ($clean === '') {
            return null;
        }

        $lower = mb_strtolower($clean);

        if (str_contains($lower, 'teknik informatika') || $lower === 'ti') {
            return 'Teknik Informatika';
        }

        if (str_contains($lower, 'sistem informasi') || str_contains($lower, 'sistem informatika') || $lower === 'si') {
            return 'Sistem Informasi';
        }

        return null;
    }
}
