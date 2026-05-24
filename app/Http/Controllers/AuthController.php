<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Panen;
use App\Models\Laporan;
use App\Exports\LaporanExport;
use App\Exports\RekapDesaExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN
    |--------------------------------------------------------------------------
    */

    public function login()
    {
        return view('login');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */

    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $credentials = [
            $field => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'login' => 'Email/Username atau password salah'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN REGISTER
    |--------------------------------------------------------------------------
    */

    public function register()
    {
        return view('register');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES REGISTER
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'username' => 'required|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'role' => 'petani',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil');
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $totalPetani = User::where('role', 'petani')->count();

        $totalProduksi = Panen::sum('total_panen');

        $totalDinas = Panen::sum('hasil_dinas');

        $totalJual = Panen::sum('hasil_jual');

        $persentaseDinas = 0;
        $persentaseJual = 0;

        if ($totalProduksi > 0) {

            $persentaseDinas =
                ($totalDinas / $totalProduksi) * 100;

            $persentaseJual =
                ($totalJual / $totalProduksi) * 100;
        }

        return view('dashboard.index', compact(
            'totalPetani',
            'totalProduksi',
            'totalDinas',
            'totalJual',
            'persentaseDinas',
            'persentaseJual'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PRODUKSI
    |--------------------------------------------------------------------------
    */

    public function storeProduksi(Request $request)
    {
        $request->validate([
            'tanggal_panen' => 'required',
            'total_panen'   => 'required|numeric',
            'hasil_dinas'   => 'required|numeric',
            'hasil_jual'    => 'required|numeric',
        ]);

        Panen::create([
            'user_id'        => auth()->user()->id,
            'tanggal_panen'  => $request->tanggal_panen,
            'total_panen'    => $request->total_panen,
            'hasil_dinas'    => $request->hasil_dinas,
            'hasil_jual'     => $request->hasil_jual,
        ]);

        /*
        |--------------------------------------------------------------------------
        | HITUNG LAPORAN
        |--------------------------------------------------------------------------
        */

        $totalProduksi = Panen::sum('total_panen');

        $totalDinas = Panen::sum('hasil_dinas');

        $totalJual = Panen::sum('hasil_jual');

        $persentaseDinas = 0;
        $persentaseJual = 0;

        if ($totalProduksi > 0) {

            $persentaseDinas =
                ($totalDinas / $totalProduksi) * 100;

            $persentaseJual =
                ($totalJual / $totalProduksi) * 100;
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS LAPORAN LAMA
        |--------------------------------------------------------------------------
        */

        Laporan::truncate();

        /*
        |--------------------------------------------------------------------------
        | SIMPAN LAPORAN BARU
        |--------------------------------------------------------------------------
        */

        Laporan::create([

            'periode' => now()->format('F Y'),

            'total_produksi' => $totalProduksi,

            'persentase_dinas' => round($persentaseDinas, 2),

            'persentase_jual' => round($persentaseJual, 2),

        ]);

        return back()->with(
            'success',
            'Data produksi berhasil disimpan'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    public function profilAdmin()
    {
        return view('admin.profil');
    }
    
    public function updateProfilAdmin(Request $request)
    {
        $user = Auth::user();
    
        $request->validate([
            'nama' => 'required',
            'username' => 'required',
            'email' => 'required|email',
        ]);
    
        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ];
    
        if ($request->password) {
    
            $request->validate([
                'password' => 'confirmed|min:6'
            ]);
    
            $data['password'] =
                \Illuminate\Support\Facades\Hash::make($request->password);
        }
    
        $user->update($data);
    
        return back()->with(
            'success',
            'Profil admin berhasil diperbarui'
        );
    }
    /*
|--------------------------------------------------------------------------
| PENGGUNA
|--------------------------------------------------------------------------
*/

public function tambahPengguna()
{
    return view('admin.tambah-pengguna');
}

public function simpanPengguna(Request $request)
{
    $request->validate([
        'nama'      => 'required',
        'username'  => 'required|unique:users',
        'email'     => 'required|email|unique:users',
        'role'      => 'required',
        'password'  => 'required|min:6',
    ]);

    User::create([
        'nama'      => $request->nama,
        'username'  => $request->username,
        'email'     => $request->email,
        'role'      => $request->role,
        'no_hp'     => $request->no_hp,
        'alamat'    => $request->alamat,
        'password'  => Hash::make($request->password),
    ]);

    return redirect()->route('admin.pengguna')
        ->with('success', 'Pengguna berhasil ditambahkan');
}

public function editPengguna($id)
{
    $user = User::findOrFail($id);

    return view('admin.edit-pengguna', compact('user'));
}

public function updatePengguna(Request $request, $id)
{
    $user = User::findOrFail($id);

    $user->update([
        'nama'      => $request->nama,
        'username'  => $request->username,
        'email'     => $request->email,
        'role'      => $request->role,
        'no_hp'     => $request->no_hp,
        'alamat'    => $request->alamat,
    ]);

    return redirect()->route('admin.pengguna')
        ->with('success', 'Data pengguna berhasil diupdate');
}

public function hapusPengguna($id)
{
    $user = User::findOrFail($id);

    $user->delete();

    return redirect()->route('admin.pengguna')
        ->with('success', 'Data pengguna berhasil dihapus');
}
    public function dataPetani()
{
    $petani = User::where('role', 'petani')->latest()->get();

    return view('admin.data-petani', compact('petani'));
}

    public function dataProduksi()
    {
        $panen = Panen::with('user')->latest()->get();

        return view('admin.data-produksi', compact('panen'));
    }

    public function penyaluran()
    {
        $panen = Panen::with('user')->latest()->get();

        return view('admin.penyaluran', compact('panen'));
    }

    public function penjualan()
    {
        $panen = Panen::with('user')->latest()->get();

        return view('admin.penjualan', compact('panen'));
    }
    
    public function pengguna()
    {
        $users = User::latest()->get();

        return view('admin.pengguna', compact('users'));
    }

    public function pengaturan()
    {
        return view('admin.pengaturan');
    }

    public function laporan()
{
    $laporans = Laporan::latest()->get();

    return view('admin.laporan', compact('laporans'));
}

    /*
    |--------------------------------------------------------------------------
    | TAMBAH PETANI
    |--------------------------------------------------------------------------
    */

    public function tambahPetani()
    {
        return view('admin.tambah-petani');
    }

    public function simpanPetani(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'username' => 'required|unique:users',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'no_hp' => 'required',
        'alamat' => 'required',
        'desa' => 'required',
    ]);

    User::create([
        'nama' => $request->nama,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'petani',
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
    ]);

    return redirect()
        ->route('admin.data-petani')
        ->with('success', 'Data petani berhasil ditambahkan');
}

    /*
    |--------------------------------------------------------------------------
    | EDIT PETANI
    |--------------------------------------------------------------------------
    */

    public function editPetani($id)
    {
        $petani = User::findOrFail($id);

        return view('admin.edit-petani', compact('petani'));
    }

    public function updatePetani(Request $request, $id)
{
    $petani = User::findOrFail($id);

    $request->validate([
        'nama' => 'required',
        'username' => 'required',
        'email' => 'required|email',
        'no_hp' => 'required',
        'alamat' => 'required',
    ]);

    $petani->update([

        'nama' => $request->nama,

        'username' => $request->username,

        'email' => $request->email,

        'no_hp' => $request->no_hp,

        'alamat' => $request->alamat,


    ]);

    return redirect()
        ->route('admin.data-petani')
        ->with('success', 'Data petani berhasil diperbarui');
}

    public function hapusPetani($id)
    {
        $petani = User::findOrFail($id);

        $petani->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | PETANI
    |--------------------------------------------------------------------------
    */

    public function inputProduksi()
    {
        return view('petani.input-produksi');
    }

    public function riwayatProduksi()
    {
        $panen = Panen::where('user_id', auth()->id())->get();

        return view('petani.riwayat-produksi', compact('panen'));
    }

    public function penjualanPetani()
    {
        $panen = Panen::where('user_id', auth()->id())->get();

        return view('petani.penjualan', compact('panen'));
    }

    public function profilPetani()
    {
        return view('petani.profil');
    }
    public function updateProfilPetani(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $request->validate([
        'nama' => 'required',
        'username' => 'required',
        'email' => 'required|email',
    ]);

    $data = [
        'nama' => $request->nama,
        'username' => $request->username,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
    ];

    if ($request->password) {

        $request->validate([
            'password' => 'confirmed|min:6'
        ]);

        $data['password'] = Hash::make($request->password);
    }

    $user->update($data);

    return back()->with(
        'success',
        'Profil petani berhasil diperbarui'
    );
}

    /*
    |--------------------------------------------------------------------------
    | DINAS
    |--------------------------------------------------------------------------
    */

    public function monitoring()
    {
        $panen = Panen::with('user')->latest()->get();

        return view('dinas.monitoring', compact('panen'));
    }

        public function profilDinas()
    {
        return view('dinas.profil');
    }

    public function rekapDesa()
{
    $rekap = User::where('role', 'petani')
        ->join('panen', 'users.id', '=', 'panen.user_id')
        ->selectRaw('
            users.alamat,
            COUNT(DISTINCT users.id) as total_petani,
            SUM(panen.total_panen) as total_produksi,
            SUM(panen.hasil_dinas) as total_dinas,
            SUM(panen.hasil_jual) as total_jual
        ')
        ->groupBy('users.alamat')
        ->get();

    $totalProduksi = Panen::sum('total_panen');

    return view(
        'dinas.rekap-desa',
        compact('rekap', 'totalProduksi')
    );
}
public function updateProfil(Request $request)
{
    /** @var User $user */
    $user = Auth::user();

    $request->validate([
        'nama' => 'required',
        'username' => 'required',
        'email' => 'required|email',
    ]);

    $data = [
        'nama' => $request->nama,
        'username' => $request->username,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
    ];

    if ($request->password) {

        $request->validate([
            'password' => 'confirmed|min:6'
        ]);

        $data['password'] = Hash::make($request->password);
    }

    $user->update($data);

    return back()->with(
        'success',
        'Profil berhasil diperbarui'
    );
}
    /*
|--------------------------------------------------------------------------
| EXPORT EXCEL
|--------------------------------------------------------------------------
*/

public function exportExcel()
{
    return Excel::download(
        new LaporanExport,
        'laporan-produksi.xlsx'
    );
}

/*
|--------------------------------------------------------------------------
| EXPORT PDF
|--------------------------------------------------------------------------
*/

public function exportPdf()
{
    $laporans = Laporan::all();

    $pdf = Pdf::loadView(
        'admin.laporan-pdf',
        compact('laporans')
    );

    return $pdf->download('laporan-produksi.pdf');
}
/*
|--------------------------------------------------------------------------
| EXPORT REKAP DESA (EXCEL)
|--------------------------------------------------------------------------
*/
public function exportRekapDesaExcel()
{
    $rekap = User::where('role', 'petani')
        ->join('panen', 'users.id', '=', 'panen.user_id')
        ->selectRaw('
            users.alamat,
            COUNT(DISTINCT users.id) as total_petani,
            SUM(panen.total_panen) as total_produksi,
            SUM(panen.hasil_dinas) as total_dinas,
            SUM(panen.hasil_jual) as total_jual
        ')
        ->groupBy('users.alamat')
        ->get();
    return Excel::download(
        new \App\Exports\RekapDesaExport($rekap),
        'rekap-desa.xlsx'
    );
}

/*
|--------------------------------------------------------------------------
| EXPORT REKAP DESA (PDF)
|--------------------------------------------------------------------------
*/
public function exportRekapDesaPdf()
{
    $rekap = User::where('role', 'petani')
        ->join('panen', 'users.id', '=', 'panen.user_id')
        ->selectRaw('
            users.alamat,
            COUNT(DISTINCT users.id) as total_petani,
            SUM(panen.total_panen) as total_produksi,
            SUM(panen.hasil_dinas) as total_dinas,
            SUM(panen.hasil_jual) as total_jual
        ')
        ->groupBy('users.alamat')
        ->get();

    $pdf = Pdf::loadView(
        'dinas.rekap-desa-pdf',
        compact('rekap')
    )->setPaper('a4', 'portrait');

    return $pdf->download('rekap-desa.pdf');
}
    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}