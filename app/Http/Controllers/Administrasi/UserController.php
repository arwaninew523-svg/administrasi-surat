<?php
namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SuratKeluar;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role; // Import ini agar tidak perlu tulis full path
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        return inertia('Administrasi/User/Index', [
            'users' => User::with('roles')->latest()->get(),
            'roles' => Role::all(), 
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'idstaf'   => 'nullable|string|max:50', // Baru
            'username' => 'required|string|max:255|unique:users', // Baru
            'email'    => 'required|string|email|max:255|unique:users',
            'jabatan'  => 'required|string|max:255', // Baru
            'password' => 'required|min:8',
            'role'     => 'required',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048' 
        ]);

        $fotoPath = 'default.png'; // Default jika tidak upload

        if ($request->hasFile('foto')) {
            // Simpan ke folder storage/app/public/users
            $fotoPath = $request->file('foto')->store('users', 'public');
        }

        $user = User::create([
            'name'     => $request->name,
            'idstaf'   => $request->idstaf,
            'username' => $request->username,
            'email'    => $request->email,
            'jabatan'  => $request->jabatan,
            'password' => Hash::make($request->password),
            'foto'     => $fotoPath, // Set default
        ]);

        $user->assignRole($request->role);

        return back()->with('success', 'User ' . $user->name . ' berhasil ditambahkan sebagai ' . $request->role);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'jabatan'  => 'required',
            'role'     => 'required',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = [
            'name'     => $request->name,
            'idstaf'   => $request->idstaf,
            'username' => $request->username,
            'email'    => $request->email,
            'jabatan'  => $request->jabatan,
        ];

        // Cek jika ada upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada (opsional, biar gak menumpuk di storage)
            if ($user->foto && $user->foto !== 'default.png') {
                Storage::disk('public')->delete($user->foto);
            }
            $data['foto'] = $request->file('foto')->store('users', 'public');
        }

        $user->update($data);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->syncRoles([$request->role]);

        return back()->with('success', 'Data user berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        // 1. Jangan biarkan user menghapus dirinya sendiri
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        // 2. Hapus foto dari storage jika bukan foto default
        if ($user->foto && $user->foto !== 'default.png') {
            if (Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
        }

        // 3. Hapus user dari database
        // (Spatie akan otomatis menghapus relasi role-nya)
        $user->delete();

        return back()->with('success', 'User ' . $user->name . ' berhasil dihapus.');
    }

    // Fungsi kirimWA tetap sama...
    public function kirimWA($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $token = 'd8qnqLEEtppBhAsXq7Ns';
        
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target'  => '087861994222', // Nomor Pak Ali
                'message' => "_Assalamu’alaikum warahmatullahi wabarakatuh_\n\nYth. Bpk. Muhammad Ali Ridla, M.Kom,\n\nMohon kesediaan anda untuk melakukan verifikasi surat *" . $surat->namasurat . "* Perpustakaan Ibrahimy melalui tautan berikut:\n📜 https://www.lib.ibrahimy.ac.id/verifikasi/" . $surat->id . "\n\nTerima kasih atas perhatian dan kerja samanya.\n\n_Wassalamu’alaikum warahmatullahi wabarakatuh._"
            ),
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . $token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        return back()->with('success', 'Notifikasi Verifikasi telah dikirim ke WhatsApp.');
    }

}
