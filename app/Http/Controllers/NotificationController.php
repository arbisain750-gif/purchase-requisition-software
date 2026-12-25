<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class NotificationController extends Controller {
    public function index(Request $request) {
        $notes = $request->user()->appNotifications()->with('requisition')->paginate(20);
        $request->user()->appNotifications()->whereNull('read_at')->update(['read_at'=>now()]);
        return view('notifications.index',['notifications'=>$notes]);
    }
}
