<div x-data="{ openModals: {} }">
    <div class="flex gap-3">
        <div class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-6 duration-200 bg-gray-300/30 px-4 p-2 rounded-[10px]">
            <div class="flex flex-col gap-1">
                <div class="text-blue-600 font-medium"><span>{{ $data->job_title }}</span></div>
                <div class="text-blue-600/60 font-medium text-[12px]">{{ $data->company_name }} - {{ $data->from_year }}</div>
            </div>
            <div><span class="inline-block bg-blue-600/80 text-white font-medium h-[22px] leading-[24px] px-2 rounded-[4px]">{{ $data->duration_label }}</span></div>
        </div>
        <div @click="openModals[{{ $data->id }}] = !openModals[{{ $data->id }}]" @keydown.escape="openModals[{{ $data->id }}] = false" class="flex flex-col items-center justify-center gap-3 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-5 p-2 rounded-[10px] relative group cursor-pointer">
            <x-web-pages.icons.icon name="edit" class="w-4 h-4 stroke-blue-600 group-hover:stroke-red-400"/>
            <span class="tooltip group-hover:mb-1.5 group-hover:visible group-hover:opacity-100">ویرایش</span>
        </div>
    </div>

    <div class="modal-section">
        <div x-show="openModals[{{ $data->id }}]" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-25 backdrop-blur-[7px]">

            <div x-show="openModals[{{ $data->id }}]"
                 x-on:close-modal.window="openModals[{{ $data->id }}] = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95" class="modal-content w-full md:w-[40%] bg-white p-6 md:rounded-lg shadow-lg overflow-auto max-h-[calc(100vh-150px)]">

                <div class="inner-content">
                    <div class="flex items-center justify-between mb-5 border-b border-gray-300 pb-4">
                        <div class="flex items-center gap-4">
                            <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
                                <x-web-pages.icons.icon name="job" stroke="2" class="w-[18px] h-[18px] stroke-blue-600"/>
                                <span>ویرایش سوابق شغلی</span>
                            </div>
                        </div>

                        <div @click="openModals[{{ $data->id }}] = !openModals[{{ $data->id }}]" @keydown.escape="openModals[{{ $data->id }}] = false" class="relative group cursor-pointer">
                            <x-web-pages.icons.icon name="close" class="w-5 h-5 stroke-gray-600 group-hover:stroke-red-400 duration-200"/>
                        </div>
                    </div>

                    <div>
                        <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit({{$data->id}})" wire:loading.attr="disabled">
                            <div class="flex flex-col gap-6">
                                <div class="grid sm:grid-cols-2 items-start gap-6">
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
                                        <x-admin.form.drop-down-field :ignore="true" title="ماه شروع به همکاری" searchable="true" name="form.from_month" id="form_from_month_{{ $data->id }}" placeholder="یک گزینه را انتخاب کنید">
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
                                    <div class="{{ !$form['on_working'] ? '' : 'hidden' }}">
                                        <x-admin.form.text-field :number="true" max-length="4" name="form.to_year" title="سال پایان همکاری" placeholder="سال پایان همکاری را وارد نمایید" class="field-box"/>
                                    </div>
                                    <div class="{{ !$form['on_working'] ? '' : 'hidden' }}">
                                        <x-admin.form.drop-down-field :ignore="true" title="ماه پایان همکاری" searchable="true" name="form.to_month" id="form_to_month_{{ $data->id }}" placeholder="یک گزینه را انتخاب کنید">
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
                                </div>
                                <div>
                                    <x-admin.form.switch-field :ignore="true" title="هنوز در حال همکاری با این مرکز هستم." name="form.on_working" id="on_working_{{$data->id}}"/>
                                </div>
                            </div>

                            <div class="flex justify-between pt-5 mt-6 border-t border-gray-200">
                                <div>
                                    <button type="button" wire:offline.attr="disabled" wire:click="removeHistory" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-4 relative group w-full submit-btn duration-200 bg-red-400/10 hover:bg-red-400/20 text-red-400 font-medium h-10 leading-10 rounded-[5px] cursor-pointer flex items-center gap-3">
                                        <x-web-pages.icons.icon name="delete" class="w-5 h-5 stroke-red-400"/>
                                        <span class="tooltip group-hover:mb-1.5 group-hover:visible group-hover:opacity-100 leading-normal !pt-1 !px-3 text-nowrap">حذف سابقه</span>
                                    </button>
                                </div>

                                <div class="flex items-center gap-4">
                                    <div @click="openModals[{{ $data->id }}] = false" class="px-10 w-full submit-btn duration-200 bg-blue-600/10 hover:bg-blue-600/20 text-blue-600 font-medium inline-block h-10 leading-10 rounded-[5px] cursor-pointer">انصراف</div>
                                    <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                                        <div wire:loading.remove wire:target="formSubmit" class="w-max">بروزرسانی</div>
                                        <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
