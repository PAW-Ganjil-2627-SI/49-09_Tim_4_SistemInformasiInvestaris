<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Data Supplier - Inventaris Gudang</title>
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
                <div class="card-header bg-primary text-white d-flex flex-row justify-content-between align-items-center flex-wrap gap-2">
                    <div class="card-text">Data Supplier</div>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <a href="{{ route('supplier.create') }}" class="btn-solid theme-primary token-demo">+ Tambah Supplier</a>
                    </div>
                </div>

                <div class="p-4">
                    <div class="table-responsive table-card">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>NIB</th>
                                    <th>NPWP</th>
                                    <th>PIC</th>
                                    <th>Kontak</th>
                                    <th>Kota</th>
                                    <th>HP PIC</th>
                                    <th>Telepon</th>
                                    <th>Email</th>
                                    <th>Jabatan</th>
                                    <th>Email PIC</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($suppliers as $supplier)
                                    <tr>
                                        <td class="align-content-center">{{ $loop->iteration }}</td>
                                        <td class="align-content-center">{{ $supplier->kode }}</td>
                                        <td class="align-content-center">{{ $supplier->nama }}</td>
                                        <td class="align-content-center">{{ $supplier->alamat }}</td>
                                        <td class="align-content-center">{{ $supplier->nib }}</td>
                                        <td class="align-content-center">{{ $supplier->npwp }}</td>
                                        <td class="align-content-center">{{ $supplier->pic }}</td>
                                        <td class="align-content-center">{{ $supplier->kontak }}</td>
                                        <td class="align-content-center">{{ $supplier->kota }}</td>
                                        <td class="align-content-center">{{ $supplier->hp_pic }}</td>
                                        <td class="align-content-center">{{ $supplier->telepon }}</td>
                                        <td class="align-content-center">{{ $supplier->email }}</td>
                                        <td class="align-content-center">{{ $supplier->jabatan }}</td>
                                        <td class="align-content-center">{{ $supplier->email_pic }}</td>
                                        <td class="w-1">
                                            <div class="d-flex flex-row justify-content-center gap-3 w-100">
                                                <a href="{{ route('supplier.edit', $supplier->id) }}" class="theme-warning btn-solid">Edit</a>
                                                <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST"
                                                      class="d-inline" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="theme-danger btn-solid">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="15" class="text-center">Belum ada data supplier.</td>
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