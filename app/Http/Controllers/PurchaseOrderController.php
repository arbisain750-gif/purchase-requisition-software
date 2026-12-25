<?php
namespace App\Http\Controllers;
use App\Models\Budget; use App\Models\PurchaseOrder; use App\Models\Requisition; use App\Models\Vendor;
use App\Services\AuditService; use App\Services\NotifyService;
use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class PurchaseOrderController extends Controller {
    public function index() { return view('purchase_orders.index',['orders'=>PurchaseOrder::with(['requisition','vendor'])->latest()->paginate(15)]); }
    public function create(Requisition $requisition) {
        abort_unless($requisition->status==='approved',422,'Only approved requisitions can become purchase orders.');
        abort_if($requisition->purchaseOrder,422,'A purchase order already exists for this requisition.');
        return view('purchase_orders.create',['req'=>$requisition->load('items'),'vendors'=>Vendor::where('is_active',true)->get()]);
    }
    public function store(Request $request, Requisition $requisition) {
        abort_unless($requisition->status==='approved',422,'Only approved requisitions can become purchase orders.');
        abort_if($requisition->purchaseOrder,422,'A purchase order already exists for this requisition.');
        $data = $request->validate(['vendor_id'=>'required|exists:vendors,id','expected_delivery_date'=>'nullable|date|after_or_equal:today']);
        $vendor = Vendor::findOrFail($data['vendor_id']);
        abort_unless($vendor->is_active,422,'This vendor is deactivated.');
        $po = DB::transaction(function() use ($requisition,$data) {
            $po = PurchaseOrder::create(['po_number'=>'PO-'.now()->format('Y').'-'.str_pad((string)(PurchaseOrder::count()+1),4,'0',STR_PAD_LEFT),
                'requisition_id'=>$requisition->id,'vendor_id'=>$data['vendor_id'],'order_date'=>today(),
                'expected_delivery_date'=>$data['expected_delivery_date'] ?? null,'total_amount'=>$requisition->total_amount,'status'=>'created']);
            $requisition->update(['status'=>'po_created']);
            $budget = Budget::where('budget_code',$requisition->budget_code)->first();
            if ($budget) { $budget->decrement('committed_amount',(float)$requisition->total_amount); $budget->increment('spent_amount',(float)$requisition->total_amount); }
            return $po;
        });
        AuditService::log('purchase_order_created',$po);
        NotifyService::send($requisition->requester,'Purchase order created',"{$po->po_number} was created for {$requisition->requisition_number}.",$requisition);
        return redirect()->route('purchase-orders.show',$po)->with('success','Purchase order created.');
    }
    public function show(PurchaseOrder $purchaseOrder) {
        return view('purchase_orders.show',['po'=>$purchaseOrder->load(['requisition.items','vendor'])]);
    }
    public function complete(PurchaseOrder $purchaseOrder) {
        DB::transaction(function() use ($purchaseOrder) {
            $purchaseOrder->update(['status'=>'completed']);
            $purchaseOrder->requisition->update(['status'=>'completed']);
        });
        AuditService::log('purchase_order_completed',$purchaseOrder);
        return back()->with('success','Purchase order marked completed.');
    }
}
