<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Carbon\Carbon;

class VoucherAPIController extends Controller
{
    /**
     * Display a listing of vouchers.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $vouchers = Voucher::all();
        return response()->json([
            'success' => true,
            'data' => $vouchers
        ]);
    }

    /**
     * Store a newly created voucher.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Convert dates for validation
        $usage_period = Carbon::parse($request->usage_period);
        $max_period = Carbon::parse($request->max_period);
        $now = Carbon::now();

        // Validate request
        $validated = $request->validate([
            'voucher_name' => 'required|string|max:255',
            'voucher_code' => 'required|string|max:50|unique:vouchers',
            'discount' => 'required|numeric|min:0|max:100',
            'points' => 'required|integer|min:0',
            'usage_period' => 'required|date',
            'max_period' => 'required|date',
            'usage_quota' => 'required|integer|min:1',
            'max_amount' => 'required|numeric|min:0',
        ]);

        // Custom validation for dates
        if ($usage_period->lt($now)) {
            return response()->json([
                'success' => false,
                'message' => 'Periode penggunaan tidak boleh tanggal yang sudah lewat',
                'errors' => ['usage_period' => ['Periode penggunaan tidak boleh tanggal yang sudah lewat']]
            ], 422);
        }

        if ($max_period->lt($usage_period)) {
            return response()->json([
                'success' => false,
                'message' => 'Batas pemakaian tidak boleh kurang dari masa pemakaian',
                'errors' => ['max_period' => ['Batas pemakaian tidak boleh kurang dari masa pemakaian']]
            ], 422);
        }

        // Create voucher
        $voucher = Voucher::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Voucher berhasil ditambahkan',
            'data' => $voucher
        ], 201);
    }

    /**
     * Display the specified voucher.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Determine if we're looking up by ID or voucher code
        $voucher = is_numeric($id) 
            ? Voucher::find($id) 
            : Voucher::where('voucher_code', $id)->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $voucher
        ]);
    }

    /**
     * Update the specified voucher.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Find voucher by ID or voucher code
        $voucher = is_numeric($id) 
            ? Voucher::find($id) 
            : Voucher::where('voucher_code', $id)->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher tidak ditemukan',
            ], 404);
        }

        // Convert dates for validation
        $usage_period = Carbon::parse($request->usage_period);
        $max_period = Carbon::parse($request->max_period);
        $now = Carbon::now();

        // Validate request
        $validated = $request->validate([
            'voucher_name' => 'sometimes|required|string|max:255',
            'discount' => 'sometimes|required|numeric|min:0|max:100',
            'points' => 'sometimes|required|integer|min:0',
            'usage_period' => 'sometimes|required|date',
            'max_period' => 'sometimes|required|date',
            'usage_quota' => 'sometimes|required|integer|min:1',
            'max_amount' => 'sometimes|required|numeric|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        // Custom validation for dates
        if (isset($validated['usage_period']) && Carbon::parse($validated['usage_period'])->lt($now)) {
            return response()->json([
                'success' => false,
                'message' => 'Periode penggunaan tidak boleh tanggal yang sudah lewat',
                'errors' => ['usage_period' => ['Periode penggunaan tidak boleh tanggal yang sudah lewat']]
            ], 422);
        }

        if (isset($validated['usage_period']) && isset($validated['max_period']) && 
            Carbon::parse($validated['max_period'])->lt(Carbon::parse($validated['usage_period']))) {
            return response()->json([
                'success' => false,
                'message' => 'Batas pemakaian tidak boleh kurang dari masa pemakaian',
                'errors' => ['max_period' => ['Batas pemakaian tidak boleh kurang dari masa pemakaian']]
            ], 422);
        } else if (isset($validated['usage_period']) && !isset($validated['max_period'])) {
            if (Carbon::parse($voucher->max_period)->lt(Carbon::parse($validated['usage_period']))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Batas pemakaian tidak boleh kurang dari masa pemakaian',
                    'errors' => ['max_period' => ['Batas pemakaian tidak boleh kurang dari masa pemakaian']]
                ], 422);
            }
        } else if (!isset($validated['usage_period']) && isset($validated['max_period'])) {
            if (Carbon::parse($validated['max_period'])->lt(Carbon::parse($voucher->usage_period))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Batas pemakaian tidak boleh kurang dari masa pemakaian',
                    'errors' => ['max_period' => ['Batas pemakaian tidak boleh kurang dari masa pemakaian']]
                ], 422);
            }
        }

        // Update voucher
        $voucher->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Voucher berhasil diupdate',
            'data' => $voucher
        ]);
    }

    /**
     * Remove the specified voucher.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Find voucher by ID or voucher code
        $voucher = is_numeric($id) 
            ? Voucher::find($id) 
            : Voucher::where('voucher_code', $id)->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher tidak ditemukan',
            ], 404);
        }

        // Delete voucher
        $voucher->delete();

        return response()->json([
            'success' => true,
            'message' => 'Voucher berhasil dihapus'
        ]);
    }

    /**
     * Validate if a voucher can be used
     *
     * @param  string  $voucher_code
     * @return \Illuminate\Http\Response
     */
    public function validateVoucher($voucher_code)
    {
        $voucher = Voucher::where('voucher_code', $voucher_code)->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher tidak ditemukan',
                'is_valid' => false
            ], 404);
        }

        $now = Carbon::now();
        $isValid = true;
        $reasons = [];

        // Check if voucher is active
        if (!$voucher->is_active) {
            $isValid = false;
            $reasons[] = 'Voucher tidak aktif';
        }

        // Check usage period
        if ($now->lt(Carbon::parse($voucher->usage_period))) {
            $isValid = false;
            $reasons[] = 'Voucher belum dapat digunakan';
        }

        if ($now->gt(Carbon::parse($voucher->max_period))) {
            $isValid = false;
            $reasons[] = 'Voucher sudah tidak berlaku';
        }

        // Check usage quota
        if ($voucher->used_count >= $voucher->usage_quota) {
            $isValid = false;
            $reasons[] = 'Kuota voucher sudah habis';
        }

        return response()->json([
            'success' => true,
            'is_valid' => $isValid,
            'reasons' => $reasons,
            'data' => $voucher
        ]);
    }
}
