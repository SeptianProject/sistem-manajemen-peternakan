<?php

namespace App\Modules\Commerce\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Order;
use App\Modules\Identity\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BuyerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $buyer = $this->buyer();
        $orders = Order::query()
            ->where('buyer_user_id', $buyer->id)
            ->with(['client', 'payment'])
            ->latest()
            ->paginate(15);

        return view('modules.commerce.buyer.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $buyer = $this->buyer();
        abort_unless((int) $order->buyer_user_id === (int) $buyer->id, 404);
        $order->load(['client', 'items', 'payment']);

        return view('modules.commerce.buyer.orders.show', compact('order'));
    }

    private function buyer(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->role === 'pengepul', 403);

        return $user;
    }
}
