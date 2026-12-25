<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class AuditLog extends Model { protected $fillable=['user_id','action','record_type','record_id','details'];
 public function user(){return $this->belongsTo(User::class);} }
