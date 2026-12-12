<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return view('admin.users');
        // return view('admin.user.index');
    }

    public function getData()
    {
        $users = User::all();
        return response()->json(
            [
                'success' => true,
                'message' => 'Data user berhasil diambil',
                'data' => $users
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'role' => 'nullable|string',
        ]);

        $validate['password'] = bcrypt($validate['password']);

        $user = User::create($validate);

        return response()->json(
            [
                'success' => true,
                'message' => 'User berhasil dibuat',
                'data' => $user
            ]
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $user = User::findOrFail($id);
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Data user berhasil diambil',
                    'data' => $user
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                    'data' => null
                ],
                404
            );
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $user = User::findOrFail($id);

            $validate = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
                'password' => 'nullable|string|min:8',
                'phone' => 'nullable|string',
                'address' => 'nullable|string',
                'role' => 'nullable|string',
            ]);

            if (empty($validate['password'])) {
                unset($validate['password']);
            } else {
                $validate['password'] = bcrypt($validate['password']);
            }

            $user->update($validate);

            return response()->json(
                [
                    'success' => true,
                    'message' => 'User berhasil diperbarui',
                    'data' => $user
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return response()->json(
                [
                    'success' => true,
                    'message' => 'User berhasil dihapus',
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                    'error' => $e->getMessage()
                ],
                404
            );
        }
    }
}
