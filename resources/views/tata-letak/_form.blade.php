@if ($errors->any())
    <div class="alert alert-danger mb-3" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Nomor Lorong</label>
    <input type="text" class="form-control" name="nomor_lorong" placeholder="Contoh: L-01"
           value="{{ old('nomor_lorong', $tataLetak->nomor_lorong ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Nomor Rak</label>
    <input type="text" class="form-control" name="nomor_rak" placeholder="Contoh: R-01"
           value="{{ old('nomor_rak', $tataLetak->nomor_rak ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Lokasi Gudang</label>
    <input type="text" class="form-control" name="lokasi_gudang" placeholder="Contoh: Gudang Utama"
           value="{{ old('lokasi_gudang', $tataLetak->lokasi_gudang ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Kapasitas Fisik</label>
    <input type="number" class="form-control" name="kapasitas_fisik" placeholder="Contoh: 500"
           value="{{ old('kapasitas_fisik', $tataLetak->kapasitas_fisik ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Satuan</label>
    <select class="form-control" name="satuan">
        @foreach (['Kg', 'Unit', 'Karton', 'Ton'] as $s)
            <option value="{{ $s }}" {{ old('satuan', $tataLetak->satuan ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select class="form-control" name="status">
        @foreach (['Tersedia', 'Penuh', 'Maintenance'] as $s)
            <option value="{{ $s }}" {{ old('status', $tataLetak->status ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
    </select>
</div>

<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn-solid theme-primary">Simpan</button>
    <a href="{{ route('tata-letak.index') }}" class="btn-solid">Batal</a>
</div>