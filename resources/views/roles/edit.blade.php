@extends('adminlte::page')

@section('title', 'Edit Role')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.75rem;">
    <div>
        <h1 class="h4 font-weight-bold mb-1" style="color: var(--text-primary);">Edit Role: {{ $role->nama_role }}</h1>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">
            Perbarui informasi role dan hak akses modul.
        </p>
    </div>

    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left" aria-hidden="true"></i>
        <span>Kembali</span>
    </a>
</div>
@stop

@section('content')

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
    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="form-group">
                        <label for="nama_role">Nama Role</label>
                        <input type="text"
                               id="nama_role"
                               name="nama_role"
                               class="form-control"
                               value="{{ old('nama_role', $role->nama_role) }}"
                               {{ $role->nama_role === 'Administrator' ? 'readonly' : 'required' }}>
                        @if($role->nama_role === 'Administrator')
                            <small class="text-muted">Nama role Administrator dikunci dan memiliki akses penuh otomatis.</small>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi <span class="text-muted font-weight-normal">(opsional)</span></label>
                        <input type="text"
                               id="deskripsi"
                               name="deskripsi"
                               class="form-control"
                               value="{{ old('deskripsi', $role->deskripsi) }}">
                    </div>
                </div>
            </div>

            <div class="form-group mb-0 mt-2">
                <label>Hak Akses (Permission)</label>
                <div class="row mt-1">
                    @foreach($permissionGroups as $group => $perms)
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="p-3 h-100" style="border: 1px solid var(--border); border-radius: 12px; background-color: var(--surface-muted);">
                            <div class="font-weight-bold mb-2" style="font-size: 0.8125rem; color: var(--text-secondary);">
                                {{ $group }}
                            </div>
                            @foreach($perms as $perm)
                            @php
                                $checked = $role->nama_role === 'Administrator' || in_array($perm->id, old('permissions', $selectedPermissionIds));
                            @endphp
                            <div class="custom-control custom-checkbox mb-1">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="perm_{{ $perm->id }}"
                                       name="permissions[]"
                                       value="{{ $perm->id }}"
                                       {{ $checked ? 'checked' : '' }}
                                       {{ $role->nama_role === 'Administrator' ? 'disabled' : '' }}>
                                <label class="custom-control-label font-weight-normal" for="perm_{{ $perm->id }}">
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

        <div class="card-footer d-flex justify-content-end" style="gap: 0.5rem;">
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save" aria-hidden="true"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>

@stop
