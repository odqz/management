@props(['title' => 'Management'])

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('fontawesome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('fontawesome/css/solid.min.css') }}">
  <script src="{{ asset('js/modal.js') }}" defer></script>
</head>
<body>
  @if(Auth::check())
    <x-layout.sidebar></x-layout.sidebar>
  @endif

  <main>
    {{ $slot }}
  </main>
</body>
</html>