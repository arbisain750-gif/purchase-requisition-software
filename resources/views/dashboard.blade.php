@extends('layouts.app') @section('title','Dashboard')
@section('content')
<h3 class="mb-4">Dashboard</h3>
<div class="row g-3 mb-4">
 <div class="col-md-3"><div class="card"><div class="card-body"><div class="stat">{{ $stats['my_total'] }}</div>My Requisitions</div></div></div>
 <div class="col-md-3"><div class="card"><div class="card-body"><div class="stat">{{ $stats['my_pending'] }}</div>My Pending</div></div></div>
 <div class="col-md-3"><div class="card"><div class="card-body"><div class="stat">{{ $stats['pending_for_me'] }}</div>Waiting My Approval</div></div></div>
 <div class="col-md-3"><div class="card"><div class="card-body"><div class="stat">{{ $stats['flagged'] }}</div>Anomaly Flagged (Pending)</div></div></div>
 <div class="col-md-3"><div class="card"><div class="card-body"><div class="stat">{{ $stats['approved_waiting_po'] }}</div>Approved, Waiting PO</div></div></div>
 <div class="col-md-3"><div class="card"><div class="card-body"><div class="stat">{{ $stats['total_requisitions'] }}</div>Total Requisitions</div></div></div>
 <div class="col-md-3"><div class="card"><div class="card-body"><div class="stat">{{ $stats['total_pos'] }}</div>Purchase Orders</div></div></div>
</div>
<h5>Department Budgets</h5>
<table class="table table-sm bg-white"><thead><tr><th>Department</th><th>Code</th><th>Allocated</th><th>Committed</th><th>Spent</th><th>Remaining</th></tr></thead>
<tbody>@foreach($budgets as $b)<tr><td>{{ $b->department->name }}</td><td>{{ $b->budget_code }}</td>
<td>{{ number_format($b->allocated_amount,2) }}</td><td>{{ number_format($b->committed_amount,2) }}</td>
<td>{{ number_format($b->spent_amount,2) }}</td><td><b>{{ number_format($b->remaining(),2) }}</b></td></tr>@endforeach</tbody></table>
<h5 class="mt-4">Recent Requisitions</h5>
@include('requisitions._table',['requisitions'=>$recent])
@endsection
