<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class AppNotification extends Model { protected $fillable=['user_id','title','message','requisition_id','read_at'];
 protected $casts=['read_at'=>'datetime'];
 public function user(){return $this->belongsTo(User::class);}
 public function requisition(){return $this->belongsTo(Requisition::class);} }
