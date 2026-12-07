<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $query = Feedback::latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->value());
        }

        $feedbacks = $query->paginate(15)->withQueryString();
        $newCount = Feedback::where('status', 'baru')->count();

        return view('admin.feedback.index', compact('feedbacks', 'newCount'));
    }

    public function show(Feedback $feedback): View
    {
        if ($feedback->status === 'baru') {
            $feedback->update(['status' => 'diproses']);
        }

        return view('admin.feedback.show', compact('feedback'));
    }

    public function update(Request $request, Feedback $feedback): RedirectResponse
    {
        $v = $request->validate([
            'status' => ['required', 'string', 'in:baru,diproses,selesai'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $feedback->update($v);

        return redirect()->route('admin.feedback.show', $feedback)->with('success', 'Tindak lanjut saran/keluhan berhasil disimpan.');
    }

    public function quickStatus(Request $request, Feedback $feedback): RedirectResponse
    {
        $v = $request->validate([
            'status' => ['required', 'string', 'in:baru,diproses,selesai'],
        ]);

        $feedback->update(['status' => $v['status']]);

        return back()->with('success', 'Status saran berhasil diperbarui.');
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return redirect()->route('admin.feedback.index')->with('success', 'Pesan saran/keluhan berhasil dihapus.');
    }
}
