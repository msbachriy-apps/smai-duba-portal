<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $facilities = Facility::orderBy('order')->orderBy('id')->paginate(15);

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => new Facility(['quantity' => 1, 'order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateFacility($request);
        $data['image'] = $this->handleImageUpload($request, 'image', 'facilities');

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Sarana / prasarana berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $data = $this->validateFacility($request);
        $data['image'] = $this->handleImageUpload($request, 'image', 'facilities', $facility->image);

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Sarana / prasarana berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteStoredImage($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Sarana / prasarana berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFacility(Request $request): array
    {
        $v = $request->validate([
            'category' => ['required', 'string', 'in:akademik,ibadah,asrama,olahraga'],
            'quantity' => ['required', 'integer', 'min:1'],
            'order' => ['nullable', 'integer', 'min:0'],
            'name' => ['required', 'array'],
            'name.id' => ['required', 'string', 'max:150'],
            'description' => ['required', 'array'],
            'description.id' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        return [
            'category' => $v['category'],
            'quantity' => (int) $v['quantity'],
            'order' => (int) ($v['order'] ?? 0),
            'name' => [
                'id' => $v['name']['id'],
                'en' => ($v['name']['en'] ?? null) ?: $v['name']['id'],
                'ar' => ($v['name']['ar'] ?? null) ?: $v['name']['id'],
            ],
            'description' => [
                'id' => $v['description']['id'],
                'en' => ($v['description']['en'] ?? null) ?: $v['description']['id'],
                'ar' => ($v['description']['ar'] ?? null) ?: $v['description']['id'],
            ],
        ];
    }
}
