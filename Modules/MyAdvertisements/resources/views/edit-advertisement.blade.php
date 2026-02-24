<div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9 mb-5">
        <div class="flex items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">ویرایش آگهی شغلی</div>
            </div>
        </div>

        <div>
            @if (auth()->user()->company->can_add_ads())
            <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
                <div class="flex flex-col gap-7">
                    <div>
                        <x-admin.form.text-field name="form.title" title=" عنوان آگهی" placeholder="  عنوان آگهی،  برای مثال استخدام تایپیست لاتین ، کارشناس ام آر آی و ..." :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                    </div>
                    <div class="grid md:grid-cols-3 gap-7">
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="گروه شغلی" searchable="true" name="form.job_group_id" id="form_job_group_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($JobGroup as $item)
                                    <option value="{{ $item['id'] }}">{{$item['job_group_name']}}</option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="نوع همکاری" searchable="true" name="form.contract_type_id" id="form_contract_type_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($ContractType as $item)
                                    <option value="{{ $item['id'] }}">{{$item['contract_type_name']}}</option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="موقعیت مکانی" searchable="true" name="form.city_id" id="form_city_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($Cities as $city)
                                    <option value="{{ $city->id }}">{{$city->name}}  </option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
                        <div>
                            <x-admin.form.text-field name="form.salaryprice" title="  حقوق(تومان)" placeholder=" مثال : از 30 میلیون تومان تا 50 میلیون تومان" :focus="true" class="field-box text-gray-700 text-[14px] font-medium"/>
                        </div>
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="پرکیس" searchable="true" name="form.percase" id="form_percase" placeholder="یک گزینه را انتخاب کنید">

                                <option value="1">دارد</option>
                                <option value="0">ندارد</option>
                            </x-admin.form.drop-down-field>
                        </div>
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="سابقه کاری" searchable="true" name="form.work_experience_id" id="form_work_experience_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($WorkExperience as $item)
                                    <option value="{{ $item['id'] }}">{{$item['title']}}</option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
{{--                        <div>--}}
{{--                            <x-admin.form.drop-down-field :ignore="true" title="مدرک تحصیلی" searchable="true" name="form.education_id" id="form_education_id" placeholder="یک گزینه را انتخاب کنید">--}}
{{--                                @forelse($Education as $item)--}}
{{--                                    <option value="{{ $item['id'] }}">{{$item['title']}}</option>--}}
{{--                                @empty--}}
{{--                                @endforelse--}}
{{--                            </x-admin.form.drop-down-field>--}}
{{--                        </div>--}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="جنسیت" searchable="true" name="form.gender" id="form_gender" placeholder="یک گزینه را انتخاب کنید">
                                <option value="1">مهم نیست</option>
                                <option value="آقا">آقا</option>
                                <option value="خانم">خانم</option>
                            </x-admin.form.drop-down-field>
                        </div>
                        <div id="form_military_statusbox" style="display: {{ $form['gender'] == 'خانم' ? 'none' : 'block' }}">
                            <x-admin.form.drop-down-field :ignore="true" title="وضعیت نظام وظیفه" searchable="true" name="form.military_id" id="form_military_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($Military as $item)
                                    <option value="{{ $item['id'] }}">{{$item['title']}}</option>
                                @empty
                                @endforelse

                                {{--                                <option value="1">مهم نیست</option>--}}
                                {{--                                <option value="پایان خدمت">پایان خدمت</option>--}}
                                {{--                                <option value="معافیت دائم">معافیت دائم</option>--}}
                                {{--                                <option value="معافیت تحصیلی">معافیت تحصیلی</option>--}}
                                {{--                                <option value="درحال انجام">درحال انجام</option>--}}
                                {{--                                <option value="مشمول">مشمول</option>--}}
                            </x-admin.form.drop-down-field>
                        </div>
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="وضعیت پایان طرح" searchable="true" name="form.plan" id="form_plan" placeholder="یک گزینه را انتخاب کنید">
                                <option value="مهم نیست">مهم نیست</option>
                                <option value="ندارد">ندارد</option>
                                <option value="دارد">دارد</option>
                            </x-admin.form.drop-down-field>
                        </div>
                    </div>

                    <div>
                        <p style="color: #717171;">   لطفا در این قسمت ایام حضور در هفته و مدت زمان حضور روزانه و هر مطلبی که لازمه کارجو در جریان باشد را قید بفرمایید</p>

                        <x-admin.form.text-area-field title="شرح شغل" :ignore="true" name="form.description" id="form_description" :content="$form['description']"/>
                    </div>
                </div>

                <div class="flex justify-start pt-5 mt-6">
                    <div class="flex items-center gap-5">
                        <button type="submit" wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 py-4 text-[16px] font-medium !rounded-[12px] !h-auto submit-btn duration-200 bg-blue-600/90 hover:bg-blue-600 text-white hover:saturate-[0.8]">
                            <div wire:loading.remove wire:target="formSubmit" class="w-max">بروزرسانی آگــهی</div>
                            <div wire:loading wire:target="formSubmit" class="w-max">درحال بررسی</div>
                        </button>
{{--                        <div @click="isOpen = false" class="p-4 text-[16px] font-medium w-full submit-btn duration-200 border border-blue-600/10 hover:bg-blue-500/5 hover:border-blue-600/20 text-blue-600 inline-block rounded-[12px] cursor-pointer">ذخیره پیش نویس</div>--}}
                    </div>
                </div>
            </form>
            @else

                <div class="flex flex-row pt-5 mt-6">

                    <div class="text-red-600 font-[900] text-[15px]">کاربر گرامی، جهت ثبت آگهی لطفا پروفایل خود را تکمیل نمایید</div>
                </div>
                <div class="flex flex-row pt-5 mt-6">
                    <a   href="/panel/company/edit"    class="text-white   bg-blue-600 duration-200 hover:saturate-150 hover:bg-gray-200 lg:px-5 px-3 h-[41px] leading-[41px] rounded-[10px] text-[14px] font-bold flex items-center">

                        <span >  تمکیل پروفایل</span>  </span>

                    </a>

                </div>
            @endif
        </div>
    </div>
</div>
@push('scripts')

    <script>


        document.getElementById('form_gender').addEventListener('change', (e) => {
            const value = e.target.value;

            const militaryBox = document.getElementById('form_military_statusbox');

            if (value === 'خانم') {
                militaryBox.style.display = 'none';
            } else {
                militaryBox.style.display = 'block';
            }
        });


    </script>
@endpush
