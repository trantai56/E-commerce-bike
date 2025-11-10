<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    // Danh sách người dùng
    public function index(Request $request)
    {
        $users = User::paginate(10);

        if ($request->wantsJson()) {
            return response()->json($users);
        }

        return view('admin.users.index', compact('users'));
    }

    // Xem chi tiết người dùng
    public function show(Request $request, User $user)
    {
        if ($request->wantsJson()) {
            return response()->json($user);
        }

        return view('admin.users.show', compact('user'));
    }

    // Form thêm người dùng mới (web)
    public function create()
    {
        return view('admin.users.create');
    }

    // Lưu người dùng mới
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|string|min:6|confirmed',
            'role'                  => 'required|string|in:admin,customer'
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'User created successfully.',
                'data' => $user
            ], 201);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Thêm người dùng thành công!');
    }

    // Form sửa người dùng (web)
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Cập nhật người dùng
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|string|in:admin,customer'
        ]);

        $user->update($data);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'User updated successfully.',
                'data' => $user
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Cập nhật thành công!');
    }

    // Xóa người dùng
    public function destroy(Request $request, User $user)
    {
        $user->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'User deleted successfully.'
            ]);
        }

        return back()->with('success', 'Xóa người dùng thành công!');
    }
}
