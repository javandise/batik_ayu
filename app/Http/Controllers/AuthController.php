<?php

declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
final class AuthController extends Controller
{
 public function showLogin(): View { return view('auth.login'); }
 public function showRegister(): View { return view('auth.register'); }
 public function login(Request $request): RedirectResponse { $data=$request->validate(['email'=>'required|email','password'=>'required|string']); if(!Auth::attempt($data,$request->boolean('remember'))){return back()->withErrors(['email'=>'Email atau password salah.'])->onlyInput('email');} $request->session()->regenerate(); $user=$request->user(); return $user->hasRole('admin') ? redirect()->route('admin.dashboard') : redirect()->intended('/'); }
 public function register(Request $request): RedirectResponse { $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:255|unique:users,email','phone'=>'nullable|string|max:40','password'=>'required|string|min:8|confirmed']); $user=User::create($data); $user->assignRole('user'); Auth::login($user); $request->session()->regenerate(); return redirect()->intended('/'); }
 public function logout(Request $request): RedirectResponse { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return to_route('home'); }
}
