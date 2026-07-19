import os

controller_path = r'c:\xampp\htdocs\data_mutu\app\Http\Controllers\KelolaAdminController.php'
routes_path = r'c:\xampp\htdocs\data_mutu\routes\web.php'

# Replace Controller
controller_code = r'''<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KelolaAdminController extends Controller
{
    public function index()
    {
        $adminRoleIds = Role::whereIn('name', ['admin', 'superadmin'])->pluck('id');
        
        $admins = User::whereIn('role_id', $adminRoleIds)
                      ->with('role')
                      ->orderBy('created_at', 'desc')
                      ->get();
                      
        $roles = Role::whereIn('name', ['admin', 'superadmin'])->get();

        return view('admin.kelola_admin', compact('admins', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'status_akun' => 'aktif'
        ]);

        return back()->with('success', 'Admin berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,'.$id,
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'role_id' => 'required|exists:roles,id',
            'status_akun' => 'required|in:aktif,nonaktif,pending,ditolak'
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'status_akun' => $request->status_akun
        ];

        if($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if(auth()->id() == $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        
        return back()->with('success', 'Admin berhasil dihapus.');
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status_akun' => 'aktif']);
        return back()->with('success', 'Akun admin berhasil divalidasi dan diaktifkan.');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status_akun' => 'ditolak']);
        return back()->with('success', 'Pendaftaran admin telah ditolak.');
    }

    public function makeSuperadmin($id)
    {
        $user = User::findOrFail($id);
        $superadminRole = Role::where('name', 'superadmin')->first();
        $user->update(['role_id' => $superadminRole->id, 'status_akun' => 'aktif']);
        return back()->with('success', 'Admin berhasil diangkat menjadi Superadmin.');
    }
}
'''
with open(controller_path, 'w', encoding='utf-8') as f:
    f.write(controller_code)

# Replace Routes
with open(routes_path, 'r', encoding='utf-8') as f:
    routes_code = f.read()

new_routes = routes_code.replace(
    """    Route::patch('/superadmin/kelola-admin/{id}/approve', [KelolaAdminController::class, 'approve'])->name('kelola-admin.approve');
    Route::patch('/superadmin/kelola-admin/{id}/reject', [KelolaAdminController::class, 'reject'])->name('kelola-admin.reject');
    Route::patch('/superadmin/kelola-admin/{id}/make-superadmin', [KelolaAdminController::class, 'makeSuperadmin'])->name('kelola-admin.make-superadmin');""",
    """    Route::post('/superadmin/kelola-admin', [KelolaAdminController::class, 'store'])->name('kelola-admin.store');
    Route::put('/superadmin/kelola-admin/{id}', [KelolaAdminController::class, 'update'])->name('kelola-admin.update');
    Route::delete('/superadmin/kelola-admin/{id}', [KelolaAdminController::class, 'destroy'])->name('kelola-admin.destroy');
    Route::patch('/superadmin/kelola-admin/{id}/approve', [KelolaAdminController::class, 'approve'])->name('kelola-admin.approve');
    Route::patch('/superadmin/kelola-admin/{id}/reject', [KelolaAdminController::class, 'reject'])->name('kelola-admin.reject');
    Route::patch('/superadmin/kelola-admin/{id}/make-superadmin', [KelolaAdminController::class, 'makeSuperadmin'])->name('kelola-admin.make-superadmin');"""
)
with open(routes_path, 'w', encoding='utf-8') as f:
    f.write(new_routes)
print('Kelola Admin Backend Updated.')
