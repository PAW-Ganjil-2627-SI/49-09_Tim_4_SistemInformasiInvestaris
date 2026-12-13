<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit Supplier - Inventaris Gudang</title>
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
                    <div class="card-text">Edit Supplier</div>
                    <a href="{{ route('supplier.index') }}" class="btn-solid theme-primary">Kembali</a>
                </div>
                <div class="p-4">
                    <form class="form" action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Supplier *</label>
                                <input type="text" class="form-control" name="kode"
                                       value="{{ old('kode', $supplier->kode) }}">
                                @error('kode')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Supplier *</label>
                                <input type="text" class="form-control" name="nama"
                                       value="{{ old('nama', $supplier->nama) }}">
                                @error('nama')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat">{{ old('alamat', $supplier->alamat) }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota</label>
                                <input type="text" class="form-control" name="kota"
                                       value="{{ old('kota', $supplier->kota) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Telepon</label>
                                <input type="text" class="form-control" name="telepon"
                                       value="{{ old('telepon', $supplier->telepon) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Supplier</label>
                                <input type="email" class="form-control" name="email"
                                       value="{{ old('email', $supplier->email) }}">
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIB</label>
                                <input type="text" class="form-control" name="nib"
                                       value="{{ old('nib', $supplier->nib) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">NPWP</label>
                                <input type="text" class="form-control" name="npwp"
                                       value="{{ old('npwp', $supplier->npwp) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama PIC</label>
                                <input type="text" class="form-control" name="pic"
                                       value="{{ old('pic', $supplier->pic) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jabatan PIC</label>
                                <input type="text" class="form-control" name="jabatan"
                                       value="{{ old('jabatan', $supplier->jabatan) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kontak</label>
                                <input type="text" class="form-control" name="kontak"
                                       value="{{ old('kontak', $supplier->kontak) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">HP PIC</label>
                                <input type="text" class="form-control" name="hp_pic"
                                       value="{{ old('hp_pic', $supplier->hp_pic) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email PIC</label>
                                <input type="email" class="form-control" name="email_pic"
                                       value="{{ old('email_pic', $supplier->email_pic) }}">
                                @error('email_pic')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn-solid theme-primary">Simpan Perubahan</button>
                            <a href="{{ route('supplier.index') }}" class="btn-solid">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    </body>
</html>