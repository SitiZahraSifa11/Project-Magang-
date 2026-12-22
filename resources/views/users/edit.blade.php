@extends('adminlte::page')

@section('title','Edit User')

@section('content_header')
<h1>Edit User</h1>
@stop

@section('content')

<div class="card">

<div class="card-body">

<form action="{{ route('users.update',$user->id) }}" method="POST">

@csrf
@method('PUT')

<div class="form-group">
<label>Nama</label>

<input
type="text"
name="name"
class="form-control"
value="{{ $user->name }}"
required>

</div>

<div class="form-group">
<label>Username</label>

<input
type="text"
name="username"
class="form-control"
value="{{ $user->username }}"
required>

</div>

<div class="form-group">
<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="{{ $user->email }}"
required>

</div>

<div class="form-group">
<label>Password Baru</label>

<input
type="password"
name="password"
class="form-control">

<small>Kosongkan bila tidak diganti</small>

</div>

<div class="form-group">

<label>Role</label>

<select
name="role_id"
class="form-control">

@foreach($roles as $role)

<option
value="{{ $role->id }}"
{{ $user->role_id==$role->id?'selected':'' }}>

{{ $role->nama_role }}

</option>

@endforeach

</select>

</div>

<div class="form-group">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Aktif"
{{ $user->status=="Aktif"?'selected':'' }}>
Aktif
</option>

<option value="Non Aktif"
{{ $user->status=="Non Aktif"?'selected':'' }}>
Non Aktif
</option>

</select>

</div>

<button class="btn btn-success">

Update

</button>

<a href="{{ route('users.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@stop