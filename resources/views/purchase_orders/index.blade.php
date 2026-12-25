@extends('layouts.app') @section('title','Purchase Orders')
@section('content')<h3 class="mb-3">Purchase Orders</h3>
<table class="table bg-white"><thead><tr><th>PO Number</th><th>Requisition</th><th>Vendor</th><th>Total</th><th>Order Date</th><th>Status</th><th></th></tr></thead>
<tbody>@forelse($orders as $po)<tr><td>{{ $po->po_number }}</td><td>{{ $po->requisition->requisition_number }}</td><td>{{ $po->vendor->name }}</td>
<td>{{ number_format($po->total_amount,2) }}</td><td>{{ $po->order_date->format('d M Y') }}</td>
<td><span class="badge bg-secondary">{{ ucfirst($po->status) }}</span></td>
<td><a class="btn btn-sm btn-outline-primary" href="{{ route('purchase-orders.show',$po) }}">View</a></td></tr>
@empty<tr><td colspan="7" class="text-muted">No purchase orders yet.</td></tr>@endforelse</tbody></table>
{{ $orders->links() }} @endsection
