<div>
    <div class="container mt-10 relative z-[2]  ">
        <h1 style="font-size: 17px">نتیجه جستجو</h1>
    </div>
    <div class="container mt-10 relative z-[2] grid grid-cols-4 gap-4 grid-cols-ms-fw">
        {{-- Advertisements --}}
        @foreach($Advertisements as $item)

                <a  href="{{ url(route('advertisements.show', $item['slug'])) }}" onclick="navigateToAdvertisements('{{ $item['slug'] }}')" wire:navigate class="advertisement-card bg-white w-full border border-gray-400/20 inline-block group">
                        <span class="pointer-events-none">
                            <span class="flex justify-between items-center gap-4 mb-8">
                                <span class="flex flex-col">
                                    <span class="text-[15px] font-bold text-blue-600 mb-0.5">{{ $item['title'] }}</span>
                                    @if($item['company_name'])
                                        <span class="font-medium text-gray-800">{{ $item['company_name'] }}</span>
                                    @endif
                                </span>
                                <span>
                                    <img width="45" class="rounded-[10px]" src="{{ asset($item['avatar']['x1']) }}" @if($item['avatar']['x2']) srcset="{{ asset($item['avatar']['x1']) }} 1x, {{ asset($item['avatar']['x2']) }} 2x" @endif>
                                </span>
                            </span>
                            <span class="grid grid-cols-3 items-center text-center font-semibold mb-8">
                                <span class="flex flex-col items-center gap-0.5">
                                    <span class="text-gray-800 text-[12px]">قرارداد</span>
                                    <span class="text-blue-600">{{ $item['contract_type_name'] }}</span>
                                </span>
                                <span class="flex flex-col items-center gap-0.5">
                                    <span class="text-gray-800 text-[12px]">جنسیت</span>
                                    <span class="text-blue-600">{{ $item['gender'] != '1' ? $item['gender'] : 'آقا و خانم' }}</span>
                                </span>

                            </span>
                            <span class="flex items-center justify-between mb-5 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>حقــــوق </div>

                                         <span class="text-blue-600"> {{ !empty($item['salaryprice']) ? $item['salaryprice'] : 'نامشخص' }}</span>

                            </span>
                                            @role('job_seeker')
                            <span class="duration-200 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 inline-block w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/20 text font-black text-gray-800">ارسال رزومه</span>
                                               @endrole
                        </span>
                </a>

        @endforeach
        @if ($Advertisements->count() == 0)
            <h1 style="font-size: 17px ;width: 100%;border: 2px  solid #eee;padding: 20px;" class="border-b-red-400 border-black ">موردی یافت نشد!  </h1>
        @endif


    </div>
</div>
