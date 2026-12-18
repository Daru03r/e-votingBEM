<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class ElectionSetting extends Model
{
    public const DEFAULT_TITLE = 'Pemilihan Ketua & Wakil Ketua BEM';

    public const DEFAULT_INSTITUTION = 'Sekolah Tinggi Teknologi Informasi NIIT I-Tech';

    public const DEFAULT_ORGANIZER = 'Komisi Pemilihan Umum Mahasiswa (KPUM)';

    public const DEFAULT_PERIOD = 'Periode 2027/2028';

    protected $fillable = [
        'title',
        'institution_name',
        'organizer_name',
        'period',
        'mpm_token',
        'is_voting_open',
        'voting_start_at',
        'voting_end_at',
    ];

    protected function casts(): array
    {
        return [
            'is_voting_open' => 'boolean',
            'voting_start_at' => 'datetime',
            'voting_end_at' => 'datetime',
        ];
    }

    /**
     * Mengambil konfigurasi pemilihan aktif (aman meski migrasi belum dijalankan).
     */
    public static function current(): self
    {
        if (! Schema::hasTable('election_settings')) {
            return new self([
                'title' => self::DEFAULT_TITLE,
                'institution_name' => self::DEFAULT_INSTITUTION,
                'organizer_name' => self::DEFAULT_ORGANIZER,
                'period' => self::DEFAULT_PERIOD,
                'is_voting_open' => true,
            ]);
        }

        $defaults = ['title' => self::DEFAULT_TITLE, 'is_voting_open' => true];
        if (Schema::hasColumns('election_settings', ['institution_name', 'organizer_name', 'period'])) {
            $defaults['institution_name'] = self::DEFAULT_INSTITUTION;
            $defaults['organizer_name'] = self::DEFAULT_ORGANIZER;
            $defaults['period'] = self::DEFAULT_PERIOD;
        }

        return static::query()->firstOrCreate(['id' => 1], $defaults);
    }

    public function institutionName(): string
    {
        return $this->institution_name ?: self::DEFAULT_INSTITUTION;
    }

    public function organizerName(): string
    {
        return $this->organizer_name ?: self::DEFAULT_ORGANIZER;
    }

    public function periodLabel(): string
    {
        return $this->period ?: self::DEFAULT_PERIOD;
    }

    /**
     * Evaluasi status bilik suara berdasarkan toggle manual dan jadwal mulai/selesai.
     *
     * @return array{open: bool, code: string, label: string, reason: string}
     */
    public function votingStatus(?Carbon $now = null): array
    {
        $now ??= now();

        if (! $this->is_voting_open) {
            return [
                'open' => false,
                'code' => 'closed',
                'label' => 'Bilik Suara Ditutup',
                'reason' => 'Bilik suara sedang ditutup oleh panitia KPUM.',
            ];
        }

        if ($this->voting_start_at && $now->lt($this->voting_start_at)) {
            return [
                'open' => false,
                'code' => 'upcoming',
                'label' => 'Belum Dimulai',
                'reason' => 'Voting dibuka pada ' . $this->voting_start_at->translatedFormat('d M Y H:i') . ' WIB.',
            ];
        }

        if ($this->voting_end_at && $now->gt($this->voting_end_at)) {
            return [
                'open' => false,
                'code' => 'ended',
                'label' => 'Pemilihan Selesai',
                'reason' => 'Masa pemilihan telah berakhir pada ' . $this->voting_end_at->translatedFormat('d M Y H:i') . ' WIB.',
            ];
        }

        return [
            'open' => true,
            'code' => 'open',
            'label' => 'Bilik Suara Dibuka',
            'reason' => $this->voting_end_at
                ? 'Voting aktif hingga ' . $this->voting_end_at->translatedFormat('d M Y H:i') . ' WIB.'
                : 'Pemilihan sedang berlangsung.',
        ];
    }
}
