<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Purchase Requisition Software')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9}.sidebar{min-height:100vh;background:#1f2a44}.sidebar a{color:#cfd8ea;text-decoration:none;display:block;padding:.55rem 1rem;border-radius:.4rem}.sidebar a:hover{background:#2c3a5e;color:#fff}.stat{font-size:1.8rem;font-weight:700}</style>
</head><body>
@auth
<div class="container-fluid"><div class="row">
<nav class="col-md-2 sidebar p-3">
 <h5 class="text-white mb-1">Purchase Requisition</h5>
 <p class="text-secondary small">{{ auth()->user()->name }}<br>{{ auth()->user()->roleLabel() }}</p>
 <a href="{{ route('dashboard') }}">Dashboard</a>
 <a href="{{ route('requisitions.index') }}">Requisitions</a>
 <a href="{{ route('requisitions.create') }}">New Requisition</a>
 @if(auth()->user()->hasRole('department_head','finance_officer','procurement_officer'))
 <a href="{{ route('approvals.index') }}">Pending Approvals</a>@endif
 @if(auth()->user()->hasRole('finance_officer','administrator'))
 <a href="{{ route('budgets.index') }}">Budgets</a>@endif
 @if(auth()->user()->hasRole('procurement_officer','administrator'))
 <a href="{{ route('vendors.index') }}">Vendors</a>
 <a href="{{ route('purchase-orders.index') }}">Purchase Orders</a>@endif
 @if(!auth()->user()->hasRole('employee'))
 <a href="{{ route('reports.index') }}">Reports</a>@endif
 @if(auth()->user()->hasRole('administrator'))
 <a href="{{ route('admin.users') }}">Users</a>
 <a href="{{ route('admin.departments') }}">Departments</a>
 <a href="{{ route('admin.audit') }}">Audit Trail</a>@endif
 <a href="{{ route('notifications.index') }}">Notifications
 @php($unread = auth()->user()->appNotifications()->whereNull('read_at')->count())
 @if($unread)<span class="badge bg-danger">{{ $unread }}</span>@endif</a>
 <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf
 <button class="btn btn-outline-light btn-sm w-100">Logout</button></form>
</nav>
<main class="col-md-10 p-4">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
@yield('content')
</main></div></div>
@else
@yield('content')
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body></html>
