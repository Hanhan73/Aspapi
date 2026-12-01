<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Periode kepengurusan pusat (2010–2014, 2014–2018, ...).
 * Setiap pengurus (boards) kini milik satu periode, menggantikan kolom teks `period`.
 */
return new class extends Migration
{
    /** Periode awal sesuai permintaan pengurus. */
    private const INITIAL = [[2010, 2014], [2014, 2018], [2018, 2022], [2022, 2026], [2026, 2030]];

    /** Data pengurus yang sudah ada adalah periode ini. */
    private const EXISTING = [2022, 2026];

    public function up(): void
    {
        Schema::create('board_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('start_year');
            $table->unsignedSmallInteger('end_year');
            $table->text('description')->nullable();   // Paragraf pengantar di halaman publik
            $table->boolean('is_current')->default(false); // Periode yang tampil pertama kali
            $table->timestamps();

            $table->unique(['start_year', 'end_year']);
        });

        Schema::table('boards', function (Blueprint $table) {
            $table->foreignId('board_period_id')->nullable()->after('id')
                  ->constrained('board_periods')->restrictOnDelete();
        });

        $now = now();
        foreach (self::INITIAL as [$start, $end]) {
            DB::table('board_periods')->insert([
                'start_year' => $start,
                'end_year'   => $end,
                'is_current' => [$start, $end] === self::EXISTING,
                'description' => [$start, $end] === self::EXISTING
                    ? 'Pengurus Pusat Periode 2022–2026 terdiri atas: Ketua Umum, Ketua I, Ketua II, Ketua III, Sekretaris Jenderal, Sekretaris I, Sekretaris II, Sekretaris III, Bendahara Umum, Bendahara I, Bendahara II, Bendahara III, dan Departemen.'
                    : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Pindahkan isi kolom teks `period` (mis. "2022-2026" / "2022–2026") ke relasi.
        $periodId = fn (int $start, int $end) => DB::table('board_periods')
            ->where(['start_year' => $start, 'end_year' => $end])->value('id')
            ?? DB::table('board_periods')->insertGetId([
                'start_year' => $start, 'end_year' => $end, 'is_current' => false,
                'created_at' => $now, 'updated_at' => $now,
            ]);

        foreach (DB::table('boards')->select('id', 'period')->get() as $board) {
            [$start, $end] = preg_match('/(\d{4})\D+(\d{4})/', (string) $board->period, $m)
                ? [(int) $m[1], (int) $m[2]]
                : self::EXISTING;

            DB::table('boards')->where('id', $board->id)
                ->update(['board_period_id' => $periodId($start, $end)]);
        }

        Schema::table('boards', function (Blueprint $table) {
            $table->dropColumn('period');
        });
    }

    public function down(): void
    {
        Schema::table('boards', function (Blueprint $table) {
            $table->string('period')->nullable()->after('photo');
        });

        foreach (DB::table('board_periods')->get() as $p) {
            DB::table('boards')->where('board_period_id', $p->id)
                ->update(['period' => "{$p->start_year}-{$p->end_year}"]);
        }

        Schema::table('boards', function (Blueprint $table) {
            $table->dropConstrainedForeignId('board_period_id');
        });

        Schema::dropIfExists('board_periods');
    }
};
