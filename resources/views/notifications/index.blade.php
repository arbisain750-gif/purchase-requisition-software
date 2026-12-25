@extends('layouts.app') @section('title','Notifications')
@section('content')<h3 class="mb-3">Notifications</h3>
<div class="list-group">@forelse($notifications as $n)
<div class="list-group-item"><b>{{ $n->title }}</b> <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small><br>
{{ $n->message }}
@if($n->requisition) <a href="{{ route('requisitions.show',$n->requisition) }}">Open requisition</a>@endif</div>
@empty<div class="list-group-item text-muted">No notifications.</div>@endforelse</div>
{{ $notifications->links() }} @endsection
