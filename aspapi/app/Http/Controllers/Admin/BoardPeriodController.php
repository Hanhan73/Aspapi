<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BoardPeriod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BoardPeriodController extends Controller
{
    public function index()
    {
        $periods = BoardPeriod::chronological()->withCount('boards')->get();

        return view('admin.board-periods.index', compact('periods'));
    }

    public function store(Request $request)
    {
        $period = BoardPeriod::create($this->validated($request));

        if ($request->boolean('is_current') || BoardPeriod::count() === 1) {
            $period->makeCurrent();
        }

        return redirect()->route('admin.board-periods.index')
                         ->with('success', "Periode {$period->label} berhasil ditambahkan.");
    }

    public function edit(BoardPeriod $boardPeriod)
    {
        return view('admin.board-periods.edit', ['period' => $boardPeriod]);
    }

    public function update(Request $request, BoardPeriod $boardPeriod)
    {
        $boardPeriod->update($this->validated($request, $boardPeriod));

        if ($request->boolean('is_current')) {
            $boardPeriod->makeCurrent();
        }

        return redirect()->route('admin.board-periods.index')
                         ->with('success', "Periode {$boardPeriod->label} berhasil diperbarui.");
    }

    public function makeCurrent(BoardPeriod $boardPeriod)
    {
        $boardPeriod->makeCurrent();

        return back()->with('success', "Periode {$boardPeriod->label} kini menjadi periode berjalan.");
    }

    public function destroy(BoardPeriod $boardPeriod)
    {
        if ($boardPeriod->boards()->exists()) {
            return back()->with('error', "Periode {$boardPeriod->label} masih memiliki pengurus. Pindahkan atau hapus pengurusnya terlebih dahulu.");
        }

        $boardPeriod->delete();

        return back()->with('success', "Periode {$boardPeriod->label} berhasil dihapus.");
    }

    private function validated(Request $request, ?BoardPeriod $ignore = null): array
    {
        $data = $request->validate([
            'start_year'  => [
                'required', 'integer', 'min:1990', 'max:2100',
                Rule::unique('board_periods')
                    ->where('end_year', $request->input('end_year'))
                    ->ignore($ignore?->id),
            ],
            'end_year'    => 'required|integer|gt:start_year|max:2100',
            'description' => 'nullable|string|max:2000',
        ], [
            'start_year.unique' => 'Periode ini sudah ada.',
            'end_year.gt'       => 'Tahun akhir harus lebih besar dari tahun awal.',
        ]);

        return $data;
    }
}
