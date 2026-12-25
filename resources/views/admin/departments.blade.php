@extends('layouts.app') @section('title','Departments')
@section('content')<h3 class="mb-3">Departments</h3>
<table class="table bg-white"><thead><tr><th>Name</th><th>Code</th><th>Users</th></tr></thead>
<tbody>@foreach($departments as $d)<tr><td>{{ $d->name }}</td><td>{{ $d->code }}</td><td>{{ $d->users_count }}</td></tr>@endforeach</tbody></table>
<form method="POST" action="{{ route('admin.departments.store') }}" class="row g-2">@csrf
<div class="col-md-4"><input name="name" class="form-control" placeholder="Department name" required></div>
<div class="col-md-3"><input name="code" class="form-control" placeholder="Code" required></div>
<div class="col-md-2"><button class="btn btn-success">Add</button></div></form>
@endsection
