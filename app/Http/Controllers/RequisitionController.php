<?php
namespace App\Http\Controllers;
use App\Models\Budget; use App\Models\Requisition;
use App\Services\AnomalyService; use App\Services\AuditService; use App\Services\NotifyService;
use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class RequisitionController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        $q = Requisition::with(['requester','department','anomalyFlag'])->latest();
        if ($user->role==='employee') $q->where('requester_id',$user->id);
        if ($user->role==='department_head') $q->where('department_id',$user->department_id);
        if ($request->filled('status')) $q->where('status',$request->status);
        if ($request->filled('search')) $q->where('requisition_number','like','%'.$request->search.'%');
        return view('requisitions.index', ['requisitions'=>$q->paginate(15)->withQueryString()]);
    }
    public function create() { return view('requisitions.form', ['req'=>null,'budgets'=>Budget::with('department')->get()]); }
    public function store(Request $request) {
        $data = $this->validateData($request);
        $req = DB::transaction(function() use ($request,$data) {
            $req = Requisition::create([
                'requisition_number'=>'REQ-'.now()->format('Y').'-'.str_pad((string)(Requisition::count()+1),4,'0',STR_PAD_LEFT),
                'requester_id'=>$request->user()->id,'department_id'=>$request->user()->department_id,
                'category'=>$data['category'],'budget_code'=>$data['budget_code'],'justification'=>$data['justification'],
                'required_by_date'=>$data['required_by_date'] ?? null,'status'=>'draft','total_amount'=>0]);
            $this->saveItems($req,$data['items']);
            return $req;
        });
        AuditService::log('requisition_created',$req);
        if ($request->input('action')==='submit') return $this->submit($request,$req);
        return redirect()->route('requisitions.show',$req)->with('success','Draft saved.');
    }
    public function show(Request $request, Requisition $requisition) {
        $this->authorizeView($request,$requisition);
        $requisition->load(['items','approvals.approver','requester','department','anomalyFlag','purchaseOrder.vendor','budget']);
        return view('requisitions.show', ['req'=>$requisition]);
    }
    public function edit(Request $request, Requisition $requisition) {
        abort_unless($requisition->requester_id===$request->user()->id && in_array($requisition->status,['draft','returned'],true),403);
        $requisition->load('items');
        return view('requisitions.form', ['req'=>$requisition,'budgets'=>Budget::with('department')->get()]);
    }
    public function update(Request $request, Requisition $requisition) {
        abort_unless($requisition->requester_id===$request->user()->id && in_array($requisition->status,['draft','returned'],true),403);
        $data = $this->validateData($request);
        DB::transaction(function() use ($requisition,$data) {
            $requisition->update(['category'=>$data['category'],'budget_code'=>$data['budget_code'],
                'justification'=>$data['justification'],'required_by_date'=>$data['required_by_date'] ?? null]);
            $requisition->items()->delete(); $this->saveItems($requisition,$data['items']);
        });
        AuditService::log('requisition_updated',$requisition);
        if ($request->input('action')==='submit') return $this->submit($request,$requisition);
        return redirect()->route('requisitions.show',$requisition)->with('success','Saved.');
    }
    public function submit(Request $request, Requisition $requisition) {
        abort_unless($requisition->requester_id===$request->user()->id && in_array($requisition->status,['draft','returned'],true),403);
        $budget = Budget::where('budget_code',$requisition->budget_code)->first();
        abort_unless($budget,422,'Unknown budget code.');
        DB::transaction(function() use ($requisition,$budget) {
            $requisition->update(['status'=>'pending','current_level'=>1,
                'over_budget'=>(float)$requisition->total_amount > $budget->remaining()]);
        });
        $requisition->load('items');
        $flag = AnomalyService::check($requisition);
        AuditService::log('requisition_submitted',$requisition, $flag->is_flagged ? 'Anomaly flagged: '.$flag->reason : null);
        NotifyService::toRole('department_head','New requisition pending',
            "{$requisition->requisition_number} is waiting for your approval.", $requisition, $requisition->department_id);
        if ($flag->is_flagged) NotifyService::toRole('finance_officer','Anomaly flagged',
            "{$requisition->requisition_number} was flagged: {$flag->reason}", $requisition);
        return redirect()->route('requisitions.show',$requisition)->with('success','Requisition submitted for approval.');
    }
    public function cancel(Request $request, Requisition $requisition) {
        abort_unless($requisition->requester_id===$request->user()->id && in_array($requisition->status,['draft','returned'],true),403);
        $requisition->update(['status'=>'cancelled','current_level'=>0]);
        AuditService::log('requisition_cancelled',$requisition);
        return redirect()->route('requisitions.index')->with('success','Requisition cancelled.');
    }
    private function validateData(Request $request): array {
        return $request->validate([
            'category'=>'required|string|max:100','budget_code'=>'required|exists:budgets,budget_code',
            'justification'=>'required|string|min:10','required_by_date'=>'nullable|date|after_or_equal:today',
            'items'=>'required|array|min:1','items.*.item_name'=>'required|string|max:150',
            'items.*.description'=>'nullable|string|max:255','items.*.quantity'=>'required|integer|min:1',
            'items.*.unit_price'=>'required|numeric|min:0.01']);
    }
    private function saveItems(Requisition $req, array $items): void {
        $total = 0;
        foreach ($items as $item) {
            $line = $item['quantity'] * $item['unit_price']; $total += $line;
            $req->items()->create(['item_name'=>$item['item_name'],'description'=>$item['description'] ?? null,
                'quantity'=>$item['quantity'],'unit_price'=>$item['unit_price'],'line_total'=>$line]);
        }
        $req->update(['total_amount'=>$total]);
    }
    private function authorizeView(Request $request, Requisition $req): void {
        $u = $request->user();
        $ok = $u->hasRole('administrator','finance_officer','procurement_officer')
            || $req->requester_id===$u->id
            || ($u->role==='department_head' && $req->department_id===$u->department_id);
        abort_unless($ok,403);
    }
}
