<?php
namespace App\Services;
use App\Models\AppNotification; use App\Models\Requisition; use App\Models\User;
use Illuminate\Support\Facades\Log; use Illuminate\Support\Facades\Mail;
class NotifyService {
    public static function send(User $user, string $title, string $message, ?Requisition $req = null): void {
        AppNotification::create(['user_id'=>$user->id,'title'=>$title,'message'=>$message,'requisition_id'=>$req?->id]);
        // E-mail is best-effort: failure never blocks the workflow (SRS FR-7).
        try {
            if (config('mail.default') !== 'log' && $user->email) {
                Mail::raw($message, fn($m) => $m->to($user->email)->subject($title));
            }
        } catch (\Throwable $e) { Log::warning('Notification email failed: '.$e->getMessage()); }
    }
    public static function toRole(string $role, string $title, string $message, ?Requisition $req = null, ?int $departmentId = null): void {
        $q = User::where('role',$role)->where('is_active',true);
        if ($departmentId && $role === 'department_head') $q->where('department_id',$departmentId);
        foreach ($q->get() as $u) self::send($u,$title,$message,$req);
    }
}
