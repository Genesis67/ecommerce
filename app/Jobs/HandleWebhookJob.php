<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class HandleWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(private array $payload) {}

    public function handle(): void
    {
        $event     = $this->payload['event'] ?? null;
        $data      = $this->payload['data'] ?? [];
        $reference = $data['reference'] ?? null;

        if (! $reference) {
            Log::error('Webhook job: no reference in payload');
            return;
        }

        $order = Order::where('transaction_ref', $reference)->first();

        if (! $order) {
            Log::warning('Webhook job: no order found for reference', [
                'reference' => $reference,
            ]);
            return;
        }

        // ── Idempotency guard ────────────────────────────────────────────
        // The callback may have already processed this order.
        // If it's already paid, do nothing — don't overwrite a good status.
        if ($order->status === 'paid') {
            Log::info('Webhook job: order already paid, skipping', [
                'order_id' => $order->id,
            ]);
            return;
        }

        // ── Update based on event ────────────────────────────────────────
        if ($event === 'charge.success') {
            $order->update([
                'status'  => 'paid',
                'paid_at' => $data['paid_at'] ?? now(),
            ]);

            Log::info('Webhook: payment confirmed', [
                'order_id'  => $order->id,
                'reference' => $reference,
                'channel'   => $data['channel'] ?? 'unknown',
                'amount'    => ($data['amount'] ?? 0) / 100,
            ]);
        }
    }
}