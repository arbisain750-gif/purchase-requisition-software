<?php
namespace Database\Seeders;
use App\Models\{Approval,Budget,Department,PurchaseOrder,Requisition,User,Vendor};
use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $it = Department::create(['name'=>'Information Technology','code'=>'IT']);
        $fin = Department::create(['name'=>'Finance','code'=>'FIN']);
        $hr = Department::create(['name'=>'Human Resources','code'=>'HR']);
        $ops = Department::create(['name'=>'Operations','code'=>'OPS']);
        Budget::create(['department_id'=>$it->id,'budget_code'=>'IT-2026','period'=>'2026-27','allocated_amount'=>2000000]);
        Budget::create(['department_id'=>$fin->id,'budget_code'=>'FIN-2026','period'=>'2026-27','allocated_amount'=>1000000]);
        Budget::create(['department_id'=>$hr->id,'budget_code'=>'HR-2026','period'=>'2026-27','allocated_amount'=>800000]);
        Budget::create(['department_id'=>$ops->id,'budget_code'=>'OPS-2026','period'=>'2026-27','allocated_amount'=>1500000]);
        $mk = fn($name,$email,$role,$dept) => User::create(['name'=>$name,'email'=>$email,'password'=>Hash::make('password'),'role'=>$role,'department_id'=>$dept->id]);
        $admin = $mk('System Administrator','admin@prs.local','administrator',$it);
        $employee = $mk('Ali Employee','employee@prs.local','employee',$it);
        $head = $mk('Sara Department Head','head@prs.local','department_head',$it);
        $finance = $mk('Bilal Finance Officer','finance@prs.local','finance_officer',$fin);
        $proc = $mk('Usman Procurement Officer','procurement@prs.local','procurement_officer',$ops);
        $v1 = Vendor::create(['name'=>'Tech Supplies Ltd','contact_person'=>'Ahmed Khan','email'=>'sales@techsupplies.example','phone'=>'0300-1234567','address'=>'Lahore']);
        Vendor::create(['name'=>'Office World','contact_person'=>'Fatima Noor','email'=>'orders@officeworld.example','phone'=>'0321-7654321','address'=>'Karachi']);
        Vendor::create(['name'=>'Furniture House','contact_person'=>'Hassan Raza','email'=>'info@furniturehouse.example','phone'=>'0333-5551234','address'=>'Islamabad']);
        $make = function($num,$status,$level,$items,$just) use ($employee,$it) {
            $total = collect($items)->sum(fn($i)=>$i[1]*$i[2]);
            $r = Requisition::create(['requisition_number'=>$num,'requester_id'=>$employee->id,'department_id'=>$it->id,
                'category'=>'IT Equipment','budget_code'=>'IT-2026','justification'=>$just,
                'required_by_date'=>now()->addDays(14),'total_amount'=>$total,'status'=>$status,'current_level'=>$level]);
            foreach ($items as [$name,$qty,$price]) $r->items()->create(['item_name'=>$name,'quantity'=>$qty,'unit_price'=>$price,'line_total'=>$qty*$price]);
            return $r;
        };
        $make('REQ-2026-0001','draft',0,[['Wireless Mouse',5,2500]],'Replacement mice for the IT lab computers.');
        $make('REQ-2026-0002','pending',1,[['Laptop',2,185000],['Laptop Bag',2,4500]],'Laptops required for two new software developers joining the IT department.');
        $r3 = $make('REQ-2026-0003','pending',2,[['Printer Toner',10,12000]],'Monthly toner stock for department printers.');
        Approval::create(['requisition_id'=>$r3->id,'level'=>1,'approver_id'=>$head->id,'decision'=>'approved','comments'=>'Approved, genuine need.','decided_at'=>now()->subDay()]);
        $r4 = $make('REQ-2026-0004','approved',0,[['Office Chairs',8,22000]],'Ergonomic chairs for the development team workspace.');
        foreach ([[1,$head],[2,$finance],[3,$proc]] as [$lvl,$u]) Approval::create(['requisition_id'=>$r4->id,'level'=>$lvl,'approver_id'=>$u->id,'decision'=>'approved','comments'=>'Approved.','decided_at'=>now()->subDays(2)]);
        Budget::where('budget_code','IT-2026')->first()->increment('committed_amount',(float)$r4->total_amount);
        $r5 = $make('REQ-2026-0005','po_created',0,[['Monitor 24 inch',4,42000]],'Monitors for the new workstations in IT office.');
        foreach ([[1,$head],[2,$finance],[3,$proc]] as [$lvl,$u]) Approval::create(['requisition_id'=>$r5->id,'level'=>$lvl,'approver_id'=>$u->id,'decision'=>'approved','comments'=>'Approved.','decided_at'=>now()->subDays(5)]);
        PurchaseOrder::create(['po_number'=>'PO-2026-0001','requisition_id'=>$r5->id,'vendor_id'=>$v1->id,'order_date'=>today()->subDays(3),'expected_delivery_date'=>today()->addDays(4),'total_amount'=>$r5->total_amount,'status'=>'created']);
        Budget::where('budget_code','IT-2026')->first()->increment('spent_amount',(float)$r5->total_amount);
    }
}
