<div>
    <div class="bg-white shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] rounded-[10px] p-9 mb-5 overflow-hidden">
        <div class="flex border-b border-gray-100 pb-5 gap-5 justify-between items-center mb-5">
            <div class="text-[17px] font-semibold text-blue-600">{{ $Advertisement->title }}</div>
            <div>
                <a href="{{ url(route('advertisements.show', $Advertisement->slug )) }}" wire:navigate class="p-2 px-5 border border-gray-100 text-blue-600 rounded-[6px] text-[12px] font-semibold">مشاهده آگهی</a>
            </div>
        </div>

        <div class="flex items-center gap-4 border-b border-gray-100 pb-5 mb-5">
            <div><a href="{{ url(route('panel.advertisements.inbox', $Advertisement->id)) }}" class="flex gap-3 items-center bg-gray-100/70 p-2 px-2 rounded-[6px] text-[12px] border border-gray-100 font-YekanBakhNum font-medium text-gray-700/90"><span>همه رزومه ها</span><span class="font-bold bg-gray-400/80 px-2 pt-[2px] rounded-[4px]">{{ $Advertisement->all_resumes }}</span></a></div>
            <div><a href="{{ url(route('panel.advertisements.inbox', $Advertisement->id)) }}" class="flex gap-3 items-center bg-blue-400/20 p-2 px-2 rounded-[6px] text-[12px] border border-blue-400/10 font-YekanBakhNum font-medium text-blue-600"><span>رزومه های بررسی نشده</span><span class="font-bold bg-blue-400/40 px-2 pt-[2px] rounded-[4px]">{{ $Advertisement->not_reviewed_resumes }}</span></a></div>
            <div><a href="{{ url(route('panel.advertisements.inbox', $Advertisement->id)) }}" class="flex gap-3 items-center bg-yellow-800/20 p-2 px-2 rounded-[6px] text-[12px] border border-yellow-800/10 font-YekanBakhNum font-medium text-[#a16b22]"><span>تعیین وضعیت نشده</span><span class="font-bold bg-yellow-800/40 px-2 pt-[2px] rounded-[4px]">{{ $Advertisement->pending_resumes }}</span></a></div>
            <div><a href="{{ url(route('panel.advertisements.inbox', $Advertisement->id)) }}" class="flex gap-3 items-center bg-green-400/20 p-2 px-2 rounded-[6px] text-[12px] border border-green-400/10 font-YekanBakhNum font-medium text-green-600"><span>تایید برای مصاحبه</span><span class="font-bold bg-green-400/30 px-2 pt-[2px] rounded-[4px]">{{ $Advertisement->accepted_resumes }}</span></a></div>
            <div><a href="{{ url(route('panel.advertisements.inbox', $Advertisement->id)) }}" class="flex gap-3 items-center bg-red-500/20 p-2 px-2 rounded-[6px] text-[12px] border border-red-600/10 font-YekanBakhNum font-medium text-red-600"><span>رد شده</span><span class="font-bold bg-red-500/30 px-2 pt-[2px] rounded-[4px]">{{ $Advertisement->rejected_resumes }}</span></a></div>
        </div>

        <div>
            <div class="bg-gray-100/30 rounded-[15px] overflow-hidden">
                <table class="w-full table-style font-IranSansNum">
                    <thead class="border-b border-gray-100 text-gray-700/90">
                    <tr>
                        <th>نام و نام خانوادگی</th>
                        <th>جنیست</th>
                        <th>وضعیت</th>
                        <th>تاریخ</th>
                        <th class="!text-center">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($formattedResumes as $resume)
                        <tr>
                            <td class="font-semibold text-gray-700">{{ $resume['full_name'] }}</td>
                            <td>{{ $resume['gender'] }}</td>
                            <td class="font-semibold" style="color: {{ $resume['status_handle']['color'] }}">{{ $resume['status_handle']['title'] }}</td>
                            <td>{{ $resume['created_at'] }}</td>
                            <td><a href="#" wire:navigate class="p-2 px-5 bg-gray-100 text-gray-700/90 rounded-[6px] text-[12px] font-semibold">مشاهده</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
