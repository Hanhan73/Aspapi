<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Periode kepengurusan pusat, mis. 2022–2026.
 * Tepat satu periode ditandai `is_current` = periode yang tampil pertama di halaman publik.
 */
class BoardPeriod extends Model
{
    protected $fillable = ['start_year', 'end_year', 'description', 'is_current'];

    protected $casts = [
        'start_year' => 'integer',
        'end_year'   => 'integer',
        'is_current' => 'boolean',
    ];

    public function boards(): HasMany
    {
        return $this->hasMany(Board::class);
    }

    /** Urut kronologis: 2010–2014, 2014–2018, ... */
    public function scopeChronological(Builder $query): Builder
    {
        return $query->orderBy('start_year')->orderBy('end_year');
    }

    /** "2022–2026" untuk tampilan. */
    public function getLabelAttribute(): string
    {
        return "{$this->start_year}–{$this->end_year}";
    }

    /** "2022-2026" untuk URL (?periode=2022-2026). */
    public function getSlugAttribute(): string
    {
        return "{$this->start_year}-{$this->end_year}";
    }

    public static function findBySlug(?string $slug): ?self
    {
        if (! $slug || ! preg_match('/^(\d{4})-(\d{4})$/', $slug, $m)) {
            return null;
        }

        return static::where(['start_year' => (int) $m[1], 'end_year' => (int) $m[2]])->first();
    }

    /** Periode berjalan; bila belum ditandai, periode terbaru yang punya pengurus. */
    public static function current(): ?self
    {
        return static::where('is_current', true)->first()
            ?? static::has('boards')->orderByDesc('start_year')->first()
            ?? static::orderByDesc('start_year')->first();
    }

    public function makeCurrent(): void
    {
        DB::transaction(function () {
            static::where('id', '!=', $this->id)->update(['is_current' => false]);
            $this->update(['is_current' => true]);
        });
    }
}
