@php
    $p = $period ?? null;
    $label = 'display:block;font-size:0.7rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#4A6580;margin-bottom:0.5rem;';
    $input = 'width:100%;padding:0.625rem 0.875rem;border:1.5px solid #D6E8F7;border-radius:4px;font-size:0.875rem;color:#1A2A3A;outline:none;box-sizing:border-box;';
@endphp

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
    <div>
        <label style="{{ $label }}">Tahun Awal <span style="color:#C0392B;">*</span></label>
        <input type="number" name="start_year" value="{{ old('start_year', $p->start_year ?? '') }}"
               min="1990" max="2100" placeholder="2026" required style="{{ $input }}"/>
        @error('start_year') <p style="font-size:0.75rem;color:#C0392B;margin-top:0.375rem;">{{ $message }}</p> @enderror
    </div>
    <div>
        <label style="{{ $label }}">Tahun Akhir <span style="color:#C0392B;">*</span></label>
        <input type="number" name="end_year" value="{{ old('end_year', $p->end_year ?? '') }}"
               min="1990" max="2100" placeholder="2030" required style="{{ $input }}"/>
        @error('end_year') <p style="font-size:0.75rem;color:#C0392B;margin-top:0.375rem;">{{ $message }}</p> @enderror
    </div>
</div>

<div style="margin-top:1rem;">
    <label style="{{ $label }}">Keterangan <span style="font-weight:400;color:#B0CCDF;">(opsional)</span></label>
    <textarea name="description" rows="3" style="{{ $input }}"
              placeholder="Paragraf pengantar di halaman publik, mis. susunan jabatan periode ini...">{{ old('description', $p->description ?? '') }}</textarea>
    @error('description') <p style="font-size:0.75rem;color:#C0392B;margin-top:0.375rem;">{{ $message }}</p> @enderror
</div>

<label style="display:flex;align-items:center;gap:0.625rem;cursor:pointer;margin-top:1rem;">
    <input type="checkbox" name="is_current" value="1" {{ old('is_current', $p->is_current ?? false) ? 'checked' : '' }}
           style="width:16px;height:16px;accent-color:#2A7FC1;"/>
    <span style="font-size:0.825rem;color:#4A6580;">Jadikan periode berjalan (tampil pertama di website)</span>
</label>
