@extends('layouts.app')

@section('content')
    <h3>Edit Absensi</h3>

    <form action="{{ route('absensis.update', $absensi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama User</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $absensi->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $absensi->tanggal }}">
        </div>

        <div class="mb-3">
            <label>Waktu Masuk</label>
            <input type="time" name="waktu_masuk" class="form-control" value="{{ $absensi->waktu_masuk }}">
        </div>

        <div class="mb-3">
            <label>Waktu Keluar</label>
            <input type="time" name="waktu_keluar" class="form-control" value="{{ $absensi->waktu_keluar }}">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Hadir" {{ $absensi->status == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="Izin" {{ $absensi->status == 'Izin' ? 'selected' : '' }}>Izin</option>
                <option value="Sakit" {{ $absensi->status == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="Alpha" {{ $absensi->status == 'Alpha' ? 'selected' : '' }}>Alpha</option>
            </select>
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('absensis.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
