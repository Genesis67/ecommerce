<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(private PaystackService $paystack)
    {
        //
    }

    /**
     * Show checkout page
     */
    public function showCheckout()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        // Calculate totals
        $subtotal = 0;
        $items = [];
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $itemTotal = $product->price * $item['quantity'];
                $subtotal += $itemTotal;
                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal,
                ];
            }
        }

        $shipping = 0; // You can calculate based on location
        $tax = 0; // Add VAT if needed
        $total = $subtotal + $shipping + $tax;

        return view('shop.checkout', compact('items', 'subtotal', 'shipping', 'tax', 'total'));
    }

    /**
     * Process checkout and initialize payment
     */
     public function processCheckout(Request $request)
    {
        // ── 1. Validate form data ──────────────────────────────────────────────
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string'],
            'state' => ['required', 'string'],
            'postal_code' => ['nullable', 'string'],
        ]);

        // ── 2. Get cart from session ──────────────────────────────────────────
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return back()->withErrors(['error' => 'Your cart is empty.']);
        }

        // ── 3. Calculate totals ──────────────────────────────────────────────
        $subtotal = 0;
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($cart as $id => $item) {
            if (isset($products[$id])) {
                $subtotal += $products[$id]->price * $item['quantity'];
            }
        }

        $shipping = 0; // Calculate based on location
        $tax = 0; // Add tax if needed
        $total = $subtotal + $shipping + $tax;

        // ── 4. Handle User (Registered or Guest) ──────────────────────────────
        $user = null;

        // Check if user is logged in
        if (auth()->check()) {
            // User is logged in - use their account
            $user = auth()->user();
            
            // If logged in user doesn't have a customer profile, create one
            $customer = Customer::firstOrCreate(
                ['email' => $user->email],
                [
                    'name' => $user->name,
                    'phone' => $validated['phone'],
                    'user_id' => $user->id,
                    'address' => [
                        'address' => $validated['address'],
                        'city' => $validated['city'],
                        'state' => $validated['state'],
                        'postal_code' => $validated['postal_code'] ?? null,
                        'country' => 'Nigeria',
                    ],
                ]
            );
        } else {
            // ── GUEST CHECKOUT ──────────────────────────────────────────────
            // Create a user account for the guest
            $user = User::firstOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'password' => bcrypt(Str::random(16)), // Random password
                    'email_verified_at' => now(), // Auto-verify for guest
                ]
            );
            
            // Create customer profile
            $customer = Customer::firstOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'user_id' => $user->id,
                    'address' => [
                        'address' => $validated['address'],
                        'city' => $validated['city'],
                        'state' => $validated['state'],
                        'postal_code' => $validated['postal_code'] ?? null,
                        'country' => 'Nigeria',
                    ],
                ]
            );
            
            // ── Optional: Log the guest user in ────────────────────────────
            // Uncomment if you want to automatically log in guests after checkout
            // auth()->login($user);
        }

        // ── 5. Create the order ──────────────────────────────────────────────
        $order = Order::create([
            'user_id' => $user->id, // ✅ Always has a value now
            'customer_id' => $customer->id,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'tax' => $tax,
            'discount' => 0,
            'total_amount' => $total,
            'currency' => 'NGN',
            'status' => 'pending',
            'payment_status' => 'pending',
            'transaction_ref' => 'PAY-' . strtoupper(Str::random(12)),
            'shipping_address' => [
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'postal_code' => $validated['postal_code'] ?? null,
                'country' => 'Nigeria',
            ],
            'customer_notes' => $request->notes ?? null,
        ]);

        // ── 6. Create order items ────────────────────────────────────────────
        foreach ($cart as $id => $item) {
            if (isset($products[$id])) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $products[$id]->price,
                    'total_price' => $products[$id]->price * $item['quantity'],
                    'product_attributes' => $item['attributes'] ?? null,
                ]);
            }
        }

        // ── 7. Initialize Paystack transaction ──────────────────────────────
        $result = $this->paystack->initializeTransaction([
            'email' => $customer->email,
            'amount' => $order->total_amount,
            'reference' => $order->transaction_ref,
            'currency' => $order->currency,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $customer->name,
        ]);

        if (!$result['success']) {
            // Mark order as failed
            $order->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
            ]);

            return back()->withErrors([
                'payment' => 'Could not connect to payment provider. Please try again.'
            ]);
        }

        // ── 8. Clear cart and redirect to Paystack ──────────────────────────
        Session::forget('cart');
        
        // Store order ID in session for success page
        Session::put('last_order_id', $order->id);

        return redirect()->away($result['payment_url']);
    }


    /**
     * Handle Paystack callback
     */
    public function callback(Request $request)
    {
        $reference = $request->query('reference');

        if (!$reference) {
            return redirect()->route('payment.failed')
                ->withErrors(['payment' => 'Invalid payment reference.']);
        }

        // Find the order by reference
        $order = Order::where('transaction_ref', $reference)->first();

        if (!$order) {
            return redirect()->route('payment.failed')
                ->withErrors(['payment' => 'Order not found.']);
        }

        // If order is already paid, redirect to success
        if ($order->isPaid()) {
            return redirect()->route('payment.success', ['order' => $order->uuid]);
        }

        // If order is cancelled/failed, redirect to failure
        if ($order->status === 'cancelled' || $order->status === 'failed') {
            return redirect()->route('payment.failed')
                ->withErrors(['payment' => 'Payment was not completed.']);
        }

        // Mark as processing
        $order->update(['status' => 'processing']);

        // Dispatch verification job
        \App\Jobs\VerifyPaymentJob::dispatch($order->id, $reference);

        // Redirect to success page
        return redirect()->route('payment.success', ['order' => $order->uuid]);
    }

    /**
     * Payment success page
     */
    public function success(Request $request, $orderUuid)
    {
        $order = Order::with(['customer', 'items.product'])
            ->where('uuid', $orderUuid)
            ->firstOrFail();

        // If order is still pending, show processing state
        $processing = $order->status === 'processing' || $order->status === 'pending';

        return view('shop.success', compact('order', 'processing'));
    }

    /**
     * Payment failed page
     */
    public function failed()
    {
        return view('shop.failed');
    }

    /**
     * Handle Paystack webhook
     */
    public function webhook(Request $request)
    {
        // ── 1. Verify signature ──────────────────────────────
        $signature = $request->header('x-paystack-signature');

        if (!$signature) {
            Log::warning('Webhook received with no signature');
            return response('Unauthorized', 401);
        }

        $rawPayload = $request->getContent();

        if (!$this->paystack->verifyWebhookSignature($rawPayload, $signature)) {
            Log::warning('Webhook signature mismatch', ['ip' => $request->ip()]);
            return response('Unauthorized', 401);
        }

        // ── 2. Process webhook ──────────────────────────────
        $payload = $request->json()->all();
        $event = $payload['event'] ?? null;

        Log::info('Webhook received', ['event' => $event]);

        // Handle charge success
        if ($event === 'charge.success') {
            \App\Jobs\HandleWebhookJob::dispatch($payload);
        }

        return response('OK', 200);
    }
}