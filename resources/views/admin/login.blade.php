<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Đăng Nhập Quản Trị — Khánh Vân Wedding Decor</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="icon" type="image/png" href="/assets/favicon.png" />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Cormorant+Garamond:wght@600&display=swap" rel="stylesheet" />
  <style>
    body { margin:0; font-family:"Be Vietnam Pro",sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; background:radial-gradient(circle at 20% 20%, #fde3ec, #fff6f9 60%, #f9cbd9); color:#482834; }
    .card { width:min(400px,100%); background:#fff; border-radius:28px; padding:40px 32px; box-shadow:0 20px 55px rgba(180,63,104,.12); text-align:center; }
    img { width:78px; height:78px; object-fit:contain; }
    h1 { font-family:"Cormorant Garamond",serif; font-size:2rem; color:#9c3057; margin:8px 0 4px; }
    p { margin:0 0 22px; font-size:.86rem; color:#8b6875; }
    .field { text-align:left; margin-bottom:14px; }
    label { display:block; font-size:.8rem; font-weight:500; color:#9c3057; margin-bottom:6px; }
    input { width:100%; box-sizing:border-box; padding:11px 14px; border-radius:12px; border:1px solid #f2cad8; background:#fffafb; font-size:.94rem; }
    button { width:100%; padding:12px; border:none; border-radius:999px; background:linear-gradient(135deg,#ee82a4,#cb4f79,#9c3057); color:#fff; font-weight:600; cursor:pointer; }
    .err { color:#c22e4f; font-size:.82rem; margin-top:10px; }
  </style>
</head>
<body>
  <form class="card" method="POST" action="{{ route('admin.login.post') }}">
    @csrf
    <img src="/assets/kv-logo.png" alt="Logo" />
    <h1>Quản Trị Khánh Vân</h1>
    <p>Đăng nhập hệ thống quản lý CMS (Laravel + MySQL)</p>
    <div class="field">
      <label for="email">Email quản trị</label>
      <input id="email" type="email" name="email" value="{{ old('email', 'admin@khanhvan.vn') }}" required />
    </div>
    <div class="field">
      <label for="password">Mật khẩu</label>
      <input id="password" type="password" name="password" placeholder="Nhập mật khẩu..." required />
    </div>
    <button type="submit">Đăng nhập</button>
    @error('email')<div class="err">{{ $message }}</div>@enderror
  </form>
</body>
</html>
