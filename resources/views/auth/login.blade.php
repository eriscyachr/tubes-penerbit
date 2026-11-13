<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <header>
    <h1>Modul Penerbit &amp; Supplier</h1>
  </header>

  <main style="width:380px">
    <h2>Login</h2>
    <form action="{{ route('login') }}" method="POST">
      @csrf
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
      @error('email') <small class="error">{{ $message }}</small> @enderror

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Login</button>
    </form>
  </main>

  <footer>
    <p>Eriscya Christie | 102022500071 | SI4907</p>
  </footer>
</body>
</html>
