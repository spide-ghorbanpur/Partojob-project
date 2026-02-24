<div>
    <x-admin.widget.page-heading title="ویرایشگر صفحه نخست" :breadcrumb="['dashboard', 'page-editor']"/>

    <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex gap-4">
            <div class="w-full flex flex-col gap-4">
                <x-admin.widget.widget title="سکشن اول" class="widget-with-padding">
                    <div class="flex flex-col gap-7">
                        <div class="field-box flex gap-6">
                            <div class="flex flex-col relative w-full">
                                {{-- Category --}}
                                <x-admin.form.drop-down-field :ignore="true" title="انتخاب محتوا" multiple searchable="true" name="form.section_1" id="form_section_1" placeholder="یک یا چند گزینه را انتخاب کنید" max-item-count="4">
                                    @foreach ($dataList as $data)
                                        <option value="{{$data->id}}" @selected(in_array($data->id, $form['section_1'] ?? []))>{{$data->title}}</option>
                                    @endforeach
                                </x-admin.form.drop-down-field>
                            </div>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>
            <div class="min-w-[320px] w-[320px] flex flex-col gap-6 sticky h-full top-[100px]">
                <x-admin.widget.widget title="تنظیمات صفحه" class="widget-with-padding">
                    <div class="flex flex-col gap-4 justify-between h-full">
                        <div>
                            <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="w-full mb-1 px-10 submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8] font-[500]"><span wire:loading.remove>ویرایش صفحه</span><span wire:loading>درحال بررسی</span></button>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>
        </div>
    </form>
</div>
