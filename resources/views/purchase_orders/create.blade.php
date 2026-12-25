@extends('layouts.app') @section('title','Create Purchase Order')
@section('content')<h3 class="mb-3">Create Purchase Order for {{ $req->requisition_number }}</h3>
<table class="table bg-white"><thead><tr><th>Item</th><th>Qty</th><th>Unit Price</th><th>Line Total</th></tr></thead>
<tbody>@foreach($req->items as $i)<tr><td>{{ $i->item_name }}</td><td>{{ $i->quantity }}</td><td>{{ number_format($i->unit_price,2) }}</td><td>{{ number_format($i->line_total,2) }}</td></tr>@endforeach
<tr><td colspan="3" class="text-end"><b>Total</b></td><td><b>{{ number_format($req->total_amount,2) }}</b></td></tr></tbody></table>
<form method="POST" action="{{ route('purchase-orders.store',$req) }}" class="card"><div class="card-body row g-3">@csrf
<div class="col-md-6"><label class="form-label">Vendor</label>
<select name="vendor_id" class="form-select" required><option value="">Select vendor</option>
@foreach($vendors as $v)<option value="{{ $v->id }}">{{ $v->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Expected Delivery Date</label>
<input type="date" name="expected_delivery_date" class="form-control"></div>
<div class="col-12"><button class="btn btn-success">Generate Purchase Order</button></div>
</div></form> @endsection
