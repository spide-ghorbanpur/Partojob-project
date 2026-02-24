<div>
    <div class="bg-white md:shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] md:rounded-[10px] p-6 sm:p-9 mb-5 overflow-hidden">
        <div class="flex gap-3 flex-col sm:flex-row items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">پرتویار-آگهی ها</div>
            </div>


        </div>

        <div class="flex flex-col">

                <div>
                    @if(session()->has('message'))
                        <div class="text-green-600 mb-3">{{ session('message') }}</div>
                    @endif

                    <table class="w-full text-left border-collapse text-center">
                        <thead class="bg-gray-100">
                        <tr>

                            <th class="p-2 border text-left text-sm md:text-base">عنوان</th>
                            <th class="p-2 border text-left text-sm md:text-base">کارفرما</th>
                            <th class="p-2 border text-left text-sm md:text-base">مرکز</th>
                            <th class="p-2 border text-left text-sm md:text-base">اعلام آمادگی</th>
                            <th class="p-2 border text-left text-sm md:text-base">وضعیت</th>
                            <th class="p-2 border text-left text-sm md:text-base">ویرایش</th>
                            <th class="p-2 border text-left text-sm md:text-base">حذف</th>

                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $item)
                            <tr class="border-b">


                                <!-- عنوان -->
                                <td class="p-2">{{ $item['title'] }}</td>
                                <td class="p-2">{{ $item->user->first_name }} {{ $item->user->last_name }}</td>
                                <td class="p-2">{{ $item->user->company->name }} </td>
                                <td class="p-2">


  <a  href="{{ route('admin.partoyar.request_list',$item->id) }}"  class="  px-1.5 py-0.5 text-[13px] rounded-full   text-white" style="background: #353535">
    {{\Modules\Partoyar\Models\Partoyar_rel::where('partoyar_id', $item->id)->count()}}
  </a>
  </td>
                                <td class="p-2" style="width: 20%">
                                    @if($item['status']==0)
                                        <span style="color: #ff4800">در انتظار انتشار</span>
                                    @endif
                                    @if($item['status']==1)
                                        <span style="color: green">منتشر شده</span>
                                    @endif
                                    @if($item['status']==2)
                                        <span style="color: red"> رد شده    </span>
                                    @endif
                                </td>
                                <!-- ویرایش -->
                                <td class="p-2" style="width: 20%">


                                    <a href="{{ route('admin.partoyar.edit', $item['id']) }}"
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

        </div>
    </div>
</div>
