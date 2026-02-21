<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }}</title>

  {{-- Styles --}}
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href=" {{ asset('icons/font/bootstrap-icons.min.css') }}">
</head>

<body>
  <!-- Header Section -->
  <section class="bg-primary py-2">
    <div class="container text-white text-center">
      <h6 class="m-0">SISTEM INFORMASI PERPUSTAKAAN</h6>
    </div>
  </section>

  <!-- Main Layout -->
  <section>
    <div class="container-fluid">
      <div class="row">

        <!-- Sidebar -->
        <div class="col-lg-2 col-md-3 p-0 bg-light">
          <x-navbar_member :title="$title" />
        </div>
        <!-- Content Area -->
        <div class="col-lg-10 col-md-9">

          <!-- Top Bar -->
          <div class="d-flex justify-content-end align-items-center gap-3 px-3 py-2">
            <!-- Notification Bell -->
            <a  data-bs-toggle="modal" data-bs-target="#notifikasi{{ $userMember->slug }}" class="text-dark"><i class="bi bi-bell fs-5"></i></a>

            <!-- User Dropdown -->
            <div class="dropdown">
              <a class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i> <span class="d-none d-sm-inline">{{ ucwords($userMember->nama) }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li class="text-center">
                  <h2><i class="bi bi-person-circle"></i></h2>
                  <h5>{{ ucwords($userMember->nama) }}</h5>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li class="text-center">
                  <a class="dropdown-item " href="/logout">Keluar</a>
                </li>
              </ul>
            </div>
          </div>

          <!-- Page Content -->
          <main class="p-3">
            @yield('contents')
          </main>

        </div>
      </div>
    </div>
  </section>

   <section>
        <!-- Modal -->
        <div class="modal fade" id="notifikasi{{ $userMember->slug }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title text-center fs-5" id="staticBackdropLabel">Tambah Data Buku</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    {{-- @foreach (Auth::guard('member')->user()->unreadNotifications as $notif)
                        <li>{{ $notif->data['pesan'] }}</li>
                    @endforeach --}}
                </div>
            </div>
        </div>
    </section>

  <!-- Footer -->
  <x-footer />

  <script src="{{ asset('js/package/bootstrap.bundle.min.js') }}"></script>
  <script>
    function previewImage() {
        const image = document.querySelector('#gambar');
        const imgPreview = document.querySelector('.img-preview');

        imgPreview.style.display = 'block';

        const ofReader = new FileReader();
        ofReader.readAsDataURL(image.files[0]);

        ofReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
  </script>
</body>

</html>