<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Tata Letak</title>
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
                    <div class="card-text">Tambah Tata Letak Gudang</div>
                    <a href="{{ route('tata-letak.index') }}" class="btn-solid theme-primary">Kembali</a>
                </div>
                <div class="p-4">
                    <form class="form" action="{{ route('tata-letak.store') }}" method="POST">
                        @csrf
                        @include('tata-letak._form')
                    </form>
                </div>
            </div>
        </main>
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    </body>
</html>