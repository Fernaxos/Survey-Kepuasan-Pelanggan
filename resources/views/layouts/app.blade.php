<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🚀 Space Mart</title>

```
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    body{
        background:
        radial-gradient(circle at top left,#1E3A8A,#081028 60%);
        color:white;
        min-height:100vh;
        font-family:'Segoe UI',sans-serif;
    }

    .sidebar{
        width:280px;
        min-height:100vh;
        position:fixed;
        background:rgba(11,23,57,0.95);
        backdrop-filter:blur(15px);
        border-right:1px solid rgba(255,255,255,0.08);
        box-shadow:0 0 30px rgba(0,0,0,0.3);
    }

    .logo{
        font-size:30px;
        font-weight:700;
        color:#60A5FA;
    }

    .tagline{
        color:#94A3B8;
        font-size:14px;
    }

    .menu-link{
        display:block;
        text-decoration:none;
        color:white;
        padding:14px 18px;
        border-radius:14px;
        margin-bottom:10px;
        transition:0.3s;
    }

    .menu-link i{
        width:30px;
    }

    .menu-link:hover{
        background:#1D4ED8;
        transform:translateX(5px);
        color:white;
    }

    .content{
        margin-left:280px;
        padding:30px;
    }

    .navbar-custom{
        background:rgba(11,23,57,0.9);
        backdrop-filter:blur(15px);
        border-radius:20px;
        padding:20px;
        box-shadow:0 8px 25px rgba(0,0,0,0.3);
        margin-bottom:25px;
    }

    .card-custom{
        background:rgba(11,23,57,0.95);
        border:none;
        border-radius:20px;
        color:white;
        box-shadow:0 10px 30px rgba(0,0,0,0.3);
    }

    .stat-card{
        padding:25px;
        border-radius:20px;
        background:linear-gradient(
            135deg,
            #1E3A8A,
            #2563EB
        );
        color:white;
        transition:.3s;
    }

    .stat-card:hover{
        transform:translateY(-5px);
    }

    .stat-icon{
        font-size:45px;
        opacity:.8;
    }

    .table{
        color:white;
    }

    .table thead{
        background:#132D75;
    }

    .table td,
    .table th{
        border-color:#1E3A8A;
    }

    .btn-primary{
        background:#2563EB;
        border:none;
    }

    .btn-primary:hover{
        background:#1D4ED8;
    }

    .footer{
        margin-top:30px;
        text-align:center;
        color:#94A3B8;
        font-size:14px;
    }

    @media(max-width:768px){

        .sidebar{
            position:relative;
            width:100%;
            min-height:auto;
        }

        .content{
            margin-left:0;
        }

    }

</style>
```

</head>

<body>

<div class="sidebar p-4">

```
<div class="logo">
    🚀 Space Mart
</div>

<div class="tagline mb-4">
    Your Friendly Space to Shop & Hangout
</div>

<hr class="text-secondary">

<a href="/admin/dashboard" class="menu-link">
    <i class="fa-solid fa-chart-line"></i>
    Dashboard
</a>

<a href="/admin/customers" class="menu-link">
    <i class="fa-solid fa-users"></i>
    Data Customer
</a>

<a href="/admin/surveys" class="menu-link">
    <i class="fa-solid fa-square-poll-vertical"></i>
    Hasil Survey
</a>

<form action="/logout" method="POST">
    @csrf

    <button
        class="btn btn-danger w-100 mt-4">

        <i class="fa-solid fa-right-from-bracket"></i>
        Logout

    </button>

</form>
```

</div>

<div class="content">

```
<div class="navbar-custom d-flex justify-content-between align-items-center">

    <div>

        <h3 class="mb-1">
            🚀 Space Mart Dashboard
        </h3>

        <small class="text-secondary">
            Welcome Back,
            {{ auth()->user()->name }}
        </small>

    </div>

    <div>

        <span class="badge bg-primary p-2">
            {{ ucfirst(auth()->user()->role) }}
        </span>

    </div>

</div>

@yield('content')

<div class="footer">
    © 2026 Space Mart | Your Friendly Space to Shop & Hangout
</div>
```

</div>

</body>
</html>
