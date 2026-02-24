<div x-data="{ openModals: {} }">
    <div class="flex gap-3">
        <div class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-6 duration-200 bg-gray-300/30 px-4 p-2 rounded-[10px]">
            <div class="flex flex-col gap-1">
                <div class="text-blue-600 font-medium"><span>{{ $data->education }} {{ $data->field_if_study }}</span></div>
                <div class="text-blue-600/60 font-medium text-[12px]">{{ $data->university_name }}</div>
            </div>
            <div><span class="inline-block bg-blue-600/80 text-white font-medium h-[22px] leading-[24px] px-2 rounded-[4px]">{{ $data->to_date ?: 'در حال تحصیل'  }}</span></div>
        </div>

        <div @click="openModals[{{ $data->id }}] = !openModals[{{ $data->id }}]" @keydown.escape="openModals[{{ $data->id }}] = false" class="flex flex-col items-center justify-center gap-3 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-5 p-4 rounded-[10px] relative group cursor-pointer">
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
                                <x-web-pages.icons.icon name="teacher" stroke="2" class="w-[18px] h-[18px] stroke-blue-600"/>
                                <span>سابقه تحصیلی</span>
                            </div>
                        </div>

                        <div @click="openModals[{{ $data->id }}] = !openModals[{{ $data->id }}]" @keydown.escape="openModals[{{ $data->id }}] = false" class="relative group cursor-pointer">
                            <x-web-pages.icons.icon name="close" class="w-5 h-5 stroke-gray-600 group-hover:stroke-red-400 duration-200"/>
                        </div>
                    </div>

                    <div>
                        <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
                            <div class="flex flex-col gap-6">
                                <div class="grid sm:grid-cols-2 items-start gap-6">
                                    <div>
                                        <x-admin.form.drop-down-field :ignore="true" title="مقطع تحصیلی" searchable="true" name="form.education_id" id="form_education_id_{{$data->id}}" placeholder="یک گزینه را انتخاب کنید">
                                            @foreach($EducationLevel as $item)
                                                <option value="{{ $item->id }}">{{ $item->title }}</option>
                                            @endforeach
                                        </x-admin.form.drop-down-field>
                                    </div>
                                    <div>
                                        <x-admin.form.text-field name="form.field_if_study" title="رشته تحصیلی" placeholder="رشته تحصیلی را وارد نمایید" class="field-box"/>
                                    </div>
                                    <div>
                                        <x-admin.form.text-field name="form.university_name" title="نام دانشگاه" placeholder="نام دانشگاه را وارد نمایید" class="field-box"/>
                                    </div>
                                    @if(!$form['on_training'])
                                        <div>
                                            <x-admin.form.text-field :number="true" max-length="4" name="form.to_date" title="سال اخذ مدرک" placeholder="سال اخذ مدرک را وارد نمایید" class="field-box"/>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <x-admin.form.switch-field :ignore="true" title="هنوز مشفول تحصیل هستم." name="form.on_training" id="on_training"/>
                                </div>
                            </div>

                            <div class="flex justify-end pt-5 mt-6 border-t border-gray-200">
                                <div></div>

                                <div class="flex items-center gap-5">
                                    <div @click="openModals[{{ $data->id }}] = false" class="px-10 w-full submit-btn duration-200 bg-blue-600/10 hover:bg-blue-600/20 text-blue-600 font-medium inline-block h-10 leading-10 rounded-[5px] cursor-pointer">انصراف</div>
                                    <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                                        <div wire:loading.remove wire:target="formSubmit" class="w-max">افزودن سابقه تحصیلی</div>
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
