<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  </head>
  <body>
    <section class="bg-primary">
      <br>
    </section>
    <div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4">
            <h2 class="text-center mb-4">Login</h2>
            @if ($errors->any())
              <div class="alert alert-danger">
                <ul>
                  @foreach ($errors->all() as $item)
                    <li>{{ $item }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            <form action="" method="post">
              @csrf
                <div class="mb-3">
                    <label for="kode_login" class="form-label">Kode Login</label>
                    <input type="text" class="form-control" id="kode_login" name="kode_login" value="{{ old('kode_login') }}">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="">
                    <button type="submit" class="btn btn-primary"> Masuk</button>
                    {{-- <a href="/admin/dashboard" class="btn btn-primary">Admin</a>
                    <a href="/anggota/dashboard" class="btn btn-primary">Pengguna</a> --}}
                    <a href="/" class="text-muted mx-2">Keluar</a>
                </div>
            </form>
        </div>
    </div>
</div>

    <script src="{{ asset('js/package/bootstrap.bundle.min.js') }}"></script>
  </body>
</html>