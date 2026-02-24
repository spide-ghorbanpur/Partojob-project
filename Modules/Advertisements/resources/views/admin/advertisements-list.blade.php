<div>
    <x-admin.widget.page-heading title="لیست آگهی های شغلی {{request()->input('company')}}" :breadcrumb="['dashboard']"/>

    <x-admin.widget.widget title=" لیست آگهی های شغلی {{request()->input('company')}}" class="widget-with-padding">
        @if(count($Advertisements))
            <div class="flex items-center justify-between mb-4">
                <div>
                    <form wire:offline.attr="disabled" wire:submit.prevent="actionSubmit" wire:loading.attr="disabled" class="form-group flex gap-2 items-center">
                        <div class="flex flex-col">
                            <input type="hidden" wire:model.live="action" value="delete">
                        </div>

                        <button wire:offline.attr="disabled" wire:loading.attr="disabled" wire:loading.class="opacity-75 pointer-events-none" class="tights-field px-6 text-[12px] w-full submit-btn duration-100 bg-blue-primary text-white hover:saturate-[0.8]"><span wire:loading.remove>حذف </span><span wire:loading>درحال بررسی</span></button>
                    </form>
                </div>
                <div class="flex gap-2 items-center">
{{--                    <a href="{{ url(route('admin.article.create')) }}" wire:navigate class="text-white bg-blue-primary p-2 px-4 rounded-[6px] text-[13px] hover:saturate-[.7] duration-100">ایجاد مقاله</a>--}}
                </div>
            </div>
            <div  style="overflow: scroll;">
                <table class="w-full   border-collapse border border-gray-200" style="overflow: scroll">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 border text-center">#</th>
                        <th class="p-2 border text-left">عنوان</th>
                        <th class="p-2 border text-left">مرکز</th>
                        <th class="p-2 border text-left">جزئیات</th>
                        <th class="p-2 border text-center">لینک آگهی</th>
                        <th class="p-2 border text-center">وضعیت</th>
                        <th class="p-2 border text-center">تاریخ</th>
                        <th class="p-2 border text-center">
                            <x-admin.icons.icon name="setting" class="w-5 h-5 fill-gray-text inline-block"/>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($Advertisements as $item)
                        <tr class="hover:bg-gray-50" style="border-bottom: 1px solid #eee">
                            <td class="p-2 text-center">
                                <input wire:key="checkbox-{{$item['id']}}" type="checkbox" wire:model="items.{{$item['id']}}" x-bind:checked="selectall"/>
                            </td>
                            <td class="p-2 cursor-pointer hover:text-blue-primary" href="{{url(route('admin.advertisements.edit', $item['id']))}}" wire:navigate>
                                {{ $item['title'] }}
                            </td>
                            <td class="p-2 cursor-pointer  "   >
                                {{ $item['company'] }}
                            </td>
                            <td class="p-2 cursor-pointer "   >
                                <table style="font-size: 12px"  >
                                    <tr style="border-bottom: 1px solid #eee">  <td> رزومـه دریافت شـده</td><td>&nbsp;&nbsp;{{ $item['all_resumes'] }}</td>  </tr>
                                    <tr style="border-bottom: 1px solid #eee">  <td>بــــررسی نــــشده </td>  <td>&nbsp;&nbsp;{{ $item['not_reviewed_resumes'] }}</td>  </tr>
                                    <tr style="border-bottom: 1px solid #eee">  <td>تعیین وضعیت نشده</td>  <td>&nbsp;&nbsp;{{ $item['reviewed_resumes'] }}</td>  </tr>
                                    <tr style="border-bottom: 1px solid #eee">  <td>تاییـد برای مصـاحبه</td> <td>&nbsp;&nbsp;{{ $item['accepted_resumes'] }}</td>  </tr>
                                </table>
                            </td>
                            <td class="p-2 text-center">
                                @if($item['status']['title'] === 'منتشر شده')
                                    <button
                                        onclick="copyLink(this, '{{ $item['public_url'] }}')"
                                        class="p-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
                                        title="کپی لینک"
                                    >
                                        <!-- copy icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16h8m-8-4h8m-6-8h6a2 2 0 012 2v10a2 2 0 01-2 2h-6a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                                        </svg>
                                    </button>
                                @else
                                    {{-- <span class="text-gray-400 text-xs">—</span> --}}
                                    {{-- یا آیکن قفل --}}
                                    🔒
                                @endif
                            </td>
                            <td class="p-2 text-center">
                                <span class="text-[12px] px-2 rounded-[4px] py-0.5" style="color: {{ $item['status']['color'] }}; ">
                                    {{ $item['status']['title'] }}
                                </span>
                            </td>
                            <td class="p-2 text-center font-IranSansNumFa">{{ $item['created_at'] }}</td>
                            <td class="p-2 text-center">
                                <a href="{{ url(route('admin.advertisements.edit', $item['id'])) }}" wire:navigate class="fill-blue-primary hover:fill-red-primary duration-100">
                                    <x-admin.icons.icon name="edit" class="w-5 h-5"/>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex w-full items-center justify-between">
                <div>{{$Advertisements->links('vendor.pagination.default-numeric')}}</div>
                <div class="text-gray-stroke text-[12px]">
                    نمایش موارد {{ $Advertisements->firstItem() }} تا {{ $Advertisements->lastItem() }}
                    از {{ $Advertisements->total() }} مورد (صفحه {{ $Advertisements->currentPage() }}
                    از {{ $Advertisements->lastPage() }})
                </div>
            </div>
            @else
            <div class="text-center flex flex-col gap-4 justify-center p-10">
                <x-admin.widget.empty-state-table :url='route("admin.article.create")'/>
            </div>
            @endif
    </x-admin.widget.widget>
</div>
@push('js')
<script>
    function copyLink(button, text) {
        navigator.clipboard.writeText(text);

        // تغییر رنگ به سبز (موفق)
        button.classList.remove('bg-blue-600');
        button.classList.add('bg-green-600');

        // بعد 1.5 ثانیه برگردد
        setTimeout(() => {
            button.classList.remove('bg-green-600');
            button.classList.add('bg-blue-600');
        }, 1500);
    }
</script>
@endpush