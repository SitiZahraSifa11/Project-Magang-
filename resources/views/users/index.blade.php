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

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead class="bg-primary">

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

                        <a href="{{ route('users.edit',$user->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fas fa-edit"></i>

                        </a>

                        <form action="{{ route('users.destroy',$user->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus user ini?')">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center">
                        Belum ada data user
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop