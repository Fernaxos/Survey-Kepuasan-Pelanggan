@extends('layouts.app')

@section('content')

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Hasil Survey Customer</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Customer</th>
                        <th>Promo</th>
                        <th>Pelayanan</th>
                        <th>Kebersihan</th>
                        <th>Pengalaman</th>
                        <th width="220">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($surveys as $survey)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $survey->user->name }}</td>

                        <td>{{ $survey->promo }}</td>

                        <td>{{ $survey->pelayanan }}</td>

                        <td>{{ $survey->kebersihan }}</td>

                        <td>{{ $survey->pengalaman_belanja }}</td>

                        <td>

                            <a
                                href="/admin/surveys/{{ $survey->id }}/edit"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="/admin/surveys/{{ $survey->id }}"
                                method="POST"
                                style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus survey ini?')">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center">
                            Belum ada survey
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection