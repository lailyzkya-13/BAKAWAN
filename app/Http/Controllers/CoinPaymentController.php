<?php

namespace App\Http\Controllers;

use App\Models\CoinPackage;
use App\Models\CoinTransaction;
use App\Models\FoodDropPlayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class CoinPaymentController extends Controller
{
    /* ==========================================
       01. KONFIGURASI MIDTRANS
    ========================================== */

    private function configureMidtrans(): void
    {
        Config::$serverKey = config(
            'midtrans.server_key'
        );

        Config::$isProduction = false;

        Config::$isSanitized = true;

        Config::$is3ds = true;

        abort_unless(
            filled(Config::$serverKey),
            503,
            'Layanan pembayaran belum tersedia.'
        );
    }

    /* ==========================================
       02. MENGAMBIL AKUN PEMAIN
    ========================================== */

    private function player(Request $request)
    {
        $player = FoodDropPlayer::find(
            $request->session()->get(
                'food_drop_player_id'
            )
        );

        abort_unless(
            $player,
            401,
            'Silakan masuk ke akun pemain terlebih dahulu.'
        );

        return $player;
    }

    /* ==========================================
       03. MEMERIKSA KEPEMILIKAN TRANSAKSI
    ========================================== */

    private function ownedTransaction(
        Request $request,
        string $orderId
    ) {
        $player = $this->player($request);

        return CoinTransaction::where(
            'order_id',
            $orderId
        )
            ->where('player_id', $player->id)
            ->firstOrFail();
    }

    /* ==========================================
       04. DAFTAR PAKET KOIN
    ========================================== */

    public function packages()
    {
        $packages = CoinPackage::where('active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json($packages);
    }

    /* ==========================================
   05. PILIHAN METODE PEMBAYARAN
========================================== */

    private function paymentMethods(
        string $method
    ): array {
        return match ($method) {

            'qris' => [
                'gopay',
            ],

            'ewallet' => [
                'gopay',
                'shopeepay',
                'dana',
                'ovo',
            ],

            'bank_transfer' => [
                'bca_va',
                'bni_va',
                'bri_va',
                'bsi_va',
                'permata_va',
                'other_va',
                'echannel',
            ],

            default => [
                'gopay',
                'shopeepay',
                'dana',
                'ovo',
                'bca_va',
                'bni_va',
                'bri_va',
                'bsi_va',
                'permata_va',
                'other_va',
                'echannel',
            ],
        };
    }
    /* ==========================================
       06. MEMBUAT TRANSAKSI PEMBAYARAN
    ========================================== */

    public function checkout(Request $request)
    {
        $player = $this->player($request);

        $validated = $request->validate([
            'package_id' => [
                'required',
                'integer',
            ],

            'payment_method' => [
                'nullable',
                'string',
                'in:qris,ewallet,bank_transfer',
            ],
        ]);

        $package = CoinPackage::where(
            'id',
            $validated['package_id']
        )
            ->where('active', true)
            ->firstOrFail();

        $method = $validated['payment_method']
            ?? 'all';

        $amount = (int) $package->price;

        $coins = (int) $package->coins;

        $bonusCoins = (int) (
            $package->bonus_coins ?? 0
        );

        if (
            $amount <= 0 ||
            $coins <= 0 ||
            $bonusCoins < 0
        ) {
            return response()->json([
                'message' =>
                    'Paket koin tidak valid.',
            ], 422);
        }

        $this->configureMidtrans();

        $orderId = 'MSB-' . Str::uuid();

        /*
         * Menyimpan transaksi ke database.
         */

        $transaction = CoinTransaction::create([
            'order_id' => $orderId,

            'player_id' => $player->id,

            'package_id' => $package->id,

            'coins' => $coins,

            'bonus_coins' => $bonusCoins,

            'amount' => $amount,

            'status' => 'pending',

            'is_sandbox' => true,

            'coins_added' => false,
        ]);

        /*
         * Menyiapkan data Midtrans.
         */

        $params = [

            'transaction_details' => [

                'order_id' => $orderId,

                'gross_amount' => $amount,
            ],

            'item_details' => [
                [
                    'id' =>
                        'COIN-' . $package->id,

                    'price' => $amount,

                    'quantity' => 1,

                    'name' => Str::limit(
                        $package->name .
                        ' Misi Satwa Banua',
                        50,
                        ''
                    ),
                ],
            ],

            'enabled_payments' =>
                $this->paymentMethods($method),
        ];

        try {

            $snap = Snap::createTransaction(
                $params
            );

            $transaction->update([
                'snap_token' => $snap->token,

                'redirect_url' =>
                    $snap->redirect_url,
            ]);

            return response()->json([
                'message' =>
                    'Transaksi berhasil dibuat.',

                'order_id' => $orderId,

                'snap_token' => $snap->token,

                'redirect_url' =>
                    $snap->redirect_url,

                'payment_method' => $method,

                'amount' => $amount,

                'coins' => $coins,

                'bonus_coins' => $bonusCoins,

                'status' => 'pending',
            ]);

        } catch (\Throwable $error) {

            report($error);

            $transaction->update([
                'status' => 'checkout_error',
            ]);

            return response()->json([
                'message' =>
                    'Pembayaran belum dapat diproses. Silakan coba kembali.',

                'order_id' => $orderId,

            ], 502);
        }
    }

    /* ==========================================
       07. SINKRONISASI STATUS MIDTRANS
    ========================================== */

    private function synchronize(
        CoinTransaction $transaction
    ) {
        $transaction->refresh();

        if ($transaction->coins_added) {
            return $transaction;
        }

        $this->configureMidtrans();

        $midtrans = Transaction::status(
            $transaction->order_id
        );

        /*
         * Memastikan ID transaksi sesuai.
         */

        if (
            (string) ($midtrans->order_id ?? '') !==
            (string) $transaction->order_id
        ) {
            throw new \RuntimeException(
                'ID transaksi tidak sesuai.'
            );
        }

        /*
         * Memastikan nominal pembayaran sesuai.
         */

        if (
            !isset($midtrans->gross_amount) ||
            !is_numeric($midtrans->gross_amount) ||
            (float) $midtrans->gross_amount !==
            (float) $transaction->amount
        ) {
            throw new \RuntimeException(
                'Nominal pembayaran tidak sesuai.'
            );
        }

        $status = strtolower(
            (string) (
                $midtrans->transaction_status
                ?? 'pending'
            )
        );

        $fraudStatus = strtolower(
            (string) (
                $midtrans->fraud_status ?? ''
            )
        );

        $paymentType =
            $midtrans->payment_type ?? null;

        $transactionId =
            $midtrans->transaction_id ?? null;

        /*
         * Pembayaran dianggap berhasil hanya
         * setelah dikonfirmasi oleh Midtrans.
         */

        $isPaid =
            $status === 'settlement' ||
            (
                $status === 'capture' &&
                $fraudStatus === 'accept'
            );

        return DB::transaction(function () use ($transaction, $status, $paymentType, $transactionId, $isPaid) {

            $current = CoinTransaction::where(
                'id',
                $transaction->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Mencegah saldo koin ditambahkan
             * lebih dari satu kali.
             */

            if ($current->coins_added) {
                return $current;
            }

            /*
             * Pembayaran belum berhasil.
             */

            if (!$isPaid) {

                CoinTransaction::where(
                    'id',
                    $current->id
                )
                    ->where('coins_added', false)
                    ->update([
                        'status' => $status,

                        'payment_type' =>
                            $paymentType,

                        'transaction_id' =>
                            $transactionId,
                    ]);

                return $current->fresh();
            }

            /*
             * Menandai transaksi telah diproses.
             */

            $updated = CoinTransaction::where(
                'id',
                $current->id
            )
                ->where('coins_added', false)
                ->update([
                    'status' => 'paid',

                    'payment_type' =>
                        $paymentType,

                    'transaction_id' =>
                        $transactionId,

                    'coins_added' => true,

                    'paid_at' => now(),

                    'credited_at' => now(),
                ]);

            if (!$updated) {
                return $current->fresh();
            }

            /*
             * Mengambil saldo pemain.
             */

            $player = FoodDropPlayer::where(
                'id',
                $current->player_id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $balanceBefore = (int) $player->coins;

            $totalCoins =
                (int) $current->coins +
                (int) $current->bonus_coins;

            /*
             * Menambahkan saldo koin pemain.
             */

            $player->increment(
                'coins',
                $totalCoins
            );

            $player->refresh();

            $balanceAfter = (int) $player->coins;

            /*
             * Menyimpan perubahan saldo.
             */

            $current->update([
                'balance_before' =>
                    $balanceBefore,

                'balance_after' =>
                    $balanceAfter,
            ]);

            return $current->fresh();

        }, 3);
    }

    /* ==========================================
       08. MEMERIKSA STATUS PEMBAYARAN
    ========================================== */

    public function status(
        Request $request,
        string $orderId
    ) {
        $transaction = $this->ownedTransaction(
            $request,
            $orderId
        );

        try {

            if (
                !$transaction->coins_added &&
                $transaction->status !==
                'checkout_error'
            ) {
                $transaction = $this->synchronize(
                    $transaction
                );
            }

            $player = $transaction->player;

            $isPaid =
                $transaction->status === 'paid' &&
                $transaction->coins_added;

            return response()->json([
                'order_id' =>
                    $transaction->order_id,

                'status' =>
                    $transaction->status,

                'payment_type' =>
                    $transaction->payment_type,

                'amount' =>
                    (int) $transaction->amount,

                'coins' =>
                    (int) $transaction->coins,

                'bonus_coins' =>
                    (int) $transaction->bonus_coins,

                'coins_added' =>
                    (bool) $transaction->coins_added,

                'balance' =>
                    (int) $player->coins,

                'receipt_url' => $isPaid
                    ? route(
                        'food-drop.payment.receipt',
                        $transaction->order_id
                    )
                    : null,

                'support_url' => route(
                    'food-drop.payment.support',
                    $transaction->order_id
                ),
            ]);

        } catch (\Throwable $error) {

            report($error);

            return response()->json([
                'message' =>
                    'Status pembayaran belum dapat diperiksa. Silakan coba kembali.',

            ], 502);
        }
    }

    /* ==========================================
       09. RIWAYAT TRANSAKSI
    ========================================== */

    public function history(Request $request)
    {
        $player = $this->player($request);

        $validated = $request->validate([
            'status' =>
                'nullable|in:all,paid,pending,failed',
        ]);

        $filter = $validated['status'] ?? 'all';

        $query = CoinTransaction::with('package')
            ->where('player_id', $player->id);

        if ($filter === 'paid') {

            $query->where('status', 'paid');

        } elseif ($filter === 'pending') {

            $query->whereIn('status', [
                'pending',
                'authorize',
                'capture',
            ]);

        } elseif ($filter === 'failed') {

            $query->whereIn('status', [
                'failed',
                'failure',
                'deny',
                'cancel',
                'expire',
                'checkout_error',
            ]);
        }

        $transactions = $query
            ->latest('id')
            ->paginate(15);

        $transactions->getCollection()
            ->transform(function ($transaction) {

                $isPaid =
                    $transaction->status === 'paid' &&
                    $transaction->coins_added;

                return [
                    'id' => $transaction->id,

                    'order_id' =>
                        $transaction->order_id,

                    'package_id' =>
                        $transaction->package_id,

                    'package_name' =>
                        $transaction->package->name
                        ?? 'Paket Koin',

                    'package' => [
                        'name' =>
                            $transaction->package->name
                            ?? 'Paket Koin',
                    ],

                    'coins' =>
                        (int) $transaction->coins,

                    'bonus_coins' =>
                        (int) $transaction->bonus_coins,

                    'amount' =>
                        (int) $transaction->amount,

                    'status' =>
                        $transaction->status,

                    'payment_type' =>
                        $transaction->payment_type,

                    'coins_added' =>
                        (bool) $transaction->coins_added,

                    'snap_token' =>
                        $transaction->status === 'pending'
                        ? $transaction->snap_token
                        : null,

                    'redirect_url' =>
                        $transaction->status === 'pending'
                        ? $transaction->redirect_url
                        : null,

                    'created_at' =>
                        $transaction->created_at,

                    'paid_at' =>
                        $transaction->paid_at,

                    'receipt_url' => $isPaid
                        ? route(
                            'food-drop.payment.receipt',
                            $transaction->order_id
                        )
                        : null,

                    'support_url' => route(
                        'food-drop.payment.support',
                        $transaction->order_id
                    ),
                ];
            });

        return response()->json($transactions);
    }

    /* ==========================================
       10. UNDUH SLIP PEMBAYARAN PDF
    ========================================== */

    public function receipt(
        Request $request,
        string $orderId
    ) {
        $transaction = $this->ownedTransaction(
            $request,
            $orderId
        );

        abort_unless(
            $transaction->status === 'paid' &&
            $transaction->coins_added,
            403,
            'Slip pembayaran belum tersedia.'
        );

        $transaction->load([
            'player',
            'package',
        ]);

        $siswa = DB::table('siswa')
            ->where(
                'id',
                $transaction->player->siswa_id
            )
            ->first();

        $pdf = Pdf::loadView(
            'coin-receipt',
            [
                'transaction' => $transaction,

                'siswa' => $siswa,
            ]
        )->setPaper('a5', 'portrait');

        return $pdf->download(
            'Bukti-Pembayaran-' .
            $transaction->order_id .
            '.pdf'
        );
    }

    /* ==========================================
       11. HUBUNGI PENGEMBANG
    ========================================== */

    public function support(
        Request $request,
        string $orderId
    ) {
        $transaction = $this->ownedTransaction(
            $request,
            $orderId
        );

        $transaction->load('package');

        $phone = preg_replace(
            '/[^0-9]/',
            '',
            (string) config(
                'midtrans.support_whatsapp'
            )
        );

        abort_unless(
            preg_match(
                '/^628[0-9]{7,12}$/',
                $phone
            ),
            503,
            'Kontak pengembang belum tersedia.'
        );

        $packageName =
            $transaction->package->name
            ?? 'Paket Koin';

        $amount = 'Rp' . number_format(
            $transaction->amount,
            0,
            ',',
            '.'
        );

        $message =
            "Halo, Pengembang BAKAWAN.\n\n" .
            "Saya membutuhkan bantuan terkait " .
            "pembelian koin Misi Satwa Banua.\n\n" .
            "ID Transaksi: " .
            $transaction->order_id . "\n" .
            "Paket: " .
            $packageName . "\n" .
            "Total Pembayaran: " .
            $amount . "\n" .
            "Status: " .
            strtoupper($transaction->status) .
            "\n\n" .
            "Mohon bantuannya. Terima kasih.";

        return redirect()->away(
            'https://wa.me/' .
            $phone .
            '?text=' .
            rawurlencode($message)
        );
    }
}