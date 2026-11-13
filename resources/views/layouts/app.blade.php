<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Modul Penerbit')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <header>
    <h1>Modul Penerbit &amp; Supplier</h1>
    <nav>
      <a href="{{ route('penerbit.index') }}">Daftar Penerbit</a>

      {{-- Tombol Tambah hanya muncul untuk role yang boleh membuat data --}}
      @can('create', App\Models\Penerbit::class)
        <a href="{{ route('penerbit.create') }}">Tambah Penerbit</a>
      @endcan

      @auth
        <span class="user">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
        <form action="{{ route('logout') }}" method="POST" class="logout">
          @csrf
          <button type="submit">Logout</button>
        </form>
      @endauth
    </nav>
  </header>

  <main>
    @if (session('success'))
      <div class="alert">{{ session('success') }}</div>
    @endif

    @yield('content')
  </main>

  <footer>
    <p>Eriscya Christie | 102022500071 | SI4907</p>
    <p>Kelompok: 1</p>
    <p>Modul: Penerbit &amp; Supplier</p>
  </footer>

</body>
</html>
