<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VoucherWebController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::all();
        return view('admin.voucher.index', compact('vouchers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'voucher_name' => 'required|string|max:255',
            'voucher_code' => 'required|string|max:50|unique:vouchers',
            'discount' => 'required|numeric|min:0|max:100',
            'points' => 'required|integer|min:0',
            'usage_period' => 'required|date',
            'max_period' => 'required|date|after_or_equal:usage_period',
            'usage_quota' => 'required|integer|min:1',
            'max_amount' => 'required|numeric|min:0',
        ]);

        Voucher::create($request->all());

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher berhasil ditambahkan');
    }

    public function edit($voucher_code)
    {
        $voucher = Voucher::where('voucher_code', $voucher_code)->firstOrFail();
        return view('admin.voucher.edit', compact('voucher'));
    }

    public function update(Request $request, $voucher_code)
    {
        $voucher = Voucher::where('voucher_code', $voucher_code)->firstOrFail();

        $request->validate([
            'voucher_name' => 'required|string|max:255',
            'discount' => 'required|numeric|min:0|max:100',
            'points' => 'required|integer|min:0',
            'usage_period' => 'required|date',
            'max_period' => 'required|date|after_or_equal:usage_period',
            'usage_quota' => 'required|integer|min:1',
            'max_amount' => 'required|numeric|min:0',
        ]);

        $voucher->update($request->all());

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher berhasil diupdate');
    }

    public function destroy($voucher_code)
    {
        $voucher = Voucher::where('voucher_code', $voucher_code)->firstOrFail();
        $voucher->delete();

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher berhasil dihapus');
    }
}
