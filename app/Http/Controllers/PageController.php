<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;

class PageController extends Controller
{
    public function home()
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $latestPosts = BlogPost::published()->latest('published_at')->limit(3)->get();
        return view('pages.home', compact('faqs', 'latestPosts'));
    }

    public function about()          { return view('pages.about'); }
    public function privacy()        { return view('pages.privacy-policy'); }
    public function terms()          { return view('pages.terms'); }
    public function shippingPolicy() { return view('pages.shipping-policy'); }
    public function refundPolicy()   { return view('pages.refund-policy'); }
    public function returnPolicy()   { return view('pages.return-policy'); }
    public function cart()           { return view('cart.index'); }
    public function checkout()       { return view('checkout.index'); }
    public function dashboard()      { return view('account.dashboard'); }
    public function profile()        { return view('account.profile'); }
}
