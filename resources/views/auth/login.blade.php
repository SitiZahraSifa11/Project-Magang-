@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header')
<div class="text-center mb-3">

    <img src="{{ asset('images/maintek.png') }}"
         width="100"
         class="mb-2">

    <h2 class="font-weight-bold text-primary mb-1">
        PAYNET
    </h2>

    <p class="text-muted mb-0">
        Sistem Manajemen Pelanggan Internet
    </p>

</div>
@stop

@section('auth_body')

<form action="{{ route('login') }}" method="POST">

@csrf

<div class="input-group mb-3">

<input
type="email"
name="email"
class="form-control"
placeholder="Email"
required>

<div class="input-group-append">
<span class="input-group-text">
<i class="fas fa-envelope"></i>
</span>
</div>

</div>

<div class="input-group mb-3">

<input
type="password"
name="password"
id="password"
class="form-control"
placeholder="Password"
required>

<div class="input-group-append">

<span
class="input-group-text"
style="cursor:pointer"
onclick="showPassword()">

<i id="eye" class="fas fa-eye"></i>

</span>

</div>

</div>

<div class="row">

<div class="col-6">

<div class="icheck-primary">

<input
type="checkbox"
id="remember"
name="remember">

<label for="remember">
Remember Me
</label>

</div>

</div>

<div class="col-6">

<button
type="submit"
class="btn btn-primary btn-block">

<i class="fas fa-sign-in-alt"></i>

Login

</button>

</div>

</div>

</form>

@stop

@section('auth_footer')

<div class="text-center">

<small class="text-muted">

© {{ date('Y') }} PayNet <br>

PT Maintek Juara Intisolusi

</small>

</div>

@stop

@section('css')

<style>

body{

background:linear-gradient(135deg,#0047AB,#008CFF);

}

.login-box{

width:430px;

}

.card{

border-radius:20px;

box-shadow:0 15px 40px rgba(0,0,0,.25);

}

.card-body{

padding:35px;

}

.btn-primary{

background:linear-gradient(90deg,#0052D4,#00A8FF);

border:none;

border-radius:10px;

font-weight:bold;

transition:.3s;

}

.btn-primary:hover{

transform:translateY(-2px);

box-shadow:0 8px 20px rgba(0,0,0,.2);

}

.form-control{

border-radius:10px;

height:45px;

}

.input-group-text{

border-radius:0 10px 10px 0;

}

</style>

@stop

@section('js')

<script>

function showPassword(){

var x=document.getElementById("password");

var eye=document.getElementById("eye");

if(x.type==="password"){

x.type="text";

eye.classList.remove("fa-eye");

eye.classList.add("fa-eye-slash");

}else{

x.type="password";

eye.classList.remove("fa-eye-slash");

eye.classList.add("fa-eye");

}

}

</script>

@stop