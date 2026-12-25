@extends('layouts.app') @section('title','Register')
@section('content')
<div class="container" style="max-width:480px;margin-top:5vh">
<div class="card shadow"><div class="card-body p-4">
<h3 class="text-center mb-1">Purchase Requisition Software</h3>
<p class="text-center text-muted mb-4">Create your account</p>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('register') }}">@csrf
<div class="mb-3"><label class="form-label">Full Name</label>
<input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus></div>
<div class="mb-3"><label class="form-label">Email</label>
<input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Role</label>
<select name="role" class="form-select" required>
<option value="">Select your role</option>
<option value="employee" @selected(old('role')=='employee')>Employee</option>
<option value="department_head" @selected(old('role')=='department_head')>Department Head</option>
<option value="finance_officer" @selected(old('role')=='finance_officer')>Finance Officer</option>
<option value="procurement_officer" @selected(old('role')=='procurement_officer')>Procurement Officer</option>
<option value="administrator" @selected(old('role')=='administrator')>Administrator</option>
</select></div>
<div class="mb-3"><label class="form-label">Department</label>
<select name="department_id" class="form-select">
<option value="">Select department (optional)</option>
@foreach($departments as $department)
<option value="{{ $department->id }}" @selected(old('department_id')==$department->id)>{{ $department->name }}</option>
@endforeach
</select></div>
<div class="mb-3"><label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Confirm Password</label>
<input type="password" name="password_confirmation" class="form-control" required></div>
<button class="btn btn-primary w-100">Register</button></form>
<hr><p class="text-center mb-0">Already have an account? <a href="{{ route('login') }}">Login</a></p>
</div></div></div>
@endsection
