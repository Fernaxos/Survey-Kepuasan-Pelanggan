@extends('layouts.customer')

@section('content')

<div class="card card-custom p-5">

<h2>Profil Customer</h2>

<form method="POST">

@csrf

<div class="mb-3">

<label>Umur</label>

<input
type="number"
name="umur"
class="form-control"
value="{{ $profile->umur ?? '' }}">

</div>

<div class="mb-3">

<label>Jenis Kelamin</label>

<select
name="jenis_kelamin"
class="form-control">

<option>Laki-Laki</option>
<option>Perempuan</option>

</select>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control">{{ $profile->alamat ?? '' }}</textarea>

</div>

<div class="mb-3">

<label>No HP</label>

<input
type="text"
name="no_hp"
class="form-control"
value="{{ $profile->no_hp ?? '' }}">

</div>

<button class="btn btn-primary">
Simpan
</button>

<div class="mt-3">

    <a
        href="/customer/dashboard"
        class="btn btn-secondary">

        ← Kembali ke Dashboard

    </a>

</div>

</form>

</div>

@endsection