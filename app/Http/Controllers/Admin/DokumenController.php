<?php
// app/Http/Controllers/Admin/DokumenController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\JenisDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

class DokumenController extends Controller
{

    
  protected function checkAuth()
{
    if (!session()->has('user_id')) {
        return Redirect::route('login');
    }
    return null;
}


    protected function authorizeDokumen(Dokumen $dokuman)
    {
        $role   = session('user_role');
        $userId = session('user_id');

        if ($role === 'admin') {
            return; // bebas
        }

        if ($role === 'user' && $dokuman->user_id == $userId) {
            return; // boleh edit dokumen sendiri
        }

        abort(403, 'Anda tidak berhak mengubah dokumen ini.');
    }

 public function index(Request $request)
{
    if ($redirect = $this->checkAuth()) return $redirect;

    $role   = session('user_role') ?? 'user';
    $userId = session('user_id');

    // base query
    $query = Dokumen::with('uploader', 'jenisRelasi')
        ->orderBy('tgl_upd', 'desc');

    // kalau BUKAN admin → filter hanya dokumen miliknya sendiri
    if ($role !== 'admin' && $userId) {
        $query->where('user_id', $userId);
    }

    // search
    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('nama_dokumen', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%")
              ->orWhere('penulis', 'like', "%{$search}%")
              ->orWhere('tahun_terbit', 'like', "%{$search}%");
        });
    }

    // pagination
    $dokumen = $query->paginate(12)->withQueryString();

    return view('admin.dokumen.index', compact('dokumen'));
}


    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $jenis = JenisDokumen::all();
        return view('admin.dokumen.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'file'         => 'required|mimes:pdf|max:20480',
            'deskripsi'    => 'nullable|string',
            'jenis'        => 'required|exists:tb_jenis,noid_jenisdoc',
            'penulis'      => 'nullable|string|max:191',
            'tahun_terbit' => 'nullable|digits:4',
        ]);

        $path = $request->file('file')->store('dokumen', 'public');

        Dokumen::create([
            'nama_dokumen' => $request->nama_dokumen,
            'file'         => $path,
            'deskripsi'    => $request->deskripsi,
            'jenis'        => $request->jenis,
            'user'         => session('user_name') ?? 'Admin',
            'tgl_upd'      => now(),
            'penulis'      => $request->penulis,
            'tahun_terbit' => $request->tahun_terbit,
            'user_id'      => session('user_id'),
        ]);

        return redirect()->route('admin.dokumen.index')
            ->with('ok', 'Dokumen berhasil ditambahkan.');
    }

    public function show(Dokumen $dokuman)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        if (method_exists($dokuman, 'isPdf') && !$dokuman->isPdf()) {
            return redirect()->route('admin.dokumen.index')
                ->with('error', 'Dokumen ini bukan file PDF dan tidak dapat ditampilkan di viewer.');
        }

        return view('admin.dokumen.show', compact('dokuman'));
    }

    public function edit(Dokumen $dokuman)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $this->authorizeDokumen($dokuman);

        $jenis = JenisDokumen::all();
        return view('admin.dokumen.edit', compact('dokuman','jenis'));
    }

    public function update(Request $request, Dokumen $dokuman)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $this->authorizeDokumen($dokuman);

        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'file'         => 'nullable|mimes:pdf|max:20480',
            'deskripsi'    => 'nullable|string',
            'jenis'        => 'required|exists:tb_jenis,noid_jenisdoc',
            'penulis'      => 'nullable|string|max:191',
            'tahun_terbit' => 'nullable|digits:4',
        ]);

        $data = [
            'nama_dokumen' => $request->nama_dokumen,
            'deskripsi'    => $request->deskripsi,
            'jenis'        => $request->jenis,
            'penulis'      => $request->penulis,
            'tahun_terbit' => $request->tahun_terbit,
            'user'         => session('user_name') ?? $dokuman->user,
            'tgl_upd'      => now(),
        ];

        if ($request->hasFile('file')) {
            if ($dokuman->file && Storage::disk('public')->exists($dokuman->file)) {
                Storage::disk('public')->delete($dokuman->file);
            }
            $data['file'] = $request->file('file')->store('dokumen', 'public');
        }

        $dokuman->update($data);

        return redirect()->route('admin.dokumen.index')
            ->with('ok', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Dokumen $dokuman)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $this->authorizeDokumen($dokuman);

        if ($dokuman->file && Storage::disk('public')->exists($dokuman->file)) {
            Storage::disk('public')->delete($dokuman->file);
        }

        $dokuman->delete();

        return redirect()->route('admin.dokumen.index')
            ->with('ok', 'Dokumen berhasil dihapus.');
    }
}
