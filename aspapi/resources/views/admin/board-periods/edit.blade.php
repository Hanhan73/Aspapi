@extends('layouts.admin')
@php $title = 'Edit Periode ' . $period->label; @endphp

@section('content')
<div style="margin-bottom:1.5rem;">
    <p style="font-size:0.7rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#C0392B;">Periode Pengurus</p>
    <h2 style="font-family:'DM Serif Display',serif;font-size:1.5rem;color:#1A2A3A;margin-top:0.125rem;">Edit Periode {{ $period->label }}</h2>
</div>

<form method="POST" action="{{ route('admin.board-periods.update', $period) }}"
      style="max-width:640px;background:#fff;border:1px solid #D6E8F7;border-radius:6px;padding:1.25rem;">
    @csrf @method('PUT')
    @include('admin.board-periods._fields')
    <div style="display:flex;gap:0.5rem;margin-top:1.25rem;">
        <button type="submit"
                style="padding:0.75rem 1.5rem;background:#2A7FC1;color:#fff;border:none;border-radius:4px;font-size:0.75rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;cursor:pointer;">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.board-periods.index') }}"
           style="padding:0.75rem 1.5rem;border:1.5px solid #D6E8F7;color:#4A6580;border-radius:4px;font-size:0.75rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;text-decoration:none;">
            Batal
        </a>
    </div>
</form>
@endsection
