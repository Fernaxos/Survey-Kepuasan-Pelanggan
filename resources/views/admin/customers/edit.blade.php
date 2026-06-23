@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h3>Edit Customer</h3>
        </div>

        <div class="card-body">

            <form
                action="/admin/customers/{{ $customer->id }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Nama</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ $customer->name }}"
                        required>

                </div>

                <div class="mb-3">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ $customer->email }}"
                        required>

                </div>

                <button
                    type="submit"
                    class="btn btn-primary">

                    Update Customer

                </button>

                <a
                    href="/admin/customers"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection