<?php

namespace App\Models;

use Database\Factories\CandidateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Candidate extends Model
{
    /** @use HasFactory<CandidateFactory> */
    use HasFactory;

    protected $fillable = [
        'election_type',
        'nomor_urut',
        'ketua_name',
        'wakil_name',
        'visi',
        'misi',
        'photo',
    ];

    public function scopeOfType($query, string $type)
    {
        return $query->where('election_type', $type);
    }

    public function displayNames(): string
    {
        if ($this->election_type === 'mpm' || blank($this->wakil_name)) {
            return $this->ketua_name;
        }

        return $this->ketua_name . ' & ' . $this->wakil_name;
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    /**
     * Format nomor urut menjadi minimal 2 digit (mis. 01, 02).
     */
    public function formattedNumber(): string
    {
        return str_pad((string) $this->nomor_urut, 2, '0', STR_PAD_LEFT);
    }

    /**
     * URL foto paslon via route media Laravel (anti masalah symlink) atau avatar fallback.
     */
    public function photoUrl(int $size = 400): string
    {
        if ($this->photo) {
            $version = $this->updated_at?->timestamp ?? time();

            return route('candidates.photo', ['filename' => basename($this->photo)]).'?v='.$version;
        }

        return 'https://ui-avatars.com/api/?name='
            .urlencode($this->ketua_name.' & '.$this->wakil_name)
            .'&size='.$size.'&background=eef2ff&color=3730a3&bold=true';
    }

    /**
     * Memecah teks misi per baris menjadi koleksi poin yang rapi.
     *
     * @return Collection<int, string>
     */
    public function misiLines(): Collection
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->misi))
            ->map(fn ($line) => trim((string) preg_replace('/^(\d+[\.\)]|\-|\*)\s*/', '', (string) $line)))
            ->filter()
            ->values();
    }
}
