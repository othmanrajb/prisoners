<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'Prisoners System')</title>
</head>
<body>
@include('partials.nav')

  <div style="max-width:900px;margin:20px auto">

    @yield('content')
  </div>
@include('partials.footer')
</body>
</html>