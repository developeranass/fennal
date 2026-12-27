<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Log in to Fennel Rice</title>
<style>
body{margin:0;min-height:100vh;display:grid;place-items:center;background:#1f4d36;font:15px/1.5 sans-serif}
form{background:#fff;border-top:8px solid #e3b23c;border-radius:6px;padding:24px;width:min(360px,90vw)}
input:not([type=checkbox]){display:block;width:100%;box-sizing:border-box;padding:8px;margin:4px 0 12px}
button{display:block;margin-top:12px;padding:8px 16px;border:0;border-radius:4px;background:#e3b23c;cursor:pointer}
.error{color:#a8322a}
</style>
</head>
<body>
<form method="post" action="/login">
  @csrf
  <div style="background:#1f4d36;text-align:center;padding:16px;border-radius:4px;margin-bottom:16px">
  <img src="{{ asset('images/logo.png') }}" alt="Fennel Premium Rice" width="180">
  </div>
  @error('email') <p class="error" role="alert">{{ $message }}</p> @enderror
  <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
  <label>Password <input type="password" name="password" required></label>
  <label><input type="checkbox" name="remember"> Keep me logged in</label>
  <button>Log in</button>
</form>
</body>
</html>