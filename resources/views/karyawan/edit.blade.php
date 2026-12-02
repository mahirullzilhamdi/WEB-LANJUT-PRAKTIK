@extends('karyawan.layout')

@section('content')

<div class="container mt-5">
    <div class="row justify-content-center align-items-center">
        <div class="card" style="width: 24rem;">

            <div class="card-header">
                Edit Karyawan
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> Terjadi kesalahan input.
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('karyawan.update', $karyawan->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama"
                            class="form-control"
                            value="{{ old('nama', $karyawan->nama) }}">
                    </div>

                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tmp_lahir"
                            class="form-control"
                            value="{{ old('tmp_lahir', $karyawan->tmp_lahir) }}">
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir"
                            class="form-control"
                            value="{{ old('tgl_lahir', $karyawan->tgl_lahir) }}">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat"
                            class="form-control"
                            value="{{ old('alamat', $karyawan->alamat) }}">
                    </div>

                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="text" name="no_hp"
                            class="form-control"
                            value="{{ old('no_hp', $karyawan->no_hp) }}">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('karyawan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection