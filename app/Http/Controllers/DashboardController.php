<?php
namespace App\Http\Controllers;
use App\Models\Budget; use App\Models\PurchaseOrder; use App\Models\Requisition;
use Illuminate\Http\Request;
class DashboardController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        $stats = [];
        $stats['my_total'] = Requisition::where('requester_id',$user->id)->count();
        $stats['my_pending'] = Requisition::where('requester_id',$user->id)->where('status','pending')->count();
        $stats['pending_for_me'] = 0;
        if ($level = array_search($user->role, [1=>'department_head',2=>'finance_officer',3=>'procurement_officer'], true)) {
            $q = Requisition::where('status','pending')->where('current_level',$level)->where('requester_id','!=',$user->id);
            if ($user->role==='department_head') $q->where('department_id',$user->department_id);
            $stats['pending_for_me'] = $q->count();
        }
        $stats['approved_waiting_po'] = Requisition::where('status','approved')->count();
        $stats['total_requisitions'] = Requisition::count();
        $stats['total_pos'] = PurchaseOrder::count();
        $stats['flagged'] = Requisition::whereHas('anomalyFlag', fn($q)=>$q->where('is_flagged',true))->where('status','pending')->count();
        $budgets = Budget::with('department')->get();
        $recent = Requisition::with(['requester','department'])->latest()->take(8)->get();
        if ($user->role==='employee') $recent = Requisition::with(['requester','department'])->where('requester_id',$user->id)->latest()->take(8)->get();
        return view('dashboard', compact('stats','budgets','recent'));
    }
}
