@extends('layouts.app') @section('title','Vendors')
@section('content')<h3 class="mb-3">Vendors</h3>
<table class="table bg-white"><thead><tr><th>Name</th><th>Contact</th><th>Email</th><th>Phone</th><th>Address</th><th>Status</th><th></th></tr></thead>
<tbody>@foreach($vendors as $v)<tr><td>{{ $v->name }}</td><td>{{ $v->contact_person }}</td><td>{{ $v->email }}</td><td>{{ $v->phone }}</td><td>{{ $v->address }}</td>
<td>@if($v->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Inactive</span>@endif</td>
<td><form method="POST" action="{{ route('vendors.toggle',$v) }}">@csrf<button class="btn btn-sm btn-outline-secondary">{{ $v->is_active ? 'Deactivate' : 'Activate' }}</button></form></td></tr>@endforeach</tbody></table>
<div class="card"><div class="card-body"><h5>Add Vendor</h5>
<form method="POST" action="{{ route('vendors.store') }}" class="row g-2">@csrf
<div class="col-md-3"><input name="name" class="form-control" placeholder="Name" required></div>
<div class="col-md-2"><input name="contact_person" class="form-control" placeholder="Contact person"></div>
<div class="col-md-2"><input name="email" type="email" class="form-control" placeholder="Email"></div>
<div class="col-md-2"><input name="phone" class="form-control" placeholder="Phone"></div>
<div class="col-md-2"><input name="address" class="form-control" placeholder="Address"></div>
<div class="col-md-1"><button class="btn btn-success w-100">Add</button></div></form></div></div>
@endsection
