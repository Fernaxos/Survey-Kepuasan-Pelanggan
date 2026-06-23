@extends('layouts.customer')

@section('content')

<div class="card card-custom p-5">

<h2>Survey Kepuasan Space Mart</h2>

<form method="POST">

@csrf

<div class="mb-3">

<label>Promo</label>

<select
name="promo"
class="form-control">

<option>Sangat Puas</option>
<option>Puas</option>
<option>Cukup</option>
<option>Kurang</option>

</select>

</div>

<div class="mb-3">

<label>Pelayanan</label>

<select
name="pelayanan"
class="form-control">

<option>Sangat Puas</option>
<option>Puas</option>
<option>Cukup</option>
<option>Kurang</option>

</select>

</div>

<div class="mb-3">

<label>Kebersihan</label>

<select
name="kebersihan"
class="form-control">

<option>Sangat Puas</option>
<option>Puas</option>
<option>Cukup</option>
<option>Kurang</option>

</select>

</div>

<div class="mb-3">

<label>Ketersediaan Barang</label>

<select
name="ketersediaan_barang"
class="form-control">

<option>Sangat Puas</option>
<option>Puas</option>
<option>Cukup</option>
<option>Kurang</option>

</select>

</div>

<div class="mb-3">

<label>Pengalaman Belanja</label>

<select
name="pengalaman_belanja"
class="form-control">

<option>Sangat Puas</option>
<option>Puas</option>
<option>Cukup</option>
<option>Kurang</option>

</select>

</div>

<div class="mb-3">

<label>Kritik dan Saran</label>

<textarea
name="kritik_saran"
class="form-control"></textarea>

</div>

<button class="btn btn-success">
Kirim Survey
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