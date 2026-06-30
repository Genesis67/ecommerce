<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\PaystackService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class VerifyPaymentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    public function __construct(private int $orderId, private string $reference)
    {
        //
    }

    public function handle(PaystackService $paystack): void
    {
        $order = Order::find($this->orderId);

        if (!$order) {
            Log::error('VerifyPaymentJob: order not found', ['order_id' => $this->orderId]);
            return;
        }

        // Don't re-verify if already resolved
        if (!in_array($order->status, ['pending', 'processing'])) {
            return;
        }

        $result = $paystack->verifyTransaction($this->reference);

        if (!$result['success']) {
            Log::warning('VerifyPaymentJob: verify call failed, will retry', [
                'reference' => $this->reference,
            ]);
            $this->fail('Paystack verify call failed');
            return;
        }

        // Update order based on verification result
      if ($result['paid']) {
    $order->update([
        'status' => 'processing',   
        'payment_status' => 'paid',
        'payment_method' => $result['channel'] ?? null,
        'paid_at' => $result['paid_at'] ?? now(),
    ]);

} else {
    $order->update([
        'status' => 'cancelled',    
        'payment_status' => 'failed',
    ]);
}
    }
}