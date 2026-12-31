<!-- HOME DASHBOARD -->
<section x-show="currentView === 'home'" class="space-y-6">

    <!-- SUMMARY -->
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 shadow-sm">
        <h2 class="text-lg font-semibold">
            Ringkasan Progress
        </h2>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-4">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Checklist Selesai
                </p>

                <p class="mt-1 text-2xl font-bold"
                   x-text="totalCompleted() + ' / 84'">
                </p>
            </div>

            <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-4">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Overall Progress
                </p>

                <p class="mt-1 text-2xl font-bold"
                   x-text="Math.round(totalCompleted() / 84 * 100) + '%'">
                </p>
            </div>

        </div>

        <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
            <div
                class="h-full rounded-full bg-blue-600 transition-all"
                :style="{ width: (totalCompleted() / 84 * 100) + '%' }">
            </div>
        </div>
    </div>

    <!-- WEEKLY ROADMAP -->
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold">
                Learning Roadmap
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Pilih minggu untuk melihat aktivitas belajar.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <template x-for="(week, index) in weeklyGoals" :key="index">

                <button
                    type="button"
                    @click="openWeek(index + 1)"
                    class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-5 text-left shadow-sm transition hover:border-blue-400 hover:shadow-md">

                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-blue-600 dark:text-blue-400"
                              x-text="'Minggu ' + (index + 1)">
                        </span>

                        <span class="text-sm font-semibold"
                              x-text="weekProgress(index + 1) + '%'">
                        </span>
                    </div>

                    <h3 class="mt-3 font-semibold text-gray-900 dark:text-gray-100"
                        x-text="week.title">
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500 dark:text-gray-400"
                       x-text="week.outcome">
                    </p>

                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                        <div
                            class="h-full rounded-full bg-blue-600 transition-all"
                            :style="{ width: weekProgress(index + 1) + '%' }">
                        </div>
                    </div>

                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        <span x-text="weekProgress(index + 1)"></span>% selesai
                    </p>

                </button>

            </template>

        </div>
    </section>

    <!-- SAVED MARKDOWN -->
    <div class="mt-8 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
            Saved Markdown
        </h2>

        <template x-if="state.savedMarkdown.length === 0">
            <p class="text-sm text-gray-500">
                Belum ada catatan yang disimpan.
            </p>
        </template>


        <!-- SAVED MARKDOWN ACTIONS -->
        <div class="mb-5 flex flex-wrap gap-2">

            <!-- EXPORT -->
            <button
                type="button"
                @click="exportSavedMarkdown()"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                ↓ Export JSON
            </button>

            <!-- IMPORT -->
            <button
                type="button"
                @click="$refs.markdownImport.click()"
                class="rounded-lg border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-700">
                ↑ Import JSON
            </button>

            <input
                type="file"
                accept=".json,application/json"
                x-ref="markdownImport"
                @change="importSavedMarkdown($event)"
                class="hidden"
            >

            <!-- CLEAR ALL -->
            <button
                type="button"
                @click="clearSavedMarkdown()"
                class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:border-red-800 dark:hover:bg-red-950">
                Clear All
            </button>

        </div>


        <div class="space-y-2">
            <template x-for="note in state.savedMarkdown" :key="note.id">
                <div class="flex items-center gap-2">

                    <!-- OPEN / CLOSE NOTE -->
                    <button
                        type="button"
                        @click="toggleSavedMarkdown(note.id)"
                        class="flex-1 flex items-center justify-between rounded-lg border border-gray-200 dark:border-gray-700 p-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700">

                        <span
                            class="font-medium"
                            x-text="note.title">
                        </span>

                        <span
                            class="text-xs text-gray-500"
                            x-text="savedNotePreview?.id === note.id ? 'Terbuka' : 'Buka'">
                        </span>

                    </button>

                    <!-- REMOVE SINGLE NOTE -->
                    <button
                        type="button"
                        @click="removeSavedMarkdown(note.id)"
                        class="rounded-lg border border-red-300 px-3 py-3 text-red-600 hover:bg-red-50 dark:border-red-800 dark:hover:bg-red-950"
                        title="Hapus catatan">

                        <span>×</span>

                    </button>

                </div>
            </template>
        </div>

        <div x-show="savedNotePreview"
            x-cloak
            class="mt-5 border-t border-gray-200 dark:border-gray-700 pt-5">

            <h3 class="mb-3 font-semibold"
                x-text="savedNotePreview ? savedNotePreview.title : ''">
            </h3>

            <textarea
                x-model="savedNotePreview.content"
                @input.debounce.500ms="updateSavedMarkdown()"
                class="min-h-64 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 p-4 font-mono text-sm dark:text-gray-100"
            ></textarea>

            <div class="mt-4">
                <h4 class="mb-2 text-sm font-semibold">Markdown Preview</h4>

                <div
                    class="prose dark:prose-invert max-w-none min-h-32 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 p-4"
                    x-html="savedNotePreview ? markdownPreview(savedNotePreview.content) : ''">
                </div>
            </div>
        </div>
    </div>

</section>