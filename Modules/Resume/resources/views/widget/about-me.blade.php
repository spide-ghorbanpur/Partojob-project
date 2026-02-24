<div class="grid-item mb-5 w-full bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-4 sm:p-9">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6 border-b border-gray-300 pb-6">
        <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
            <x-web-pages.icons.icon name="my-user" class="w-[18px] h-[18px] stroke-blue-600"/>
            <span>درباره من</span>
        </div>
    </div>

    <!-- Profile info -->
    <div class="flex items-center gap-7 mb-8">
        <img class="rounded-[20px]" width="90"
             src="{{ is_array($form["current_avatar"]) ? asset($form["current_avatar"]["sizes"]["profile"]) : $form["current_avatar"] }}"
             alt="">

        <div class="flex flex-col">
            <div class="text-blue-600 font-bold text-[14px] mb-1">
                {{ $form['first_name'] }} {{ $form['last_name'] }}
            </div>
            <div class="font-medium text-gray-700/80 mb-2">
                {{ $form['job_title'] ?: 'عنوان شغلی ثبت نشده است' }}
            </div>
        </div>
    </div>

    <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex flex-col gap-6">
            <div class="grid sm:grid-cols-2 items-start gap-6">
                <div>
                    <x-admin.form.text-field name="form.first_name" title="نام" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                </div>
                <div>
                    <x-admin.form.text-field name="form.last_name" title="نام خانوادگی" class="field-box text-gray-700 text-[14px] font-medium"/>
                </div>
            </div>

            <div>
                <x-admin.form.text-field name="form.job_title" title="عنوان شغلی" class="field-box text-gray-700 text-[14px] font-medium"/>
            </div>

            <div>
                <x-admin.form.drop-down-field :ignore="true" title="وضعیت شغلی" searchable="true" name="form.job_status" id="form_job_status" placeholder="یک گزینه را انتخاب کنید">
                    <option @selected($form['job_status'] == 'جویای کار') value="جویای کار">جویای کار</option>
                    <option @selected($form['job_status'] == 'شاغل') value="شاغل">شاغل</option>
                    <option @selected($form['job_status'] == 'در جستجو شغل بهتر') value="در جستجو شغل بهتر">در جستجو شغل بهتر</option>
                </x-admin.form.drop-down-field>
            </div>
        </div>

        <div class="flex justify-end pt-5 mt-6 border-t border-gray-200">

            <div class="flex items-center gap-5">
                <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                    <div wire:loading.remove wire:target="formSubmit" class="w-max">ذخیره تغییرات</div>
                    <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>
                </button>
            </div>
        </div>
    </form>
</div>