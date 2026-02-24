<div>
    <div class="bg-white md:shadow-[0px_2px_1px_0_rgba(145,168,186,0.12)] md:rounded-[10px] p-6 sm:p-9 mb-5 overflow-hidden">
        <div class="flex gap-3 flex-col sm:flex-row items-center justify-between border-b border-gray-300 pb-9 mb-9">
            <div class="flex items-center gap-4">
                <div class="text-blue-600 font-[900] text-[17px]">همکاران</div>
            </div>

            <div class="flex items-center gap-[11px]">
                <div><a href="{{ url(route('panel.teams.create')) }}" wire:navigate target="_blank" class="group hover:text-blue-600 duration-200 text-blue-600 font-bold p-1.5 px-6 border border-gray-200 hover:border-blue-600/40 hover:bg-blue-600/5 rounded-full flex items-center gap-2"><span><x-web-pages.icons.icon name="add-2" stroke="2.5" class="w-[15px] h-[15px] stroke-blue-600 group-hover:stroke-blue-600 duration-200"/></span><span>ایجاد  </span></a></div>
            </div>
        </div>


        <div class="flex flex-col">

                <div>
                    @if(session()->has('message'))
                        <div class="text-green-600 mb-3">{{ session('message') }}</div>
                    @endif

                    <table class="w-full text-left border-collapse">

                        <tbody>
                        @foreach($teams as $team)
                            <tr class="border-b">
                                <!-- تصویر -->
                                <td class="p-2">
                                    <img src="/{{ $team['image'] ?? '/images/default-avatar.png' }}"
                                         class="w-12 h-12 rounded-full object-cover" alt="{{ $team['title'] }}">
                                </td>

                                <!-- عنوان -->
                                <td class="p-2">{{ $team['title'] }}</td>

                                <!-- ویرایش -->
                                <td class="p-2" style="width: 20%">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" class="w-5 h-5 text-blue-600 hover:text-blue-800">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15.232 5.232l3.536 3.536M4 13v7h7l11-11-7-7L4 13z" />
                                    </svg>

                                    <a href="{{ route('panel.teams.edit', $team['id']) }}"
                                       class="text-blue-600 hover:text-blue-800">ویرایش</a>
                                </td>

                                <!-- حذف با تایید -->
                                <td class="p-2" style="width: 20%">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" class="w-5 h-5 text-red-600 hover:text-red-800">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-1 12H6L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4" />
                                    </svg>

                                    <button wire:click="deleteTeam({{ $team['id'] }})"
                                            onclick="confirm('آیا مطمئن هستید می‌خواهید این همکار حذف شود؟') || event.stopImmediatePropagation()"
                                            class="text-red-600 hover:text-red-800">
                                        حذف
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $teams->links() }}
                    </div>
                </div>

        </div>
    </div>
</div>
