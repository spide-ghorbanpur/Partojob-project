<div class="card-box w-full">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6 border-b border-gray-300 pb-6">
        <div class="flex items-center gap-4">
            <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
                <x-web-pages.icons.icon name="like" class="w-[19px] h-[19px] stroke-blue-600"/>
                <span>شغل مورد نظر</span>
            </div>
        </div>
    </div>

    {{-- Current Values --}}
    <div class="flex flex-col gap-2.5 font-IranSansNum mb-6">
        @if($form['current_job_group'])
            <div class="flex items-center justify-between gap-6 bg-gray-300/30 px-4 py-2 rounded-[10px]">
                <div class="text-blue-600 font-medium text-[12px]">گروه شغلی</div>
                <div class="text-gray-700 font-medium">{{ $form['current_job_group'] }}</div>
            </div>
        @endif

        @if($data['salaryprice'])
            <div class="flex items-center justify-between gap-6 bg-gray-300/30 px-4 py-2 rounded-[10px]">
                <div class="text-blue-600 text-[12px]">حقوق درخواستی</div>
                <div class="text-gray-700 font-medium">{{ $data['salaryprice'] }}</div>
            </div>
        @endif
    </div>

    {{-- Inline Form --}}
    <form
        wire:submit.prevent="formSubmit"
        wire:loading.attr="disabled"
        class="form-group font-IranSansNum space-y-6"
    >

        {{-- Job Groups --}}
        <div>
            <div class="text-[14px] font-semibold text-gray-700 mb-3">
                گروه‌های شغلی
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach (\Modules\JobGroup\Models\JobGroup::all() as $item)
                    <label class="flex items-center gap-2 text-[13px] text-gray-700 cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model="jobGrouparr"
                            value="{{ $item->id }}"
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >
                        {{ $item->job_group_name }}
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Salary --}}
        <div>
            <x-admin.form.text-field
                name="form.salaryprice"
                title="حقوق درخواستی (تومان)"
                placeholder="مثال: از 30 میلیون تا 50 میلیون تومان"
                class="field-box text-gray-700 text-[14px] font-medium"
            />
        </div>

        {{-- Actions --}}
        <div class="flex justify-end pt-6 border-t border-gray-200">
            <button
                type="submit"
                wire:target="formSubmit"
                wire:loading.attr="disabled"
                wire:loading.class="opacity-70 pointer-events-none"
                class="px-10 h-10 rounded-[6px] bg-blue-600 hover:bg-blue-700 text-white font-medium transition"
            >
                <span wire:loading.remove wire:target="formSubmit">ذخیره تغییرات</span>
                <span wire:loading wire:target="formSubmit">در حال ذخیره…</span>
            </button>
        </div>

    </form>
</div>
