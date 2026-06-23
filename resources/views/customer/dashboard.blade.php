@extends('layouts.customer')

@section('content')

<div class="container hero">

<div class="glass text-center">

@if(session('success'))

<div class="alert alert-success mb-4">

    {{ session('success') }}

</div>

@endif

<h1 class="display-4">

🚀 Welcome to Space Mart

</h1>

<p class="lead">

Your Friendly Space to Shop & Hangout

</p>

<hr>

<h3>

Halo, {{ auth()->user()->name }}

</h3>

<p>

Terima kasih telah menjadi pelanggan Space Mart.

Silakan lengkapi profil Anda dan isi survey kepuasan pelanggan.

</p>

<div class="row mt-5">

<div class="col-md-6">

<div class="card action-card shadow">

<div class="card-body p-5">

<h2>

👤

</h2>

<h4>

Lengkapi Profil

</h4>

<p>

Isi data diri Anda.

</p>

<a
href="/customer/profile"
class="btn btn-primary">

Isi Profil

</a>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card action-card shadow">

<div class="card-body p-5">

<h2>

📝

</h2>

<h4>

Survey Kepuasan

</h4>

<p>

Berikan penilaian Anda terhadap Space Mart.

</p>

<a
href="/customer/survey"
class="btn btn-success">

Isi Survey

</a>

</div>

</div>

</div>

</div>

</div>

</div>

@endsection