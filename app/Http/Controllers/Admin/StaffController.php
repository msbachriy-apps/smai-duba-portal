<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $staffs = Staff::when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.staff.index', compact('staffs', 'category'));
    }

    public function create(): View
    {
        return view('admin.staff.form', ['staff' => new Staff(['is_active' => true, 'order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateStaff($request);
        $data['photo'] = $this->handleImageUpload($request, 'photo', 'staffs');

        Staff::create($data);

        return redirect()->route('admin.staff.index')->with('success', 'Data guru / tendik berhasil ditambahkan.');
    }

    public function edit(Staff $staff): View
    {
        return view('admin.staff.form', compact('staff'));
    }

    public function update(Request $request, Staff $staff): RedirectResponse
    {
        $data = $this->validateStaff($request);
        $data['photo'] = $this->handleImageUpload($request, 'photo', 'staffs', $staff->photo);

        $staff->update($data);

        return redirect()->route('admin.staff.index')->with('success', 'Data guru / tendik berhasil diperbarui.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $this->deleteStoredImage($staff->photo);
        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Data guru / tendik berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateStaff(Request $request): array
    {
        $v = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nip_nuptk' => ['nullable', 'string', 'max:60'],
            'category' => ['required', 'string', 'in:pimpinan,guru,tendik'],
            'order' => ['nullable', 'integer', 'min:0'],
            'position' => ['required', 'array'],
            'position.id' => ['required', 'string', 'max:150'],
            'position.en' => ['nullable', 'string', 'max:150'],
            'position.ar' => ['nullable', 'string', 'max:150'],
            'subject' => ['nullable', 'array'],
            'quote' => ['nullable', 'array'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        return [
            'name' => $v['name'],
            'nip_nuptk' => $v['nip_nuptk'] ?? null,
            'category' => $v['category'],
            'order' => (int) ($v['order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'position' => [
                'id' => $v['position']['id'],
                'en' => ($v['position']['en'] ?? null) ?: $v['position']['id'],
                'ar' => ($v['position']['ar'] ?? null) ?: $v['position']['id'],
            ],
            'subject' => [
                'id' => $v['subject']['id'] ?? null,
                'en' => ($v['subject']['en'] ?? null) ?: ($v['subject']['id'] ?? null),
                'ar' => ($v['subject']['ar'] ?? null) ?: ($v['subject']['id'] ?? null),
            ],
            'quote' => [
                'id' => $v['quote']['id'] ?? null,
                'en' => ($v['quote']['en'] ?? null) ?: ($v['quote']['id'] ?? null),
                'ar' => ($v['quote']['ar'] ?? null) ?: ($v['quote']['id'] ?? null),
            ],
        ];
    }
}
