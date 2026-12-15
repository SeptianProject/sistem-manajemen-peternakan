<?php

namespace App\Modules\Commerce\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Actions\PlaceOrderAction;
use App\Modules\Commerce\Http\Requests\CheckoutRequest;
use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\Product;
use App\Modules\Identity\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StorefrontController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->with(['client', 'productionType'])
            ->latest()
            ->paginate(12);

        return view('modules.commerce.storefront.index', [
            'products' => $products,
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
        ]);
        $product = Product::query()
            ->where('is_active', true)
            ->findOrFail($validated['product_id']);
        $cart = $request->session()->get('commerce_cart', ['client_id' => null, 'items' => []]);
        $items = $cart['items'] ?? [];

        if ($items !== [] && (int) $cart['client_id'] !== (int) $product->client_id) {
            throw ValidationException::withMessages([
                'cart' => 'Satu pesanan hanya dapat berisi produk dari satu peternakan.',
            ]);
        }

        $newQuantity = round((float) ($items[$product->id] ?? 0) + (float) $validated['quantity'], 2);

        if ($newQuantity > (float) $product->stock_quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah yang diminta melebihi stok tersedia.',
            ]);
        }

        $items[$product->id] = number_format($newQuantity, 2, '.', '');
        $request->session()->put('commerce_cart', [
            'client_id' => $product->client_id,
            'items' => $items,
        ]);

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function cart(Request $request): View
    {
        $cartItems = $this->cartItems($request->session()->get('commerce_cart', []));

        return view('modules.commerce.storefront.cart', [
            'items' => $cartItems,
            'total' => $cartItems->sum(fn (array $item): float => (float) $item['subtotal']),
            'cartCount' => $this->cartCount($request),
        ]);
    }

    public function removeFromCart(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('commerce_cart', ['client_id' => null, 'items' => []]);
        unset($cart['items'][$product->id]);

        if (($cart['items'] ?? []) === []) {
            $request->session()->forget('commerce_cart');
        } else {
            $request->session()->put('commerce_cart', $cart);
        }

        return redirect()->route('store.cart')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        abort_unless($request->user() === null || $request->user()->role === 'pengepul', 403);

        $cartItems = $this->cartItems($request->session()->get('commerce_cart', []));

        if ($cartItems->isEmpty()) {
            return redirect()->route('store.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        if ($cartItems->contains(fn (array $item): bool => ! $item['available'])) {
            return redirect()->route('store.cart')->withErrors(['cart' => 'Periksa kembali produk dan stok pada keranjang.']);
        }

        return view('modules.commerce.storefront.checkout', [
            'items' => $cartItems,
            'total' => $cartItems->sum(fn (array $item): float => (float) $item['subtotal']),
            'checkoutToken' => Str::uuid()->toString(),
            'buyer' => $request->user(),
        ]);
    }

    public function placeOrder(CheckoutRequest $request, PlaceOrderAction $placeOrder): RedirectResponse
    {
        $order = $placeOrder->handle(
            $request->validated(),
            $request->session()->get('commerce_cart', []),
            $request->user() instanceof User ? $request->user() : null,
        );

        if ($order->payment?->status === 'succeeded') {
            $request->session()->forget('commerce_cart');
        }

        $request->session()->put('commerce_order_access.'.$order->order_number, true);

        return redirect()->route('store.receipt', $order->order_number);
    }

    public function receipt(Request $request, string $orderNumber): View
    {
        $order = Order::query()
            ->with(['client', 'items', 'payment'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();
        $isBuyer = $request->user()?->role === 'pengepul'
            && (int) $order->buyer_user_id === (int) $request->user()?->id;
        $hasSessionAccess = $request->session()->get('commerce_order_access.'.$order->order_number) === true;

        abort_unless($isBuyer || $hasSessionAccess, 404);

        return view('modules.commerce.storefront.receipt', ['order' => $order]);
    }

    /**
     * @param  array{client_id?: int|null, items?: array<string, float|int|string>}  $cart
     * @return Collection<int, array{product: Product, quantity: float, subtotal: string, available: bool}>
     */
    private function cartItems(array $cart): Collection
    {
        $quantities = $cart['items'] ?? [];
        $products = Product::query()
            ->whereIn('id', array_map('intval', array_keys($quantities)))
            ->with('client')
            ->get()
            ->keyBy('id');

        return collect($quantities)
            ->map(function (float|int|string $quantity, string|int $productId) use ($products): ?array {
                $product = $products->get((int) $productId);

                if ($product === null) {
                    return null;
                }

                $quantity = round((float) $quantity, 2);

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => number_format((float) $product->unit_price * $quantity, 2, '.', ''),
                    'available' => $product->is_active && $quantity <= (float) $product->stock_quantity,
                ];
            })
            ->filter()
            ->values();
    }

    private function cartCount(?Request $request = null): int
    {
        $cart = ($request ?? request())->session()->get('commerce_cart', []);

        return array_sum(array_map('intval', $cart['items'] ?? []));
    }
}
