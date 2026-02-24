<div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9 mb-5">
        <div class="flex items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">ثبت  </div>
            </div>
        </div>

        <div>
            <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled"  enctype="multipart/form-data">
                <div class="flex flex-col gap-7">
                    <div>
                        <x-admin.form.text-field name="form.title" title=" نام و نام خانوادگی" placeholder=" نام و نام خانوادگی" :focus="true" class="field-box text-gray-700 text-[14px] font-medium  "/>
                    </div>
                    <div>
                        <x-admin.form.text-field name="form.level" title=" سمت / تخصص" placeholder=" سمت / تخصص" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                    </div>
{{--                    <div>--}}
{{--                        <x-admin.form.text-field name="form.description" title="توضیحات" placeholder="توضیحات" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>--}}
{{--                    </div>--}}
                    <div class=" bg-blue-50/90 rounded-[15px] p-7">
                        <div class="mb-10 pb-10 border-b border-gray-400/50">
                            <div class="font-semibold text-blue-600 relative text-center mb-6">
                                <span>تصویر   را انتخاب  نمایید</span>
                            </div>
                            <div class="font-YekanBakhNum">

                                <x-admin.form.image-field2 name="image" id="image" :thumbnail='$image' :current-image='is_array($form["current_image"]) ? $form["current_image"]  : $form["current_image"]'   btn-title="تصویر   را انتخاب کنید" class="[&_img]:rounded-[5px] [&_img]:w-[100px] [&_img]:mx-auto [&_input]:hidden [&_.btn-name]:text-center [&_.btn-name]:w-full  [&_.btn-name]:border  [&_.btn-name]:border-blue-600/20  [&_.btn-name]:mt-5 [&_.btn-name]:p-2 [&_.btn-name]:rounded-[6px] [&_.btn-name]:font-medium [&_.btn-name]:text-blue-600/70"/>

                            </div>
                        </div>
                    </div>

                </div>

                <div class="flex justify-start pt-5 mt-6">
                    <div class="flex items-center gap-5">
                        <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 py-4 text-[16px] font-medium !rounded-[12px] !h-auto submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                            <div wire:loading.remove wire:target="formSubmit" class="w-max">ثبت  </div>
                            {{--                            <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>--}}
                        </button>
                        {{--                        <div class="p-4 text-[16px] font-medium w-full submit-btn duration-200 border border-blue-600/10 hover:bg-blue-500/5 hover:border-blue-600/20 text-blue-600 inline-block rounded-[12px] cursor-pointer">ذخیره پیش نویس</div>--}}
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
