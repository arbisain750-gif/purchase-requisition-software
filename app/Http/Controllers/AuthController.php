<?php
namespace App\Http\Controllers;
use App\Models\Department;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }
    public function showRegister() {
        return view('auth.register', ['departments' => Department::orderBy('name')->get()]);
    }
    public function register(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => ['required', Rule::in(['employee','department_head','finance_officer','procurement_officer','administrator'])],
            'department_id' => 'nullable|exists:departments,id',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $data['is_active'] = true;
        $user = User::create($data);
        AuditService::log('register', $user);
        return redirect()->route('login')->with('success', 'Account created. Please login.');
    }
    public function login(Request $request) {
        $data = $request->validate(['email'=>'required|email','password'=>'required']);
        if (!Auth::attempt($data)) return back()->withErrors(['email'=>'Invalid credentials.'])->onlyInput('email');
        if (!Auth::user()->is_active) { Auth::logout(); return back()->withErrors(['email'=>'Your account is deactivated.']); }
        $request->session()->regenerate();
        AuditService::log('login', Auth::user());
        return redirect()->route('dashboard');
    }
    public function logout(Request $request) {
        AuditService::log('logout', Auth::user());
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
