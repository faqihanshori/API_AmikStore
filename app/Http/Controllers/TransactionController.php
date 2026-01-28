<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'game_name' => 'required|string|max:255',
            'game_user_id' => 'required|string|max:255',
            'zone_id' => 'nullable|string|max:255',
            'username' => 'nullable|string|max:255',
            'item_name' => 'required|string|max:255',
            'item_description' => 'nullable|string|max:255',
            'item_quantity' => 'nullable|integer|min:1',
            'item_price' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:0',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'subscribe_promo' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Generate unique transaction code
        $transactionCode = 'TRX-' . strtoupper(Str::random(8)) . '-' . time();

        $transaction = Transaction::create([
            'game_name' => $request->game_name,
            'game_user_id' => $request->game_user_id,
            'zone_id' => $request->zone_id,
            'username' => $request->username ?? 'User-' . $request->game_user_id,
            'item_name' => $request->item_name,
            'item_description' => $request->item_description,
            'item_quantity' => $request->item_quantity ?? 1,
            'item_price' => $request->item_price,
            'payment_method' => $request->payment_method,
            'total_amount' => $request->total_amount,
            'email' => $request->email,
            'phone' => $request->phone,
            'subscribe_promo' => $request->subscribe_promo ?? false,
            'status' => 'pending',
            'transaction_code' => $transactionCode,
            'user_id' => $request->user_id ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction Created Successfully',
            'data' => $transaction
        ], 201);
    }

    public function index()
    {
        $transactions = Transaction::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    public function show($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $transaction
        ]);
    }
}
