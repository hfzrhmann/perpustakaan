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
   <x-navbar_home></x-navbar_home>
    @yield('contents')
    
    <x-footer></x-footer>

    <script src="{{ asset('js/package/bootstrap.bundle.min.js') }}"></script>
  </body>
</html>