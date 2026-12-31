<!-- WEEK DETAIL -->
<section x-show="currentView === 'week'" x-cloak class="space-y-5">

    <button
        type="button"
        @click="backHome()"
        class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">
        ← Kembali ke Dashboard
    </button>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">

        <p class="text-sm font-medium text-blue-600 dark:text-blue-400"
           x-text="'Minggu ' + selectedWeek">
        </p>

        <h2 class="mt-2 text-xl font-bold"
            x-text="weeklyGoals[selectedWeek - 1].title">
        </h2>

        <p class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-400"
           x-text="weeklyGoals[selectedWeek - 1].outcome">
        </p>

        <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
            <div
                class="h-full rounded-full bg-blue-600"
                :style="{ width: weekProgress(selectedWeek) + '%' }">
            </div>
        </div>

        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400"
           x-text="weekProgress(selectedWeek) + '% progress'">
        </p>

    </div>

    <!-- DAY LIST -->
    <div class="space-y-3">

        <template x-for="(day, index) in weekDays(selectedWeek)"
                  :key="index">

            <button
                type="button"
                @click="openDay((selectedWeek - 1) * 7 + index + 1)"
                class="flex w-full items-center justify-between gap-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 text-left shadow-sm transition hover:border-blue-400">

                <div>
                    <p class="text-xs font-medium text-blue-600 dark:text-blue-400"
                       x-text="'Day ' + ((selectedWeek - 1) * 7 + index + 1)">
                    </p>

                    <h3 class="mt-1 font-semibold"
                        x-text="day.title">
                    </h3>
                </div>

                <div class="shrink-0 text-right">
                    <p class="text-sm font-semibold"
                       x-text="completedCount((selectedWeek - 1) * 7 + index + 1) + ' / 3'">
                    </p>

                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Checklist
                    </p>
                </div>

            </button>

        </template>

    </div>

    <!-- SAVED WEEKLY MARKDOWN -->
<div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">

    <h2 class="mb-3 text-lg font-semibold">
        Saved Weekly Markdown
    </h2>

    <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
        Catatan tersimpan untuk Week
        <span x-text="selectedWeek"></span>.
    </p>

    <div x-show="savedMarkdownFor('weekly', selectedWeek).length === 0"
         class="text-sm text-gray-500">
        Belum ada catatan untuk minggu ini.
    </div>

    <div class="space-y-2">
        
        <template
            x-for="note in savedMarkdownFor('weekly', selectedWeek)"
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

    <!-- EDIT SELECTED WEEKLY MARKDOWN -->
    <div
        x-show="savedNotePreview && savedNotePreview.type === 'weekly' && Number(savedNotePreview.number) === Number(selectedWeek)"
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

    <!-- WEEKLY NOTES -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold">Weekly Notes</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Ringkasan Minggu <span x-text="selectedWeek"></span>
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
                    @click="copyWeeklyNote()"
                    class="rounded-lg border px-3 py-2 text-sm dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-800">
                    Copy
                </button>

                <button
                    type="button"
                    @click="saveWeeklyNote()"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium
                        text-white hover:bg-blue-700
                        dark:bg-blue-700 dark:hover:bg-blue-600">
                    ↓ Unduh .md
                </button>
            </div>
        </div>

        <div x-show="!notePreview">
            <textarea
                x-model="state.w[selectedWeek]"
                @input.debounce.500ms="save()"
                placeholder="# Ringkasan Minggu Ini

                - Apa yang sudah dipelajari?
                - Lab apa yang berhasil diselesaikan?
                - Apa kesulitan terbesar?
                - Apa yang perlu diperbaiki?"
                class="min-h-64 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 p-4 font-mono text-sm dark:text-gray-100 dark:placeholder-gray-500 focus:border-blue-500 focus:outline-none"
            ></textarea>
        </div>

        <div
            x-show="notePreview"
            x-cloak
            class="prose dark:prose-invert max-w-none min-h-64 rounded-lg border bg-gray-50 dark:bg-gray-800 p-4"
            x-html="markdownPreview(weeklyNote())">
        </div>

        <p class="mt-3 text-sm text-green-600 dark:text-green-400" x-text="copyMessage"></p>
    </div>

</section>