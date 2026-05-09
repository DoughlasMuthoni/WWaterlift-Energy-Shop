<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Attributes\Poll;
use Livewire\Component;

class AdminNotifications extends Component
{
    public int $newOrderCount = 0;
    public array $recentNew = [];
    public bool $showDropdown = false;
    public ?string $lastCheckedAt = null;

    public function mount(): void
    {
        // Mark the last-checked timestamp in the session on first load
        if (!session()->has('admin_notifications_checked_at')) {
            session(['admin_notifications_checked_at' => now()->subMinutes(30)->toISOString()]);
        }
        $this->lastCheckedAt = session('admin_notifications_checked_at');
        $this->loadNew();
    }

    #[Poll('30s')]
    public function refresh(): void
    {
        $this->lastCheckedAt = session('admin_notifications_checked_at');
        $this->loadNew();
    }

    public function markRead(): void
    {
        session(['admin_notifications_checked_at' => now()->toISOString()]);
        $this->lastCheckedAt = now()->toISOString();
        $this->newOrderCount = 0;
        $this->recentNew = [];
        $this->showDropdown = false;
    }

    public function toggleDropdown(): void
    {
        $this->showDropdown = !$this->showDropdown;
    }

    private function loadNew(): void
    {
        $since = $this->lastCheckedAt
            ? \Carbon\Carbon::parse($this->lastCheckedAt)
            : now()->subMinutes(30);

        $orders = Order::where('created_at', '>', $since)
            ->whereIn('status', ['paid', 'pending'])
            ->latest()
            ->limit(5)
            ->get(['id', 'reference', 'customer_name', 'total', 'status', 'created_at']);

        $this->newOrderCount = $orders->count();
        $this->recentNew = $orders->map(fn($o) => [
            'reference'     => $o->reference,
            'customer_name' => $o->customer_name,
            'total'         => 'KES ' . number_format($o->total),
            'status'        => $o->status,
            'time'          => $o->created_at->diffForHumans(),
        ])->toArray();
    }

    public function render()
    {
        return view('livewire.admin-notifications');
    }
}
