<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display the transaction page (cashier).
     */
    public function index()
    {
        $products = Product::where('stock', '>', 0)
            ->with('category')
            ->orderBy('name')
            ->get();
        
        return view('transactions.index', compact('products'));
    }

    /**
     * Store a new transaction.
     */
    public function store(StoreTransactionRequest $request)
    {
        DB::beginTransaction();
        
        try {
            // Generate transaction code
            $transactionCode = 'TRX-' . date('Ymd') . '-' . str_pad(
                Transaction::whereDate('transaction_date', today())->count() + 1,
                4,
                '0',
                STR_PAD_LEFT
            );

            // Calculate total
            $totalPrice = 0;
            $items = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Check stock
                if (!$product->isInStock($item['quantity'])) {
                    throw new \Exception("Stok produk {$product->name} tidak mencukupi.");
                }

                $price = $product->selling_price;
                $subtotal = $price * $item['quantity'];
                $totalPrice += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            // Check payment
            if ($request->payment_amount < $totalPrice) {
                throw new \Exception("Jumlah pembayaran tidak mencukupi.");
            }

            $changeAmount = $request->payment_amount - $totalPrice;

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'transaction_code' => $transactionCode,
                'total_price' => $totalPrice,
                'payment_amount' => $request->payment_amount,
                'change_amount' => $changeAmount,
                'transaction_date' => now(),
            ]);

            // Create transaction details and update stock
            foreach ($items as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Decrease stock
                $item['product']->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'transaction' => $transaction->load('transactionDetails.product'),
                'message' => 'Transaksi berhasil disimpan.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Show transaction receipt.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['transactionDetails.product', 'user']);
        return view('transactions.receipt', compact('transaction'));
    }

    /**
     * Print transaction receipt.
     */
    public function print(Transaction $transaction)
    {
        $transaction->load(['transactionDetails.product', 'user']);
        return view('transactions.print', compact('transaction'));
    }

    /**
     * Print transaction receipt (80mm format).
     */
    public function print80mm(Transaction $transaction)
    {
        $transaction->load(['transactionDetails.product', 'user']);
        return view('transactions.print80mm', compact('transaction'));
    }

    /**
     * Get transaction history.
     */
    public function history(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->has('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->paginate(20);
        $users = \App\Models\User::orderBy('name')->get();

        return view('transactions.history', compact('transactions', 'users'));
    }

    /**
     * Delete item from transaction with leader password verification.
     */
    public function deleteItem(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|integer',
                'password' => 'required|string'
            ]);

            // Get all leader kasir (user with role leader_cashier)
            $leaders = \App\Models\User::where('role', 'leader_cashier')->get();

            if ($leaders->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada leader kasir terdaftar di sistem.',
                ], 403);
            }

            // Verify password against any leader kasir
            $passwordVerified = false;
            foreach ($leaders as $leader) {
                if (\Illuminate\Support\Facades\Hash::check($request->password, $leader->password)) {
                    $passwordVerified = true;
                    break;
                }
            }

            if (!$passwordVerified) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password leader kasir salah! Penghapusan item dibatalkan.',
                ], 403);
            }

            // Log activity with proper model_type and model_id
            \App\Models\ActivityLog::create([
                'action' => 'delete_transaction_item',
                'model_type' => 'Product',
                'model_id' => $request->product_id,
                'performed_by' => auth()->id(),
                'meta' => [
                    'description' => 'Menghapus item produk dari keranjang transaksi dengan autorisasi leader kasir',
                    'ip_address' => $request->ip(),
                ],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Item berhasil dihapus dengan autorisasi leader kasir.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
