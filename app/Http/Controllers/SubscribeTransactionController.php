<?php

namespace App\Http\Controllers;

use App\Models\SubscribeTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscribeTransactionController extends Controller
{
    /**
     * Tampilkan daftar semua transaksi berlangganan.
     */
    public function index()
    {
        $transactions = SubscribeTransaction::with(['user'])->orderByDesc('id')->get();
        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Tampilkan detail satu transaksi berlangganan.
     */
    public function show(SubscribeTransaction $subscribeTransaction)
    {
        return view('admin.transactions.show', compact('subscribeTransaction'));
    }

    /**
     * Update status transaksi (misal: menandai sebagai dibayar).
     */
    public function update(Request $request, SubscribeTransaction $subscribeTransaction)
    {
        DB::transaction(function () use ($subscribeTransaction) {
            $subscribeTransaction->update([
                'is_paid' => true,
                'subscription_start_date' => Carbon::now()
            ]);
        });

        return redirect()->route('admin.subscribe_transactions.show', $subscribeTransaction);  
    }

    // Fungsi create, store, edit, dan destroy belum digunakan:
    public function create() {}
    public function store(Request $request) {}
    public function edit(SubscribeTransaction $subscribeTransaction) {}
    public function destroy(SubscribeTransaction $subscribeTransaction) {}
}