@extends('layouts.app') @section('title','Login')
@section('content')
<div class="container" style="max-width:440px;margin-top:8vh">
<div class="card shadow"><div class="card-body p-4">
<h3 class="text-center mb-1">Purchase Requisition Software</h3>
<p class="text-center text-muted mb-4">Login to your account</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label>
<input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus></div>
<div class="mb-3"><label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required></div>
<button class="btn btn-primary w-100">Login</button></form>
<p class="text-center mt-3 mb-0">New user? <a href="{{ route('register') }}">Register first</a></p>
<hr><p class="small text-muted mb-0">Demo accounts (password: <b>password</b>)<br>
admin@prs.local · employee@prs.local · head@prs.local<br>finance@prs.local · procurement@prs.local</p>
</div></div></div>
@endsection
