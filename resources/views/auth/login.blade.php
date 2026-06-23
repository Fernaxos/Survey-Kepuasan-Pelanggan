<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - Space Mart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background:
    linear-gradient(
        135deg,
        #081028,
        #0B1739,
        #1E3A8A
    );

    color:white;
}

.login-card{

    width:450px;

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(20px);

    border-radius:25px;

    padding:40px;

    box-shadow:
    0 15px 40px rgba(0,0,0,.4);
}

.logo{
    font-size:40px;
    font-weight:bold;
    color:#60A5FA;
}

.subtitle{
    color:#CBD5E1;
}

.form-control{

    background:#0F172A;

    border:none;

    color:white;
}

.form-control:focus{

    background:#0F172A;

    color:white;

    box-shadow:none;

    border:1px solid #3B82F6;
}

.btn-space{

    background:#2563EB;

    border:none;

    padding:12px;
}

.btn-space:hover{
    background:#1D4ED8;
}

.register-link{

    color:#60A5FA;

    text-decoration:none;
}

</style>

</head>

<body>

<div class="login-card">

```
<div class="text-center mb-4">

    <div class="logo">
        🚀 Space Mart
    </div>

    <div class="subtitle">
        Your Friendly Space to Shop & Hangout
    </div>

</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form method="POST" action="/login">

    @csrf

    <div class="mb-3">

        <label>Email</label>

        <input
            type="email"
            name="email"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label>Password</label>

        <input
            type="password"
            name="password"
            class="form-control"
            required>

    </div>

    <button
        type="submit"
        class="btn btn-space w-100 text-white">

        Login

    </button>

</form>

<div class="text-center mt-4">

    Belum punya akun?

    <a
        href="/register"
        class="register-link">

        Daftar Sekarang

    </a>

</div>
```

</div>

</body>
</html>
