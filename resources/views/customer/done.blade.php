@extends('layouts.customer')

@section('content')

<div class="container mt-5">

    <div class="card shadow text-center p-5">

        <h1 class="text-success">

            ✅ Survey Berhasil Dikirim

        </h1>

        <p class="mt-3">

            Terima kasih telah meluangkan waktu untuk mengisi survey
            kepuasan pelanggan Space Mart.

        </p>

        <a
            href="/customer/dashboard"
            class="btn btn-primary">

            Kembali ke Dashboard

        </a>

    </div>

</div>

@endsection