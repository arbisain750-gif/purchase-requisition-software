<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class PurchaseOrder extends Model { protected $fillable=['po_number','requisition_id','vendor_id','order_date','expected_delivery_date','total_amount','status'];
 protected $casts=['order_date'=>'date','expected_delivery_date'=>'date'];
 public function requisition(){return $this->belongsTo(Requisition::class);}
 public function vendor(){return $this->belongsTo(Vendor::class);} }
