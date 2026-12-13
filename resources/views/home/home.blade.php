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
        <nav class="navbar border border-bottom-2 border-top-0 border-start-0 border-end-0 fg-2">
                <div class="container-fluid d-flex gap-3 justify-content-between">
                    <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon" aria-hidden="true"></span>
                    </button>
                    <a class="navbar-brand" href="{{route('home.home')}}">Inventory Master Data</a>
                    <div class="d-flex justify-content-between align-items-center gap-3">
                        <span>
                            Logged in as: <strong>{{ auth()->user()->name }}</strong>
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    </div>
                    <dialog class="drawer drawer-start" tabindex="-1" id="navbarTogglerDemo03" aria-labelledby="navbarTogglerDemo03Label">
                        <div class="drawer-header">
                            <h5 class="drawer-title" id="navbarTogglerDemo03Label">Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                        </div>
                        <div class="drawer-body">
                            <ul class="navbar-nav me-auto mb-2">
                                <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{route('home.home')}}">Home</a></li>
                                <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{route('inventory.index')}}">Data Inventory</a></li>

                            </ul>
                            <form class="d-flex" role="search">
                                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                                <button class="btn-outline theme-success" type="submit">Search</button>
                            </form>
                        </div>
                    </dialog>

                </div>
            </nav>
    </header>
        <main class="mx-auto d-flex flex-column gap-10" style="width: 35%">
            <h1>Selamat datang, Admin!</h1>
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
                        <a href="{{route('inventory.index')}}" class="h-50">
                            <img src="{{asset('img/vendor.jpg')}}" class="card-img-top h-100" alt="...">
                        </a>
                        <div class="card-body d-flex flex-gap-5" >
                            <h4 class="card-title">Vendor / Supplier</h4>
                            <p class="card-text">
                                Pengelolaan profil supplier, alamat kantor, legalitas perusahaan, dan kontak PIC vendor.
                            </p>
                            <div class = "ms-auto mt-auto">
                                <a href="" type="button" class="btn-outline theme-warning btn-lg">Lihat Detail</a>
                            </div>
                                
   
                            
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <a href="{{route('inventory.index')}}" class="h-50">
                            <img src="{{asset('img/rak.jpg')}}" class="card-img-top h-100" alt="...">
                        </a>
                        <div class="card-body">
                            <h4 class="card-title">Zonasi & Rak Gudang</h4>
                            <p class="card-text">
                                Pengelolaan master tata letak gudang, nomor lorong, rak penyimpanan, dan kapasitas fisik.
                            </p>
                            <div class = "ms-auto mt-auto">
                                <a href="" type="button" class="btn-outline theme-warning btn-lg">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <a href="{{route('inventory.index')}}" class="h-50">
                            <img src="{{asset('img/armada.jpg')}}" class="card-img-top h-100" alt="...">
                        </a>
                        <div class="card-body">
                            <h4 class="card-title">Armada Operasional</h4>
                            <p class="card-text">
                                Pengelolaan kendaraan operasional gudang (Forklift, Troli, Pick-up), nomor seri, dan perawatan.
                            </p>
                            <div class = "ms-auto mt-auto">
                                <a href="" type="button" class="btn-outline theme-warning btn-lg">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
  </body>
</html>