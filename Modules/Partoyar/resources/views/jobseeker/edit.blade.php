<div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9 mb-5">
        <div class="flex items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">بروزرسانی  </div>
            </div>
        </div>

        <div>
            <form wire:offline.attr="disabled" class="form-group" wire:submit.prevent="formSubmit" wire:loading.attr="disabled"  enctype="multipart/form-data">
                <div class="flex flex-col gap-7">
                    <input type="hidden" name="id"  wire:model.defer="form.id">
                    {{-- عنوان شغل --}}
                    <div wire:key="form.title" class="field-box text-gray-700 text-[14px] font-medium" x-data="{ show: true }">
                        <div class="flex flex-col relative">
                            <input dir="auto" id="form.title" name="title"  wire:model.defer="form.title" type="text" class="order-1" placeholder="عنوان شغل مورد نیاز">
                            <label for="form.title">عنوان شغل درخواستی</label>
                        </div>
                        @error('form.title') <span class="text-red-400  text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- تاریخ از – تا --}}
                    <div class="grid md:grid-cols-2 gap-4">

                        <div wire:key="form.date_to" class="field-box text-gray-700 text-[14px] font-medium" x-data="{}">
                            <div class="flex flex-col relative">
                                <input dir="auto" id="form.date_from" name="date_from"  wire:model.defer="form.date_from"  type="text"  data-jdp placeholder="تاریخ از" class="order-1">
                                <label for="form.date_to">تاریخ از</label>
                            </div>
                        </div>
                        <div wire:key="form.date_to" class="field-box text-gray-700 text-[14px] font-medium" x-data="{}">
                            <div class="flex flex-col relative">
                                <input dir="auto" id="form.date_to" name="date_to" wire:model.defer="form.date_to" type="text"  data-jdp placeholder="تاریخ تا" class="order-1">
                                <label for="form.date_to">تاریخ تا</label>
                            </div>
                        </div>
                    </div>

                    {{-- ساعت از – تا --}}
                    <div class="grid md:grid-cols-2 gap-4">
                        <!-- ساعت از -->
                        <div class="field-box text-gray-700 text-[14px] font-medium">
                            <div class="flex flex-col relative">
                                <select id="time_from" name="time_from" wire:model.defer="form.time_from">
                                    @for ($h = 0; $h < 24; $h++)
                                        @foreach([0,30] as $m)
                                            @php
                                                $hour = str_pad($h,2,'0',STR_PAD_LEFT);
                                                $minute = str_pad($m,2,'0',STR_PAD_LEFT);
                                                $time = $hour.':'.$minute;
                                            @endphp
                                            <option value="{{ $time }}">{{ $time }}</option>
                                        @endforeach
                                    @endfor
                                </select>
                                <label for="time_from" style="top: -10px;">ساعت از</label>
                            </div>
                        </div>

                        <!-- ساعت تا -->
                        <div class="field-box text-gray-700 text-[14px] font-medium">
                            <div class="flex flex-col relative">
                                <select id="time_to" name="time_to" wire:model.defer="form.time_to">
                                    @for ($h = 0; $h < 24; $h++)
                                        @foreach([0,30] as $m)
                                            @php
                                                $hour = str_pad($h,2,'0',STR_PAD_LEFT);
                                                $minute = str_pad($m,2,'0',STR_PAD_LEFT);
                                                $time = $hour.':'.$minute;
                                            @endphp
                                            <option value="{{ $time }}">{{ $time }}</option>
                                        @endforeach
                                    @endfor
                                </select>
                                <label for="time_to"  style="top: -10px;">ساعت تا</label>
                            </div>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-1 gap-4">
                        <!-- ساعت از -->
                        <div class="field-box text-gray-700 text-[14px] font-medium mt-2 mb-3">
                            <div class="flex flex-wrap gap-3 mb-3">
                                @foreach(\Modules\Partoyar\Models\Partoyarem::weeksday() as $key => $item)
                                    <div class="w-[120px] mt-2 flex items-center" style="margin-right: 25px;">
                                        <input type="checkbox"  {{  $this->form[''.$key.''] == 1 ? 'checked' : '' }}  wire:model.defer="form.{{ $key }}"  name="{{ $key }}" value="{{ $item  }}">
                                        <span class="ml-2">&nbsp;&nbsp;&nbsp;{{ $item }}</span>
                                    </div>
                                @endforeach
                                <label for="time_from" style="top: -18px;">ایام هفته</label>
                            </div>
                        </div>


                    </div>

                    {{-- مبلغ پرداختی --}}
                    <div wire:key="form.hourly_rate" class="field-box text-gray-700 text-[14px] font-medium">
                        <div class="flex flex-col relative">
                            <input dir="auto" id="form.hourly_rate"  name="price"    wire:model.defer="form.price" type="number" class="order-1" placeholder="مبلغ پرداختی به ازای هر ساعت">
                            <label for="form.hourly_rate">مبلغ درخواستی (ساعتی / تومان)</label>
                        </div>
                    </div>





                    {{-- توضیحات --}}
                    <div wire:key="form.description" class="field-box text-gray-700 text-[14px] font-medium">
                        <div class="flex flex-col relative">
                            <textarea id="form.description" name="description"  wire:model.defer="form.description" class="order-1" rows="4" placeholder="توضیحات"></textarea>
                            <label for="form.description">توضیحات</label>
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


@push('css')

    <link rel="stylesheet" href="/backend/datapick/jalalidatepicker.min.css">
    <script src="/backend/datapick/jquery.min.js"></script>

    <script type="text/javascript" src="/backend/datapick/jalalidatepicker.min.js"></script>

    <!-- jQuery Timepicker CSS -->



    <style>
        select {
            text-transform: none;
            padding: 10px;
            background: #fff;
            border: 1px solid #e6ecf1;
            border-radius: 5px;
        }
        .arrowUp
        {
            display: none !important;
        }
        .arrowDown
        {
            display: none !important;
        }
    </style>
@endpush
@push('js')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            initJalali();
        });

        document.addEventListener('livewire:navigated', () => {
            initJalali();
        });

        function initJalali() {
            if (typeof jalaliDatepicker !== 'undefined') {
                jalaliDatepicker.startWatch();
            }
        }
    </script>

@endpush
