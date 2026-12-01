@extends('layouts.admin')
@php $title = 'Periode Pengurus'; @endphp

@section('content')
@php
    $th = 'padding:0.75rem 1rem;text-align:left;font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#2A7FC1;';
    $btn = 'font-size:0.7rem;font-weight:700;padding:0.3rem 0.625rem;border-radius:3px;text-decoration:none;cursor:pointer;background:transparent;';
@endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
    <div>
        <p style="font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#C0392B;">Kelola Profil</p>
        <h2 style="font-family:'DM Serif Display',serif;font-size:1.5rem;color:#1A2A3A;margin-top:0.125rem;">Periode Pengurus Pusat</h2>
    </div>
    <a href="{{ route('admin.boards.index') }}"
       style="border:1.5px solid #2A7FC1;color:#2A7FC1;padding:0.5rem 1rem;border-radius:4px;font-size:0.75rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;text-decoration:none;">
        ← Daftar Pengurus
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start;">

    <div style="background:#fff;border:1px solid #D6E8F7;border-radius:6px;overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#EEF4FB;">
                    <th style="{{ $th }}">Periode</th>
                    <th style="{{ $th }}">Jumlah Pengurus</th>
                    <th style="{{ $th }}">Status</th>
                    <th style="{{ $th }}">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($periods as $p)
                <tr style="border-bottom:1px solid #EEF4FB;">
                    <td style="padding:0.875rem 1rem;font-size:0.9rem;font-weight:600;color:#1A2A3A;">{{ $p->label }}</td>
                    <td style="padding:0.875rem 1rem;font-size:0.825rem;">
                        <a href="{{ route('admin.boards.index', ['periode' => $p->id]) }}" style="color:#2A7FC1;">{{ $p->boards_count }} orang →</a>
                    </td>
                    <td style="padding:0.875rem 1rem;">
                        @if ($p->is_current)
                        <span style="font-size:0.65rem;font-weight:700;padding:0.2rem 0.5rem;border-radius:2px;background:#F0FFF4;color:#276749;">Periode Berjalan</span>
                        @else
                        <form method="POST" action="{{ route('admin.board-periods.make-current', $p) }}">
                            @csrf
                            <button type="submit" style="{{ $btn }}border:1.5px solid #D6E8F7;color:#4A6580;">Jadikan berjalan</button>
                        </form>
                        @endif
                    </td>
                    <td style="padding:0.875rem 1rem;">
                        <div style="display:flex;gap:0.5rem;">
                            <a href="{{ route('admin.board-periods.edit', $p) }}" style="{{ $btn }}border:1.5px solid #2A7FC1;color:#2A7FC1;">Edit</a>
                            <form method="POST" action="{{ route('admin.board-periods.destroy', $p) }}"
                                  onsubmit="return confirm('Hapus periode {{ $p->label }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="{{ $btn }}border:1.5px solid #C0392B;color:#C0392B;{{ $p->boards_count ? 'opacity:.4;cursor:not-allowed;' : '' }}"
                                        @if ($p->boards_count) disabled title="Masih ada pengurus di periode ini" @endif>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:3rem;text-align:center;color:#B0CCDF;font-size:0.875rem;">Belum ada periode.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('admin.board-periods.store') }}"
          style="background:#fff;border:1px solid #D6E8F7;border-radius:6px;padding:1.25rem;">
        @csrf
        <p style="font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#4A6580;margin-bottom:1rem;">Tambah Periode</p>
        @include('admin.board-periods._fields', ['period' => null])
        <button type="submit"
                style="width:100%;margin-top:1.25rem;padding:0.75rem;background:#2A7FC1;color:#fff;border:none;border-radius:4px;font-size:0.75rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;cursor:pointer;">
            Tambah Periode
        </button>
    </form>
</div>
@endsection
