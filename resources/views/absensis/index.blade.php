@extends('layouts.app')

@section('content')
    <div class="container">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Absensi</h3>
            <a href="{{ route('absensis.create') }}" class="btn btn-success">
                + Tambah Absensi
            </a>
        </div>

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensis as $key => $absen)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $absen->user->name }}</td>
                            <td>{{ $absen->tanggal }}</td>
                            <td>{{ $absen->waktu_masuk ?? '-' }}</td>
                            <td>{{ $absen->waktu_keluar ?? '-' }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $absen->status }}
                                </span>
                            </td>
                            <td>
                                @if(auth()->user()->role === 'admin' || $absen->user_id === auth()->id())
                                    <a href="{{ route('absensis.edit', $absen->id) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('absensis.destroy', $absen->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Data absensi belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection