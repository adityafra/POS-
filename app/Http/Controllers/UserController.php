<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        confirmDelete('hapus user', 'Apakah anda yakin menghapus user ini?');
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
        ],[
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
        ]);

        $newRequest = $request->all();

        if(!$id)
        {
            $newRequest['password'] = Hash::make('12345678');
        }

        User::UpdateOrCreate(['id' => $id], $newRequest);
        toast()->success('User berhasil disimpan');
        return redirect()->route('users.index');

    }

    public function gantipassword(Request $request)
    {
        $request->validate([
            'old_password'=> 'required',
            'password' => 'required|min:6|confirmed',
            // 'password' => [Password::min(6)->mixedCase()->numbers()->symbols(), 'confirmed']
        ],[
            'old_password.required' => 'Password lama harus diisi',
            'password.required' => 'Password baru harus diisi',
            'password.min' => 'Password baru minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok',
        ]);

        $user = User::find(auth()->user()->id);

        // error password
        if(!Hash::check($request->old_password, $user->password)) {
            toast()->error('Password lama tidak cocok');
            
                    if ($user->role === 'pimpinan') {
                    return redirect()->route('dashboard-pimpinan');
                }
                return redirect()->route('dashboard');
        }

        $user->update([
                'password' => Hash::make($request->password)
            ]);

        toast()->success('Password berhasil diganti');
        if ($user->role === 'pimpinan') {
        return redirect()->route('dashboard-pimpinan');
        }
        return redirect()->route('dashboard');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() == $id){
            toast()->error('Tidak bisa menghapus akun yang sedang login');
            return redirect()->route('users.index');
        }

        $user->delete();
        toast()->success('User berhasil dihapus');
        return redirect()->route('users.index');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);

        $user = User::find($request->id);
        $user->update([
            'password' => Hash::make('123456')
        ]);
        toast()->success('Password berhasil direset');
        return redirect()->route('users.index');
    }
}
