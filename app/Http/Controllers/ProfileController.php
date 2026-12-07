<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\SchoolProfile;
use App\Models\Staff;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        class_exists(\Illuminate\Database\Eloquent\Collection::class);
        class_exists(SchoolProfile::class);
        class_exists(Staff::class);
        class_exists(Facility::class);

        $profiles = Cache::remember('public.profile.sections', 3600, function () {
            return SchoolProfile::whereIn('key', ['identitas', 'sambutan', 'sejarah', 'visi', 'misi'])
                ->get()
                ->keyBy('key');
        });

        $staffs = Cache::remember('public.profile.staffs', 3600, function () {
            return Staff::active()->orderBy('order')->get();
        });

        $facilities = Cache::remember('public.profile.facilities', 3600, function () {
            return Facility::orderBy('order')->get();
        });

        return view('pages.profile', compact('profiles', 'staffs', 'facilities'));
    }
}
