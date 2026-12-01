<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\BoardPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BoardController extends Controller
{
    public function index(Request $request)
    {
        $periods  = BoardPeriod::chronological()->withCount('boards')->get();
        $selected = $periods->firstWhere('id', (int) $request->query('periode'))
            ?? $periods->firstWhere('is_current', true)
            ?? $periods->last();

        $boards = Board::query()
            ->when($selected, fn ($q) => $q->where('board_period_id', $selected->id))
            ->orderBy('sort_order')
            ->orderBy('position_category')
            ->paginate(20)
            ->withQueryString();

        return view('admin.boards.index', compact('boards', 'periods', 'selected'));
    }

    public function create(Request $request)
    {
        $periods       = BoardPeriod::chronological()->get();
        $defaultPeriod = (int) $request->query('periode') ?: BoardPeriod::current()?->id;

        return view('admin.boards.create', compact('periods', 'defaultPeriod'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('boards', 'public');
        }

        $board = Board::create($data);

        return redirect()->route('admin.boards.index', ['periode' => $board->board_period_id])
                         ->with('success', 'Pengurus berhasil ditambahkan.');
    }

    public function edit(Board $board)
    {
        $periods       = BoardPeriod::chronological()->get();
        $defaultPeriod = $board->board_period_id;

        return view('admin.boards.edit', compact('board', 'periods', 'defaultPeriod'));
    }

    public function update(Request $request, Board $board)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            if ($board->photo) Storage::disk('public')->delete($board->photo);
            $data['photo'] = $request->file('photo')->store('boards', 'public');
        }

        $board->update($data);

        return redirect()->route('admin.boards.index', ['periode' => $board->board_period_id])
                         ->with('success', 'Pengurus berhasil diperbarui.');
    }

    public function destroy(Board $board)
    {
        if ($board->photo) Storage::disk('public')->delete($board->photo);
        $board->delete();
        return back()->with('success', 'Pengurus berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'board_period_id'   => 'required|exists:board_periods,id',
            'name'              => 'required|string|max:255',
            'position'          => 'required|string|max:255',
            'position_category' => 'nullable|string|max:255',
            'institution'       => 'nullable|string|max:255',
            'email'             => 'nullable|email|max:255',
            'phone'             => 'nullable|string|max:20',
            'sort_order'        => 'nullable|integer',
            'is_active'         => 'nullable|boolean',
            'photo'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'board_period_id.required' => 'Pilih periode kepengurusan.',
        ]);

        $data = $request->only([
            'board_period_id', 'name', 'position', 'position_category',
            'institution', 'email', 'phone', 'sort_order',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
