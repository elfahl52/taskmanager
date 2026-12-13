<div x-data="pomodoroTimer()" x-init="init()" x-cloak
     class="fixed bottom-4 left-4 z-40 w-[min(19rem,calc(100vw-2rem))] rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900"
     dir="rtl">
    <div class="p-4">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="13" r="8" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-width="2" d="M12 9v4l2.5 2M9 2h6M12 2v3"/>
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-bold text-slate-900 dark:text-slate-100">Pomodoro</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400" x-text="mode === 'work' ? 'وقت التركيز' : 'وقت الراحة'"></p>
                </div>
            </div>

            <button type="button" @click="reset()"
                class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-slate-200"
                title="إعادة الضبط"
                aria-label="إعادة ضبط المؤقت">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6M5.5 15a7 7 0 0 0 11.8 2M18.5 9A7 7 0 0 0 6.7 7"/>
                </svg>
            </button>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2" role="group" aria-label="نوع المؤقت">
            <button type="button" @click="switchMode('work')"
                :class="mode === 'work'
                    ? 'bg-indigo-600 text-white'
                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'"
                class="h-9 rounded-lg text-xs font-bold transition">
                25 دقيقة شغل
            </button>
            <button type="button" @click="switchMode('break')"
                :class="mode === 'break'
                    ? 'bg-emerald-600 text-white'
                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'"
                class="h-9 rounded-lg text-xs font-bold transition">
                5 دقائق راحة
            </button>
        </div>

        <div class="mt-4">
            <div class="text-center font-mono text-4xl font-bold tracking-tight text-slate-900 dark:text-slate-100"
                 x-text="formattedTime()"
                 aria-live="polite"></div>

            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                <div class="h-full rounded-full transition-all duration-300"
                     :class="mode === 'work' ? 'bg-indigo-600' : 'bg-emerald-600'"
                     :style="`width: ${progress()}%`"></div>
            </div>

            <button type="button" @click="toggle()"
                class="mt-4 h-11 w-full rounded-xl text-sm font-bold text-white shadow-sm transition"
                :class="running
                    ? 'bg-amber-500 hover:bg-amber-600'
                    : (mode === 'work' ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-emerald-600 hover:bg-emerald-700')"
                x-text="running ? 'إيقاف مؤقت' : 'ابدأ المؤقت'">
            </button>

            <p x-show="audioError" class="mt-2 text-center text-xs text-amber-700 dark:text-amber-300" role="status">
                تعذر تشغيل صوت التنبيه. تأكد من إعدادات الصوت في المتصفح.
            </p>
        </div>
    </div>
</div>
