@extends('layouts.app')

@section('content')

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Survey Customer</h3>

</div>

<div class="card-body">

<form
action="/admin/surveys/{{ $survey->id }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Promo</label>

<select
name="promo"
class="form-control">

<option {{ $survey->promo == 'Sangat Puas' ? 'selected' : '' }}>
Sangat Puas
</option>

<option {{ $survey->promo == 'Puas' ? 'selected' : '' }}>
Puas
</option>

<option {{ $survey->promo == 'Cukup' ? 'selected' : '' }}>
Cukup
</option>

<option {{ $survey->promo == 'Kurang' ? 'selected' : '' }}>
Kurang
</option>

</select>

</div>

<div class="mb-3">

<label>Pelayanan</label>

<input
type="text"
name="pelayanan"
class="form-control"
value="{{ $survey->pelayanan }}">

</div>

<div class="mb-3">

<label>Kebersihan</label>

<input
type="text"
name="kebersihan"
class="form-control"
value="{{ $survey->kebersihan }}">

</div>

<div class="mb-3">

<label>Ketersediaan Barang</label>

<input
type="text"
name="ketersediaan_barang"
class="form-control"
value="{{ $survey->ketersediaan_barang }}">

</div>

<div class="mb-3">

<label>Pengalaman Belanja</label>

<input
type="text"
name="pengalaman_belanja"
class="form-control"
value="{{ $survey->pengalaman_belanja }}">

</div>

<div class="mb-3">

<label>Kritik dan Saran</label>

<textarea
name="kritik_saran"
class="form-control"
rows="4">{{ $survey->kritik_saran }}</textarea>

</div>

<button
class="btn btn-primary">

Update Survey

</button>

<a
href="/admin/surveys"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

@endsection