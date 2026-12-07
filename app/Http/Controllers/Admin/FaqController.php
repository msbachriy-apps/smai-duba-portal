<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::orderBy('order')->orderBy('id')->paginate(15);

        return view('admin.faqs.index', compact('faqs'));
    }

    public function create(): View
    {
        return view('admin.faqs.form', ['faq' => new Faq(['order' => 0, 'is_active' => true, 'category' => 'ppdb'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Faq::create($this->validateFaq($request));

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validateFaq($request));

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFaq(Request $request): array
    {
        $v = $request->validate([
            'category' => ['required', 'string', 'in:ppdb,akademik,pesantren,biaya,umum'],
            'order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'question' => ['required', 'array'],
            'question.id' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'array'],
            'answer.id' => ['required', 'string'],
        ]);

        return [
            'category' => $v['category'],
            'order' => (int) ($v['order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'question' => [
                'id' => $v['question']['id'],
                'en' => ($v['question']['en'] ?? null) ?: $v['question']['id'],
                'ar' => ($v['question']['ar'] ?? null) ?: $v['question']['id'],
            ],
            'answer' => [
                'id' => $v['answer']['id'],
                'en' => ($v['answer']['en'] ?? null) ?: $v['answer']['id'],
                'ar' => ($v['answer']['ar'] ?? null) ?: $v['answer']['id'],
            ],
        ];
    }
}
