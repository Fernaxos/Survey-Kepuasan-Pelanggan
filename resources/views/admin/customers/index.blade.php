@extends('layouts.app')

@section('content')

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Data Customer</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th width="220">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($customers as $customer)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $customer->name }}</td>

                        <td>{{ $customer->email }}</td>

                        <td>

                            <a
                                href="/admin/customers/{{ $customer->id }}/edit"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="/admin/customers/{{ $customer->id }}"
                                method="POST"
                                style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus customer ini?')">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4" class="text-center">
                            Belum ada customer
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection