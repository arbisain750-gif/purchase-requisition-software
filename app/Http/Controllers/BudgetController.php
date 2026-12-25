<?php
namespace App\Http\Controllers;
use App\Models\Budget; use App\Models\Department; use App\Services\AuditService;
use Illuminate\Http\Request;
class BudgetController extends Controller {
    public function index() { return view('budgets.index',['budgets'=>Budget::with('department')->get(),'departments'=>Department::all()]); }
    public function store(Request $request) {
        $data = $request->validate(['department_id'=>'required|exists:departments,id','budget_code'=>'required|unique:budgets,budget_code',
            'period'=>'required|string','allocated_amount'=>'required|numeric|min:0']);
        $b = Budget::create($data); AuditService::log('budget_created',$b);
        return back()->with('success','Budget created.');
    }
    public function update(Request $request, Budget $budget) {
        $data = $request->validate(['allocated_amount'=>'required|numeric|min:0','period'=>'required|string']);
        $budget->update($data); AuditService::log('budget_updated',$budget);
        return back()->with('success','Budget updated.');
    }
}
