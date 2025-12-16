<?php

namespace App\Http\Controllers;

use App\Models\FaqItem;
use Illuminate\Http\Request;

class FaqItemController extends Controller
{
    /**
     * Tampilkan daftar FAQ (admin).
     */
    public function index()
    {
        // Urut berdasarkan kolom "sort_order" lalu id
        $faqItems = FaqItem::orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('faq.index', compact('faqItems'));
    }

    /**
     * Form tambah FAQ baru.
     */
    public function create()
    {
        return view('faq.create');
    }

    /**
     * Simpan FAQ baru.
     */
    public function store(Request $request)
    {
        // Validasi input (TANPA is_active, akan kita handle manual)
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Jika sort_order kosong, set otomatis setelah sort_order terbesar
        if (!array_key_exists('sort_order', $validated) || $validated['sort_order'] === null) {
            $maxOrder = FaqItem::max('sort_order') ?? 0;
            $validated['sort_order'] = $maxOrder + 1;
        }

        // Checkbox aktif/tidak → pakai has() → true/false
        $validated['is_active'] = $request->has('is_active');

        FaqItem::create($validated);

        return redirect()
            ->route('faq.index')
            ->with('success', 'FAQ baru berhasil ditambahkan.');
    }

    /**
     * (Opsional) Detail satu FAQ.
     */
    public function show(FaqItem $faqItem)
    {
        return view('faq.show', compact('faqItem'));
    }

    /**
     * Form edit FAQ.
     */
    public function edit(FaqItem $faqItem)
    {
        return view('faq.edit', compact('faqItem'));
    }

    /**
     * Update FAQ.
     */
    public function update(Request $request, FaqItem $faqItem)
    {
        // Validasi input (lagi-lagi tanpa is_active)
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Kalau sort_order dikosongkan, pakai nilai lama
        if (!array_key_exists('sort_order', $validated) || $validated['sort_order'] === null) {
            $validated['sort_order'] = $faqItem->sort_order ?? 0;
        }

        // Checkbox aktif/tidak
        $validated['is_active'] = $request->has('is_active');

        $faqItem->update($validated);

        return redirect()
            ->route('faq.index')
            ->with('success', 'FAQ berhasil diperbarui.');
    }

    /**
     * Hapus FAQ.
     */
    public function destroy(FaqItem $faqItem)
    {
        $faqItem->delete();

        return redirect()
            ->route('faq.index')
            ->with('success', 'FAQ berhasil dihapus.');
    }
}
