<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ATMController extends Controller
{
    public function index() {
        return view('atm');
    }

    public function withdraw(Request $request) {
        $amount = (int) $request->amount;

        if ($amount % 100 !== 0) {
            return response()->json(['error' => 'Please enter a valid amount (multiples of 100).']);
        }

        $bills = [1000, 500, 200, 100];
        $breakdown = [];

        foreach ($bills as $bill) {
            $count = intdiv($amount, $bill);
            if ($count > 0) {
                $breakdown[] = $count . " bill(s) of ₱" . $bill;
                $amount -= $count * $bill;
            }
        }

        return response()->json(['success' => $breakdown]);
    }
}