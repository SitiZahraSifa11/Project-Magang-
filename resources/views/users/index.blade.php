@extends('adminlte::page')

@section('title','User Management')

@section('content_header')
<div class="d-flex justify-content-between">
    <h1>User Management</h1>

    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah User
    </a>
</div>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            Daftar User
        </h3>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">

            <thead class="thead-light">

                <tr>

                    <th>No</th>

                    <th>Nama</th>

                    <th>Username</th>

                    <th>Email</th>

                    <th>Role</th>

                    <th>Status</th>

                    <th width="170">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($users as $user)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->username }}</td>

                    <td>{{ $user->email }}</td>

                    <td>

                        <span class="badge badge-info">
                            {{ $user->role->nama_role }}
                        </span>

                    </td>

                    <td>

                        @if($user->status=="Aktif")

                            <span class="badge badge-success">
                                Aktif
                            </span>

                        @else

                            <span class="badge badge-danger">
                                Non Aktif
                            </span>

                        @endif

                    </td>

                    <td>
                        <div class="d-flex flex-wrap" style="gap: 0.35rem;">
                        <a href="{{ route('users.edit',$user->id) }}"
                           class="btn btn-warning btn-sm"
                           aria-label="Edit user {{ $user->name }}">

                            <i class="fas fa-edit" aria-hidden="true"></i>

                        </a>

                        <form action="{{ route('users.destroy',$user->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    aria-label="Hapus user {{ $user->name }}"
                                    onclick="return confirm('Hapus user ini?')">

                                <i class="fas fa-trash" aria-hidden="true"></i>

                            </button>

                        </form>
                        </div>
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada data user. Klik "Tambah User" untuk membuat akun baru.
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>
        </div>
    </div>

</div>

@stop