<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class AnomalyFlag extends Model { protected $fillable=['requisition_id','score','is_flagged','reason','source','checked_at'];
 protected $casts=['is_flagged'=>'boolean','checked_at'=>'datetime'];
 public function requisition(){return $this->belongsTo(Requisition::class);} }
