<?php
namespace App\Services;
use App\Models\AnomalyFlag; use App\Models\Requisition;
use Illuminate\Support\Facades\Http; use Illuminate\Support\Facades\Log;
/**
 * Lightweight anomaly detection (SRS FR-6). Tries the Python service first
 * (ANOMALY_SERVICE_URL in .env); if it is unavailable, PHP rules run instead.
 * It only flags for human review - it never approves/rejects or blocks submission.
 */
class AnomalyService {
    public static function check(Requisition $req): AnomalyFlag {
        $payload = self::payload($req);
        $result = null; $source = 'php';
        $url = env('ANOMALY_SERVICE_URL');
        if ($url) {
            try {
                $resp = Http::timeout(2)->post(rtrim($url,'/').'/check', $payload);
                if ($resp->ok()) { $result = $resp->json(); $source = 'python'; }
            } catch (\Throwable $e) { Log::warning('Anomaly service unavailable, PHP fallback used: '.$e->getMessage()); }
        }
        if (!$result) $result = self::rules($req, $payload);
        return AnomalyFlag::create(['requisition_id'=>$req->id,'score'=>(int)($result['score']??0),
            'is_flagged'=>(bool)($result['is_flagged']??false),
            'reason'=>implode('; ', (array)($result['reasons']??[])) ?: null,
            'source'=>$source,'checked_at'=>now()]);
    }
    private static function payload(Requisition $req): array {
        $history = Requisition::where('department_id',$req->department_id)->where('id','!=',$req->id)
            ->whereIn('status',['pending','approved','po_created','completed'])->pluck('total_amount')->map(fn($v)=>(float)$v)->all();
        $recentItems = Requisition::where('requester_id',$req->requester_id)->where('id','!=',$req->id)
            ->where('created_at','>=',now()->subDays(7))->with('items')->get()
            ->flatMap(fn($r)=>$r->items->pluck('item_name'))->map(fn($n)=>strtolower(trim($n)))->all();
        return ['total_amount'=>(float)$req->total_amount,'department_history'=>$history,
            'items'=>$req->items->map(fn($i)=>['item_name'=>$i->item_name,'quantity'=>(int)$i->quantity,'unit_price'=>(float)$i->unit_price])->all(),
            'recent_item_names'=>$recentItems];
    }
    public static function rules(Requisition $req, array $p): array {
        $score = 0; $reasons = [];
        $history = $p['department_history'];
        if (count($history) >= 3) {
            $avg = array_sum($history)/count($history);
            if ($avg > 0 && $p['total_amount'] > 3*$avg) { $score += 40; $reasons[] = 'Amount is more than 3x the department average'; }
        }
        foreach ($p['items'] as $item) {
            if ($item['quantity'] > 1000) { $score += 40; $reasons[] = "Unusually large quantity for {$item['item_name']}"; }
            elseif ($item['quantity'] > 100) { $score += 20; $reasons[] = "Large quantity for {$item['item_name']}"; }
            if (in_array(strtolower(trim($item['item_name'])), $p['recent_item_names'], true)) {
                $score += 30; $reasons[] = "Possible duplicate request for {$item['item_name']} within 7 days";
            }
        }
        if ($p['total_amount'] > 500000) { $score += 20; $reasons[] = 'Very high total amount'; }
        return ['score'=>min($score,100),'is_flagged'=>$score>=40,'reasons'=>$reasons];
    }
}
