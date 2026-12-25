<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class RequisitionItem extends Model { protected $fillable=['requisition_id','item_name','description','quantity','unit_price','line_total'];
 public function requisition(){return $this->belongsTo(Requisition::class);} }
