@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-4">Tambah Absensi</h3>

        {{-- ALERT ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('absensis.store') }}" method="POST">
            @csrf

            {{-- USER --}}
            <div class="mb-3">
                <label class="form-label">Nama User</label>

                @if(auth()->user()->role === 'admin')
                    <select name="user_id" class="form-control" required>
                        <option value="">-- Pilih User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                @endif
            </div>

            {{-- TANGGAL --}}
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            {{-- WAKTU MASUK --}}
            <div class="mb-3">
                <label class="form-label">Waktu Masuk</label>
                <input type="time" name="waktu_masuk" class="form-control">
            </div>

            {{-- WAKTU KELUAR --}}
            <div class="mb-3">
                <label class="form-label">Waktu Keluar</label>
                <input type="time" name="waktu_keluar" class="form-control">
            </div>

            {{-- STATUS --}}
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpha">Alpha</option>
                </select>
            </div>

            {{-- BUTTON --}}
            <button type="submit" class="btn btn-success">
                Simpan
            </button>
            <a href="{{ route('absensis.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
@endsection