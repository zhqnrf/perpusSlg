<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisDokumen;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    public function index()
    {
        // urut abjad biar rapi
        $list = JenisDokumen::orderBy('nama_jenis', 'asc')->get();

        return view('admin.jenis.index', compact('list'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_jenis' => 'nullable|string|max:255',
        ], [
            'nama_jenis.max' => 'Nama jenis maksimal 255 karakter.',
        ]);

        JenisDokumen::create($data);

        return redirect()
            ->route('admin.jenis.index')
            ->with('success', 'Jenis dokumen berhasil ditambahkan.');
    }

    public function update(Request $request, JenisDokumen $jenis)
    {
        $data = $request->validate([
            'nama_jenis' => 'nullable|string|max:255',
        ], [
            'nama_jenis.max' => 'Nama jenis maksimal 255 karakter.',
        ]);

        $jenis->update($data);

        return redirect()
            ->route('admin.jenis.index')
            ->with('success', 'Jenis dokumen berhasil diperbarui.');
    }

    public function destroy(JenisDokumen $jenis)
    {
        $jenis->delete();

        return redirect()
            ->route('admin.jenis.index')
            ->with('success', 'Jenis dokumen berhasil dihapus.');
    }
}
