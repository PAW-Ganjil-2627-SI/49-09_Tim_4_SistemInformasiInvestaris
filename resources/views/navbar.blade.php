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
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{route('inventory.index')}}">Katalog Barang</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{route('supplier.index')}}">Vendor / Supplier</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{route('tata-letak.index')}}">Zonasi & Rak Gudang</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{route('armada.index')}}">Armada Operasional</a></li>

                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                    <button class="btn-outline theme-success" type="submit">Search</button>
                </form>
            </div>
        </dialog>

    </div>
</nav>