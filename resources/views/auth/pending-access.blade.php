@extends('adminlte::page')

@section('title', 'Menunggu Hak Akses')

@section('content_header')
<h1 class="h4 font-weight-bold mb-0" style="color: var(--text-primary);">Status Akun</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-body">
                <span class="badge badge-warning mb-3">
                    Role: {{ auth()->user()->role->nama_role ?? 'Client' }}
                </span>

                <h2 class="h5 font-weight-bold mb-2">
                    Selamat datang, {{ auth()->user()->name }}
                </h2>

                <p class="text-muted mb-4">
                    Akun Google Anda (<strong>{{ auth()->user()->email }}</strong>) berhasil masuk sebagai
                    <strong>{{ auth()->user()->role->nama_role ?? 'Client' }}</strong>, namun saat ini belum memiliki hak akses modul apa pun.
                    Silakan hubungi Administrator untuk mengatur permission role Anda.
                </p>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
