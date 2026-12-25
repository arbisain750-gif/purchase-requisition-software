<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Budget extends Model { protected $fillable=['department_id','budget_code','period','allocated_amount','committed_amount','spent_amount'];
 public function department(){return $this->belongsTo(Department::class);}
 public function remaining(): float { return (float)$this->allocated_amount-(float)$this->committed_amount-(float)$this->spent_amount; } }
