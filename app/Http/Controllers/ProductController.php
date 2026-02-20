<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Traits\ApiResponse;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;

class ProductController extends Controller
{

    use ApiResponse;

    /**
     * List semua produk
     *
     * Ambil semua produk dengan fitur search, filter, sort, dan pagination.
     *
     * @queryParam search string Cari produk by nama atau deskripsi. Example: laptop
     * @queryParam min_price integer Filter harga minimum. Example: 1000000
     * @queryParam max_price integer Filter harga maksimum. Example: 10000000
     * @queryParam available string Filter ketersediaan stok (true/false). Example: true
     * @queryParam sort string Kolom untuk sorting (name/price/stock/created_at). Example: price
     * @queryParam order string Arah sorting (asc/desc). Example: asc
     * @queryParam per_page integer Jumlah data per halaman. Example: 10
     * @queryParam page integer Halaman yang ingin ditampilkan. Example: 1
     */

    public function index(Request $request)
    {
        // $products = Product::all();
        $query = Product::query();

        if($request->has('search') && $request->search != ' '){
            $query->where(function($q) use ($request){
                $q->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('description', 'like', '%'.$request->search.'%');
            });
        }

        if($request->has('min_price') && $request->min_price != ' '){
            $query->where('price', '>=', $request->min_price);
        }

        if($request->has('max_price') && $request->max_price != ' '){
            $query->where('price', '<=', $request->max_price);
        }
        if($request->has('available') && $request->available != ' '){
            if($request->available == 'true'){
                $query->where('stock', '>', 0);
            }else{
                $query->where('stock', 0);
            }
        }

        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');

        $allowedSorts = ['name', 'price', 'stock', 'created_at'];
        if(!in_array($sortBy, $allowedSorts)){
            $sortBy = 'created_at';
        }
        if(!in_array($sortOrder, ['asc', 'desc'])){
            $sortOrder = 'desc';
        }

        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 10);

        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil diambil',
            'data'    => ProductResource::collection($products),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
                'last_page'    => $products->lastPage(),
                'from'         => $products->firstItem(),
                'to'           => $products->lastItem(),
            ],
            'links' => [
                'first' => $products->url(1),
                'last'  => $products->url($products->lastPage()),
                'prev'  => $products->previousPageUrl(),
                'next'  => $products->nextPageUrl(),
            ]
        ]);
        // return $this->successResponse(new ProductCollection($products), 'data product tampil semua');
    }

    /**
     * Tambah produk baru
     *
     * Buat produk baru. Hanya bisa diakses oleh admin.
     *
     * @authenticated
     */
    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());

        return $this->successResponse(new ProductResource($product), 'Data product berhasil ditambahkan', 201);
    }

    /**
     * Detail produk
     *
     * Ambil detail produk berdasarkan ID.
     *
     * @urlParam id integer required ID produk. Example: 1
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);

        // if(!$product){
        //     return $this->errorResponse('Data product tidak ditemukan', 404);
        // }

        return $this->successResponse(new ProductResource($product), 'Data product ditemukan');
    }

    /**
     * Ubah produk
     *
     * Ubah detail produk berdasarkan ID. Hanya bisa diakses oleh admin.
     *
     * @authenticated
     * @urlParam id integer required ID produk. Example: 1
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);

        $product->update($request->validated());

        return $this->successResponse(new ProductResource($product), 'Data product berhasil diupdate');
    }

    /**
     * Hapus produk
     *
     * Hapus detail produk berdasarkan ID. Hanya bisa diakses oleh admin.
     *
     * @authenticated
     * @urlParam id integer required ID produk. Example: 1
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return $this->successResponse(null, 'Data product berhasil dihapus');
    }
}
