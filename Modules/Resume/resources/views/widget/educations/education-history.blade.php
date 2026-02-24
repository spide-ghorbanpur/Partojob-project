<div class="flex items-center justify-between mb-6 border-b border-gray-300 pb-6">
    <div class="flex items-center gap-4">
        <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
            <x-web-pages.icons.icon name="teacher" class="w-[19px] h-[19px] stroke-blue-600"/>
            <span>سوابق تحصیلی</span>
        </div>
    </div>

    @if(count($data))
        @foreach($data as $key => $item)
            <div wire:key="education-{{ $item->id }}">
                <livewire:resume::widget.educations.education-update-modal :data="$item"/>
            </div>
        @endforeach
    @else
        <div @click="isOpen = !isOpen" @keydown.escape="isOpen = false" class="group duration-200 hover:text-blue-600/90 gap-2 text-blue-600/50 font-medium cursor-pointer flex flex-col justify-center items-center text-[15px] p-2">
            <x-web-pages.icons.icon name="add" class="w-6 h-6 stroke-blue-600/50 group-hover:stroke-blue-600/90 duration-200"/>

        </div>
    @endif

    <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex flex-col gap-6">
            <div class="grid sm:grid-cols-2 items-start gap-6">
                <div>
                    <x-admin.form.drop-down-field :ignore="true" title="مقطع تحصیلی" searchable="true" name="form.education_id" id="form_education_id" placeholder="یک گزینه را انتخاب کنید">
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
                <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                    <div wire:loading.remove wire:target="formSubmit" class="w-max">افزودن سابقه تحصیلی</div>
                    <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>
                </button>
            </div>
        </div>
    </form>       
</div>
