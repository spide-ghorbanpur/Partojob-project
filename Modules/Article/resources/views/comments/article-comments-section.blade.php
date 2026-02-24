<div class="flex flex-col gap-5 @if(count($Comments)) mb-11 @endif">
    <div class="flex items-center gap-4 mb-3">
        <x-web-pages.icons.icon name="chat" class="w-4 h-4 stroke-blue-600" stroke="2.4"/>
        <div class="text-blue-600 font-semibold">دیدگاه کاربران</div>
    </div>
    @forelse($Comments as $comment)
        <div class="border-t border-gray-stroke p-5 pt-8 flex gap-7">
            <div class="min-w-[45px] hidden sm:block">
                <img wire:key="avatar-{{ time() }}" class="rounded-full relative z-[1]" width="45" src="{{ is_array($comment['avatar']) ? isset($comment['avatar']["sizes"]) ? asset($comment['avatar']["sizes"]["small"]) : $comment['avatar']['path'] : $comment['avatar'] }}" srcset="{{ is_array($comment['avatar']) ? isset($comment['avatar']["sizes"]) ? asset($comment['avatar']["sizes"]["small"]) : $comment['avatar']['path'] : $comment['avatar'] }} 1x, {{ is_array($comment['avatar']) ? isset($comment['avatar']["sizes"]) ? asset($comment['avatar']["sizes"]["small@2x"]) : $comment['avatar']['path'] : $comment['avatar'] }} 2x" alt="{{$comment['name']}}">
            </div>
            <div>
                <div class="flex items-center stroke-gray-icon text-gray-icon font-YekanBakhNum text-[16px] mb-4  pt-2.5">
                    <div class="flex items-center gap-[5px] text-[#044a83] font-semibold">
                        <x-web-pages.icons.icon name="user-circle" class="w-5 h-5"/>
                        <div>{{ $comment['name'] }}</div>
                    </div>
                    <div class="flex items-center gap-[5px]">
                        <x-web-pages.icons.icon name="calender" class="w-5 h-5"/>
                        <div class="mt-1 text-gray-500 font-medium text-[12px]">{{ $comment['created_at'] }}</div>
                    </div>
                </div>
                <div class="text-gray-700 font-medium leading-[31px]">{!! $comment['comment_message'] !!}</div>
            </div>
        </div>
    @empty
    @endforelse
</div>
