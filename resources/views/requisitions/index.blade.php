@extends('layouts.app') @section('title','Requisitions')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Requisitions</h3>
<a class="btn btn-primary" href="{{ route('requisitions.create') }}">New Requisition</a></div>
<form method="GET" class="row g-2 mb-3">
<div class="col-md-3"><input name="search" class="form-control" placeholder="Search number" value="{{ request('search') }}"></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>
@foreach(['draft','pending','returned','rejected','approved','po_created','completed','cancelled'] as $s)
<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select></div>
<div class="col-md-2"><button class="btn btn-secondary">Filter</button></div></form>
@include('requisitions._table')
{{ $requisitions->links() }}
@endsection
