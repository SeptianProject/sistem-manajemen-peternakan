<?php

namespace App\Modules\Commerce\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Http\Requests\UpdateOrderStatusRequest;
use App\Modules\Commerce\Models\Order;
use App\Modules\Identity\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(): View
    {
        $owner = $this->owner();
        $orders = Order::query()
            ->where('client_id', $owner->client_id)
            ->with('payment')
            ->latest()
            ->paginate(15);

        return view('modules.commerce.owner.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $owner = $this->owner();
        abort_unless((int) $order->client_id === (int) $owner->client_id, 404);
        $order->load(['items', 'payment', 'buyer']);

        return view('modules.commerce.owner.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $owner = $this->owner();
        abort_unless((int) $order->client_id === (int) $owner->client_id, 404);

        $nextStatuses = [
            'paid' => 'processing',
            'processing' => 'shipped',
            'shipped' => 'completed',
        ];
        $requestedStatus = $request->validated('status');

        if (($nextStatuses[$order->status] ?? null) !== $requestedStatus) {
            throw ValidationException::withMessages([
                'status' => 'Status pesanan hanya dapat dilanjutkan ke tahap berikutnya.',
            ]);
        }

        $order->update(['status' => $requestedStatus]);

        return redirect()->route('owner.store.orders.show', $order)->with('success', 'Status pesanan diperbarui.');
    }

    private function owner(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->role === 'pemilik' && $user->client_id !== null, 403);

        return $user;
    }
}
