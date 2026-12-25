<?php
namespace App\Http\Controllers;
use App\Models\Approval; use App\Models\Budget; use App\Models\Requisition;
use App\Services\AuditService; use App\Services\NotifyService;
use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class ApprovalController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        $level = array_search($user->role,[1=>'department_head',2=>'finance_officer',3=>'procurement_officer'],true);
        abort_unless($level,403);
        $q = Requisition::with(['requester','department','anomalyFlag'])
            ->where('status','pending')->where('current_level',$level)->where('requester_id','!=',$user->id)->latest();
        if ($user->role==='department_head') $q->where('department_id',$user->department_id);
        return view('approvals.index',['requisitions'=>$q->paginate(15)]);
    }
    public function act(Request $request, Requisition $requisition) {
        $data = $request->validate(['decision'=>'required|in:approved,rejected,returned',
            'comments'=>'nullable|string|max:1000']);
        if (in_array($data['decision'],['rejected','returned'],true) && empty(trim($data['comments'] ?? ''))) {
            return back()->withErrors(['comments'=>'Comments are mandatory for reject/return.']);
        }
        $user = $request->user();
        abort_unless($requisition->status==='pending',422,'This requisition is not pending.');
        abort_if($requisition->requester_id===$user->id,403,'You cannot approve your own requisition.');
        abort_unless(Requisition::levelRole($requisition->current_level)===$user->role,403,'It is not your approval level.');
        if ($user->role==='department_head') abort_unless($requisition->department_id===$user->department_id,403);
        $level = $requisition->current_level;
        DB::transaction(function() use ($requisition,$user,$data,$level) {
            Approval::create(['requisition_id'=>$requisition->id,'level'=>$level,'approver_id'=>$user->id,
                'decision'=>$data['decision'],'comments'=>$data['comments'] ?? null,'decided_at'=>now()]);
            if ($data['decision']==='rejected') $requisition->update(['status'=>'rejected','current_level'=>0]);
            elseif ($data['decision']==='returned') $requisition->update(['status'=>'returned','current_level'=>0]);
            elseif ($level < 3) $requisition->update(['current_level'=>$level+1]);
            else {
                $requisition->update(['status'=>'approved','current_level'=>0]);
                $budget = Budget::where('budget_code',$requisition->budget_code)->first();
                if ($budget) $budget->increment('committed_amount',(float)$requisition->total_amount);
            }
        });
        AuditService::log('approval_'.$data['decision'],$requisition,"Level {$level}");
        NotifyService::send($requisition->requester,'Requisition '.$data['decision'],
            "{$requisition->requisition_number} was {$data['decision']} at level {$level}.", $requisition);
        if ($data['decision']==='approved' && $level < 3) {
            NotifyService::toRole(Requisition::levelRole($level+1),'Requisition pending your approval',
                "{$requisition->requisition_number} is waiting for your approval.", $requisition, $requisition->department_id);
        }
        if ($data['decision']==='approved' && $level===3) {
            NotifyService::toRole('procurement_officer','Approved requisition ready for PO',
                "{$requisition->requisition_number} is approved and ready for a purchase order.", $requisition);
        }
        return redirect()->route('approvals.index')->with('success','Decision recorded.');
    }
}
