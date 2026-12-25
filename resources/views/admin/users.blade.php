@extends('layouts.app') @section('title','Users')
@section('content')<h3 class="mb-3">Users</h3>
<table class="table bg-white"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Status</th><th></th></tr></thead>
<tbody>@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->roleLabel() }}</td><td>{{ $u->department->name ?? '-' }}</td>
<td>@if($u->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Inactive</span>@endif</td>
<td><form method="POST" action="{{ route('admin.users.toggle',$u) }}">@csrf<button class="btn btn-sm btn-outline-secondary">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button></form></td></tr>@endforeach</tbody></table>
<div class="card"><div class="card-body"><h5>Add User</h5>
<form method="POST" action="{{ route('admin.users.store') }}" class="row g-2">@csrf
<div class="col-md-2"><input name="name" class="form-control" placeholder="Name" required></div>
<div class="col-md-2"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
<div class="col-md-2"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
<div class="col-md-2"><select name="role" class="form-select">
@foreach(['employee','department_head','finance_officer','procurement_officer','administrator'] as $r)
<option value="{{ $r }}">{{ ucwords(str_replace('_',' ',$r)) }}</option>@endforeach</select></div>
<div class="col-md-2"><select name="department_id" class="form-select"><option value="">Department</option>
@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
<div class="col-md-2"><button class="btn btn-success w-100">Add User</button></div></form></div></div>
@endsection
