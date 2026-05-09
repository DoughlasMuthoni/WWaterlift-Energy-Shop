<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminNewsletterController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::whereNull('unsubscribed_at')->latest('subscribed_at')->paginate(30);
        $total = NewsletterSubscriber::whereNull('unsubscribed_at')->count();
        return view('admin.newsletter.index', compact('subscribers', 'total'));
    }

    public function export(): StreamedResponse
    {
        $subscribers = NewsletterSubscriber::whereNull('unsubscribed_at')->orderBy('subscribed_at')->get();

        return response()->streamDownload(function () use ($subscribers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Email', 'Subscribed At']);
            foreach ($subscribers as $sub) {
                fputcsv($handle, [$sub->email, $sub->subscribed_at]);
            }
            fclose($handle);
        }, 'newsletter-subscribers-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
