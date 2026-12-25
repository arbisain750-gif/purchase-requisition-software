@extends('layouts.app') @section('title', $req ? 'Edit Requisition' : 'New Requisition')
@section('content')
<h3 class="mb-3">{{ $req ? 'Edit' : 'New' }} Requisition</h3>
<form method="POST" action="{{ $req ? route('requisitions.update',$req) : route('requisitions.store') }}">
@csrf @if($req)@method('PUT')@endif
<div class="card mb-3"><div class="card-body"><div class="row g-3">
<div class="col-md-4"><label class="form-label">Category</label>
<input name="category" class="form-control" value="{{ old('category',$req->category ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Budget Code</label>
<select name="budget_code" class="form-select" required><option value="">Select budget</option>
@foreach($budgets as $b)<option value="{{ $b->budget_code }}" @selected(old('budget_code',$req->budget_code ?? '')===$b->budget_code)>
{{ $b->budget_code }} — {{ $b->department->name }} (remaining {{ number_format($b->remaining(),2) }})</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Required By Date</label>
<input type="date" name="required_by_date" class="form-control" value="{{ old('required_by_date', $req && $req->required_by_date ? $req->required_by_date->format('Y-m-d') : '') }}"></div>
<div class="col-12"><label class="form-label">Justification</label>
<textarea name="justification" class="form-control" rows="3" required>{{ old('justification',$req->justification ?? '') }}</textarea></div>
</div></div></div>
<div class="card mb-3"><div class="card-body">
<h5>Items</h5>
<table class="table" id="itemsTable"><thead><tr><th>Item Name</th><th>Description</th><th>Qty</th><th>Unit Price</th><th>Line Total</th><th></th></tr></thead>
<tbody id="itemsBody">
@php($rows = old('items', $req ? $req->items->map(fn($i)=>['item_name'=>$i->item_name,'description'=>$i->description,'quantity'=>$i->quantity,'unit_price'=>$i->unit_price])->all() : [['item_name'=>'','description'=>'','quantity'=>1,'unit_price'=>'']]))
@foreach($rows as $i=>$row)
<tr><td><input name="items[{{ $i }}][item_name]" class="form-control" value="{{ $row['item_name'] }}" required></td>
<td><input name="items[{{ $i }}][description]" class="form-control" value="{{ $row['description'] ?? '' }}"></td>
<td><input type="number" min="1" name="items[{{ $i }}][quantity]" class="form-control qty" value="{{ $row['quantity'] }}" required></td>
<td><input type="number" step="0.01" min="0.01" name="items[{{ $i }}][unit_price]" class="form-control price" value="{{ $row['unit_price'] }}" required></td>
<td class="lineTotal">0.00</td>
<td><button type="button" class="btn btn-sm btn-outline-danger removeRow">×</button></td></tr>
@endforeach</tbody></table>
<button type="button" class="btn btn-outline-secondary btn-sm" id="addRow">+ Add Item</button>
<h5 class="text-end">Grand Total: <span id="grandTotal">0.00</span></h5>
</div></div>
<button name="action" value="draft" class="btn btn-secondary">Save Draft</button>
<button name="action" value="submit" class="btn btn-primary">Submit for Approval</button>
</form>
@endsection
@section('scripts')
<script>
// Vanilla JS: dynamic item rows + live totals (no page reload).
let idx = document.querySelectorAll('#itemsBody tr').length;
function recalc(){ let grand=0;
 document.querySelectorAll('#itemsBody tr').forEach(tr=>{
  const q=parseFloat(tr.querySelector('.qty').value)||0, p=parseFloat(tr.querySelector('.price').value)||0;
  tr.querySelector('.lineTotal').textContent=(q*p).toFixed(2); grand+=q*p; });
 document.getElementById('grandTotal').textContent=grand.toFixed(2); }
document.getElementById('addRow').onclick=()=>{
 const tr=document.createElement('tr');
 tr.innerHTML=`<td><input name="items[${idx}][item_name]" class="form-control" required></td>
 <td><input name="items[${idx}][description]" class="form-control"></td>
 <td><input type="number" min="1" name="items[${idx}][quantity]" class="form-control qty" value="1" required></td>
 <td><input type="number" step="0.01" min="0.01" name="items[${idx}][unit_price]" class="form-control price" required></td>
 <td class="lineTotal">0.00</td><td><button type="button" class="btn btn-sm btn-outline-danger removeRow">×</button></td>`;
 idx++; document.getElementById('itemsBody').appendChild(tr); bind(); };
function bind(){ document.querySelectorAll('.qty,.price').forEach(el=>el.oninput=recalc);
 document.querySelectorAll('.removeRow').forEach(b=>b.onclick=()=>{ if(document.querySelectorAll('#itemsBody tr').length>1){b.closest('tr').remove(); recalc();} }); }
bind(); recalc();
</script>
@endsection
