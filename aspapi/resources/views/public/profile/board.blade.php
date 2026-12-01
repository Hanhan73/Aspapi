@extends('layouts.app')

@php
$periodLabel = $selected?->label;
$title = $selected && ! $selected->is_current ? "Pengurus Pusat Periode {$periodLabel}" : 'Pengurus';
$description = 'Susunan Pengurus Pusat ASPAPI' . ($periodLabel ? " Periode {$periodLabel}" : '')
    . ' yang memimpin dan mengelola organisasi di tingkat nasional.';
@endphp

@section('content')

<div style="background:linear-gradient(135deg,#111E2A,#1A5F9A,#2A7FC1);position:relative;padding:3rem 1.5rem 2.5rem;overflow:hidden;">
    <div style="position:absolute;inset-x:0;top:0;height:4px;background:linear-gradient(90deg,#C0392B,#E8B84B);"></div>
    <div class="max-w-7xl mx-auto">
        <nav style="display:flex;align-items:center;gap:0.5rem;font-size:0.75rem;color:#A8D4F5;margin-bottom:1rem;">
            <a href="{{ route('home') }}" style="color:#A8D4F5;">Beranda</a><span>›</span>
            <span style="color:#fff;font-weight:600;">Pengurus</span>
        </nav>
        <p style="font-size:0.65rem;font-weight:700;letter-spacing:0.16em;text-transform:uppercase;color:#E8B84B;margin-bottom:0.5rem;">Profil Organisasi</p>
        <h1 style="font-family:'DM Serif Display',serif;color:#fff;font-size:clamp(1.75rem,4vw,2.75rem);line-height:1.2;">Pengurus Pusat ASPAPI</h1>
        @if ($periodLabel)
        <p style="color:#A8D4F5;font-size:0.875rem;margin-top:0.75rem;max-width:600px;line-height:1.7;">Periode {{ $periodLabel }}</p>
        @endif
    </div>
</div>

{{-- Tab periode --}}
@if ($periods->count() > 1)
<nav aria-label="Periode kepengurusan" style="background:#fff;border-bottom:1px solid #D6E8F7;">
    <div class="max-w-5xl mx-auto px-6" style="display:flex;gap:0.5rem;overflow-x:auto;padding-top:0.875rem;padding-bottom:0.875rem;scrollbar-width:thin;">
        @foreach ($periods as $p)
        @php $on = $selected && $selected->id === $p->id; @endphp
        <a href="{{ route('profile.board', $p->is_current ? [] : ['periode' => $p->slug]) }}"
           @if ($on) aria-current="page" @endif
           style="flex-shrink:0;display:inline-flex;align-items:center;gap:0.4rem;padding:0.5rem 1rem;border-radius:999px;font-size:0.8rem;font-weight:600;text-decoration:none;white-space:nowrap;transition:all .15s;
                  {{ $on ? 'background:#1A5F9A;color:#fff;border:1.5px solid #1A5F9A;' : 'background:#fff;color:#4A6580;border:1.5px solid #D6E8F7;' }}">
            Periode {{ $p->label }}
            @if ($p->is_current)
            <span style="font-size:0.58rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;padding:0.1rem 0.4rem;border-radius:999px;{{ $on ? 'background:#E8B84B;color:#111E2A;' : 'background:#FEF8EC;color:#B8860B;' }}">Terkini</span>
            @endif
        </a>
        @endforeach
    </div>
</nav>
@endif

<section class="py-14 bg-white">
    <div class="max-w-5xl mx-auto px-6">
        <p class="section-label">Tentang Pengurus Pusat</p>
        <h2 class="section-title mt-1">Pengurus Pusat ASPAPI{{ $periodLabel ? ' Periode ' . $periodLabel : '' }}</h2>
        <div class="section-divider"></div>
        <p style="font-size:0.875rem;color:#4A6580;line-height:1.9;">
            ASPAPI Pusat adalah organisasi ASPAPI yang dipimpin dan dikelola oleh Pengurus Pusat. Pengurus Pusat adalah personalia yang mengelola ASPAPI pada tingkat nasional.
            @if ($selected?->description)
                {{ $selected->description }}
            @endif
        </p>
    </div>
</section>

@php
$groupColors = [
    'Ketua'                                  => ['color' => '#2A7FC1', 'bg' => '#EEF4FB'],
    'Sekretaris'                             => ['color' => '#C0392B', 'bg' => '#FDECEA'],
    'Bendahara'                              => ['color' => '#B8860B', 'bg' => '#FEF8EC'],
    'Departemen Pengembangan Organisasi'     => ['color' => '#2A7FC1', 'bg' => '#EEF4FB'],
    'Departemen Penelitian dan Publikasi Ilmiah' => ['color' => '#C0392B', 'bg' => '#FDECEA'],
    'Departemen Kerjasama'                   => ['color' => '#2A7FC1', 'bg' => '#EEF4FB'],
    'Departemen Hukum dan Advokasi'          => ['color' => '#C0392B', 'bg' => '#FDECEA'],
    'Departemen Pendidikan dan Pelatihan'    => ['color' => '#2A7FC1', 'bg' => '#EEF4FB'],
    'Departemen Humas dan Sistem Informasi'  => ['color' => '#C0392B', 'bg' => '#FDECEA'],
    'Departemen Sertifikasi'                 => ['color' => '#2A7FC1', 'bg' => '#EEF4FB'],
];
$defaultColor = '#2A7FC1';
$defaultBg    = '#EEF4FB';
@endphp

<section class="py-14" style="background:#F8FAFC;">
    <div class="max-w-5xl mx-auto px-6 space-y-12">
        @forelse ($boards as $category => $members)
        @php
            $scheme = $groupColors[$category] ?? ['color' => $defaultColor, 'bg' => $defaultBg];
            $color  = $scheme['color'];
            $bg     = $scheme['bg'];
        @endphp
        <div>
            <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;">
                <div style="width:4px;height:32px;background:{{ $color }};border-radius:2px;flex-shrink:0;"></div>
                <h2 style="font-family:'DM Serif Display',serif;font-size:1.4rem;color:#1A2A3A;">
                    {{ $category ?: 'Pengurus' }}
                </h2>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem;">
                @foreach ($members as $member)
                @php
                    $initial = strtoupper(substr(preg_replace('/^(Prof\.|Dr\.|Drs\.|Dra\.)\s*/i', '', $member->name), 0, 1));
                @endphp
                <div style="background:#fff;border:1px solid #D6E8F7;border-radius:8px;overflow:hidden;border-top:3px solid {{ $color }};">
                    <div style="width:100%;aspect-ratio:3/4;max-height:360px;background:{{ $bg }};overflow:hidden;display:flex;align-items:center;justify-content:center;">
                        @if ($member->photo)
                            <img src="{{ Storage::url($member->photo) }}"
                                 alt="{{ $member->name }}"
                                 style="width:100%;height:100%;object-fit:cover;object-position:center 25%;"/>
                        @else
                            <div style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;">
                                <div style="width:70px;height:70px;border-radius:50%;background:{{ $color }};display:flex;align-items:center;justify-content:center;">
                                    <span style="font-family:'DM Serif Display',serif;font-size:1.75rem;color:#fff;">{{ $initial }}</span>
                                </div>
                                <span style="font-size:0.6rem;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:{{ $color }};opacity:0.5;">Foto belum tersedia</span>
                            </div>
                        @endif
                    </div>
                    <div style="padding:0.875rem 1rem 1rem;">
                        <span style="display:inline-block;font-size:0.62rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;padding:0.2rem 0.5rem;border-radius:2px;background:{{ $bg }};color:{{ $color }};margin-bottom:0.5rem;">
                            {{ $member->position }}
                        </span>
                        <p style="font-size:0.85rem;font-weight:700;color:#1A2A3A;line-height:1.4;">{{ $member->name }}</p>
                        @if ($member->institution)
                        <p style="font-size:0.775rem;color:#4A6580;margin-top:0.3rem;display:flex;align-items:flex-start;gap:0.3rem;">
                            <svg style="width:12px;height:12px;flex-shrink:0;margin-top:2px;" fill="none" stroke="#B0CCDF" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            {{ $member->institution }}
                        </p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:4rem 0;">
            <p style="font-size:0.875rem;color:#B0CCDF;">
                Data pengurus{{ $periodLabel ? ' periode ' . $periodLabel : '' }} belum tersedia.
            </p>
        </div>
        @endforelse
    </div>
</section>

@endsection