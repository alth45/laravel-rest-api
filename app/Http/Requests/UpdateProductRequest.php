<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            // sometimes = hanya validasi kalau field ini dikirim
            // cocok buat update yang nggak harus kirim semua field
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|required|integer|min:0',
            'stock'       => 'sometimes|required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama produk wajib diisi',
            'price.integer'  => 'Harga produk harus berupa angka',
            'price.min'      => 'Harga produk tidak boleh negatif',
            'stock.integer'  => 'Stok produk harus berupa angka',
            'stock.min'      => 'Stok produk tidak boleh negatif',
        ];
    }

    protected function failedValidation(Validator $validator){
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation gagal',
            'data'    => $validator->errors()
        ], 422));
    }
}
