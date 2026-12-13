<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Armada</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
        <link href="{{ asset('style.css') }}" rel="stylesheet">
    </head>
    <body class="d-flex flex-column gap-12">
        <header>
            @include('navbar')
        </header>
        <main class="container">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex flex-row justify-content-between align-items-center">
                    <div class="card-text">Tambah Armada Operasional</div>
                    <a href="{{ route('armada.index') }}" class="btn-solid theme-primary">Kembali</a>
                </div>
                <div class="p-4">
                    <form class="form" action="{{ route('armada.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Armada</label>
                            <input type="text" id="nama" class="form-control" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Forklift Toyota">
                            @error('nama') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="seri" class="form-label">Nomor Seri</label>
                            <input type="text" id="seri" class="form-control" name="seri" value="{{ old('seri') }}" placeholder="Contoh: FLT-001">
                            @error('seri') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input type="text" id="kategori" class="form-control" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Alat Berat / Kendaraan">
                            @error('kategori') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" class="form-control" name="status">
                                @foreach (['Tersedia', 'Digunakan', 'Perawatan'] as $st)
                                    <option value="{{ $st }}" @selected(old('status', 'Tersedia') === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn-solid theme-primary">Simpan</button>
                            <a href="{{ route('armada.index') }}" class="btn-solid">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    </body>
</html>