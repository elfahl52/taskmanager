<nav x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm dark:bg-slate-900 dark:border-slate-800">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- القسم الأيمن: اللوجو + الروابط --}}
            <div class="flex items-center gap-8">
                {{-- اللوجو --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                    <div class="flex items-center justify-center text-lg font-bold text-white transition bg-indigo-600 rounded-lg w-9 h-9 group-hover:bg-indigo-700">
                        م
                    </div>
                    <span class="text-xl font-bold text-gray-800 transition group-hover:text-indigo-600 dark:text-slate-100">
                        مهامي
                    </span>
                </a>

                {{-- الروابط (ديسكتوب) --}}
                <div class="items-center hidden gap-1 md:flex">
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('dashboard')
                           ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300'
                           : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        لوحة التحكم
                    </a>
                    <a href="{{ route('tasks.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('tasks.*')
                           ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300'
                           : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        المهام
                    </a>
                </div>
            </div>

            {{-- القسم الأيسر: الثيم + الإشعارات + زر إضافة + Dropdown + زر موبايل --}}
            <div class="flex items-center gap-3 sm:gap-4">
                {{-- زر تبديل الوضع الليلي --}}
                <div x-data="themeToggle()" x-cloak>
                    <button type="button" @click="toggle()"
                        class="flex items-center justify-center w-10 h-10 transition bg-white border shadow-sm rounded-xl border-slate-200 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                        :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'"
                        :title="dark ? 'Light mode' : 'Dark mode'">
                        <svg x-show="!dark" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364-.707.707M6.343 17.657l-.707.707m12.728 0-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                        </svg>
                        <svg x-show="dark" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/>
                        </svg>
                    </button>
                </div>

                {{-- Bell Icon مع Badge --}}
                @php
                    $unreadCount = auth()->user()->unreadNotifications()->count();
                    $recentNotifications = auth()->user()->notifications()->latest()->take(10)->get();
                @endphp
                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open"
                            class="relative flex items-center justify-center w-10 h-10 transition bg-white border shadow-sm rounded-xl border-slate-200 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                            aria-label="الإشعارات">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>

                        @if($unreadCount > 0)
                            <span class="absolute flex items-center justify-center h-5 px-1 text-xs font-bold text-white bg-red-500 rounded-full -top-1 -right-1 min-w-5">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>

                    {{-- Dropdown الإشعارات --}}
                    <div x-show="open"
                         @click.outside="open = false"
                         x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute left-0 z-50 mt-2 overflow-y-auto bg-white border border-gray-100 shadow-lg w-80 rounded-xl max-h-96 dark:bg-slate-900 dark:border-slate-800">

                        <div class="flex items-center justify-between p-4 border-b border-gray-100 dark:border-slate-800">
                            <h3 class="font-bold text-gray-900 dark:text-slate-100">الإشعارات</h3>
                            @if($unreadCount > 0)
                                <span class="text-xs font-medium text-indigo-600 dark:text-indigo-400">{{ $unreadCount }} جديد</span>
                            @endif
                        </div>

                        @forelse($recentNotifications as $notification)
                            <div class="p-3 border-b border-gray-50 transition hover:bg-gray-50 dark:border-slate-800/70 dark:hover:bg-slate-800/60 {{ $notification->read_at ? 'opacity-60' : 'bg-blue-50/70 dark:bg-indigo-950/40' }}">
                                <div class="flex items-start gap-2.5">
                                    <span class="text-xl leading-none">{{ $notification->data['icon'] ?? '🔔' }}</span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 dark:text-slate-100">{{ $notification->data['title'] ?? 'إشعار' }}</p>
                                        <p class="mt-1 text-xs text-gray-600 dark:text-slate-300">{{ $notification->data['message'] ?? '' }}</p>
                                        <p class="mt-1 text-xs text-gray-400 dark:text-slate-500">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-gray-500 dark:text-slate-400">
                                <p>مفيش إشعارات 🎉</p>
                            </div>
                        @endforelse

                        @if($recentNotifications->isNotEmpty())
                            <form method="POST" action="{{ route('notifications.mark-all-read') }}" class="p-3 border-t border-gray-100 dark:border-slate-800">
                                @csrf
                                <button type="submit" class="w-full py-1.5 text-sm font-medium text-indigo-600 transition rounded-lg hover:bg-indigo-50 hover:text-indigo-700 dark:text-indigo-400 dark:hover:bg-slate-800">
                                    تعليم الكل كمقروء
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- زر إضافة سريعة (ديسكتوب فقط) --}}
                <a href="{{ route('tasks.create') }}"
                   class="items-center hidden gap-1 px-3 py-2 text-sm font-medium text-indigo-600 transition rounded-lg md:flex hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-slate-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    إضافة مهمة
                </a>

                {{-- Dropdown المستخدم (ديسكتوب) --}}
                <div x-data="{ open: false }" class="relative hidden md:block">
                    <button type="button" @click="open = !open"
                            class="flex items-center gap-2 px-3 py-2 transition rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 group">
                        <div class="flex items-center justify-center w-8 h-8 text-sm font-bold text-white rounded-full bg-gradient-to-br from-indigo-500 to-purple-600">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900 dark:text-slate-200 dark:group-hover:text-white">
                            {{ auth()->user()->name }}
                        </span>
                        <svg class="w-4 h-4 text-gray-400 transition-transform"
                             :class="open ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open"
                         @click.outside="open = false"
                         x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute left-0 z-50 w-56 py-2 mt-2 bg-white border border-gray-100 shadow-lg rounded-xl dark:bg-slate-900 dark:border-slate-800">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-slate-800">
                            <p class="text-sm font-semibold text-gray-900 dark:text-slate-100">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate dark:text-slate-400">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 transition hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            الملف الشخصي
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex items-center w-full gap-3 px-4 py-2 text-sm text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                تسجيل الخروج
                            </button>
                        </form>
                    </div>
                </div>

                {{-- زر الموبايل --}}
                <button type="button" @click="mobileOpen = !mobileOpen"
                        aria-label="القائمة"
                        class="p-2 text-gray-600 rounded-lg md:hidden hover:bg-gray-100 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- قائمة الموبايل --}}
    <div x-show="mobileOpen"
         @click.outside="mobileOpen = false"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="bg-white border-t border-gray-200 md:hidden dark:bg-slate-900 dark:border-slate-800">

        <div class="px-4 py-3 space-y-1">
            {{-- زر إضافة مهمة (موبايل) --}}
            <a href="{{ route('tasks.create') }}"
               class="flex items-center gap-2 px-4 py-3 text-sm font-medium text-indigo-600 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 dark:text-indigo-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                إضافة مهمة جديدة
            </a>

            {{-- الروابط --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition
               {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                لوحة التحكم
            </a>

            <a href="{{ route('tasks.index') }}"
               class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition
               {{ request()->routeIs('tasks.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                المهام
            </a>

            <div class="my-2 border-t border-gray-100 dark:border-slate-800"></div>

            {{-- معلومات المستخدم --}}
            <div class="flex items-center gap-3 px-4 py-3">
                <div class="flex items-center justify-center w-10 h-10 text-sm font-bold text-white rounded-full bg-gradient-to-br from-indigo-500 to-purple-600">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900 dark:text-slate-100">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 dark:text-slate-400">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 rounded-lg hover:bg-gray-50 dark:text-slate-300 dark:hover:bg-slate-800">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                الملف الشخصي
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex items-center w-full gap-3 px-4 py-3 text-sm text-red-600 rounded-lg hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </div>
</nav>