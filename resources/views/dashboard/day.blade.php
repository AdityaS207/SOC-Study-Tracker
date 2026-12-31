<!-- DAY DETAIL -->
<section x-show="currentView === 'day'" x-cloak class="space-y-5">

    <button
        type="button"
        @click="backToWeek()"
        class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">
        ← Kembali ke Minggu
    </button>

    <!-- DAY INFO -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">

        <p class="text-sm font-medium text-blue-600 dark:text-blue-400"
           x-text="'Day ' + currentDay">
        </p>

        <h2 class="mt-2 text-xl font-bold"
            x-text="dailyRoadmap[currentDay - 1].title">
        </h2>

        <div class="mt-5 space-y-4">

            <div>
                <h3 class="font-semibold">Teori</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-400"
                   x-text="dailyRoadmap[currentDay - 1].theory">
                </p>
            </div>

            <div>
                <h3 class="font-semibold">Lab</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-400"
                   x-text="dailyRoadmap[currentDay - 1].lab">
                </p>
            </div>

            <div>
                <h3 class="font-semibold">Output yang Diharapkan</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-400"
                   x-text="dailyRoadmap[currentDay - 1].output">
                </p>
            </div>

        </div>
    </div>

    <!-- CHECKLIST -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">

        <h3 class="font-semibold">
            Daily Checklist
        </h3>

        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Tandai aktivitas yang sudah selesai.
        </p>

        <div class="mt-4 space-y-4">

            <template x-for="(target, index) in timerTargets"
                      :key="index">

                <label class="flex cursor-pointer items-center gap-3">

                    <input
                        type="checkbox"
                        class="h-5 w-5 rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-blue-600 dark:text-blue-400 focus:ring-blue-500"
                        :checked="isChecked(currentDay, index)"
                        @change="toggleChecklist(currentDay, index, $event.target.checked)">

                    <span class="text-sm font-medium"
                          x-text="target.name">
                    </span>

                </label>

            </template>

        </div>

        <div class="mt-5 h-2 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
            <div
                class="h-full rounded-full bg-blue-600 transition-all"
                :style="{ width: (completedCount(currentDay) / 3 * 100) + '%' }">
            </div>
        </div>

        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400"
           x-text="completedCount(currentDay) + ' dari 3 checklist selesai'">
        </p>

    </div>

    <!-- STUDY TIMER -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">

        <div>
            <h3 class="text-lg font-semibold">
                Study Timer
            </h3>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Pantau waktu belajar berdasarkan kategori.
            </p>
        </div>

        <!-- TIMER TABS -->
        <div class="mt-5 grid grid-cols-3 gap-2">

            <template x-for="(target, index) in timerTargets" :key="index">

                <button
                    type="button"
                    @click="selectTimer(index)"
                    class="rounded-lg border p-3 text-center transition"
                    :class="currentTimer === index
                        ? 'border-blue-600 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300'
                        : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-600 dark:text-gray-400'">

                    <span class="block text-sm font-semibold"
                          x-text="target.name">
                    </span>

                    <span class="mt-1 block text-xs"
                          x-text="formatTime(elapsed(currentDay, index))">
                    </span>

                </button>

            </template>

        </div>

        <!-- TIMER DISPLAY -->
        <div class="mt-6 text-center">

            <p class="text-sm font-medium text-gray-500 dark:text-gray-400"
               x-text="timerTargets[currentTimer].name">
            </p>

            <div
                class="my-3 text-5xl font-bold tabular-nums tracking-tight"
                :class="remaining(currentDay, currentTimer) < 0
                    ? 'text-orange-600 dark:text-orange-400'
                    : 'text-gray-900 dark:text-gray-100'"
                x-text="(remaining(currentDay, currentTimer) < 0 ? '+' : '') +
                    formatTime(remaining(currentDay, currentTimer))">
            </div>

            <p class="text-sm text-gray-500 dark:text-gray-400"
               x-text="remaining(currentDay, currentTimer) < 0
                    ? 'Melewati target waktu'
                    : 'Sisa waktu · Target ' + timerTargets[currentTimer].minutes + ' menit'">
            </p>

        </div>

        <!-- TIMER CONTROLS -->
        <div class="mt-6 flex flex-wrap justify-center gap-2">

            <button
                type="button"
                @click="toggleTimer()"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                x-text="timerState(currentDay, currentTimer).r ? 'Jeda' : 'Mulai'">
            </button>

            <button
                type="button"
                @click="addTimerTime(5)"
                class="rounded-lg border border-gray-300 dark:border-gray-600 px-4 py-2.5 text-sm hover:bg-gray-50 dark:hover:bg-gray-800">
                +5 menit
            </button>

            <button
                type="button"
                @click="addTimerTime(15)"
                class="rounded-lg border border-gray-300 dark:border-gray-600 px-4 py-2.5 text-sm hover:bg-gray-50 dark:hover:bg-gray-800">
                +15 menit
            </button>

            <button
                type="button"
                @click="resetTimer()"
                class="rounded-lg border border-red-200 dark:border-red-900 px-4 py-2.5 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40">
                Reset
            </button>

        </div>

        <!-- TOTAL STUDY TIME -->
        <div class="mt-5 border-t border-gray-100 dark:border-gray-800 pt-4 text-center">

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total waktu belajar hari ini
            </p>

            <p class="mt-1 text-xl font-semibold tabular-nums"
               x-text="formatTime(todayStudyTime())">
            </p>

        </div>

    </div>

    <!-- DAILY NOTES -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold">Daily Notes</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Catatan belajar hari ke-<span x-text="currentDay"></span>
                </p>
            </div>

            <div class="flex gap-2">
                <button
                    type="button"
                    @click="toggleNotePreview()"
                    class="rounded-lg border px-3 py-2 text-sm dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800">
                    <span x-text="notePreview ? 'Edit' : 'Preview'"></span>
                </button>

                <button
                    type="button"
                    @click="copyDailyNote()"
                    class="rounded-lg border px-3 py-2 text-sm dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800">
                    Copy
                </button>

               <button
                    type="button"
                    @click="saveDailyNote()"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium
                        text-white hover:bg-blue-700
                        dark:bg-blue-700 dark:hover:bg-blue-600">
                    ↓ Unduh .md
                </button>
            </div>
        </div>

        <div x-show="!notePreview">
            <textarea
                x-model="state.d[currentDay].n"
                @input.debounce.500ms="save()"
                placeholder="# Catatan Hari Ini

- Apa yang dipelajari?
- Apa yang ditemukan saat lab?
- Apa yang masih belum dipahami?"
                class="min-h-64 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 p-4 font-mono text-sm dark:text-gray-100 dark:placeholder-gray-500 focus:border-blue-500 focus:outline-none"
            ></textarea>
        </div>

        <div
            x-show="notePreview"
            x-cloak
            class="prose dark:prose-invert max-w-none min-h-64 rounded-lg border bg-gray-50 dark:bg-gray-800 p-4"
            x-html="markdownPreview(dailyNote())">
        </div>

        <p class="mt-3 text-sm text-green-600 dark:text-green-400" x-text="copyMessage"></p>
    </div>

    <!-- SAVED DAILY MARKDOWN -->
<div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">

    <h2 class="mb-3 text-lg font-semibold">
        Saved Daily Markdown
    </h2>

    <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
        Catatan tersimpan untuk Day
        <span x-text="currentDay"></span>.
    </p>

    <div x-show="savedMarkdownFor('daily', currentDay).length === 0"
         class="text-sm text-gray-500">
        Belum ada catatan untuk hari ini.
    </div>

    <div class="space-y-2">
        
        <template
            x-for="note in savedMarkdownFor('daily', currentDay)"
            :key="note.id">

            <div class="flex items-center gap-2">

                <!-- OPEN / CLOSE -->
                <button
                    type="button"
                    @click="toggleSavedMarkdown(note.id)"
                    class="flex flex-1 items-center justify-between rounded-lg border border-gray-200 dark:border-gray-700 p-3 text-left hover:bg-gray-50 dark:hover:bg-gray-800">

                    <span
                        class="text-sm font-medium"
                        x-text="note.title">
                    </span>

                    <span
                        class="text-xs text-gray-500"
                        x-text="savedNotePreview?.id === note.id ? 'Tutup' : 'Buka'">
                    </span>
                </button>

                <!-- DELETE -->
                <button
                    type="button"
                    @click="removeSavedMarkdown(note.id)"
                    class="rounded-lg border border-red-300 dark:border-red-800 px-3 py-3 text-red-600 hover:bg-red-50 dark:hover:bg-red-950"
                    title="Hapus catatan">

                    <icon name="trash-2" size="sm"/>
                </button>

            </div>
        </template>
    </div>

    <!-- EDIT SELECTED DAILY MARKDOWN -->
    <div
        x-show="savedNotePreview && savedNotePreview.type === 'daily' && Number(savedNotePreview.number) === Number(currentDay)"
        x-cloak
        class="mt-5 border-t border-gray-200 dark:border-gray-700 pt-5">

        <h3 class="mb-3 font-semibold"
            x-text="savedNotePreview?.title">
        </h3>

        <textarea
            x-model="savedNotePreview.content"
            @input="updateSavedMarkdown()"
            class="min-h-64 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 p-4 font-mono text-sm dark:text-gray-100">
        </textarea>

        <h4 class="mb-2 mt-4 text-sm font-semibold">
            Markdown Preview
        </h4>

        <div
            class="prose dark:prose-invert max-w-none min-h-32 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 p-4"
            x-html="markdownPreview(savedNotePreview.content)">
        </div>

    </div>
</div>

    <!-- DAY NAVIGATION -->
    <div class="flex justify-between gap-3">

        <button
            type="button"
            x-show="currentDay > 1"
            @click="openDay(currentDay - 1)"
            class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-4 py-2 text-sm">
            ← Hari Sebelumnya
        </button>

        <button
            type="button"
            x-show="currentDay < 28"
            @click="openDay(currentDay + 1)"
            class="ml-auto rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white">
            Hari Berikutnya →
        </button>

    </div>

</section>