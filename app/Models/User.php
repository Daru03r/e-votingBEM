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
        'has_voted_mpm',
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
            'has_voted_mpm' => 'boolean',
        ];
    }

    public function vote()
    {
        return $this->hasOne(Vote::class)->where('election_type', 'bem');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function hasVotedFor(string $type): bool
    {
        return $type === 'mpm' ? (bool) $this->has_voted_mpm : (bool) $this->has_voted;
    }

    public function mpmToken(): string
    {
        return $this->nim . 'MPM';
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
