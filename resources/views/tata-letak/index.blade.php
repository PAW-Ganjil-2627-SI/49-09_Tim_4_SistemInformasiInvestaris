<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tata Letak Gudang</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
        <link href="{{ asset('style.css') }}" rel="stylesheet">
    </head>
    <body class="d-flex flex-column gap-12">
        <header>
            @include('navbar')
        </header>
        <main class="container">
            @if (session('sukses'))
                <div class="alert alert-success mb-3" role="alert">
                    {{ session('sukses') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header bg-primary text-white d-flex flex-row justify-content-between align-items-center">
                    <div class="card-text">Master Tata Letak Gudang</div>
                    <a href="{{ route('tata-letak.create') }}" class="btn-solid theme-primary token-demo">+ Tambah data</a>
                </div>

                <div class="card-body d-flex flex-row justify-content-between align-items-center">
                    <form action="{{ route('tata-letak.index') }}" method="GET">
                        <div class="d-flex align-items-center gap-4">
                            <div>
                                <label class="form-label visually-hidden">Masukkan Nomor Lorong atau Nomor Rak</label>
                                <input type="text" class="form-control" name="keyword" value="{{ $keyword }}" placeholder="Contoh: L-01 atau R-01">
                            </div>
                            <button type="submit" class="btn-solid theme-primary">Cari</button>
                        </div>
                    </form>
                </div>

                <div class="p-4">
                    <div class="table-responsive table-card">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No Lorong</th>
                                    <th>No Rak</th>
                                    <th>Lokasi Gudang</th>
                                    <th>Kapasitas Fisik</th>
                                    <th>Satuan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $item)
                                    <tr>
                                        <td class="align-content-center">{{ $item->nomor_lorong }}</td>
                                        <td class="align-content-center">{{ $item->nomor_rak }}</td>
                                        <td class="align-content-center">{{ $item->lokasi_gudang }}</td>
                                        <td class="align-content-center">{{ $item->kapasitas_fisik }}</td>
                                        <td class="align-content-center">{{ $item->satuan }}</td>
                                        <td class="align-content-center">{{ $item->status }}</td>
                                        <td class="w-1">
                                            <div class="d-flex flex-row justify-content-center gap-3 w-100">
                                                <a href="{{ route('tata-letak.edit', $item) }}" class="theme-warning btn-solid">Edit</a>
                                                <form action="{{ route('tata-letak.destroy', $item) }}" method="POST"
                                                      class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="theme-danger btn-solid">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Data belum ada. Klik "Tambah data" untuk mengisi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span>
                            Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }}
                        </span>
                        <div class="d-flex gap-2">
                            @if ($data->previousPageUrl())
                                <a href="{{ $data->previousPageUrl() }}" class="btn-solid theme-primary">Sebelumnya</a>
                            @endif
                            @if ($data->nextPageUrl())
                                <a href="{{ $data->nextPageUrl() }}" class="btn-solid theme-primary">Berikutnya</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    </body>
</html>