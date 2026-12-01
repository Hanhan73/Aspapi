<?php

namespace Tests\Feature;

use App\Models\Board;
use App\Models\BoardPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BoardPeriodTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function period(int $start, int $end): BoardPeriod
    {
        return BoardPeriod::where(['start_year' => $start, 'end_year' => $end])->firstOrFail();
    }

    private function board(BoardPeriod $period, string $name, array $attrs = []): Board
    {
        return Board::create(array_merge([
            'board_period_id'   => $period->id,
            'name'              => $name,
            'position'          => 'Ketua Umum',
            'position_category' => 'Ketua',
            'is_active'         => true,
        ], $attrs));
    }

    public function test_migration_seeds_five_periods_with_2022_2026_as_current(): void
    {
        $this->assertSame(
            ['2010–2014', '2014–2018', '2018–2022', '2022–2026', '2026–2030'],
            BoardPeriod::chronological()->get()->pluck('label')->all()
        );
        $this->assertSame('2022–2026', BoardPeriod::current()->label);
    }

    public function test_migration_moves_existing_text_periods_to_relation(): void
    {
        $migration = require database_path('migrations/2026_12_02_000001_create_board_periods_table.php');
        $migration->down();

        $row = fn (string $name, ?string $period) => ['name' => $name, 'position' => 'Anggota', 'period' => $period,
            'is_active' => true, 'created_at' => now(), 'updated_at' => now()];
        DB::table('boards')->insert([
            $row('A', '2022-2026'),
            $row('B', '2018–2022'),
            $row('C', null),
            $row('D', 'Periode 2006 - 2010'),
        ]);

        $migration->up();

        $label = fn (string $name) => Board::where('name', $name)->first()->period->label;
        $this->assertSame('2022–2026', $label('A'));
        $this->assertSame('2018–2022', $label('B'));
        $this->assertSame('2022–2026', $label('C'));
        $this->assertSame('2006–2010', $label('D'));
        $this->assertSame(6, BoardPeriod::count());
        $this->assertFalse(Schema::hasColumn('boards', 'period'));
    }

    public function test_public_page_shows_current_period_by_default_with_tabs(): void
    {
        $this->board($this->period(2022, 2026), 'Dr. Rasto');
        $this->board($this->period(2018, 2022), 'Pengurus Lama');

        $this->get(route('profile.board'))->assertOk()
            ->assertSee('Dr. Rasto')
            ->assertDontSee('Pengurus Lama')
            ->assertSee('Periode 2010–2014')
            ->assertSee('Periode 2026–2030')
            ->assertSee('?periode=2018-2022', false)
            ->assertSee('Terkini');
    }

    public function test_public_page_filters_by_period_and_hides_inactive(): void
    {
        $old = $this->period(2018, 2022);
        $this->board($old, 'Pengurus Lama');
        $this->board($old, 'Pengurus Nonaktif', ['is_active' => false]);
        $this->board($this->period(2022, 2026), 'Dr. Rasto');

        $this->get(route('profile.board', ['periode' => '2018-2022']))->assertOk()
            ->assertSee('Pengurus Lama')
            ->assertDontSee('Pengurus Nonaktif')
            ->assertDontSee('Dr. Rasto')
            ->assertSee('Pengurus Pusat ASPAPI Periode 2018–2022')
            ->assertSee('aria-current="page"', false);

        $this->get(route('profile.board', ['periode' => '2010-2014']))->assertOk()
            ->assertSee('Data pengurus periode 2010–2014 belum tersedia.');

        $this->get(route('profile.board', ['periode' => '1999-2003']))->assertNotFound();
        $this->get(route('profile.board', ['periode' => 'abc']))->assertNotFound();
    }

    public function test_admin_can_manage_periods(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.board-periods.index'))->assertOk()->assertSee('2026–2030');

        $this->actingAs($admin)->post(route('admin.board-periods.store'), ['start_year' => 2030, 'end_year' => 2034])
            ->assertRedirect(route('admin.board-periods.index'));
        $this->assertDatabaseHas('board_periods', ['start_year' => 2030, 'end_year' => 2034, 'is_current' => false]);

        // Duplikat & tahun akhir tidak valid ditolak
        $this->actingAs($admin)->post(route('admin.board-periods.store'), ['start_year' => 2030, 'end_year' => 2034])
            ->assertSessionHasErrors('start_year');
        $this->actingAs($admin)->post(route('admin.board-periods.store'), ['start_year' => 2040, 'end_year' => 2038])
            ->assertSessionHasErrors('end_year');

        // Pindah periode berjalan → hanya satu yang berjalan
        $new = $this->period(2026, 2030);
        $this->actingAs($admin)->post(route('admin.board-periods.make-current', $new))->assertRedirect();
        $this->assertSame([$new->id], BoardPeriod::where('is_current', true)->pluck('id')->all());

        // Periode yang masih punya pengurus tidak bisa dihapus
        $this->board($new, 'Ketua Baru');
        $this->actingAs($admin)->delete(route('admin.board-periods.destroy', $new))->assertSessionHas('error');
        $this->assertModelExists($new);

        $empty = $this->period(2010, 2014);
        $this->actingAs($admin)->delete(route('admin.board-periods.destroy', $empty))->assertSessionHas('success');
        $this->assertModelMissing($empty);
    }

    public function test_admin_board_crud_uses_period_and_filters_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $old   = $this->period(2014, 2018);
        $this->board($this->period(2022, 2026), 'Dr. Rasto');

        $this->actingAs($admin)->post(route('admin.boards.store'), [
            'board_period_id' => $old->id,
            'name'            => 'Ketua 2014',
            'position'        => 'Ketua Umum',
            'is_active'       => 1,
        ])->assertRedirect(route('admin.boards.index', ['periode' => $old->id]));

        $this->assertDatabaseHas('boards', ['name' => 'Ketua 2014', 'board_period_id' => $old->id]);

        $this->actingAs($admin)->get(route('admin.boards.index', ['periode' => $old->id]))->assertOk()
            ->assertSee('Ketua 2014')->assertDontSee('Dr. Rasto');

        // Default: periode berjalan
        $this->actingAs($admin)->get(route('admin.boards.index'))->assertOk()
            ->assertSee('Dr. Rasto')->assertDontSee('Ketua 2014');

        $this->actingAs($admin)->get(route('admin.boards.create', ['periode' => $old->id]))->assertOk()
            ->assertSee('<option value="' . $old->id . '" selected', false);

        $this->actingAs($admin)->post(route('admin.boards.store'), ['name' => 'Tanpa Periode', 'position' => 'Anggota'])
            ->assertSessionHasErrors('board_period_id');
    }
}
