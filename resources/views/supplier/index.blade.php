<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Supplier - Inventaris Gudang</title>
    <style>
:root{--navy:#173b70;--teal:#176c85;--teal-dark:#12566c;--bg:#f2f5fa;--ink:#172033;--muted:#5d697d;--line:#dce3ed;--danger:#b42318}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:14px/1.5 Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
a{color:var(--teal)}
:focus-visible{outline:3px solid #6bb8cc;outline-offset:2px}
.topbar{display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center;padding:12px 24px;background:var(--navy);color:#fff}
.topbar a{color:#fff;text-decoration:none;font-weight:700}
.user{display:flex;gap:12px;align-items:center}
.wrap{max-width:1140px;margin:auto;padding:24px}
.narrow{max-width:820px}
.head{display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center;margin-bottom:16px}
h1{margin:0;font-size:24px}
.muted{color:var(--muted);margin:4px 0 0}
.btn{display:inline-block;padding:10px 16px;border:1px solid transparent;border-radius:8px;background:var(--teal);color:#fff;font-family:inherit;font-size:14px;font-weight:600;line-height:1.2;text-decoration:none;cursor:pointer}
.btn:hover{background:var(--teal-dark)}
a.btn{color:#fff}
.btn.ghost,a.btn.ghost{background:#fff;border-color:var(--line);color:var(--ink)}
.btn.danger{background:#fff;border-color:#f3c4c0;color:var(--danger)}
.btn.small{padding:6px 10px;font-size:13px}
.alert{padding:12px 14px;border-radius:8px;margin-bottom:16px}
.ok{background:#e8f8ee;color:#14603a}
.bad{background:#fff0f0;color:var(--danger)}
.card{background:#fff;border:1px solid var(--line);border-radius:12px}
input,textarea{width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:8px;font:inherit;background:#fff}
.search{max-width:360px;margin-bottom:12px}
table{width:100%;border-collapse:collapse}
th,td{padding:12px 14px;text-align:left;vertical-align:top;border-bottom:1px solid var(--line);overflow-wrap:anywhere}
th{color:var(--muted);font-size:13px}
tr:last-child td{border-bottom:0}
summary{cursor:pointer;color:var(--teal);font-size:13px;margin-top:4px}
dl{margin:8px 0 0;display:grid;grid-template-columns:auto 1fr;gap:2px 12px;font-size:13px}
dt{color:var(--muted)} dd{margin:0}
.actions{display:flex;gap:8px;flex-wrap:wrap}
.empty{padding:40px;text-align:center}
fieldset{border:0;border-bottom:1px solid var(--line);margin:0;padding:20px 24px}
legend{float:left;width:100%;font-weight:700;font-size:16px;margin-bottom:12px;padding:0}
.grid{clear:both;display:grid;grid-template-columns:1fr 1fr;gap:14px}
.full{grid-column:1/-1}
label{display:block;font-weight:600;margin-bottom:6px}
.invalid{border-color:var(--danger)}
.error{color:var(--danger);font-size:13px;margin-top:4px}
.form-actions{display:flex;gap:10px;padding:16px 24px}
[hidden]{display:none!important}
@media(max-width:720px){
.wrap{padding:16px}
.grid{grid-template-columns:1fr}
thead{display:none}
table,tbody,tr,td{display:block}
tr{padding:8px 0;border-bottom:1px solid var(--line)}
td{border:0;padding:4px 14px}
td[data-label]::before{content:attr(data-label)": ";color:var(--muted)}
}
    </style>
</head>
<body>
    <header class="topbar">
        <a href="{{ route('supplier.index') }}">Inventaris Gudang</a>
        <div class="user">
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn ghost small" type="submit">Keluar</button>
            </form>
        </div>
    </header>
    <main class="wrap ">
        @if (session('success'))
            <div class="alert ok" role="status">{{ session('success') }}</div>
        @endif
        <div class="head">
    <div>
        <h1>Data Supplier</h1>
        <p class="muted">{{ $suppliers->count() }} pemasok terdaftar</p>
    </div>
    <a class="btn" href="{{ route('supplier.create') }}">Tambah Supplier</a>
</div>

@if ($suppliers->isEmpty())
    <div class="card empty">
        <p>Belum ada supplier. Tambahkan pemasok pertama Anda.</p>
        <a class="btn" href="{{ route('supplier.create') }}">Tambah Supplier</a>
    </div>
@else
    <input id="cari" class="search" type="search" placeholder="Cari kode, nama, kota, atau PIC" aria-label="Cari supplier">
    <div class="card">
        <table>
            <thead>
                <tr><th>Supplier</th><th>Kota</th><th>PIC</th><th>HP PIC</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @foreach ($suppliers as $supplier)
                <tr data-cari="{{ Str::lower("$supplier->kode $supplier->nama $supplier->kota $supplier->pic") }}">
                    <td>
                        <strong>{{ $supplier->nama }}</strong>
                        <div class="muted">{{ $supplier->kode }}</div>
                        <details>
                            <summary>Lihat detail</summary>
                            <dl>
                                @foreach (['alamat' => 'Alamat', 'telepon' => 'Telepon', 'email' => 'Email', 'kontak' => 'Kontak', 'nib' => 'NIB', 'npwp' => 'NPWP', 'email_pic' => 'Email PIC'] as $field => $label)
                                    <dt>{{ $label }}</dt><dd>{{ $supplier->$field ?: '-' }}</dd>
                                @endforeach
                            </dl>
                        </details>
                    </td>
                    <td data-label="Kota">{{ $supplier->kota ?: '-' }}</td>
                    <td data-label="PIC">{{ $supplier->pic ?: '-' }}<div class="muted">{{ $supplier->jabatan }}</div></td>
                    <td data-label="HP PIC">{{ $supplier->hp_pic ?: '-' }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn ghost small" href="{{ route('supplier.edit', $supplier) }}">Edit</a>
                            <form action="{{ route('supplier.destroy', $supplier) }}" method="POST"
                                  data-nama="{{ $supplier->nama }}"
                                  onsubmit="return confirm('Hapus supplier ' + this.dataset.nama + '? Data tidak bisa dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn danger small" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <p id="kosong" class="empty" hidden>Tidak ada supplier yang cocok. Coba kata kunci lain.</p>
    </div>
    <script>
        document.getElementById('cari').addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            let jumlah = 0;
            document.querySelectorAll('tr[data-cari]').forEach(function (baris) {
                baris.hidden = !baris.dataset.cari.includes(q);
                if (!baris.hidden) jumlah++;
            });
            document.getElementById('kosong').hidden = jumlah > 0;
        });
    </script>
@endif
    </main>
</body>
</html>
