<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'akun') === 'skema' ? 'skema' : 'akun';
        $users = User::orderBy('id')->get();

        $blueprintSpecs = [
            ['key' => 'migration', 'label' => 'Migration (10 Tabel)', 'rel' => 'database/migrations/2026_01_01_000001_create_hardware_store_tables.php'],
            ['key' => 'barang_model', 'label' => 'Model Barang', 'rel' => 'app/Models/Barang.php'],
            ['key' => 'penjualan_model', 'label' => 'Model Penjualan', 'rel' => 'app/Models/Penjualan.php'],
            ['key' => 'middleware', 'label' => 'Middleware Owner', 'rel' => 'app/Http/Middleware/EnsureOwnerRole.php'],
            ['key' => 'penjualan_ctrl', 'label' => 'PenjualanController', 'rel' => 'app/Http/Controllers/PenjualanController.php'],
            ['key' => 'pembelian_ctrl', 'label' => 'PembelianController', 'rel' => 'app/Http/Controllers/PembelianController.php'],
            ['key' => 'laba_ctrl', 'label' => 'LaporanLabaController', 'rel' => 'app/Http/Controllers/LaporanLabaController.php'],
            ['key' => 'routes', 'label' => 'Routes (web.php)', 'rel' => 'routes/web.php'],
        ];

        $files = [];
        foreach ($blueprintSpecs as $spec) {
            $fullPath = base_path($spec['rel']);
            $files[] = [
                'key'     => $spec['key'],
                'label'   => $spec['label'],
                'path'    => $spec['rel'],
                'content' => File::exists($fullPath) ? File::get($fullPath) : '',
            ];
        }

        return view('akun.index', [
            'tab'   => $tab,
            'users' => $users,
            'files' => $files,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => strtolower(trim((string) $request->input('username'))),
        ]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['required', 'in:owner,kasir'],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'password.min'    => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name'      => trim($validated['name']),
            'username'  => $validated['username'],
            'password'  => Hash::make($validated['password']),
            'role'      => $validated['role'],
            'is_active' => true,
        ]);

        return redirect()->route('akun.index')->with('success', 'Akun pengguna baru berhasil dibuat.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id && $user->is_active) {
            return redirect()
                ->route('akun.index')
                ->withErrors(['akun' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $user->update(['is_active' => !$user->is_active]);

        return redirect()->route('akun.index')->with('success', "Status akun @{$user->username} diperbarui.");
    }
}
