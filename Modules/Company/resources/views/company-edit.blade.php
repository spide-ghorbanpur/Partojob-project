<div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9 mb-5">
        <div class="flex items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">پروفایل مرکز تصویربراری</div>
            </div>
            @if($CompanyData->slug)
                <div><a href="{{ url(route('companies.show', $CompanyData->slug)) }}" target="_blank" class="text-blue-600 font-semibold duration-200 hover:text-red-400 flex items-center gap-2 group">مشاهده پروفایل
                        <x-web-pages.icons.icon name="export" class="w-3 h-3 stroke-blue-600 duration-200 group-hover:stroke-red-400"/>
                    </a></div>
            @endif
        </div>

        <div>
            <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
                <div class="flex xl:flex-row flex-col gap-11 items-start">
                    <div class="w-full flex flex-col gap-6">
                        <div class="grid sm:grid-cols-2 items-start gap-6">
                            <div>
                                <x-admin.form.text-field name="form.name" title=" نام مرکز" placeholder="نام مرکز را وارد نمایید" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                            </div>
                            <div style="display: none">
                                <x-admin.form.text-field name="form.subtitle" title=" شعار مرکز" placeholder="شعار مرکز را وارد نمایید" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                            </div>
                            <div>
                                <lable style="text-align: right;display: block ">بخش ها:</lable>

                                 @foreach (\Modules\SectionGroup\Models\SectionGroup::all() as $item)
                                   <div class="" style="width: 150px;margin-top: 10px;float: right"> <input type="checkbox" {{    in_array($item['id'],$form['sections']) ? 'checked' :'' }}  wire:model="sectionarr" value="{{$item['id']}}"      >&nbsp;&nbsp;{{$item['section_group_name']}} </div>
                                @endforeach
                            </div>
                            <div>
                                <x-admin.form.text-field name="form.website" title="وب سایت" placeholder="وب سایت را وارد نمایید" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                            </div>
                            <div class="font-IranSansNum" style="display: none">
                                <x-admin.form.drop-down-field :ignore="true" title="تعداد پرسنل" searchable="true" name="form.personnel" id="form_personnel" placeholder="یک گزینه را انتخاب کنید">
                                    <option value="1">تا 5 نفر</option>
                                    <option value="5">5 تا 10 نفر</option>
                                    <option value="10">10 تا 25 نفر</option>
                                    <option value="25">25 تا 50 نفر</option>
                                    <option value="50">بیش از 50 نفر</option>
                                </x-admin.form.drop-down-field>

                            </div>

                            <div>
                                <x-admin.form.text-field name="form.phone" title="تلفن" placeholder="تلفن را وارد نمایید" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                            </div>
                        </div>
                        <div>
                            <x-admin.form.text-field name="form.address" title="آدرس" placeholder="آدرس را وارد نمایید" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                        </div>
                        <div>
                            <x-admin.form.rich-text-editor title="درباره مرکز" :ignore="true" name="form.biography" id="form_biography" :content="$form['biography']"/>
                        </div>

                    </div>
                    <div class="flex-none w-full xl:w-[300px]">
                        <div class="flex flex-col gap-6">
                            <div class=" bg-blue-50/90 rounded-[15px] p-7">
                                <div class="mb-10 pb-10 border-b border-gray-400/50">
                                    <div class="font-semibold text-blue-600 relative text-center mb-6">
                                        <span>تصویر لوگو را انتخاب و بارگذاری نمایید</span>
                                    </div>
                                    <div class="font-YekanBakhNum">
                                        <x-admin.form.image-field name="avatar" id="avatar" :thumbnail='$avatar' :current-image='is_array($form["current_avatar"]) ? $form["current_avatar"]["preview"] : $form["current_avatar"]' btn-title="تصویر لوگو را انتخاب کنید" class="[&_img]:rounded-[15px] [&_img]:w-[100px] [&_img]:mx-auto [&_input]:hidden [&_.btn-name]:text-center [&_.btn-name]:w-full  [&_.btn-name]:border  [&_.btn-name]:border-blue-600/20  [&_.btn-name]:mt-5 [&_.btn-name]:p-2 [&_.btn-name]:rounded-[6px] [&_.btn-name]:font-medium [&_.btn-name]:text-blue-600/70"/>
                                    </div>
                                </div>
                                <div>
                                    <div class="font-semibold text-blue-600 relative text-center mb-6">
                                        <span>تصویر کاور را انتخاب و بارگذاری نمایید</span>
                                    </div>
                                    <div class="font-YekanBakhNum">
                                        <x-admin.form.image-field name="cover" id="cover" :thumbnail='$cover' :current-image='is_array($form["current_cover"]) ? $form["current_cover"]["preview"] : $form["current_cover"]' btn-title="تصویر کاور را انتخاب کنید" class="[&_img]:rounded-[5px] [&_img]:w-[100px] [&_img]:mx-auto [&_input]:hidden [&_.btn-name]:text-center [&_.btn-name]:w-full  [&_.btn-name]:border  [&_.btn-name]:border-blue-600/20  [&_.btn-name]:mt-5 [&_.btn-name]:p-2 [&_.btn-name]:rounded-[6px] [&_.btn-name]:font-medium [&_.btn-name]:text-blue-600/70"/>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-5">
                                <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="w-full flex justify-center px-3 py-3 text-[14px] font-medium !h-auto submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                                    <div wire:loading.remove wire:target="formSubmit" class="w-max">بروزرسانی پـروفایل</div>
                                    <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
