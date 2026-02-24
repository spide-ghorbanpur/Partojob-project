<div>
    <div class="bg-white md:shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] md:rounded-[10px] p-6 sm:p-9 mb-5 overflow-hidden">
        <div class="flex gap-3 flex-col sm:flex-row items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">پرتویار</div>
            </div>
            @if (auth()->user()->partoyar_rule == 1)
            <div class="flex items-center gap-[11px]">
                <div><a href="{{ url(route('panel.jobseeker.partoyar.create')) }}" wire:navigate target="_blank" class="group hover:text-blue-600 duration-200 text-blue-600 font-bold p-1.5 px-6 border border-gray-200 hover:border-blue-600/40 hover:bg-blue-600/5 rounded-full flex items-center gap-2"><span><x-web-pages.icons.icon name="add-2" stroke="2.5" class="w-[15px] h-[15px] stroke-blue-600 group-hover:stroke-blue-600 duration-200"/></span><span>ایجاد  </span></a></div>
            </div>
                @endif
        </div>
        <h1 style="font-size: 17px">    پرتویار،نیروی جایگزین موقت در مواقع ضروری</h1>
        <br>
        <p style="font-size: 14px">

            گاهی اوقات پرسنل مرکز شما برای چند روز امکان حضور در محل کار را ندارد و پیدا کردن جایگزین موقت چالش بر انگیز است!
            با سرویس پرتویار در سایت پرتوجاب میتوانید فورا درخواست نیروی موقت دهید.
        </p>


        <div class="flex flex-col">
        @if (auth()->user()->partoyar_rule == 0)
                 <p>
           {!! \Modules\AppSetting\Models\AppSetting::where('meta_key', 'partoyar_rule')->value('meta_value') !!}
                 </p>
                <label class="flex items-center gap-2 cursor-pointer select-none" style="padding: 10px;
  border: 1px solid #25795e;margin-top: 50px">
                    <input
                        type="checkbox"
                        wire:model="form.partoyar_rule"
                        wire:change="partoyarRuleChanged"  value="1"
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                    >
                    <span class="text-sm text-black-700">
        قبول قوانین
    </span>
                </label>
        @else
                <div>
                    @if(session()->has('message'))
                        <div class="text-green-600 mb-3">{{ session('message') }}</div>
                    @endif

                    <table class="w-full text-left border-collapse text-center">
                        <thead class="bg-gray-100">
                        <tr>

                            <th class="p-2 border text-left text-sm md:text-base">عنوان</th>
                            <th class="p-2 border text-left text-sm md:text-base">ویرایش</th>
                            <th class="p-2 border text-left text-sm md:text-base">حذف</th>

                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $item)
                            <tr class="border-b">


                                <!-- عنوان -->
                                <td class="p-2">{{ $item['title'] }}</td>

                                <!-- ویرایش -->
                                <td class="p-2 text-center" style="width: 20%">


                                    <a href="{{ route('panel.jobseeker.partoyar.edit', $item['id']) }}"
                                       class="text-blue-600 hover:text-blue-800">       <svg style="margin: 0px auto;" xmlns="http://www.w3.org/2000/svg"
                                                                                             fill="none" viewBox="0 0 24 24"
                                                                                             stroke="currentColor" class="w-5 h-5 text-blue-600 hover:text-blue-800">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15.232 5.232l3.536 3.536M4 13v7h7l11-11-7-7L4 13z" />
                                        </svg></a>
                                </td>

                                <!-- حذف با تایید -->
                                <td class="p-2" style="width: 20%">


                                    <button wire:click="deleteTeam({{ $item['id'] }})"
                                            onclick="confirm('آیا مطمئن هستید می‌خواهید این همکار حذف شود؟') || event.stopImmediatePropagation()"
                                            class="text-red-600 hover:text-red-800">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             fill="none" viewBox="0 0 24 24"
                                             stroke="currentColor" class="w-5 h-5 text-red-600 hover:text-red-800">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-1 12H6L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $list->links() }}
                    </div>
                </div>
            @endif


        </div>
    </div>
</div>
