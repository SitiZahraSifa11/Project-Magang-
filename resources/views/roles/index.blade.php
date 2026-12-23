@extends('adminlte::page')

@section('title', 'Role & Permission')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.75rem;">
    <div>
        <h1 class="h4 font-weight-bold mb-1" style="color: var(--text-primary);">Role &amp; Permission</h1>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">
            Atur role dan hak akses setiap modul tanpa mengubah kode.
        </p>
    </div>

    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahRole">
        <i class="fas fa-plus" aria-hidden="true"></i>
        <span>Tambah Role</span>
    </button>
</div>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success" role="alert">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger" role="alert">
    {{ session('error') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger" role="alert">
    <strong>Periksa kembali isian formulir:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title h6 mb-0 font-weight-bold">Daftar Role</h2>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Role</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Jumlah User</th>
                        <th>Hak Akses</th>
                        <th class="text-center" width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                    <tr>
                        <td class="tabular-nums">{{ $loop->iteration }}</td>
                        <td class="font-weight-bold">{{ $role->nama_role }}</td>
                        <td class="text-muted">{{ $role->deskripsi ?: '-' }}</td>
                        <td class="text-center tabular-nums">
                            <span class="badge badge-info">{{ $role->users_count }} User</span>
                        </td>
                        <td>
                            @if($role->nama_role === 'Administrator')
                                <span class="badge badge-primary">Akses Penuh</span>
                            @elseif($role->permissions->isEmpty())
                                <span class="text-muted" style="font-size: 0.8125rem;">Belum ada permission</span>
                            @else
                                <div class="d-flex flex-wrap" style="gap: 0.25rem;">
                                    @foreach($role->permissions as $perm)
                                        <span class="badge badge-secondary" style="background-color: var(--surface-muted); color: var(--text-primary); border: 1px solid var(--border);">
                                            {{ $perm->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center flex-wrap" style="gap: 0.35rem;">
                                <a href="{{ route('roles.edit', $role->id) }}"
                                   class="btn btn-warning btn-sm"
                                   aria-label="Edit role {{ $role->nama_role }}">
                                    <i class="fas fa-edit" aria-hidden="true"></i>
                                </a>

                                @if($role->nama_role !== 'Administrator')
                                <form action="{{ route('roles.destroy', $role->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            aria-label="Hapus role {{ $role->nama_role }}"
                                            onclick="return confirm('Hapus role {{ $role->nama_role }}?')">
                                        <i class="fas fa-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data role. Klik "Tambah Role" untuk membuat role baru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahRole" tabindex="-1" role="dialog" aria-labelledby="modalTambahRoleLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h3 class="modal-title h6 font-weight-bold mb-0" id="modalTambahRoleLabel">
                        Tambah Role Baru
                    </h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="namaRoleBaru">Nama Role</label>
                        <input type="text"
                               id="namaRoleBaru"
                               name="nama_role"
                               class="form-control"
                               value="{{ old('nama_role') }}"
                               placeholder="Contoh: Kasir, Teknisi, Supervisor"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsiRoleBaru">Deskripsi <span class="text-muted font-weight-normal">(opsional)</span></label>
                        <input type="text"
                               id="deskripsiRoleBaru"
                               name="deskripsi"
                               class="form-control"
                               value="{{ old('deskripsi') }}"
                               placeholder="Ringkasan tugas role ini">
                    </div>

                    <div class="form-group mb-0">
                        <label>Pilih Hak Akses (Permission)</label>
                        <div class="row mt-1">
                            @foreach($permissionGroups as $group => $perms)
                            <div class="col-12 col-md-6 mb-3">
                                <div class="p-3" style="border: 1px solid var(--border); border-radius: 12px; background-color: var(--surface-muted);">
                                    <div class="font-weight-bold mb-2" style="font-size: 0.8125rem; color: var(--text-secondary);">
                                        {{ $group }}
                                    </div>
                                    @foreach($perms as $perm)
                                    <div class="custom-control custom-checkbox mb-1">
                                        <input type="checkbox"
                                               class="custom-control-input"
                                               id="new_perm_{{ $perm->id }}"
                                               name="permissions[]"
                                               value="{{ $perm->id }}">
                                        <label class="custom-control-label font-weight-normal" for="new_perm_{{ $perm->id }}">
                                            {{ $perm->name }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save" aria-hidden="true"></i>
                        <span>Simpan Role</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@stop
