<div>
    <x-admin.widget.page-heading title="ویرایش مقاله" :breadcrumb="['dashboard', 'article']"/>

    <form wire:offline.attr="disabled" class="form-group flex flex-col gap-4" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex gap-4">
            <div class="w-full flex flex-col gap-4">
                <x-admin.widget.widget title="عنوان و نامک" class="widget-with-padding">
                    <div class="grid grid-cols-1 gap-4">
                        <x-admin.form.text-field name="form.title" title="عنوان" placeholder="عنوان را وارد نمایید" class="field-box"/>
                        <x-admin.form.text-field name="form.slug" title="نامک" placeholder="نامک را وارد نمایید" class="field-box"/>
                    </div>
                </x-admin.widget.widget>
                <x-admin.widget.widget title="دسته بندی و محتوا" class="w-full widget-with-padding">
                    <div class="flex flex-col gap-4">
                        <div class="grid grid-cols-1 gap-4">
                            <x-admin.form.rich-text-editor :ignore="true" name="form.description" id="form_description" height="700px" :content="$form['description']"/>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>
            <div class="flex-none w-[320px] flex flex-col gap-4">
                <x-admin.widget.widget title="تنظیمات مقاله" class="widget-with-padding">
                    <div class="flex flex-col gap-4 justify-between h-full">
                        {{-- Status --}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="وضعیت" searchable="true" name="form.status" id="form_status">
                                <option @selected($form['status'] == 'published') value="published">انتشار</option>
                                <option @selected($form['status'] == 'pre_publishing') value="pre_publishing">در انتظار تایید</option>
                                <option @selected($form['status'] == 'expired') value="expired">منقضی شده</option>
                                <option @selected($form['status'] == 'draft') value="draft">پیش نویس</option>
                            </x-admin.form.drop-down-field>
                        </div>
                        {{-- Job Group --}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="گروه شغلی" searchable="true" name="form.job_group_id" id="form_job_group_id" placeholder="یک یا چند گزینه را انتخاب کنید">
                                @foreach ($JobGroup as $item)
                                    <option value="{{$item['id']}}">{{$item['job_group_name']}}</option>
                                @endforeach
                            </x-admin.form.drop-down-field>
                        </div>
                        {{-- Contract --}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="نوع همکاری" searchable="true" name="form.contract_type_id" id="form_contract_type_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($ContractType as $item)
                                    <option value="{{ $item['id'] }}">{{$item['contract_type_name']}}</option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
                        {{-- Cities --}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="موقعیت مکانی" searchable="true" name="form.city_id" id="form_city_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($Cities as $city)
                                    <option value="{{ $city->id }}">{{$city->name}} <span>{{ $city->province }}</span></option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
                        {{-- Salary --}}
                        <div class="font-IranSansNum">
                            <x-admin.form.drop-down-field :ignore="true" title="حداقل حقوق" searchable="true" name="form.salary_id" id="form_salary_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($Salary as $item)
                                    <option value="{{ $item['id'] }}">{{$item['title'] }} {{ $item['id'] > 2 ? 'تومان' : ''}}</option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
                        {{-- Salary --}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="سابقه کاری" searchable="true" name="form.work_experience_id" id="form_work_experience_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($WorkExperience as $item)
                                    <option value="{{ $item['id'] }}">{{$item['title']}}</option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
                        {{-- Education --}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="مدرک تحصیلی" searchable="true" name="form.education_id" id="form_education_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($Education as $item)
                                    <option value="{{ $item['id'] }}">{{$item['title']}}</option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>
                        {{-- Gender --}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="جنسیت" searchable="true" name="form.gender" id="form_gender" placeholder="یک گزینه را انتخاب کنید">
                                <option value="1">مهم نیست</option>
                                <option value="آقا">آقا</option>
                                <option value="خانم">خانم</option>
                            </x-admin.form.drop-down-field>
                        </div>
                        {{-- Military --}}
                        <div>
                            <x-admin.form.drop-down-field :ignore="true" title="وضعیت نظام وظیفه" searchable="true" name="form.military_id" id="form_military_id" placeholder="یک گزینه را انتخاب کنید">
                                @forelse($Military as $item)
                                    <option value="{{ $item['id'] }}">{{$item['title']}}</option>
                                @empty
                                @endforelse
                            </x-admin.form.drop-down-field>
                        </div>

                        <div>
                            <button wire:offline.attr="disabled" wire:target="formSubmit" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="px-10 w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove wire:target="formSubmit">بروزرسانی</span><span wire:loading wire:target="formSubmit">درحال بررسی</span></button>
                        </div>
                    </div>
                </x-admin.widget.widget>
            </div>
        </div>
    </form>
</div>
