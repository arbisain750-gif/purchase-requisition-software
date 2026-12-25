@extends('layouts.app') @section('title','Reports')
@section('content')<h3 class="mb-3">Reports</h3>
<div class="row"><div class="col-md-5"><h5>Requisitions by Status</h5>
<table class="table bg-white"><thead><tr><th>Status</th><th>Count</th><th>Total Amount</th></tr></thead>
<tbody>@foreach($byStatus as $row)<tr><td>{{ ucwords(str_replace('_',' ',$row->status)) }}</td><td>{{ $row->c }}</td><td>{{ number_format($row->s ?? 0,2) }}</td></tr>@endforeach</tbody></table></div>
<div class="col-md-7"><h5>Department Spending vs Budget</h5>
<table class="table bg-white"><thead><tr><th>Department</th><th>Allocated</th><th>Committed</th><th>Spent</th><th>Remaining</th></tr></thead>
<tbody>@foreach($budgets as $b)<tr><td>{{ $b->department->name }}</td><td>{{ number_format($b->allocated_amount,2) }}</td>
<td>{{ number_format($b->committed_amount,2) }}</td><td>{{ number_format($b->spent_amount,2) }}</td><td>{{ number_format($b->remaining(),2) }}</td></tr>@endforeach</tbody></table></div></div>
<form method="GET" class="row g-2 mb-3">
<div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>
@foreach(['draft','pending','returned','rejected','approved','po_created','completed','cancelled'] as $s)
<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select></div>
<div class="col-md-3"><select name="department_id" class="form-select"><option value="">All departments</option>
@foreach($departments as $d)<option value="{{ $d->id }}" @selected(request('department_id')==$d->id)>{{ $d->name }}</option>@endforeach</select></div>
<div class="col-md-2"><input type="date" name="from" class="form-control" value="{{ request('from') }}"></div>
<div class="col-md-2"><input type="date" name="to" class="form-control" value="{{ request('to') }}"></div>
<div class="col-md-2"><button class="btn btn-secondary w-100">Filter</button>
<button type="button" class="btn btn-outline-secondary w-100 mt-1" onclick="window.print()">Print</button></div></form>
@include('requisitions._table') {{ $requisitions->links() }}
@endsection
