@extends('layouts.app') @section('title',$po->po_number)
@section('content')
<div class="d-flex justify-content-between"><h3>{{ $po->po_number }}</h3>
<button class="btn btn-outline-secondary" onclick="window.print()">Print</button></div>
<div class="card mb-3"><div class="card-body"><div class="row">
<div class="col-md-3"><b>Vendor:</b> {{ $po->vendor->name }}<br><small>{{ $po->vendor->email }} · {{ $po->vendor->phone }}</small></div>
<div class="col-md-3"><b>Requisition:</b> {{ $po->requisition->requisition_number }}</div>
<div class="col-md-3"><b>Order Date:</b> {{ $po->order_date->format('d M Y') }}</div>
<div class="col-md-3"><b>Expected Delivery:</b> {{ $po->expected_delivery_date?->format('d M Y') ?? '-' }}<br>
<b>Status:</b> {{ ucfirst($po->status) }}</div></div></div></div>
<table class="table bg-white"><thead><tr><th>Item</th><th>Qty</th><th>Unit Price</th><th>Line Total</th></tr></thead>
<tbody>@foreach($po->requisition->items as $i)<tr><td>{{ $i->item_name }}</td><td>{{ $i->quantity }}</td><td>{{ number_format($i->unit_price,2) }}</td><td>{{ number_format($i->line_total,2) }}</td></tr>@endforeach
<tr><td colspan="3" class="text-end"><b>Total</b></td><td><b>{{ number_format($po->total_amount,2) }}</b></td></tr></tbody></table>
@if($po->status!=='completed')
<form method="POST" action="{{ route('purchase-orders.complete',$po) }}">@csrf
<button class="btn btn-success">Mark Completed</button></form>@endif
@endsection
