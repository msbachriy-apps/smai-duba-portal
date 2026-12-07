@props([
    'name' => 'image',
    'label' => 'Gambar',
    'currentUrl' => null,
    'hasCurrent' => false,
    'hint' => 'Format JPG, PNG, atau WEBP (maks. 2 MB).',
])

<div x-data="{
        previewUrl: @js($currentUrl),
        markedDelete: false,
        handleFile(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.markedDelete = false;
            const reader = new FileReader();
            reader.onload = (e) => { this.previewUrl = e.target.result; };
            reader.readAsDataURL(file);
        },
        toggleRemove() {
            this.markedDelete = !this.markedDelete;
            if (this.markedDelete) {
                this.$refs.fileInput.value = '';
                this.previewUrl = null;
            } else {
                this.previewUrl = @js($currentUrl);
            }
        }
    }"
    class="space-y-1.5">
    <label for="{{ $name }}" class="block text-xs font-semibold text-gray-700">
        {{ $label }}
    </label>

    <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50/70 p-3 flex flex-col sm:flex-row items-start sm:items-center gap-3.5">
        <div class="w-20 h-20 rounded-lg border border-gray-200 bg-white overflow-hidden flex items-center justify-center shrink-0">
            <template x-if="previewUrl">
                <img :src="previewUrl" alt="{{ $label }}" class="w-full h-full object-cover">
            </template>
            <template x-if="!previewUrl">
                <span class="material-symbols-outlined text-[24px] text-gray-300">image</span>
            </template>
        </div>

        <div class="flex-1 min-w-0 space-y-2 w-full">
            <input x-ref="fileInput"
                   id="{{ $name }}"
                   name="{{ $name }}"
                   type="file"
                   accept="image/jpeg,image/png,image/webp"
                   @change="handleFile($event)"
                   class="block w-full text-xs text-gray-500 file:me-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-gray-200 file:text-xs file:font-semibold file:bg-white file:text-gray-700 hover:file:bg-gray-100 cursor-pointer">

            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-[11px] text-gray-500">{{ $hint }}</p>
                @if ($hasCurrent)
                    <input type="hidden" name="remove_{{ $name }}" :value="markedDelete ? '1' : '0'">
                    <button type="button"
                            @click="toggleRemove()"
                            :class="markedDelete ? 'bg-red-600 text-white border-red-600' : 'bg-white text-red-600 border-red-200 hover:bg-red-50'"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border text-[11px] font-semibold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[14px]">delete</span>
                        <span x-text="markedDelete ? 'Batal Hapus' : 'Hapus Gambar'"></span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
