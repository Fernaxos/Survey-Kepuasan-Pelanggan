@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-md-6 mb-4">

        <div class="card card-custom p-4">

            <h5>Total Customer</h5>

            <h1>
                {{ $totalCustomer }}
            </h1>

        </div>

    </div>

    <div class="col-md-6 mb-4">

        <div class="card card-custom p-4">

            <h5>Total Survey</h5>

            <h1>
                {{ $totalSurvey }}
            </h1>

        </div>

    </div>

</div>

<div class="card card-custom p-5">

    <h3>
        🚀 Space Mart Survey Dashboard
    </h3>

    <p class="mt-3">
        Selamat datang di sistem survey customer
        Space Mart.
    </p>

</div>

@endsection