<?php

namespace App\Modules\Commerce\Actions;

use App\Modules\Commerce\Contracts\PaymentGateway;
use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\OrderItem;
use App\Modules\Commerce\Models\Payment;
use App\Modules\Commerce\Models\Product;
use App\Modules\Identity\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlaceOrderAction
{
    public function __construct(private PaymentGateway $paymentGateway) {}

    /**
     * @param  array{checkout_token: string, buyer_name: string, buyer_phone: string, delivery_address: string, payment_method: string, simulation_outcome: string}  $attributes
     * @param  array{client_id?: int|null, items?: array<string, float|int>}  $cart
     */
    public function handle(array $attributes, array $cart, ?User $buyer): Order
    {
        $cartItems = $cart['items'] ?? [];
        $productIds = array_map('intval', array_keys($cartItems));
        sort($productIds);

        return DB::transaction(function () use ($attributes, $cart, $cartItems, $productIds, $buyer): Order {
            $existingOrder = Order::query()
                ->where('checkout_token', $attributes['checkout_token'])
                ->first();

            if ($existingOrder !== null) {
                return $existingOrder->load(['payment', 'items']);
            }

            if ($cartItems === []) {
                throw ValidationException::withMessages(['cart' => 'Keranjang belanja kosong.']);
            }

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($productIds)) {
                throw ValidationException::withMessages(['cart' => 'Sebagian produk sudah tidak tersedia.']);
            }

            $sellerClientId = (int) ($cart['client_id'] ?? 0);
            $subtotalCents = 0;
            $orderLines = [];

            foreach ($cartItems as $productId => $quantity) {
                $product = $products->get((int) $productId);
                $requestedQuantity = round((float) $quantity, 2);

                if ($product === null || ! $product->is_active || (int) $product->client_id !== $sellerClientId) {
                    throw ValidationException::withMessages(['cart' => 'Sebagian produk sudah tidak tersedia.']);
                }

                if ($requestedQuantity <= 0 || $requestedQuantity > (float) $product->stock_quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok '.$product->name.' tidak mencukupi.',
                    ]);
                }

                $quantityHundredths = (int) round($requestedQuantity * 100);
                $unitPriceCents = (int) round((float) $product->unit_price * 100);
                $lineTotalCents = (int) round($unitPriceCents * $quantityHundredths / 100);
                $subtotalCents += $lineTotalCents;
                $orderLines[] = [
                    'product' => $product,
                    'quantity' => number_format($requestedQuantity, 2, '.', ''),
                    'line_total' => number_format($lineTotalCents / 100, 2, '.', ''),
                ];
            }

            $amount = number_format($subtotalCents / 100, 2, '.', '');
            $paymentResult = $this->paymentGateway->simulate(
                $amount,
                $attributes['payment_method'],
                $attributes['simulation_outcome'],
            );
            $isPaid = $paymentResult['status'] === 'succeeded';

            $order = Order::query()->create([
                'order_number' => 'ORD-'.Str::upper(Str::random(12)),
                'checkout_token' => $attributes['checkout_token'],
                'client_id' => $sellerClientId,
                'buyer_user_id' => $buyer?->id,
                'buyer_name' => $attributes['buyer_name'],
                'buyer_phone' => $attributes['buyer_phone'],
                'delivery_address' => $attributes['delivery_address'],
                'subtotal' => $amount,
                'total' => $amount,
                'status' => $isPaid ? 'paid' : 'payment_failed',
            ]);

            foreach ($orderLines as $line) {
                /** @var Product $product */
                $product = $line['product'];

                if ($isPaid) {
                    $product->decrement('stock_quantity', (float) $line['quantity']);
                }

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $product->unit,
                    'quantity' => $line['quantity'],
                    'unit_price' => $product->unit_price,
                    'line_total' => $line['line_total'],
                ]);
            }

            Payment::query()->create([
                'order_id' => $order->id,
                'method' => $attributes['payment_method'],
                'status' => $paymentResult['status'],
                'reference' => $paymentResult['reference'],
                'amount' => $amount,
                'simulated' => true,
                'completed_at' => now(),
            ]);

            return $order->load(['payment', 'items']);
        });
    }
}
