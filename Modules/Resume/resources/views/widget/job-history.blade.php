<div class="flex items-center justify-between mb-6 border-b border-gray-300 pb-6">
    <div class="flex items-center gap-4">
        <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
            <x-web-pages.icons.icon name="job" stroke="2" class="w-[19px] h-[19px] stroke-blue-600"/>
            <span>سوابق شغلی</span>
        </div>
    </div>

    @if(count($jobHistories))
        @foreach($jobHistories as $key => $job)
            <div wire:key="job-history-{{ $job->id }}">
                <livewire:jobhistory::update-modal :data="$job"/>
            </div>
        @endforeach
    @else
        <div @click="isOpen = !isOpen" @keydown.escape="isOpen = false" class="group duration-200 hover:text-blue-600/90 gap-2 text-blue-600/50 font-medium cursor-pointer flex flex-col justify-center items-center text-[15px] p-2">
            <x-web-pages.icons.icon name="add" class="w-6 h-6 stroke-blue-600/50 group-hover:stroke-blue-600/90 duration-200"/>

        </div>
    @endif

    <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex flex-col gap-6">
            <div class="grid md:grid-cols-2 items-start gap-6">
                <div>
                    <x-admin.form.text-field name="form.job_title" title="عنوان شغلی (سمت)" placeholder="عنوان شغلی را وارد نمایید" class="field-box"/>
                </div>
                <div>
                    <x-admin.form.text-field name="form.company_name" title="نام مرکز" placeholder="نام مرکز را وارد نمایید" class="field-box"/>
                </div>
                <div>
                    <x-admin.form.text-field :number="true" max-length="4" name="form.from_year" title="سال شروع به همکاری" placeholder="سال شروع همکاری را وارد نمایید" class="field-box"/>
                </div>
                <div>
                    <x-admin.form.drop-down-field :ignore="true" title="ماه شروع به همکاری" searchable="true" name="form.from_month" id="form_from_month" placeholder="یک گزینه را انتخاب کنید">
                        <option value="1">فروردین</option>
                        <option value="2">اردیبهشت</option>
                        <option value="3">خرداد</option>
                        <option value="4">تیر</option>
                        <option value="5">مرداد</option>
                        <option value="6">شهریور</option>
                        <option value="7">مهر</option>
                        <option value="8">آبان</option>
                        <option value="9">آذر</option>
                        <option value="10">دی</option>
                        <option value="11">بهمن</option>
                        <option value="12">اسفند</option>
                    </x-admin.form.drop-down-field>
                </div>
                @if(!$form['on_working'])
                    <div>
                        <x-admin.form.text-field :number="true" max-length="4" name="form.to_year" title="سال پایان همکاری" placeholder="سال پایان همکاری را وارد نمایید" class="field-box"/>
                    </div>
                    <div>
                        <x-admin.form.drop-down-field :ignore="true" title="ماه پایان همکاری" searchable="true" name="form.to_month" id="form_to_month" placeholder="یک گزینه را انتخاب کنید">
                            <option value="1">فروردین</option>
                            <option value="2">اردیبهشت</option>
                            <option value="3">خرداد</option>
                            <option value="4">تیر</option>
                            <option value="5">مرداد</option>
                            <option value="6">شهریور</option>
                            <option value="7">مهر</option>
                            <option value="8">آبان</option>
                            <option value="9">آذر</option>
                            <option value="10">دی</option>
                            <option value="11">بهمن</option>
                            <option value="12">اسفند</option>
                        </x-admin.form.drop-down-field>
                    </div>
                @endif
            </div>
            <div>
                <x-admin.form.switch-field :ignore="true" title="هنوز در حال همکاری با این مرکز هستم." name="form.on_working" id="on_working"/>
            </div>
        </div>

        <div class="flex justify-end pt-5 mt-6 border-t border-gray-200">
            <div></div>

            <div class="flex items-center gap-5">
                <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                    <div wire:loading.remove wire:target="formSubmit" class="w-max">افزودن سابقه شغلی</div>
                    <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>
                </button>
            </div>
        </div>
    </form>
        
</div>
