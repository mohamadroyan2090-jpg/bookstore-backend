<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Book;
use Midtrans\Config;
use Midtrans\Snap;

class TransactionController extends Controller
{
    public function index()
{
    $user = auth('api')->user();

    if ($user->role === 'admin') {
        $transactions = Transaction::with(['user', 'items.book'])->get();
    } else {
        $transactions = Transaction::with(['user', 'items.book'])
            ->where('customer_id', $user->id)
            ->get();
    }

    return response()->json([
        'success' => true,
        'message' => 'Get all transactions',
        'data' => $transactions
    ]);
}

    public function store(Request $request)
    {
        // Validasi untuk multiple items
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'required|exists:books,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,midtrans',
            'shipping_method' => 'required|in:pickup,delivery',
            'shipping_address' => 'required_if:shipping_method,delivery|nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'data' => $validator->errors()
            ], 422);
        }

        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Hitung total dan cek stok
        $totalAmount = 0;
        $itemsData = [];

        foreach ($request->items as $item) {
            $book = Book::find($item['book_id']);

            if (!$book) {
                return response()->json([
                    'success' => false,
                    'message' => "Book not found: {$item['book_id']}"
                ], 404);
            }

            if ($book->stock < $item['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => "Stock not enough for: {$book->title}"
                ], 400);
            }

            $totalAmount += $book->price * $item['quantity'];
            $itemsData[] = [
                'book' => $book,
                'quantity' => $item['quantity']
            ];
        }

        // Hitung ongkir (1x untuk semua buku)
        $shippingCost = 0;
        $distance = 0;

        if ($request->shipping_method === 'delivery' && $request->latitude && $request->longitude) {
            $storeLat = -8.2186;  // Banyuwangi
            $storeLng = 114.3669;
            $distance = $this->calculateDistance($request->latitude, $request->longitude, $storeLat, $storeLng);
            $shippingCost = $distance * 1000;
            $totalAmount += $shippingCost;
        }

        // Kurangi stok untuk semua buku
        foreach ($itemsData as $itemData) {
            $book = $itemData['book'];
            $book->stock -= $itemData['quantity'];
            $book->save();
        }

        $orderNumber = 'ORD-' . strtoupper(uniqid());

        $paymentStatus = $request->payment_method === 'cash' ? 'paid' : 'pending';

        // Buat 1 transaksi untuk semua item
        $transaction = Transaction::create([
            'order_number' => $orderNumber,
            'customer_id' => $user->id,
            'total_amount' => $totalAmount,
            'payment_method' => $request->payment_method,
            'payment_status' => $paymentStatus,
            'shipping_method' => $request->shipping_method,
            'shipping_address' => $request->shipping_address,
            'shipping_cost' => $shippingCost,
            'distance_km' => $distance,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // Simpan item detail
        foreach ($itemsData as $itemData) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'book_id' => $itemData['book']->id,
                'quantity' => $itemData['quantity'],
                'price' => $itemData['book']->price,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully',
            'data' => $transaction->load('items.book')
        ], 201);
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371;
        $latDiff = deg2rad($lat1 - $lat2);
        $lngDiff = deg2rad($lng1 - $lng2);
        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($lat2)) * cos(deg2rad($lat1)) *
             sin($lngDiff / 2) * sin($lngDiff / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }

        public function show($id)
    {
        $transaction = Transaction::with(['user', 'items.book'])->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        $user = auth('api')->user();

        if ($user->role !== 'admin' && $transaction->customer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail transaction',
            'data' => $transaction
        ]);
    }

        public function myTransactions()
    {
        $user = auth('api')->user();

        $transactions = Transaction::with(['user', 'items.book'])
            ->where('customer_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Get my transactions',
            'data' => $transactions
        ]);
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        $user = auth('api')->user();

        // ADMIN: update payment_status
        if ($user->role === 'admin' && $request->has('payment_status')) {
            $transaction->payment_status = $request->payment_status;
            $transaction->save();
            return response()->json(['success' => true, 'data' => $transaction]);
        }

        // Customer batalkan transaksi
        if ($request->has('payment_status') && $request->payment_status === 'failed') {
            $transaction->payment_status = 'failed';
            $transaction->save();

            // Kembalikan stok untuk semua item
            foreach ($transaction->items as $item) {
                $book = Book::find($item->book_id);
                if ($book) {
                    $book->stock += $item->quantity;
                    $book->save();
                }
            }

            return response()->json(['success' => true, 'message' => 'Transaction cancelled', 'data' => $transaction]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Forbidden'
        ], 403);
    }

    public function destroy($id)
{
    $transaction = Transaction::find($id);

    if (!$transaction) {
        return response()->json([
            'success' => false,
            'message' => 'Transaction not found'
        ], 404);
    }

    // Kembalikan stok untuk semua item
    foreach ($transaction->items as $item) {
        $book = Book::find($item->book_id);
        if ($book) {
            $book->stock += $item->quantity;
            $book->save();
        }
    }

    $transaction->delete();

    return response()->json([
        'success' => true,
        'message' => 'Transaction deleted successfully'
    ]);
}
    public function createPayment($id)
    {
        $transaction = Transaction::with(['items.book'])->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Buat item_details untuk Midtrans
        $itemDetails = [];
        foreach ($transaction->items as $item) {
            $itemDetails[] = [
                'id' => $item->book_id,
                'price' => (int) $item->price,
                'quantity' => $item->quantity,
                'name' => $item->book->title,
            ];
        }

        // Tambahkan ongkir sebagai item terpisah
        if ($transaction->shipping_cost > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => (int) $transaction->shipping_cost,
                'quantity' => 1,
                'name' => 'Biaya Pengiriman',
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $transaction->order_number,
                'gross_amount' => (int) $transaction->total_amount,
            ],
            'customer_details' => [
                'first_name' => auth('api')->user()->name,
                'email' => auth('api')->user()->email,
            ],
            'item_details' => $itemDetails,
            'enabled_payments' => [
                'bca_va',
                'bni_va',
                'bri_va',
                'permata_va',
                'gopay',
                'shopeepay'
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $transaction->snap_token = $snapToken;
        $transaction->save();

        return response()->json([
            'success' => true,
            'snap_token' => $snapToken
        ]);
    }

    public function paymentNotification(Request $request)
    {
        $payload = $request->all();

        \Log::info('MIDTRANS WEBHOOK', $payload);

        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;

        if (!$orderId || !$transactionStatus) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payload'
            ], 400);
        }

        $transaction = Transaction::where('order_number', $orderId)->first();

        if (!$transaction) {
            \Log::warning('Transaction not found', ['order_id' => $orderId]);
            return response()->json([
                'success' => true,
                'message' => 'Ignored'
            ]);
        }

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            $transaction->payment_status = 'paid';
            $transaction->payment_method = 'midtrans';
            $transaction->save();
            \Log::info('PAYMENT SUCCESS', ['order_id' => $orderId]);
        } elseif ($transactionStatus === 'pending') {
            $transaction->payment_status = 'pending';
            $transaction->save();
            \Log::info('PAYMENT PENDING', ['order_id' => $orderId]);
        } else {
            // Kembalikan stok untuk semua item
            foreach ($transaction->items as $item) {
                $book = Book::find($item->book_id);
                if ($book) {
                    $book->stock += $item->quantity;
                    $book->save();
                }
            }
            $transaction->payment_status = 'failed';
            $transaction->save();
            \Log::info('PAYMENT FAILED', ['order_id' => $orderId]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Webhook received'
        ]);
    }
}
