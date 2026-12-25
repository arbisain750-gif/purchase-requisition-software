<?php
namespace App\Http\Controllers;
use App\Models\Budget; use App\Models\Department; use App\Models\Requisition;
use Illuminate\Http\Request;
class ReportController extends Controller {
    public function index(Request $request) {
        $q = Requisition::with(['requester','department'])->latest();
        if ($request->filled('status')) $q->where('status',$request->status);
        if ($request->filled('department_id')) $q->where('department_id',$request->department_id);
        if ($request->filled('from')) $q->whereDate('created_at','>=',$request->from);
        if ($request->filled('to')) $q->whereDate('created_at','<=',$request->to);
        $byStatus = Requisition::selectRaw('status, COUNT(*) c, SUM(total_amount) s')->groupBy('status')->get();
        return view('reports.index',['requisitions'=>$q->paginate(20)->withQueryString(),'byStatus'=>$byStatus,
            'budgets'=>Budget::with('department')->get(),'departments'=>Department::all()]);
    }
}
