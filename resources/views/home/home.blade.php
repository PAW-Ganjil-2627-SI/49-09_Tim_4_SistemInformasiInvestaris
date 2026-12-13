<!doctype html>
<html lang="en" data-bs-theme = "light">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warehouse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link href="{{ asset('style.css') }}" rel="stylesheet">
  </head>
  <body class="d-flex flex-column gap-12">
    <header>
        @include('navbar')
    </header>
        <main class="mx-auto d-flex flex-column gap-10" style="width: 35%">
            <h1>Selamat datang, {{ \Illuminate\Support\Str::ucfirst(auth()->user()->name) }}!</h1>
            <div class="row row-cols-1 md:row-cols-2 g-4 w-80">
                <div class="col w-40">
                    <div class="card h-100">
                        <a href="{{route('inventory.index')}}" class="h-50">
                            <img src="{{asset('img/katalog.jpg')}}" class="card-img-top h-100" alt="...">
                        </a>
                        <div class="card-body">
                            <h4 class="card-title">Katalog Barang</h4>
                            <p class="card-text">
                                Pengelolaan master data barang gudang, spesifikasi teknis, satuan unit, dan kategori.
                            </p>
                            <div class = "ms-auto mt-auto">
                                <a href="{{route('inventory.index')}}" type="button" class="btn-outline theme-warning btn-lg">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <a href="{{route('supplier.index')}}" class="h-50">
                            <img src="{{asset('img/vendor.jpg')}}" class="card-img-top h-100" alt="...">
                        </a>
                        <div class="card-body d-flex flex-gap-5" >
                            <h4 class="card-title">Vendor / Supplier</h4>
                            <p class="card-text">
                                Pengelolaan profil supplier, alamat kantor, legalitas perusahaan, dan kontak PIC vendor.
                            </p>
                            <div class = "ms-auto mt-auto">
                                <a href="{{route('supplier.index')}}" type="button" class="btn-outline theme-warning btn-lg">Lihat Detail</a>
                            </div>
                                
   
                            
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <a href="{{route('tata-letak.index')}}" class="h-50">
                            <img src="{{asset('img/rak.jpg')}}" class="card-img-top h-100" alt="...">
                        </a>
                        <div class="card-body">
                            <h4 class="card-title">Zonasi & Rak Gudang</h4>
                            <p class="card-text">
                                Pengelolaan master tata letak gudang, nomor lorong, rak penyimpanan, dan kapasitas fisik.
                            </p>
                            <div class = "ms-auto mt-auto">
                                <a href="{{route('tata-letak.index')}}" type="button" class="btn-outline theme-warning btn-lg">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <a href="{{route('armada.index')}}" class="h-50">
                            <img src="{{asset('img/armada.jpg')}}" class="card-img-top h-100" alt="...">
                        </a>
                        <div class="card-body">
                            <h4 class="card-title">Armada Operasional</h4>
                            <p class="card-text">
                                Pengelolaan kendaraan operasional gudang (Forklift, Troli, Pick-up), nomor seri, dan perawatan.
                            </p>
                            <div class = "ms-auto mt-auto">
                                <a href="{{route('armada.index')}}" type="button" class="btn-outline theme-warning btn-lg">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
  </body>
</html>