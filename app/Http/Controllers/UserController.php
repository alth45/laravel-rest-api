<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = [
            ["nama" => "John Doe", "email" => "john@example.com"],
            ["nama" => "Jane Doe", "email" => "jane@example.com"],
            ["nama" => "Doe", "email" => "doe@example.com"],
            ["nama" => "Rani", "email" => "rani@example.com"],
            ["nama" => "Rudi", "email" => "rudi@example.com"],
        ];

        return response()->json([
            "success" => true,
            "message" => "Data berhasil diambil",
            "data" => $users
        ], 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nama = $request->input('nama');
        $email = $request->input('email');

        return response()->json([
            "success" => true,
            "message" => "Data berhasil disimpan",
            "data" => [
                "nama" => $nama,
                "email" => $email
            ]
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = ['id' => $id, "name" => "jhon doe", "email" => "jhonExample.com"];

        return response()->json([
            "success" => true,
            "message" => "Data berhasil diambil",
            "data" => $user
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $nama = $request->input('nama');
        $email = $request->input('email');

        $updateUsers = [
            "id" => $id,
            "nama" => $nama,
            "email" => $email
        ];

        return response()->json([
            "success" => true,
            "message" => "Data berhasil diupdate",
            "data" => $updateUsers
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleteUsers = [
            "id" => $id,
            "nama" => "jhon doe",
            "email" => "jhonExample.com"
        ];

        return response()->json([
            "success" => true,
            "message" => "Data berhasil dihapus",
            "data" => $deleteUsers
        ], 200);
    }
}
