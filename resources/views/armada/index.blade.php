<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Modul Armada Operasional</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
        <link href="{{ asset('style.css') }}" rel="stylesheet">
    </head>
    <body class="d-flex flex-column gap-12">
        <header>
            @include('navbar')
        </header>
        <main class="container">
            @if (session('success'))
                <div class="alert alert-success mb-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header bg-primary text-white d-flex flex-row justify-content-between align-items-center">
                    <div class="card-text">Daftar Armada Operasional</div>
                    <a href="{{ route('armada.create') }}" class="btn-solid theme-primary token-demo">+ Tambah Armada</a>
                </div>

                <div class="p-4">
                    <div class="table-responsive table-card">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Armada</th>
                                    <th>Seri</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($armadas as $index => $item)
                                    <tr>
                                        <td class="align-content-center">{{ $index + 1 }}</td>
                                        <td class="align-content-center">{{ $item->nama }}</td>
                                        <td class="align-content-center">{{ $item->seri }}</td>
                                        <td class="align-content-center">{{ $item->kategori }}</td>
                                        <td class="align-content-center">{{ $item->status }}</td>
                                        <td class="w-1">
                                            <div class="d-flex flex-row justify-content-center gap-3 w-100">
                                                <a href="{{ route('armada.edit', $item) }}" class="theme-warning btn-solid">Edit</a>
                                                <form action="{{ route('armada.destroy', $item) }}" method="POST"
                                                      class="d-inline" onsubmit="return confirm('Hapus armada ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="theme-danger btn-solid">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data armada.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    </body>
</html>