<?php

declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\Newsletter;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
final class PageController extends Controller
{
 public function about(): View { return view('pages.about'); }
 public function contact(): View { return view('pages.contact'); }
 public function sizeGuide(): View { return view('pages.size-guide'); }
 public function storeReservation(Request $request): RedirectResponse { $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:255','phone'=>'required|string|max:40','visit_date'=>'required|date','visit_time'=>'required|string|max:30','guests'=>'required|integer|min:1|max:50','message'=>'nullable|string|max:2000']); Reservation::create($data+['user_id'=>$request->user()?->id]); return back()->with('success','Reservasi berhasil dikirim.'); }
 public function subscribe(Request $request): RedirectResponse { Newsletter::firstOrCreate($request->validate(['email'=>'required|email|max:255'])); return back()->with('success','Berhasil berlangganan.'); }
}
