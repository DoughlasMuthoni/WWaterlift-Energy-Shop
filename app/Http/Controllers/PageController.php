<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()      { return view('pages.home'); }
    public function about()     { return view('pages.about'); }
    public function privacy()   { return view('pages.privacy-policy'); }
    public function terms()     { return view('pages.terms'); }
    public function cart()      { return view('cart.index'); }
    public function checkout()  { return view('checkout.index'); }
    public function dashboard() { return view('account.dashboard'); }
    public function profile()   { return view('account.profile'); }
}
