<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Space Mart Customer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:
    linear-gradient(
    135deg,
    #3B82F6,
    #2563EB,
    #1E40AF
    );

    min-height:100vh;
}

.hero{

    padding-top:80px;
    padding-bottom:80px;
}

.glass{

    background:rgba(255,255,255,0.15);

    backdrop-filter:blur(20px);

    border-radius:25px;

    padding:40px;

    color:white;

    box-shadow:
    0 15px 40px rgba(0,0,0,.3);
}

.action-card{

    border:none;

    border-radius:20px;

    transition:.3s;
}

.action-card:hover{

    transform:translateY(-10px);

}

</style>

</head>

<body>

<nav class="navbar navbar-dark">

<div class="container">

<span class="navbar-brand">

🚀 Space Mart

</span>

<form action="/logout" method="POST">

@csrf

<button class="btn btn-danger">

Logout

</button>

</form>

</div>

</nav>

@yield('content')

</body>
</html>