dd(get_class($itemad->user));
<div>
    <div class="bg-white md:shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] md:rounded-[10px] p-6 sm:p-9 mb-5 overflow-hidden">
        <div class="flex gap-3 flex-col sm:flex-row items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">پرتویار- بانک اطلاعاتی</div>
            </div>


        </div>

        <div class="flex flex-col">

                <div>
                    @if(session()->has('message'))
                        <div class="text-green-600 mb-3">{{ session('message') }}</div>
                    @endif
                        <div class="flex flex-wrap gap-3 mb-3">

                            <form action="">
                                <label for="">دسته شغلی کارجو</label>
                                <div class="flex flex-wrap gap-3 mb-3">
                                    @foreach(\Modules\JobGroup\Models\JobGroup::all() as $item)
                                        <div class="w-[120px] mt-2 flex items-center" style="margin-right: 25px;">
                                            <input type="checkbox" {{ request()->input('jobGrouparr') ? in_array( $item->id ,request()->input('jobGrouparr') ) ?  'checked' : '' : '' }}  name="jobGrouparr[]" value="{{ $item->id }}">
                                            <span class="ml-2">&nbsp;&nbsp;&nbsp;{{ $item->job_group_name }}</span>

                                        </div>

                                    @endforeach
                                </div>
                                <label for="">  ایام هفته </label>
                                <div class="flex flex-wrap gap-3 mb-3">
                                    @foreach(\Modules\Partoyar\Models\Partoyarem::weeksday() as $key => $item)
                                        <div class="w-[120px] mt-2 flex items-center" style="margin-right: 25px;">
                                            <input type="checkbox"  {{  request()->input(''.$key.'') == 1 ? 'checked' : '' }}   name="{{ $key }}" value="1">
                                            <span class="ml-2">&nbsp;&nbsp;&nbsp;{{$item }}</span>

                                        </div>

                                    @endforeach
                                </div>

                                <button
                                    type="submit" value="filter" name="action"
                                    class="mt-3 px-4 py-2 bg-blue-600 text-white rounded" style="color: #fff"
                                >
                                    اعمال فیلتر
                                </button>
                            </form>
                        </div>
                        <hr>
                    <table class="w-full text-left border-collapse text-center">
                        <thead class="bg-gray-100">
                        <tr>

                            <th class="p-2 border text-left text-sm md:text-base">عنوان</th>
                            <th class="p-2 border text-left text-sm md:text-base">کارجو</th>
                            <th class="p-2 border text-left text-sm md:text-base">شغل ها</th>
                            <th class="p-2 border text-left text-sm md:text-base">موبایل</th>

                            <th class="p-2 border text-left text-sm md:text-base">رزومه</th>

                            <th class="p-2 border text-left text-sm md:text-base">تاریخ  </th>
                            <th class="p-2 border text-left text-sm md:text-base">روزهای درخواستی</th>
                            <th class="p-2 border text-left text-sm md:text-base">ساعت  </th>
                            <th class="p-2 border text-left text-sm md:text-base">مبلغ هر ساعت (تومان)  </th>
                            <th class="p-2 border text-left text-sm md:text-base">توضیحات  </th>
                            <th class="p-2 border text-left text-sm md:text-base">حذف</th>

                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $itemad)
                            @if ($itemad->user->checkjobs(request()->input('jobGrouparr')))
                            <tr class="border-b">


                                <!-- عنوان -->
                                <td class="p-2">{{ $itemad['title'] }}</td>
                                <td class="p-2">{{ $itemad->user->first_name }} {{ $itemad->user->last_name }}</td>
                                <td class="p-2">{{implode(' , ',$itemad->user->jobs() )}} </td>
                                <td class="p-2"><a href="tel:{{ $itemad->user->mobile }} ">{{ $itemad->user->mobile }} </a> </td>
                                <td class="p-2"><a style="color: blue" href="{{ route('job_seeker.resume', array_merge(['id' => $itemad->user->id], request()->all())) }}">مشاهده</a></td>

                                <td class="p-2" style="direction: ltr">{{   $itemad['date_to'] }} از  تا{{  $itemad['date_from']  }}   </td>
                                <td class="p-2">{{      $itemad->days()}} </td>
                                <td class="p-2" style="direction: ltr">{{   $itemad['time_to'] }}  از تا{{  $itemad['time_from']  }}  </td>
                                <td class="p-2">{{ !empty($itemad['price']) ? number_format( $itemad['price']).' تومان ' : 'نامشخص' }} </td>

                                <td class="p-2">{{  $itemad['description'] }}</td>


                                <!-- حذف با تایید -->
                                <td class="p-2" style="width: 20%">


                                    <button wire:click="deleteTeam({{ $itemad['id'] }})"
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
                            @endif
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
