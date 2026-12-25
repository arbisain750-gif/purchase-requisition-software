<?php
namespace App\Services;
use App\Models\AuditLog; use Illuminate\Support\Facades\Auth;
class AuditService {
    public static function log(string $action, $record = null, ?string $details = null): void {
        AuditLog::create(['user_id'=>Auth::id(),'action'=>$action,
            'record_type'=>$record ? class_basename($record) : null,
            'record_id'=>$record?->id,'details'=>$details]);
    }
}
