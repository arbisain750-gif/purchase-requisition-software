@extends('layouts.app') @section('title','Pending Approvals')
@section('content')<h3 class="mb-3">Pending My Approval</h3>
@include('requisitions._table') {{ $requisitions->links() }} @endsection
