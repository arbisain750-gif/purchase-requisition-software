@extends('layouts.app') @section('title','Budgets')
@section('content')<h3 class="mb-3">Department Budgets</h3>
<table class="table bg-white"><thead><tr><th>Department</th><th>Code</th><th>Period</th><th>Allocated</th><th>Committed</th><th>Spent</th><th>Remaining</th><th>Update Allocated</th></tr></thead>
<tbody>@foreach($budgets as $b)<tr><td>{{ $b->department->name }}</td><td>{{ $b->budget_code }}</td><td>{{ $b->period }}</td>
<td>{{ number_format($b->allocated_amount,2) }}</td><td>{{ number_format($b->committed_amount,2) }}</td>
<td>{{ number_format($b->spent_amount,2) }}</td><td><b>{{ number_format($b->remaining(),2) }}</b></td>
<td><form method="POST" action="{{ route('budgets.update',$b) }}" class="d-flex gap-1">@csrf @method('PUT')
<input type="hidden" name="period" value="{{ $b->period }}">
<input type="number" step="0.01" name="allocated_amount" class="form-control form-control-sm" value="{{ $b->allocated_amount }}">
<button class="btn btn-sm btn-primary">Save</button></form></td></tr>@endforeach</tbody></table>
<div class="card"><div class="card-body"><h5>Add Budget</h5>
<form method="POST" action="{{ route('budgets.store') }}" class="row g-2">@csrf
<div class="col-md-3"><select name="department_id" class="form-select">@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
<div class="col-md-2"><input name="budget_code" class="form-control" placeholder="Budget code" required></div>
<div class="col-md-2"><input name="period" class="form-control" placeholder="2026-27" required></div>
<div class="col-md-3"><input type="number" step="0.01" name="allocated_amount" class="form-control" placeholder="Allocated amount" required></div>
<div class="col-md-2"><button class="btn btn-success w-100">Add</button></div></form></div></div>
@endsection
