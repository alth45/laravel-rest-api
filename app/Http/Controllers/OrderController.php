<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ApiResponse;

use App\Models\Order;
use App\Models\Product;
// use App\Traits\ApiResponse;
// use Illuminate\Http\Request;

/**
 * @group Orders
 *
 * Endpoint untuk manajemen order
 */
class OrderController extends Controller
{

    use ApiResponse;


     /**
     * List semua order
     *
     * Ambil semua order milik user yang sedang login.
     *
     * @authenticated
     * @queryParam status string Filter by status (pending/paid/cancelled). Example: pending
     * @queryParam per_page integer Jumlah data per halaman. Example: 10
     */

    public function index(Request $request)
    {

        $query = Order::with(['products', 'user'])
                  ->where('user_id', $request->user()->id);

        if($request->has('status') && $request->status != ' '){
            $query->where('status', $request->status);
        }
        $query->orderBy('created_at', 'desc');

        $orders = $query->paginate($request->get('per_page', 10));

        // $order = $query->with(['products', 'order'])
        //                 ->where('user_id', $request->user()->id)
        //                 ->get();
        return response()->json([
            'success' => true,
            'message' => 'Data order berhasil diambil',
            'data'    => $orders->items(),
            'meta'    => [
                'current_page' => $orders->currentPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
                'last_page'    => $orders->lastPage(),
            ]
        ]);
        // return $this->successResponse($order, 'Data order berhasil di ambil');
    }


    /**
     * Buat order baru
     *
     * Buat order baru dengan multiple produk.
     *
     * @authenticated
     * @bodyParam products array required Array produk yang dipesan.
     * @bodyParam products[].product_id integer required ID produk. Example: 1
     * @bodyParam products[].quantity integer required Jumlah produk. Example: 2
     */

    public function store(Request $request)
    {
        $validate = [
            'product' => 'required|array|min:1',
            'products.*.product_id' => 'required|exist:products,id',
            'products.*.quantity' => 'required|integer|min:1'
        ];

        $totalPrice = 0;
        $orderItems = [];

        foreach ($request->products as $item) {
            $product = Product::find($item['product_id']);

            if ($product->stock < $item['quantity']) {
                return $this->errorResponse(
                    "Stok produk '{$product->name}' tidak cukup. Stok tersedia: {$product->stock}",
                    400
                );
            }

            $subtotal    = $product->price * $item['quantity'];
            $totalPrice += $subtotal;

            $orderItems[$item['product_id']] = [
                'quantity' => $item['quantity'],
                'price'    => $product->price  // ← ganti $item->price jadi $product->price
            ];

            $product->decrement('stock', $item['quantity']);
        }

        $order = Order::create([
            'user_id' => $request->user()->id,
            'status'  => 'pending',
            'total_price' => $totalPrice
        ]);

        $order->products()->attach($orderItems);

        $order->load(['products', 'user']);


        return $this->successResponse($order, 'Order berhasil dibuat', 201);


    }

     /**
     * Detail order
     *
     * Ambil detail order berdasarkan ID.
     *
     * @authenticated
     * @urlParam id integer required ID order. Example: 1
     */

    public function show(Request $request, string $id)
    {
        $order = Order::with(['products', 'user'])
                        ->where('user_id', $request->user()->id)->get();
        if(!$order){
            return $this->errorResponse('Order tidak ditemukan ', 404);
        }
        return $this->successResponse($order, 'Detail order bisa di ambil');
    }

    /**
     * Cancel order
     *
     * Batalkan order yang masih berstatus pending.
     *
     * @authenticated
     * @urlParam id integer required ID order. Example: 1
     */

    public function cancel(Request $request, string $id)
    {
        $order = Order::where('user_id', $request->user()->id)->find($id);
        if(!$order){
            return $this->errorResponse('Order tidak ditemuka', 404);
        }

        if($order->status !== "pending"){
            return $this->errorResponse('Order tidak bisa dibatalkan', 404);
        }

        //kembalikan stock
        foreach($order->products as $product){
            $product->increment('stock', $product->pivot->quantity);
        }

        $order->update(['status', 'cancelled']);

        return $this->successResponse($order, 'Order berhasil dibatalkan');


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
