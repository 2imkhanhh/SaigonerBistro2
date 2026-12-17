<!DOCTYPE html>
<html lang="da">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Saigoner Bistro')</title>
  <meta name="description" content="@yield('meta_description', 'Oplev Saigons farverige smage i hjertet af København.')">
  <link rel="icon" href="{{ asset('assets/images/brand/favicon.jpg') }}" type="image/jpeg">
  <link rel="apple-touch-icon" href="{{ asset('assets/images/brand/favicon.jpg') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
    rel="stylesheet">

  <!-- Minimal Bootstrap (Grid-only, ~7KB) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-grid.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css?v=6') }}">
</head>

<body>
  <a class="skip-link" href="#main-content">Spring til indhold</a>

  @include('partials.header')

  @include('partials.mobile-drawer')

  <!-- Main Content -->
  <main id="main-content">
    @yield('content')
  </main>

  @include('partials.footer')

  <script src="{{ asset('assets/js/main.js?v=5') }}"></script>
</body>

</html>

