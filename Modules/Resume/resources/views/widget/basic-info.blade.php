<div class="card-box w-full">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6 border-b border-gray-300 pb-6">
        <div class="flex items-center gap-4">
            <div class="text-blue-600 font-bold text-[15px] flex items-center gap-2">
                <x-web-pages.icons.icon name="user-2" class="w-[19px] h-[19px] stroke-blue-600"/>
                <span>اطلاعات پایه</span>
            </div>
        </div>
    </div>

    {{-- Current Values --}}
     {{-- <div class="flex flex-col gap-2.5 font-IranSansNum">
        @if(auth()->user()->first_name || auth()->user()->last_name)
            <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
                <div class="text-blue-600 font-medium text-[12px]">نام و نام خانوادگی</div>
                <div class="text-gray-700 font-medium">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
            </div>
        @endif
        @if($form['gender'])
            <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
                <div class="text-blue-600 font-medium text-[12px]">جنسیت</div>
                <div class="text-gray-700 font-medium">{{ $form['gender'] }}</div>
            </div>
        @endif
        @if($form['marital_status'])
            <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
                <div class="text-blue-600 font-medium text-[12px]">وضعیت تاهل</div>
                <div class="text-gray-700 font-medium">{{ $form['marital_status'] }}</div>
            </div>
        @endif
        @if($form['military_status'])
            <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
                <div class="text-blue-600 font-medium text-[12px]">وضعیت نظام وظیفه</div>
                <div class="text-gray-700 font-medium">{{ $form['military_status'] }}</div>
            </div>
        @endif
        @if($form['city_name'])
            <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
                <div class="text-blue-600 font-medium text-[12px]">شهر محل سکونت</div>
                <div class="text-gray-700 font-medium">{{ $form['city_name'] }}</div>
            </div>
        @endif
        @if($form['plan'])
            <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
                <div class="text-blue-600 font-medium text-[12px]">  وضعیت پایان طرح</div>
                <div class="text-gray-700 font-medium">{{ $form['plan'] }}</div>
            </div>
        @endif
        @if($form['birth_year'])
            <div class="flex items-center justify-between gap-6 duration-200 bg-gray-300/30 hover:bg-gray-300/50 px-4 p-1.5 rounded-[10px]">
                <div class="text-blue-600 font-medium text-[12px]">سال تولد</div>
                <div class="text-gray-700 font-medium">{{ $form['birth_year'] }}</div>
            </div>
        @endif
    </div> --}}
    <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled">
        <div class="flex flex-col gap-6">
            <div class="grid sm:grid-cols-2 items-start gap-6">
                <div>
                    <x-admin.form.drop-down-field :ignore="true" title="جنسیت"  searchable="true" name="form.gender" id="form_gender" placeholder="یک گزینه را انتخاب کنید">
                        <option @selected($form['gender'] == 'آقا') value="آقا">آقا</option>
                        <option @selected($form['gender'] == 'خانم') value="خانم">خانم</option>
                    </x-admin.form.drop-down-field>
                </div>
                <div>
                    <x-admin.form.drop-down-field :ignore="true" title="وضعیت تاهل" searchable="true"  name="form.marital_status" id="form_marital_status" placeholder="یک گزینه را انتخاب کنید">
                        <option @selected($form['marital_status'] == 'متاهل') value="متاهل">متاهل</option>
                        <option @selected($form['marital_status'] == 'مجرد') value="مجرد">مجرد</option>
                    </x-admin.form.drop-down-field>
                </div>
                <div id="form_military_statusbox" style="display: {{ $form['gender'] == 'خانم' ? 'none' : 'block' }}">

                    <x-admin.form.drop-down-field  :ignore="true" title="وضعیت نظام وظیفه" searchable="true" name="form.military_status" id="form_military_status" placeholder="یک گزینه را انتخاب کنید">
                        <option @selected($form['military_status'] == 'پایان خدمت') value="پایان خدمت">پایان خدمت</option>
                        <option @selected($form['military_status'] == 'معافیت دائم') value="معافیت دائم">معافیت دائم</option>
                        <option @selected($form['military_status'] == 'معافیت تحصیلی') value="معافیت تحصیلی">معافیت تحصیلی</option>
                        <option @selected($form['military_status'] == 'درحال انجام') value="درحال انجام">درحال انجام</option>
                        <option @selected($form['military_status'] == 'مشمول') value="مشمول">مشمول</option>
                    </x-admin.form.drop-down-field>

                </div>
                <div>
                    <x-admin.form.drop-down-field :ignore="true" title="شهر محل سکونت" searchable="true" name="form.city_id" id="form_city_id" placeholder="یک گزینه را انتخاب کنید">
                        @forelse($Cities as $city)
                            <option @selected($form['city_id'] == $city->id) value="{{ $city->id }}">{{$city->name}} <span>{{ $city->province }}</span></option>
                        @empty
                        @endforelse
                    </x-admin.form.drop-down-field>
                </div>
                <div>
                    <x-admin.form.drop-down-field :ignore="true" title="وضعیت پایان طرح" searchable="true" name="form.plan" id="form_plan" placeholder="یک گزینه را انتخاب کنید">
                        <option @selected($form['plan'] == 'ندارد') value="ندارد">ندارد</option>
                        <option @selected($form['plan'] == 'دارد') value="دارد">دارد</option>
                    </x-admin.form.drop-down-field>
                </div>

                <div>
                    <x-admin.form.text-field :number="true" :max-length="4" name="form.birth_year" title="سال تولد" :focus="true" class="field-box text-gray-700 text-[14px] font-medium font-IranSansNum"/>
                </div>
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