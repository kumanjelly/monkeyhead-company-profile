<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'image'    => 'File harus berupa gambar.',
            'mimes'    => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'max'      => ':attribute terlalu besar/panjang.',
        ];
    }

    public function index()
    {
        return view('admin.galleries.index', ['galleries' => Gallery::latest()->paginate(12)]);
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => ['required', 'string', 'max:150'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image'   => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], $this->messages());

        $data['image'] = $request->file('image')->store('galleries', 'public');
        Gallery::create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title'   => ['required', 'string', 'max:150'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], $this->messages());

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($gallery->image);
            $data['image'] = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil diubah.');
    }

    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil dihapus.');
    }
}