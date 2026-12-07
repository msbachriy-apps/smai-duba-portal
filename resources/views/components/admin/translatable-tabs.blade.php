@props(['title' => 'Konten 3 Bahasa (ID | EN | AR)'])

<div x-data="{ langTab: 'id' }" class="rounded-xl border border-gray-200 bg-white overflow-hidden">
    <div class="px-4 sm:px-5 py-3 bg-gray-50/80 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <span class="text-xs font-semibold text-gray-700">{{ $title }}</span>
        <div class="inline-flex rounded-lg bg-gray-200/70 p-0.5 gap-0.5 self-start sm:self-auto" role="tablist">
            <button type="button"
                    @click="langTab = 'id'"
                    :class="langTab === 'id' ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-600 hover:text-gray-900'"
                    class="px-3 py-1 rounded-md text-xs font-semibold transition-all cursor-pointer">
                Indonesia (ID)
            </button>
            <button type="button"
                    @click="langTab = 'en'"
                    :class="langTab === 'en' ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-600 hover:text-gray-900'"
                    class="px-3 py-1 rounded-md text-xs font-semibold transition-all cursor-pointer">
                English (EN)
            </button>
            <button type="button"
                    @click="langTab = 'ar'"
                    :class="langTab === 'ar' ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-600 hover:text-gray-900'"
                    class="px-3 py-1 rounded-md text-xs font-semibold transition-all cursor-pointer">
                العربية (AR)
            </button>
        </div>
    </div>

    <div class="p-4 sm:p-5">
        <div x-show="langTab === 'id'" class="space-y-4">
            {{ $id ?? '' }}
        </div>
        <div x-show="langTab === 'en'" x-cloak class="space-y-4">
            {{ $en ?? '' }}
        </div>
        <div x-show="langTab === 'ar'" x-cloak dir="rtl" class="space-y-4 font-arabic text-start">
            {{ $ar ?? '' }}
        </div>
    </div>
</div>
