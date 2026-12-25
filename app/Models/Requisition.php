<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Requisition extends Model {
 protected $fillable=['requisition_number','requester_id','department_id','category','budget_code','justification','required_by_date','total_amount','status','current_level','over_budget'];
 protected $casts=['required_by_date'=>'date','over_budget'=>'boolean'];
 public function requester(){return $this->belongsTo(User::class,'requester_id');}
 public function department(){return $this->belongsTo(Department::class);}
 public function items(){return $this->hasMany(RequisitionItem::class);}
 public function approvals(){return $this->hasMany(Approval::class)->orderBy('id');}
 public function purchaseOrder(){return $this->hasOne(PurchaseOrder::class);}
 public function anomalyFlag(){return $this->hasOne(AnomalyFlag::class)->latestOfMany();}
 public function budget(){return $this->belongsTo(Budget::class,'budget_code','budget_code');}
 public function statusLabel(): string { return ucwords(str_replace('_',' ',$this->status)); }
 public static function levelRole(int $level): ?string { return [1=>'department_head',2=>'finance_officer',3=>'procurement_officer'][$level] ?? null; }
 public function levelLabel(): string { return [0=>'-',1=>'Department Head',2=>'Finance Officer',3=>'Procurement Officer'][$this->current_level] ?? '-'; }
}
