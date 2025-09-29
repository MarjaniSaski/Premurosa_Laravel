<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VoucherController extends Controller
{
    private $vouchers = [];

    public function index()
    {
        $vouchers = session('vouchers', $this->vouchers);
        return view('admin.voucher.index', compact('vouchers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'voucher_name' => 'required',
            'voucher_code' => 'required',
            'discount' => 'required|numeric',
            'points' => 'required|numeric',
            'usage_period' => 'required',
            'max_period' => 'required',
            'usage_quota' => 'required|integer',
            'max_amount' => 'required|numeric',
        ]);

        $newVoucher = [
            'voucher_name' => $request->voucher_name,
            'voucher_code' => $request->voucher_code,
            'discount' => $request->discount,
            'points' => $request->points,
            'usage_period' => $request->usage_period,
            'max_period' => $request->max_period,
            'usage_quota' => $request->usage_quota,
            'max_amount' => $request->max_amount,
        ];

        // Get existing vouchers from session
        $vouchers = session()->has('vouchers') ? session('vouchers') : $this->vouchers;

        // Ensure vouchers is an array
        if (!is_array($vouchers)) {
            $vouchers = $vouchers->toArray();
        }

        // Filter valid data
        $vouchers = array_filter($vouchers, function ($v) {
            return is_array($v) && isset($v['voucher_code']);
        });

        // Add new voucher
        $vouchers[] = $newVoucher;
        session(['vouchers' => $vouchers]);

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher berhasil ditambahkan');
    }

    public function edit($voucher_code)
    {
        $vouchers = session('vouchers', $this->vouchers);
        
        // Convert to array if it's a Collection
        if (!is_array($vouchers)) {
            $vouchers = collect($vouchers);
        }
        
        $voucher = collect($vouchers)->firstWhere('voucher_code', $voucher_code);

        return view('admin.voucher.edit', compact('voucher'));
    }

    public function update(Request $request, $voucher_code)
    {
        $request->validate([
            'voucher_name' => 'required',
            'discount' => 'required|numeric',
            'points' => 'required|numeric',
            'usage_period' => 'required',
            'max_period' => 'required',
            'usage_quota' => 'required|integer',
            'max_amount' => 'required|numeric',
        ]);

        $vouchers = session('vouchers', $this->vouchers);
        
        // Convert to array if it's a Collection
        if (!is_array($vouchers)) {
            $vouchers = $vouchers->toArray();
        }
        
        foreach ($vouchers as &$voucher) {
            if ($voucher['voucher_code'] == $voucher_code) {
                $voucher['voucher_name'] = $request->voucher_name;
                $voucher['discount'] = $request->discount;
                $voucher['points'] = $request->points;
                $voucher['usage_period'] = $request->usage_period;
                $voucher['max_period'] = $request->max_period;
                $voucher['usage_quota'] = $request->usage_quota;
                $voucher['max_amount'] = $request->max_amount;
                break;
            }
        }

        session(['vouchers' => $vouchers]);
        return redirect()->route('admin.voucher.index')->with('success', 'Voucher berhasil diupdate');
    }

    public function destroy($voucher_code)
    {
        $vouchers = session('vouchers', $this->vouchers);
        
        // Jika $vouchers adalah Collection, konversi ke array
        if (!is_array($vouchers)) {
            // Jika merupakan Collection, gunakan filter collection
            if (method_exists($vouchers, 'filter')) {
                $vouchers = $vouchers->filter(function($v) use ($voucher_code) {
                    return $v['voucher_code'] != $voucher_code;
                })->values()->all(); // values()->all() untuk mengatur ulang indeks array
            } else {
                // Jika bukan Collection dan bukan array, konversi ke array
                $vouchers = (array)$vouchers;
                $vouchers = array_filter($vouchers, function($v) use ($voucher_code) {
                    return $v['voucher_code'] != $voucher_code;
                });
            }
        } else {
            // Jika sudah array, gunakan array_filter
            $vouchers = array_filter($vouchers, function($v) use ($voucher_code) {
                return $v['voucher_code'] != $voucher_code;
            });
        }
        
        session(['vouchers' => $vouchers]);
        return redirect()->route('admin.voucher.index')->with('success', 'Voucher berhasil dihapus');
    }
}
