<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Approval extends Model { protected $fillable=['requisition_id','level','approver_id','decision','comments','decided_at'];
 protected $casts=['decided_at'=>'datetime'];
 public function requisition(){return $this->belongsTo(Requisition::class);}
 public function approver(){return $this->belongsTo(User::class,'approver_id');} }
