<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register - Space Mart</title>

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

.register-card{

    width:500px;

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

.login-link{

    color:#60A5FA;

    text-decoration:none;
}

</style>

</head>

<body>

<div class="register-card">

```
<div class="text-center mb-4">

    <div class="logo">
        🚀 Space Mart
    </div>

    <div class="subtitle">
        Create Customer Account
    </div>

</div>

<form method="POST" action="/register">

    @csrf

    <div class="mb-3">

        <label>Nama</label>

        <input
            type="text"
            name="name"
            class="form-control"
            required>

    </div>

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

        Register

    </button>

</form>

<div class="text-center mt-4">

    Sudah punya akun?

    <a
        href="/login"
        class="login-link">

        Login Sekarang

    </a>

</div>
```

</div>

</body>
</html>
