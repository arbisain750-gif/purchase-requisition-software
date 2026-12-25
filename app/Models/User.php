<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable;
    protected $fillable = ['name','email','password','role','department_id','is_active'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean']; }
    public function department() { return $this->belongsTo(Department::class); }
    public function requisitions() { return $this->hasMany(Requisition::class, 'requester_id'); }
    public function appNotifications() { return $this->hasMany(AppNotification::class)->latest(); }
    public function hasRole(string ...$roles): bool { return in_array($this->role, $roles, true); }
    public function roleLabel(): string { return ucwords(str_replace('_',' ', $this->role)); }
}
