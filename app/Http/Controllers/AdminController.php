<?php
namespace App\Http\Controllers;
use App\Models\AuditLog; use App\Models\Department; use App\Models\User;
use App\Services\AuditService; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class AdminController extends Controller {
    public function users() { return view('admin.users',['users'=>User::with('department')->get(),'departments'=>Department::all()]); }
    public function storeUser(Request $request) {
        $data = $request->validate(['name'=>'required|string','email'=>'required|email|unique:users,email',
            'password'=>'required|min:6','role'=>'required|in:employee,department_head,finance_officer,procurement_officer,administrator',
            'department_id'=>'nullable|exists:departments,id']);
        $data['password'] = Hash::make($data['password']);
        $u = User::create($data); AuditService::log('user_created',$u,$u->role);
        return back()->with('success','User created.');
    }
    public function toggleUser(User $user) {
        $user->update(['is_active'=>!$user->is_active]); AuditService::log('user_toggled',$user);
        return back()->with('success','User status updated.');
    }
    public function departments() { return view('admin.departments',['departments'=>Department::withCount('users')->get()]); }
    public function storeDepartment(Request $request) {
        $data = $request->validate(['name'=>'required|string','code'=>'required|unique:departments,code']);
        $d = Department::create($data); AuditService::log('department_created',$d);
        return back()->with('success','Department created.');
    }
    public function audit() { return view('admin.audit',['logs'=>AuditLog::with('user')->latest()->paginate(30)]); }
}
