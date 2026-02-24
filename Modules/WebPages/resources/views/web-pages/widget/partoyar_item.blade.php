<div class="p-2 bg-white rounded-xl shadow box_partoyar">
    <a style="border-color: #46c9cc;border-width: 2px;padding: 10px;" href="{{ url(route('webpage.partoyar.single', $item['slug'])) }}" onclick="navigateToAdvertisements('{{ $item['slug'] }}')" wire:navigate class="advertisement-card bg-white w-full border border-gray-400/20 inline-block group">
                        <span>
                            <span class="flex justify-between items-center gap-4 mb-8">
                                <span class="flex flex-col">
                                    <span class="text-[15px] font-bold text-blue-600 mb-0.5">{{ $item['title'] }}</span>
                                    @if($item['company_name'])
                                        <span class="font-medium text-gray-800">{{ $item['company_name'] }}</span>
                                    @endif

                                    <span class="mt-2 text-blue-600">توضیحات : {{  $item['description'] }}</span>
                                </span>
                                <span>
                                    <img width="45" class="rounded-[10px]" src="{{ asset($item['avatar']['x1']) }}" @if($item['avatar']['x2']) srcset="{{ asset($item['avatar']['x1']) }} 1x, {{ asset($item['avatar']['x2']) }} 2x" @endif>
                                </span>
                            </span>
                        <span class="flex items-center justify-between mb-1 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>تاریخ </div>
                                 <span class="text-blue-600" style="direction: ltr">{{   $item['date_to'] }} از {{  $item['date_from']  }} تا </span>

                            </span>
                                  <span class="flex items-center justify-between mb-1 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>ساعت </div>
                                 <span class="text-blue-600" style="direction: ltr">{{   $item['time_to'] }} از {{  $item['time_from']  }} تا </span>

                            </span>
                            <span class="flex items-center justify-between mb-1 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>حقوق هر ساعت </div>
                                <span class="text-blue-600"> {{ !empty($item['price']) ? number_format( $item['price']).' تومان ' : 'نامشخص' }} </span>

                            </span>
                                 <span class="flex items-center justify-between mb-1 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>پرکیس </div>
                                 <span class="text-blue-600"> {{  $item['percace']==1 ? 'دارد' : 'ندارد'  }}    </span>

                            </span>
                            @role('job_seeker')
                            <span class="duration-200 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 inline-block w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/20 text font-black text-gray-800">اعلام آمادگی</span>
                            @endrole
                        </span>
    </a>
</div>
