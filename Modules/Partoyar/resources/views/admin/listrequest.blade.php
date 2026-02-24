@push('css')
    <style>
        .advertisement-card
        {
            border-color: #eee !important;
        }
        .acord *
        {
            color: #5b6b79;
        }
        @media (max-width: 576px) {
            .mc
            {
                display: inline-grid !important;
            }
            .sm-f13 {
                font-size: 13px !important;
            }
            .md-grid-cols-5 {
                grid-template-columns: repeat(1, minmax(0, 1fr));
            }
            .md-grid-cols-4 {
                grid-template-columns: repeat(1, minmax(0, 1fr));
            }
            .acord *
            {
                font-size: 12px;

            }
        }
        @media (min-width: 576px) {
            .md-grid-cols-5 {
                grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
            }
            .md-grid-cols-4 {
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            }
        }
    </style>

    @endpush
<div>
    <div class="bg-white md:shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] md:rounded-[10px] p-1 sm:p-9 mb-5 overflow-hidden">
        <div class="flex gap-3 flex-col sm:flex-row items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">پرتویار</div>
            </div>
        </div>

        <div class="flex flex-col acord">
<h1>اطلاعات آگهی :</h1>
            @include('webpages::web-pages.widget.partoyar_item',['item' => $data])
            <div>
                @if(session()->has('message'))
                    <div class="text-green-600 mb-3">{{ session('message') }}</div>
                @endif

                    <h1>  درخواست ها :</h1>
                    @if( $list->count() == 0 )
                        <h1 style="padding: 5px;color: #92000a">موردی ثبت نشده</h1>
                        @endif
                    <div class="flex flex-wrap gap-3 mb-3">

                        <form action="">
                            <div class="flex flex-wrap gap-3 mb-3">
                                @foreach(\Modules\JobGroup\Models\JobGroup::all() as $item)
                                    <div class="w-[120px] mt-2 flex items-center" style="margin-right: 25px;">
                                        <input type="checkbox" {{ request()->input('jobGrouparr') ? in_array( $item->id ,request()->input('jobGrouparr') ) ?  'checked' : '' : '' }}  name="jobGrouparr[]" value="{{ $item->id }}">
                                        <span class="ml-2">&nbsp;&nbsp;&nbsp;{{ $item->job_group_name }}</span>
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
                    @foreach($list as $itemad)
                        @if ($itemad->user->checkjobs(request()->input('jobGrouparr')))
                            <div class="max-w-md mx-auto mt-3 space-y-2 acord">
                                <div class="border rounded-lg">
                                    <button
                                        class="w-full flex justify-between items-center p-4 font-semibold mc" style="position: relative;"
                                        onclick="toggleAccordion({{ $itemad->id }})"
                                    >
                                        <span>{{ $itemad->user->first_name }} {{ $itemad->user->last_name }}</span>
                                        <span> {{ $itemad->user->mobile }}</span>
                                        <span>{{  is_array($itemad->user->jobs()) ? implode(' , ',$itemad->user->jobs()) : ''}}</span>
                                        &nbsp;&nbsp;&nbsp;   &nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;
                                        &nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;
                                        <hr>
                                    &nbsp;&nbsp;
                                        <a  style="position: absolute;
  left: 5px;
  top: -10px;
  background: #f4f4f4;
  padding: 3px 10px;
  color: #14345e;
  font-size: 10px;
  border-radius: 10px;" href="{{ route('job_seeker.resume', array_merge(['id' => $itemad->user->id], request()->all())) }}"  class=" ">
                                            مشاهده رزومه
                                        </a>

                                        <span id="icon-1">+</span>
                                    </button>

                                    <div id="content-{{ $itemad->id }}" class="hidden   border-t text-gray-600">


                                        <div class="grid grid-cols-1  md-grid-cols-4 gap-6">
                                            @if(\Modules\Partoyar\Models\Partoyarem::where('user_id',  $itemad->user->id)
                    ->orderBy('created_at', 'DESC')->count() == 0)
                                                <h1 style="padding: 5px;color: #92000a">درخواستی ثبت نشده</h1>
                                            @endif
                                            @foreach(\Modules\Partoyar\Models\Partoyarem::where('user_id',  $itemad->user->id)
                        ->orderBy('created_at', 'DESC')->get() as $item)

                                                <div class="p-4 bg-white rounded-xl shadow">
                                                    <a style="border-color: #46c9cc;border-width: 2px;padding: 5px;" href="#" onclick="navigateToAdvertisements('{{ $item['slug'] }}')" wire:navigate class="advertisement-card bg-white w-full border border-gray-400/20 inline-block group">
                        <span class="pointer-events-none">
                            <span class="flex justify-between items-center gap-4 mb-8">
                                <span class="flex flex-col">
                                    <span class="text-[15px] font-bold text-blue-600 mb-0.5">{{ $item['title'] }}</span>
                                    <span class="mt-2 text-blue-600">توضیحات : {{  $item['description'] }}</span>
                                </span>
                            </span>
                     <span class="flex items-center justify-between mb-5 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>تاریخ </div>
                                 <span class="text-blue-600" style="direction: ltr">{{   $item['date_to'] }} از {{  $item['date_from']  }} تا </span>

                            </span>
                            <span class="flex items-center justify-between mb-5 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>روزهای هفته </div>
                                 <span class="text-blue-600"  >  {{      $item->days()}}</span>

                            </span>
                                  <span class="flex items-center justify-between mb-5 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>ساعت </div>
                                 <span class="text-blue-600" style="direction: ltr">{{   $item['time_to'] }} از {{  $item['time_from']  }} تا </span>

                            </span>
                            <span class="flex items-center justify-between mb-5 font-YekanBakhNum font-medium p-1 pt-1.5 text-blue-600 px-2 bg-blue-50 rounded-[7px]">
                                <div>حقــــوق به ازای هر ساعت </div>
                                 <span class="text-blue-600"> {{ !empty($item['price']) ? number_format( $item['price']).' تومان ' : 'نامشخص' }} </span>

                            </span>
                                            @role('job_seeker')
                            <span class="duration-200 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 inline-block w-full text-[14px] font-IranSans text-center py-2 rounded-[10px] border border-gray-400/20 text font-black text-gray-800">اعلام آمادگی</span>
                                               @endrole
                        </span>
                                                    </a>
                                                </div>

                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                   @endforeach


                <!-- Pagination -->
                <div class="mt-3">
                    {{ $list->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function toggleAccordion(id) {
        const content = document.getElementById(`content-${id}`);
        const icon = document.getElementById(`icon-${id}`);

        content.classList.toggle("hidden");
        icon.textContent = content.classList.contains("hidden") ? "+" : "−";
    }
</script>
