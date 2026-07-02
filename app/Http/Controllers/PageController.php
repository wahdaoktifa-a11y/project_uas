<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Models\Pendaftar;
use App\Models\Admin;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'user' => session('user'),
        ]);
    }

    public function about()
    {
        return view('about');
    }

    public function gallery()
    {
        return view('gallery');
    }

    public function registerForm()
    {
        return view('daftar');
    }

    public function registerSubmit(Request $request)
    {
        Log::info('registerSubmit invoked', ['ip' => $request->ip(), 'input_keys' => array_keys($request->all())]);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'gender' => 'required|string|in:L,P',
            'birth_place' => 'required|string|max:120',
            'birth_date' => 'required|date',
            'address' => 'required|string|max:1000',
            'phone' => ['required', 'string', 'regex:/^[0-9 +()\-]{6,20}$/'],
            'email' => 'required|email|max:160',
            'school_work' => 'nullable|string|max:200',
            'field' => 'required|string|max:120',
            'reason' => 'nullable|string|max:2000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'terms' => 'accepted',
        ]);

        // handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('pendaftar', 'public');
        }

        // create record
        $p = Pendaftar::create([
            'nama_lengkap' => $validated['name'],
            'jenis_kelamin' => $validated['gender'],
            'tempat_lahir' => $validated['birth_place'],
            'tanggal_lahir' => $validated['birth_date'],
            'alamat' => $validated['address'],
            'no_hp' => $validated['phone'],
            'email' => $validated['email'],
            'sekolah_pekerjaan' => $validated['school_work'] ?? null,
            'bidang_seni' => $validated['field'],
            'alasan' => $validated['reason'] ?? null,
            'foto' => $photoPath,
        ]);

        return redirect()->route('register.form')->with('success', 'Pendaftaran Berhasil! Terima kasih telah mendaftar di ViYu Art Project. Tim kami akan segera menghubungi Anda.');
    }

    public function adminLogin()
    {
        return view('admin-login');
    }

    public function adminAuthenticate(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // try find by username or email
        $admin = Admin::where('username', $data['username'])->orWhere('email', $data['username'])->first();
        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return back()->withErrors(['username' => 'Username atau password admin salah.'])->withInput();
        }

        session(['is_admin' => true, 'admin_id' => $admin->id]);

        return redirect()->route('admin.dashboard')->with('success', 'Login admin berhasil.');
    }

    public function adminLogout(Request $request)
    {
        $request->session()->forget('is_admin');

        return redirect()->route('admin.login')->with('success', 'Anda berhasil logout.');
    }

    public function admin(Request $request)
    {
        $user = null;
        $cookie = $request->cookie('viyu_user');

        if ($cookie) {
            $user = json_decode($cookie, true);
        }

        // fetch all pendaftar for admin dashboard (show all results)
        $pendaftar = Pendaftar::orderBy('created_at', 'desc')->get();

        return view('admin', [
            'user' => $user,
            'cookie' => $cookie,
            'pendaftar' => $pendaftar,
        ]);
    }

    public function editRegistrant(Pendaftar $pendaftar)
    {
        return view('admin-edit', [
            'pendaftar' => $pendaftar,
        ]);
    }

    public function updateRegistrant(Request $request, Pendaftar $pendaftar)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'gender' => 'required|string|in:L,P',
            'birth_place' => 'required|string|max:120',
            'birth_date' => 'required|date',
            'address' => 'required|string|max:1000',
            'phone' => ['required', 'string', 'regex:/^[0-9 +()\-]{6,20}$/'],
            'email' => 'required|email|max:160',
            'school_work' => 'nullable|string|max:200',
            'field' => 'required|string|max:120',
            'reason' => 'nullable|string|max:2000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($pendaftar->foto) {
                Storage::disk('public')->delete($pendaftar->foto);
            }
            $pendaftar->foto = $request->file('photo')->store('pendaftar', 'public');
        }

        $pendaftar->update([
            'nama_lengkap' => $validated['name'],
            'jenis_kelamin' => $validated['gender'],
            'tempat_lahir' => $validated['birth_place'],
            'tanggal_lahir' => $validated['birth_date'],
            'alamat' => $validated['address'],
            'no_hp' => $validated['phone'],
            'email' => $validated['email'],
            'sekolah_pekerjaan' => $validated['school_work'] ?? null,
            'bidang_seni' => $validated['field'],
            'alasan' => $validated['reason'] ?? null,
            'foto' => $pendaftar->foto,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data pendaftar berhasil diperbarui.');
    }

    public function destroyRegistrant(Pendaftar $pendaftar)
    {
        if ($pendaftar->foto) {
            Storage::disk('public')->delete($pendaftar->foto);
        }

        $pendaftar->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Pendaftar berhasil dihapus.');
    }
}
