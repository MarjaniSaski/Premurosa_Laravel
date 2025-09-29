<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct()
    {
        // Autentikasi via Sanctum
        $this->middleware('auth:sanctum');
    }

    // Mendapatkan semua order
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $orders = Order::with('user')->get();
        } else {
            $orders = $user->orders;
        }

        // Map supaya foto yang dikirim adalah array URL lengkap
        $orders = $orders->map(function ($order) {
            return [
                'id' => $order->id,
                'user_id' => $order->user_id,
                'foto' => $order->foto_urls,
                'jenis_barang' => $order->jenis_barang,
                'jenis_bahan' => $order->jenis_bahan,
                'details' => $order->details,
                'nama_lengkap' => $order->nama_lengkap,
                'alamat_lengkap' => $order->alamat_lengkap,
                'tanggal_penjemputan' => $order->tanggal_penjemputan->toDateString(),
                'berat_kg' => $order->berat_kg,
                'status' => $order->status,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    // Membuat order baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'jenis_barang' => 'required|in:top,bottom,dress',
            'jenis_bahan' => 'required|string|max:255',
            'details' => 'required|string',
            'alamat_lengkap' => 'required|string',
            'tanggal_penjemputan' => 'required|date|after_or_equal:today',
            'berat_kg' => 'required|integer|in:1,3,5',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        $uploadedFile = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            // Buat nama file yang rapi dan unik
            $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                        . '-' . time() . '.' . $file->getClientOriginalExtension();

            // Simpan file ke folder "produk" di disk "public"
            $path = $file->storeAs('produk', $fileName, 'public');

            // Simpan path untuk disimpan di database
            $uploadedFile = '/storage/' . $path; // hasilnya: /storage/produk/nama-file.jpg
        }

        $order = Order::create([
            'user_id' => $user->id,
            'foto' => $uploadedFile,
            'jenis_barang' => $request->jenis_barang,
            'jenis_bahan' => $request->jenis_bahan,
            'details' => $request->details,
            'nama_lengkap' => $user->first_name . ' ' . $user->last_name,
            'alamat_lengkap' => $request->alamat_lengkap,
            'tanggal_penjemputan' => $request->tanggal_penjemputan,
            'berat_kg' => $request->berat_kg,
            'status' => 'menunggu',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order berhasil dibuat',
            'data' => $order
        ], 201);
    }

    // Menampilkan detail 1 order
    public function show($id)
    {
        $order = Order::with('user')->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        if (Auth::user()->role !== 'admin' && Auth::user()->id !== $order->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke order ini'
            ], 403);
        }

        $data = [
            'id' => $order->id,
            'user_id' => $order->user_id,
            'foto' => $order->foto_urls,
            'jenis_barang' => $order->jenis_barang,
            'jenis_bahan' => $order->jenis_bahan,
            'details' => $order->details,
            'nama_lengkap' => $order->nama_lengkap,
            'alamat_lengkap' => $order->alamat_lengkap,
            'tanggal_penjemputan' => $order->tanggal_penjemputan->toDateString(),
            'berat_kg' => $order->berat_kg,
            'status' => $order->status,
            'created_at' => $order->created_at,
            'updated_at' => $order->updated_at,
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    // Mengupdate status order (admin only)
    public function update(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk mengupdate order'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $order->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status order berhasil diperbarui',
            'data' => $order
        ]);
    }

    // Menghapus order
    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        // Cek izin: hanya admin atau pemilik order boleh hapus
        if (Auth::user()->role !== 'admin' && Auth::user()->id !== $order->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk menghapus order ini'
            ], 403);
        }

        // Hapus file foto jika ada
        if ($order->foto) {
            // Path file di storage (hapus awalan /storage/)
            $path = str_replace('/storage/', 'public/', $order->foto);
            Storage::delete($path);
        }

        // Hapus data order
        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order berhasil dihapus'
        ]);
    }

}
