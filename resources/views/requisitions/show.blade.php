@extends('layouts.app') @section('title',$req->requisition_number)
@section('content')
<h3>{{ $req->requisition_number }}
<span class="badge bg-secondary">{{ $req->statusLabel() }}@if($req->status==='pending') · {{ $req->levelLabel() }}@endif</span>
@if($req->over_budget)<span class="badge bg-warning text-dark">Over Budget</span>@endif
@if($req->anomalyFlag && $req->anomalyFlag->is_flagged)<span class="badge bg-danger">Anomaly Flagged</span>@endif</h3>
@if($req->anomalyFlag && $req->anomalyFlag->is_flagged)
<div class="alert alert-danger">Anomaly score {{ $req->anomalyFlag->score }}/100 ({{ $req->anomalyFlag->source }}): {{ $req->anomalyFlag->reason }}</div>@endif
<div class="card mb-3"><div class="card-body"><div class="row">
<div class="col-md-3"><b>Requester:</b> {{ $req->requester->name }}</div>
<div class="col-md-3"><b>Department:</b> {{ $req->department->name }}</div>
<div class="col-md-3"><b>Category:</b> {{ $req->category }}</div>
<div class="col-md-3"><b>Budget Code:</b> {{ $req->budget_code }}
@if($req->budget)<br><small class="text-muted">Remaining: {{ number_format($req->budget->remaining(),2) }}</small>@endif</div>
<div class="col-12 mt-2"><b>Justification:</b> {{ $req->justification }}</div>
</div></div></div>
<table class="table bg-white"><thead><tr><th>Item</th><th>Description</th><th>Qty</th><th>Unit Price</th><th>Line Total</th></tr></thead>
<tbody>@foreach($req->items as $i)<tr><td>{{ $i->item_name }}</td><td>{{ $i->description }}</td><td>{{ $i->quantity }}</td>
<td>{{ number_format($i->unit_price,2) }}</td><td>{{ number_format($i->line_total,2) }}</td></tr>@endforeach
<tr><td colspan="4" class="text-end"><b>Grand Total</b></td><td><b>{{ number_format($req->total_amount,2) }}</b></td></tr></tbody></table>

@if(auth()->id()===$req->requester_id && in_array($req->status,['draft','returned']))
<a class="btn btn-secondary" href="{{ route('requisitions.edit',$req) }}">Edit</a>
<form method="POST" action="{{ route('requisitions.submit',$req) }}" class="d-inline">@csrf
<button class="btn btn-primary">Submit for Approval</button></form>
<form method="POST" action="{{ route('requisitions.cancel',$req) }}" class="d-inline">@csrf
<button class="btn btn-outline-danger">Cancel</button></form>
@endif
@if($req->status==='approved' && auth()->user()->hasRole('procurement_officer','administrator'))
<a class="btn btn-success" href="{{ route('purchase-orders.create',$req) }}">Create Purchase Order</a>@endif
@if($req->purchaseOrder)
<a class="btn btn-outline-success" href="{{ route('purchase-orders.show',$req->purchaseOrder) }}">View {{ $req->purchaseOrder->po_number }}</a>@endif

@if($req->status==='pending' && auth()->id()!==$req->requester_id && \App\Models\Requisition::levelRole($req->current_level)===auth()->user()->role)
<div class="card mt-4"><div class="card-body"><h5>Your Decision (Level {{ $req->current_level }} — {{ $req->levelLabel() }})</h5>
<form method="POST" action="{{ route('approvals.act',$req) }}">@csrf
<div class="mb-3"><label class="form-label">Comments (mandatory for Reject / Return)</label>
<textarea name="comments" class="form-control" rows="2"></textarea></div>
<button name="decision" value="approved" class="btn btn-success">Approve</button>
<button name="decision" value="returned" class="btn btn-warning">Return</button>
<button name="decision" value="rejected" class="btn btn-danger">Reject</button></form></div></div>
@endif

<h5 class="mt-4">Approval History</h5>
<table class="table bg-white"><thead><tr><th>Level</th><th>Approver</th><th>Decision</th><th>Comments</th><th>Date</th></tr></thead>
<tbody>@forelse($req->approvals as $a)<tr><td>{{ $a->level }}</td><td>{{ $a->approver->name }}</td>
<td>{{ ucfirst($a->decision) }}</td><td>{{ $a->comments }}</td><td>{{ $a->decided_at?->format('d M Y H:i') }}</td></tr>
@empty<tr><td colspan="5" class="text-muted">No decisions yet.</td></tr>@endforelse</tbody></table>
@endsection
