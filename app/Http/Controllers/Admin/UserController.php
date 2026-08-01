<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%')
            ->orWhere('email', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleRole(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'لا يمكنك تعديل صلاحياتك الخاصة.');

        $user->update([
            'role' => $user->role === 'admin' ? 'user' : 'admin',
        ]);

        return back()->with('success', 'تم تحديث صلاحيات المستخدم.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'لا يمكنك حذف حسابك الخاص.');
        $user->delete();

        return back()->with('success', 'تم حذف المستخدم.');
    }
}
