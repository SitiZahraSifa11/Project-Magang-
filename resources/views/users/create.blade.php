@extends('adminlte::page')

@section('title','Tambah User')

@section('content_header')
<h1>Tambah User</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('users.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Role</label>

                <select name="role_id"
                        class="form-control"
                        required>

                    @foreach($roles as $role)

                        <option value="{{ $role->id }}">
                            {{ $role->nama_role }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status"
                        class="form-control">

                    <option value="Aktif">Aktif</option>
                    <option value="Non Aktif">Non Aktif</option>

                </select>

            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('users.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@stop