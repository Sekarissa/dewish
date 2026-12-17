<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class IngredientManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Ingredient::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('benefits', 'like', "%{$search}%");
            });
        }

        $ingredients = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('admin.ingredients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'benefits' => ['required', 'string'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (Ingredient::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('ingredients', 'public');
        }

        Ingredient::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'image' => $imagePath,
            'benefits' => $validated['benefits'],
        ]);

        return redirect()
            ->route('admin.ingredients.index')
            ->with('success', 'Ingredient berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient)
    {
        return view('admin.ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'benefits' => ['required', 'string'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Ingredient::where('slug', $slug)
            ->where('id', '!=', $ingredient->id)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        // Simpan gambar lama sebelum data diperbarui.
        $oldImage = $ingredient->image;
        $imagePath = $oldImage;

        // Upload gambar baru jika ada.
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('ingredients', 'public');
        }

        $ingredient->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'image' => $imagePath,
            'benefits' => $validated['benefits'],
        ]);

        // Hapus gambar lama setelah gambar baru berhasil disimpan.
        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.ingredients.index')
            ->with('success', 'Ingredient berhasil diperbarui.');
    }

    public function destroy(Ingredient $ingredient)
    {
        $imagePath = $ingredient->image;

        $ingredient->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('admin.ingredients.index')
            ->with('success', 'Ingredient berhasil dihapus.');
    }
}
