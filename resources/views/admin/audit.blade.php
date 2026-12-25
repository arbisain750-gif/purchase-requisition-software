@extends('layouts.app') @section('title','Audit Trail')
@section('content')<h3 class="mb-3">Audit Trail</h3>
<table class="table bg-white"><thead><tr><th>Time</th><th>User</th><th>Action</th><th>Record</th><th>Details</th></tr></thead>
<tbody>@foreach($logs as $l)<tr><td>{{ $l->created_at->format('d M Y H:i') }}</td><td>{{ $l->user->name ?? 'System' }}</td>
<td>{{ $l->action }}</td><td>{{ $l->record_type }} #{{ $l->record_id }}</td><td>{{ $l->details }}</td></tr>@endforeach</tbody></table>
{{ $logs->links() }} @endsection
