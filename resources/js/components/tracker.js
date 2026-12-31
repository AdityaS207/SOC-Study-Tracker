import {
    timerTargets,
    weeklyGoals,
    dailyRoadmap,
} from '../data/roadmap';

import{
    renderMarkdown as parseMarkdown,
} from '../utils/markdown';

const STORAGE_KEY = 'soc-tracker-v1';

export function tracker() {
    return {
        timerTargets,
        weeklyGoals,
        dailyRoadmap,

        currentView: 'home',
        selectedWeek: 1,
        currentDay: 1,
        currentTimer: 0,

        now: Date.now(),
        saveCounter: 0,

        notePreview: false,
        copyMessage: '',

        
        savedNotePreview: null,

        state: {
            d: {},
            w: {},
            savedMarkdown: [],
        },

        // THEME

        theme: 'light',

        initTheme() {
            const savedTheme = localStorage.getItem('soc-tracker-theme');

            if (savedTheme === 'dark' || savedTheme === 'light') {
                this.theme = savedTheme;
            } else {
                this.theme = window.matchMedia(
                    '(prefers-color-scheme: dark)'
                ).matches ? 'dark' : 'light';
            }

            this.applyTheme();
        },

        applyTheme() {
            document.documentElement.classList.toggle(
                'dark',
                this.theme === 'dark'
            );
        },

        toggleTheme() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';

            localStorage.setItem('soc-tracker-theme', this.theme);

            this.applyTheme();
        },

        init() {
            this.initTheme();
            if (!Array.isArray(this.state.savedMarkdown)) {
                this.state.savedMarkdown = [];
            }
            try {
                const saved = localStorage.getItem(STORAGE_KEY);

                if (saved) {
                    const parsed = JSON.parse(saved);

                    if (parsed && parsed.d) {
                        this.state = {
                            d: parsed.d || {},
                            w: parsed.w || {},
                            savedMarkdown: Array.isArray(parsed.savedMarkdown)
                                ? parsed.savedMarkdown
                                : [],
                        };
                    }
                }
            } catch (error) {
                console.error('Gagal membaca data tracker:', error);
            }

            // Pastikan data timer setiap hari tersedia.
            for (let day = 1; day <= 28; day++) {
                this.dayState(day);
            }

            // Perbarui tampilan timer setiap detik.
            setInterval(() => {
                this.now = Date.now();

                this.saveCounter++;

                // Simpan data setiap 10 detik.
                if (this.saveCounter >= 10) {
                    this.saveCounter = 0;
                    this.save();
                }
            }, 1000);
        },

        save() {
            try {
                localStorage.setItem(
                    STORAGE_KEY,
                    JSON.stringify(this.state)
                );
            } catch (error) {
                console.error('Gagal menyimpan data tracker:', error);
            }
        },

        dayState(dayNumber) {
            if (!this.state.d[dayNumber]) {
                this.state.d[dayNumber] = {
                    c: [0, 0, 0],
                    n: '',
                    s: {},
                };
            }

            const day = this.state.d[dayNumber];

            if (!Array.isArray(day.c)) {
                day.c = [0, 0, 0];
            }

            if (!day.s || typeof day.s !== 'object') {
                day.s = {};
            }

            return day;
        },

        // CHECKLIST

        isChecked(dayNumber, categoryIndex) {
            return this.dayState(dayNumber).c[categoryIndex] === 1;
        },

        toggleChecklist(dayNumber, categoryIndex, checked) {
            this.dayState(dayNumber).c[categoryIndex] = checked ? 1 : 0;
            this.save();
        },

        completedCount(dayNumber) {
            return this.dayState(dayNumber).c.filter(Boolean).length;
        },

        weekProgress(weekNumber) {
            const firstDay = (weekNumber - 1) * 7 + 1;
            let completed = 0;

            for (let day = firstDay; day < firstDay + 7; day++) {
                completed += this.completedCount(day);
            }

            return Math.round((completed / 21) * 100);
        },

        totalCompleted() {
            let completed = 0;

            for (let day = 1; day <= 28; day++) {
                completed += this.completedCount(day);
            }

            return completed;
        },

        weekDays(weekNumber) {
            const start = (weekNumber - 1) * 7;
            return this.dailyRoadmap.slice(start, start + 7);
        },

        // ===================================
// NOTES
// ===================================

dailyNote() {
    return this.dayState(this.currentDay).n || '';
},

updateDailyNote(value) {
    this.dayState(this.currentDay).n = value;
    this.save();
},

weeklyNote() {
    return this.state.w[this.selectedWeek] || '';
},

updateWeeklyNote(value) {
    this.state.w[this.selectedWeek] = value;
    this.save();
},

markdownPreview(source) {
    return parseMarkdown(source || '');
},

toggleNotePreview() {
    this.notePreview = !this.notePreview;
},

async copyText(value) {
    try {
        await navigator.clipboard.writeText(value);
        this.copyMessage = 'Berhasil disalin!';
    } catch (error) {
        this.copyMessage = 'Gagal menyalin. Periksa izin clipboard browser.';
    }
},

copyDailyNote() {
    this.copyText(this.dailyNote());
},

copyWeeklyNote() {
    this.copyText(this.weeklyNote());
},

copyAllNotes() {
    const sections = [];

    // Semua catatan harian
    this.dailyRoadmap.forEach((day, index) => {
        const note = this.dayState(index + 1).n || '';

        if (note.trim()) {
            sections.push(
                `## Day ${index + 1}: ${day.title}\n\n${note}`
            );
        }
    });

    // Semua catatan mingguan
    this.weeklyGoals.forEach((week, index) => {
        const note = this.state.w[index + 1] || '';

        if (note.trim()) {
            sections.push(
                `## Ringkasan Minggu ${index + 1}: ${week.title}\n\n${note}`
            );
        }
    });

    if (sections.length === 0) {
        this.copyMessage = 'Belum ada catatan untuk disalin.';
        return;
    }

    this.copyText(sections.join('\n\n---\n\n'));
},

        // NAVIGATION

        openWeek(weekNumber) {
            this.selectedWeek = weekNumber;
            this.currentView = 'week';
        },

        openDay(dayNumber) {
            this.currentDay = dayNumber;
            this.currentTimer = 0;
            this.currentView = 'day';
        },

        backHome() {
            this.currentView = 'home';
        },

        backToWeek() {
            this.currentView = 'week';
        },

        // TIMER

        timerState(dayNumber, categoryIndex) {
            const day = this.dayState(dayNumber);

            if (!day.s[categoryIndex]) {
                day.s[categoryIndex] = {
                    e: 0,
                    b: this.timerTargets[categoryIndex].minutes * 60,
                    r: 0,
                };
            }

            return day.s[categoryIndex];
        },

        elapsed(dayNumber, categoryIndex) {
            const timer = this.timerState(dayNumber, categoryIndex);

            return timer.e + (
                timer.r ? (this.now - timer.r) / 1000 : 0
            );
        },

        remaining(dayNumber, categoryIndex) {
            const timer = this.timerState(dayNumber, categoryIndex);

            return timer.b - this.elapsed(dayNumber, categoryIndex);
        },

        formatTime(seconds) {
            seconds = Math.floor(Math.abs(seconds));

            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const remainingSeconds = seconds % 60;

            const pad = value => String(value).padStart(2, '0');

            return (
                (hours > 0 ? hours + ':' : '') +
                pad(minutes) + ':' +
                pad(remainingSeconds)
            );
        },

        pauseAllTimers() {
            for (const dayNumber in this.state.d) {
                const timers = this.state.d[dayNumber].s || {};

                for (const categoryIndex in timers) {
                    const timer = timers[categoryIndex];

                    if (timer.r) {
                        timer.e += (Date.now() - timer.r) / 1000;
                        timer.r = 0;
                    }
                }
            }

            this.now = Date.now();
        },

        selectTimer(categoryIndex) {
            this.pauseAllTimers();
            this.currentTimer = categoryIndex;
            this.save();
        },

        toggleTimer() {
            const timer = this.timerState(
                this.currentDay,
                this.currentTimer
            );

            if (timer.r) {
                timer.e += (Date.now() - timer.r) / 1000;
                timer.r = 0;
            } else {
                this.pauseAllTimers();
                timer.r = Date.now();
            }

            this.now = Date.now();
            this.save();
        },

        addTimerTime(minutes) {
            const timer = this.timerState(
                this.currentDay,
                this.currentTimer
            );

            timer.b += minutes * 60;

            this.save();
        },

        resetTimer() {
            if (!window.confirm('Reset timer kategori ini?')) {
                return;
            }

            const timer = this.timerState(
                this.currentDay,
                this.currentTimer
            );

            timer.e = 0;
            timer.r = 0;
            timer.b = this.timerTargets[this.currentTimer].minutes * 60;

            this.now = Date.now();
            this.save();
        },

        todayStudyTime() {
            let total = 0;

            for (let i = 0; i < this.timerTargets.length; i++) {
                total += this.elapsed(this.currentDay, i);
            }

            return total;
        },

        downloadMarkdown(content, filename) {
            if (!content || !content.trim()) {
                this.copyMessage = 'Tidak ada catatan untuk disimpan.';
                return;
            }

            const blob = new Blob(
                ['\uFEFF' + content],
                { type: 'text/markdown;charset=utf-8' }
            );

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            URL.revokeObjectURL(url);

            this.copyMessage = 'File Markdown berhasil diunduh!';
        },

        saveDailyNote() {
            const content = this.dailyNote();

            if (!content || !content.trim()) {
                console.warn('Catatan harian masih kosong.');
                return;
            }

            const record = this.saveMarkdownRecord(
                'daily',
                this.currentDay,
                content
            );

            if (!record) return;

            // Kosongkan editor harian
            this.dayState(this.currentDay).n = '';

            // Tutup preview editor
            this.notePreview = false;

            // Simpan perubahan ke localStorage
            this.save();
        },

        saveWeeklyNote() {
            const content = this.weeklyNote();

            if (!content || !content.trim()) {
                console.warn('Catatan mingguan masih kosong.');
                return;
            }

            const record = this.saveMarkdownRecord(
                'weekly',
                this.selectedWeek,
                content
            );

            if (!record) return;

            // Kosongkan editor mingguan
            this.state.w[this.selectedWeek] = '';

            // Tutup preview editor
            this.notePreview = false;

            // Simpan perubahan ke localStorage
            this.save();
        },

        saveMarkdownRecord(type, number, content) {
            if (!Array.isArray(this.state.savedMarkdown)) {
                this.state.savedMarkdown = [];
            }

            const date = new Date().toISOString().slice(0, 10);

            const record = {
                id: Date.now().toString(),
                title: `${type === 'daily' ? 'Day' : 'Week'} ${number} Note - ${date}`,
                type,
                number,
                date,
                content,
            };

            this.state.savedMarkdown.unshift(record);
            this.save();

            return record;
        },

        toggleSavedMarkdown(id) {
            if (this.savedNotePreview?.id === id) {
                this.savedNotePreview = null;
                return;
            }

            // Jika file berbeda diklik, buka file tersebut.
            const record = (this.state.savedMarkdown || []).find(
                note => note.id === id
            );

            this.savedNotePreview = record || null;
        },

        savedMarkdownFor(type, number) {
            return (this.state.savedMarkdown || []).filter(note =>
                note.type === type &&
                Number(note.number) === Number(number)
            );
        },

        updateSavedMarkdown() {
            if (!this.savedNotePreview) return;

            const record = this.state.savedMarkdown.find(
                note => note.id === this.savedNotePreview.id
            );

            if (record) {
                record.content = this.savedNotePreview.content;
                this.save();
            }
        },


        // ===================================
        // SAVED MARKDOWN MANAGEMENT
        // ===================================

        exportSavedMarkdown() {
            const backup = {
                app: 'SOC Analyst Tracker',
                version: 1,
                exportedAt: new Date().toISOString(),
                savedMarkdown: this.state.savedMarkdown || [],
            };

            const blob = new Blob(
                [JSON.stringify(backup, null, 2)],
                { type: 'application/json;charset=utf-8' }
            );

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = url;
            link.download = `soc-tracker-backup-${new Date()
                .toISOString()
                .slice(0, 10)}.json`;

            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            setTimeout(() => URL.revokeObjectURL(url), 1000);
        },

        async importSavedMarkdown(event) {
            const file = event.target.files?.[0];

            if (!file) return;

            try {
                const text = await file.text();
                const backup = JSON.parse(text);

                const records = Array.isArray(backup)
                    ? backup
                    : backup.savedMarkdown;

                if (!Array.isArray(records)) {
                    throw new Error('Format backup tidak valid.');
                }

                const imported = records
                    .filter(note =>
                        note &&
                        typeof note.content === 'string' &&
                        ['daily', 'weekly', 'day', 'week'].includes(note.type) &&
                        Number.isFinite(Number(note.number))
                    )
                    .map((note, index) => ({
                        ...note,
                        id: String(note.id || `${Date.now()}-${index}`),
                        type: note.type === 'day'
                            ? 'daily'
                            : note.type === 'week'
                                ? 'weekly'
                                : note.type,
                        number: Number(note.number),
                    }));

                if (imported.length === 0 && records.length > 0) {
                    throw new Error('Tidak ada catatan valid dalam file.');
                }

                // Gabungkan data import dengan data yang sudah ada.
                // ID yang sama akan diperbarui, bukan digandakan.
                const merged = new Map();

                imported.forEach(note => {
                    merged.set(note.id, note);
                });

                (this.state.savedMarkdown || []).forEach(note => {
                    if (!merged.has(String(note.id))) {
                        merged.set(String(note.id), note);
                    }
                });

                this.state.savedMarkdown = [...merged.values()];

                this.savedNotePreview = null;

                this.save();

                alert(`${imported.length} catatan berhasil di-import.`);
            } catch (error) {
                console.error('Import gagal:', error);
                alert('Import gagal: ' + error.message);
            } finally {
                event.target.value = '';
            }
        },

        removeSavedMarkdown(id) {
            const note = this.state.savedMarkdown.find(
                item => item.id === id
            );

            if (!note) return;

            if (!confirm(`Hapus catatan "${note.title}"?`)) {
                return;
            }

            this.state.savedMarkdown = this.state.savedMarkdown.filter(
                item => item.id !== id
            );

            if (this.savedNotePreview?.id === id) {
                this.savedNotePreview = null;
            }

            this.save();
        },

        clearSavedMarkdown() {
            if (!this.state.savedMarkdown.length) {
                alert('Belum ada catatan yang tersimpan.');
                return;
            }

            if (!confirm(
                'Hapus SEMUA Saved Markdown? Progress checklist dan timer tidak akan terhapus.'
            )) {
                return;
            }

            this.state.savedMarkdown = [];
            this.savedNotePreview = null;

            this.save();

            alert('Semua Saved Markdown berhasil dihapus.');
        },

    };
}
