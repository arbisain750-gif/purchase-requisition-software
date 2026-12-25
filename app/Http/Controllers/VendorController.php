<?php
namespace App\Http\Controllers;
use App\Models\Vendor; use App\Services\AuditService; use Illuminate\Http\Request;
class VendorController extends Controller {
    public function index() { return view('vendors.index',['vendors'=>Vendor::latest()->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['name'=>'required|string','contact_person'=>'nullable|string','email'=>'nullable|email','phone'=>'nullable|string','address'=>'nullable|string']);
        $v = Vendor::create($data); AuditService::log('vendor_created',$v);
        return back()->with('success','Vendor added.');
    }
    public function toggle(Vendor $vendor) {
        $vendor->update(['is_active'=>!$vendor->is_active]); AuditService::log('vendor_toggled',$vendor);
        return back()->with('success','Vendor status updated.');
    }
}
