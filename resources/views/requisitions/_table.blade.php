<table class="table bg-white"><thead><tr><th>Number</th><th>Requester</th><th>Department</th><th>Total</th><th>Status</th><th>Flags</th><th></th></tr></thead>
<tbody>@forelse($requisitions as $r)<tr>
<td>{{ $r->requisition_number }}</td><td>{{ $r->requester->name ?? '' }}</td><td>{{ $r->department->name ?? '' }}</td>
<td>{{ number_format($r->total_amount,2) }}</td>
<td><span class="badge bg-secondary">{{ $r->statusLabel() }}@if($r->status==='pending') · {{ $r->levelLabel() }}@endif</span></td>
<td>@if($r->over_budget)<span class="badge bg-warning text-dark">Over Budget</span>@endif
@if($r->anomalyFlag && $r->anomalyFlag->is_flagged)<span class="badge bg-danger">Anomaly</span>@endif</td>
<td><a class="btn btn-sm btn-outline-primary" href="{{ route('requisitions.show',$r) }}">View</a></td></tr>
@empty<tr><td colspan="7" class="text-muted">No requisitions found.</td></tr>@endforelse</tbody></table>
