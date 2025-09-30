<!doctype html>
<html>
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>@yield('title','BPM Admin')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
<main class="container">
  <nav>
    <ul>
      <li><strong><a href="{{ route('home') }}">BPM</a></strong></li>
    </ul>
    <ul>
      <li><a href="{{ route('admin.categories.index') }}">Categories</a></li>
      <li><a href="{{ route('admin.products.index') }}">Products</a></li>
      <li><a href="{{ route('admin.orders.index') }}">Orders</a></li>
      <li><a href="{{ route('admin.services.index') }}">Services</a></li>
      <li><a href="{{ route('admin.offices.index') }}">Offices</a></li>
      <li><a href="{{ route('admin.partners.index') }}">Partners</a></li>
      <li><a href="{{ route('admin.certificates.index') }}">Certificates</a></li>
      <li><a href="{{ route('admin.post-categories.index') }}">Post Cats</a></li>
      <li><a href="{{ route('admin.posts.index') }}">Posts</a></li>
    </ul>
  </nav>

  @if(session('ok')) <article class="secondary">{{ session('ok') }}</article> @endif
  @yield('content')
</main>
</body>
</html>
