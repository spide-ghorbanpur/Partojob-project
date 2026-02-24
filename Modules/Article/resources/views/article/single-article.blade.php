@section('title', $data->title)
<div class="border-t print:border-none border-gray-100 mt-10 pt-14 relative after:absolute after:-top-[1px] after:left-0 after:w-[400px] after:h-[1px] after:from-[35%] after:bg-gradient-to-r after:from-white after:to-transparent before:absolute before:-top-[1px] before:right-0 before:w-[400px] before:h-[1px] before:from-[35%] before:bg-gradient-to-l before:from-white before:to-transparent">
    <div class="container print:w-full">
        <div class="flex items-start gap-[50px] md:flex-row flex-col">
            <div class="hidden xl:block min-w-[240px] xl:min-w-[315px] sticky top-10 flex flex-col gap-2.5 print:hidden">
                <div>
                    <div class="flex justify-between items-center pb-5 mb-4 border-b border-gray-200">
                        <span class="text-[14px] text-blue-600 font-semibold">سرفهرست عناوین مهم پست</span>
                        <x-web-pages.icons.icon name="grid" class="w-4 h-4 stroke-blue-600" stroke="2.3"/>
                    </div>
                    <div id="toc" class="leading-[2] font-semibold text-[12px] [&_a]:text-gray-700 [&_.toc-item]:border-b [&_.toc-item]:border-gray-200 [&_.toc-item]:pb-3 [&_.toc-item]:mb-3 [&_a.active]:text-blue-600"></div>
                </div>
            </div>
            <div class="w-full">
                {{-- Heading Page --}}
                <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-10">
                    <div>
                        <div class="flex items-center gap-5 text-[12px] font-semibold text-gray-700 mb-3 font-YekanBakh print:hidden">
                            <a href="{{ url(route('home')) }}" class="duration-200 hover:text-blue-600">پرتوجاب</a>
                            <x-web-pages.icons.icon name="arrow-left" class="fill-gray-700/60 w-1.5 h-1.5"/>
                            <a href="{{ url(route('article')) }}" class="duration-200 hover:text-blue-600">مقالات</a>
                            <x-web-pages.icons.icon name="arrow-left" class="fill-gray-700/60 w-1.5 h-1.5"/>
                            @if(isset($data->category->slug))
                            <a href="{{ url(route('article.category.show', $data->category->slug)) }}" class="duration-200 hover:text-blue-600">{{ $data->category->title }}</a>
                                @endif
                        </div>
                        <div class="text-blue-600 font-semibold text-[18px] sm:text-[21px]">{{ $data->title }}</div>
                    </div>

                    <div class="font-YekanBakhNum print:hidden flex sm:block mt-5 sm:mt-0 gap-2">
                        <div class="text-blue-600 font-semibold flex items-center sm:w-full sm:justify-between mb-1 px-[1px]">
                            <x-web-pages.icons.icon name="clock" class="w-5 h-5 fill-[#13dc68] mb-1"/>
                            <span class="text-[21px] h-[21px] leading-[21px]">{{ $data->watch_time }}</span>
                        </div>
                        <div class="text-gray-500 font-semibold sm:w-full text-center">دقـیــــقه</div>
                    </div>
                </div>

                {{-- Thumbnail --}}
                <div class="mb-10 print:hidden">
                    <img class="w-full rounded-[15px]" alt="{{ $data->title }}" src="{{ isset($data->thumbnail['sizes']) ? url($data->thumbnail['sizes']['thumbnail']) : url($data->thumbnail['path']) }}" srcset="{{ isset($data->thumbnail['sizes']) ? url($data->thumbnail['sizes']['thumbnail']) : url($data->thumbnail['path']) }} 1x, {{ isset($data->thumbnail['sizes']) ? url($data->thumbnail['sizes']['thumbnail@2x']) : url($data->thumbnail['path']) }} 2x">
                </div>

                {{-- Meta Data --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between font-YekanBakhNum mb-5 sm:mb-10 print:hidden">
                    <div class="flex gap-4 items-center">
                        <x-web-pages.icons.icon name="user" class="w-4 h-4 stroke-blue-600" stroke="3"/>
                        <span class="text-blue-600 font-semibold text-[17px]">{{ $data->author }}</span>
                    </div>
                    <div class="items-center gap-5 hidden sm:flex">
                        <div class="flex items-center gap-2">
                            <span class="text-blue-600 font-medium sm:text-[14px]">{{ $data->updated_at_ago }}</span>
                            <x-web-pages.icons.icon name="calender" class="w-4 h-4 stroke-blue-600 mb-1" stroke="2.2"/>
                        </div>
                        @if(isset($data->category->slug))
                        <a href="{{ url(route('article.category.show', $data->category->slug)) }}" class="flex items-center gap-2 stroke-blue-600 text-blue-600 duration-200 hover:text-red-600 hover:stroke-red-600">
                            <span class="font-medium sm:text-[14px]">{{ $data->category->title }}</span>
                            <x-web-pages.icons.icon name="calender" class="w-4 h-4 mb-1" stroke="2.2"/>
                        </a>
                        @endif
                        <div class="flex items-center gap-2">
                            <span class="text-blue-600 font-medium sm:text-[14px]">{{ $data->comment_count ? $data->comment_count . ' دیدگاه ': 'بدون دیدگاه' }}</span>
                            <x-web-pages.icons.icon name="chat" class="w-4 h-4 stroke-blue-600 mb-1" stroke="2.2"/>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-blue-600 font-medium sm:text-[14px]">{{ $data->visitor }}</span>
                            <x-web-pages.icons.icon name="eye" class="w-4 h-4 stroke-blue-600 mb-1" stroke="2.2"/>
                        </div>
                    </div>
                </div>

                {{-- Content Text --}}
                <div id="article-content" class="text-[#536f84] leading-[31px] text-justify ads-content article-content mb-11">
                    {!! $data->content_text !!}
                </div>

                {{-- Comment List --}}
                <div class="print:hidden">
                    <livewire:article::comments.article-comments-section id="{{ $data->id }}"/>
                </div>

                {{-- Comment Form --}}
                <div class="print:hidden">
                    <livewire:article::comments.article-comment-form id="{{ $data->id }}"/>
                </div>
            </div>
            <div class="min-w-[240px] xl:min-w-[315px] sticky top-10 flex flex-col gap-6 print:hidden">
                <div>
                    <div onclick="window.print()" class="flex items-center justify-between px-6 py-4 rounded-[7px] border border-gray-200 stroke-blue-600 text-blue-600 font-semibold duration-200 hover:bg-blue-50 cursor-pointer">
                        <div>چــــــــاپ مقاله</div>
                        <x-web-pages.icons.icon name="print" stroke="2" class="w-[18px] h-[18px]"/>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    @isset($next)
                        <a href="{{ url(route('article.single', $next->slug)) }}" wire:navigate class="flex gap-10  items-center justify-between px-6 py-4 rounded-[7px] border border-gray-200 stroke-blue-600 text-blue-600 font-semibold duration-200 hover:bg-blue-50 cursor-pointer">
                            <span class="truncate">{{ $next->title }}</span>
                            <span class="flex-none">مقاله بعدی</span>
                        </a>
                    @endisset
                    @isset($previous)
                        <a href="{{ url(route('article.single', $previous->slug)) }}" wire:navigate class="flex  gap-10 items-center justify-between px-6 py-4 rounded-[7px] border border-gray-200 stroke-blue-600 text-blue-600 font-semibold duration-200 hover:bg-blue-50 cursor-pointer">
                            <span class="flex-none">مقاله قبلی</span>
                            <span class="truncate">{{ $previous->title }}</span>
                        </a>
                    @endisset
                </div>
            </div>
        </div>
    </div>

    <script>
        function HeadingList() {
            const articleContent = document.getElementById('article-content');
            const tocContainer = document.getElementById('toc');
            const headings = articleContent.querySelectorAll('h1, h2, h3, h4, h5, h6');

            if (headings.length) {
                let tocHTML = '<ul class="toc-list">';
                let currentLevel = 0;

                headings.forEach((heading, index) => {
                    const level = parseInt(heading.tagName.substring(1));
                    const id = `heading-${index}`;
                    heading.id = id;

                    tocHTML += `
                <li class="toc-item toc-level-${level}">
                    <a href="#${id}" class="toc-link" data-id="${id}">${heading.textContent}</a>
                </li>
            `;

                    currentLevel = level;
                });

                tocHTML += '</ul>';
                tocContainer.innerHTML = tocHTML;

                // تابع هایلایت آیتم فعال
                function highlightActiveTocItem() {
                    const scrollPosition = window.scrollY + 100; // Offset for header

                    // Find the current active heading
                    let currentActive = null;
                    headings.forEach(heading => {
                        const headingTop = heading.offsetTop;
                        if (scrollPosition >= headingTop) {
                            currentActive = heading;
                        }
                    });

                    // Remove active class from all links
                    document.querySelectorAll('.toc-link').forEach(link => {
                        link.classList.remove('active');
                    });

                    // Add active class to current link
                    if (currentActive) {
                        const activeLink = document.querySelector(`.toc-link[href="#${currentActive.id}"]`);
                        if (activeLink) {
                            activeLink.classList.add('active');
                        }
                    }
                }

                // Initialize click event for TOC links
                document.querySelectorAll('.toc-link').forEach(link => {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        const targetId = this.getAttribute('href');
                        const targetElement = document.querySelector(targetId);

                        if (targetElement) {
                            window.scrollTo({
                                top: targetElement.offsetTop,
                                behavior: 'smooth'
                            });

                            // Add active class immediately
                            document.querySelectorAll('.toc-link').forEach(l => l.classList.remove('active'));
                            this.classList.add('active');
                        }
                    });
                });

                // Add scroll event listener
                window.addEventListener('scroll', highlightActiveTocItem);
                window.addEventListener('resize', highlightActiveTocItem);

                // Initial highlight
                highlightActiveTocItem();
            } else {
                tocContainer.innerHTML = '<div class="text-gray-600 text-[14px]">هیچ عنوانی یافت نشد</div>';
            }
        }

        window.addEventListener('initUpdate', event => {
            setTimeout(HeadingList, 200)
        })

        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(HeadingList, 200)
        });

        Livewire.on('initSomething', () => {
            setTimeout(HeadingList, 200)
        })

        document.addEventListener('livewire:navigated', function () {
            setTimeout(HeadingList, 200)
        });
    </script>
</div>
