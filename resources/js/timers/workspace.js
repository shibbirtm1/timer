import { saveSession } from '../lib/session';

const MODES = ['focus', 'countdown', 'stopwatch'];

function format(ms) {
    const total = Math.max(0, Math.floor(ms / 1000));
    const hours = Math.floor(total / 3600);
    const minutes = Math.floor((total % 3600) / 60);
    const seconds = total % 60;

    return [hours, minutes, seconds]
        .map((value) => String(value).padStart(2, '0'))
        .join(':');
}

export function timerWorkspace({
    guest = false,
    initialMode = 'focus',
    presets = [15, 25, 50],
    focusMinutes = 25,
    countdownSeconds = 1500,
    soundEnabled = true,
    userId = null,
} = {}) {
    const storageKey = `timer.workspace.${userId ?? 'guest'}`;

    const blankState = () => ({
        focus: {
            mode: 'focus',
            targetSeconds: Math.round(focusMinutes) * 60,
            accumulatedMs: 0,
            runningAt: null,
            startedAtEpoch: null,
            completed: false,
            label: '',
        },
        countdown: {
            mode: 'countdown',
            targetSeconds: Math.round(countdownSeconds),
            accumulatedMs: 0,
            runningAt: null,
            startedAtEpoch: null,
            completed: false,
            label: '',
        },
        stopwatch: {
            mode: 'stopwatch',
            targetSeconds: null,
            accumulatedMs: 0,
            runningAt: null,
            startedAtEpoch: null,
            completed: false,
            label: '',
        },
    });

    return {
        guest,
        soundEnabled,
        initialMode,
        presets,
        timers: blankState(),
        visible: [initialMode],
        countdownInput: { hours: 0, minutes: 0, seconds: 0 },
        customFocus: null,
        now: Date.now(),
        rafId: null,
        messages: { focus: null, countdown: null, stopwatch: null },
        saving: { focus: false, countdown: false, stopwatch: false },
        expanded: null,

        expand(mode) {
            this.expanded = mode;
            document.body.classList.add('overflow-hidden');
        },

        collapse() {
            this.expanded = null;
            document.body.classList.remove('overflow-hidden');
        },

        init() {
            this.timers = this.restoreState();
            this.syncCountdownInput();
            this.now = Date.now();

            if (MODES.some((mode) => this.timers[mode].runningAt)) {
                this.ensureLoop();
            }
        },

        storageKey() {
            return storageKey;
        },

        restoreState() {
            const base = blankState();

            let stored = null;

            try {
                stored = JSON.parse(localStorage.getItem(storageKey) ?? 'null');
            } catch {
                stored = null;
            }

            if (!stored || typeof stored !== 'object') {
                return base;
            }

            if (Array.isArray(stored.visible)) {
                this.visible = MODES.filter((mode) => stored.visible.includes(mode));

                if (this.visible.length === 0) {
                    this.visible = [initialMode];
                }
            }

            MODES.forEach((mode) => {
                const saved = stored[mode];

                if (!saved) {
                    return;
                }

                base[mode].targetSeconds = saved.targetSeconds ?? base[mode].targetSeconds;
                base[mode].accumulatedMs = Number(saved.accumulatedMs) || 0;
                base[mode].runningAt = saved.runningAt ?? null;
                base[mode].startedAtEpoch = saved.startedAtEpoch ?? null;
                base[mode].completed = Boolean(saved.completed);
                base[mode].label = saved.label ?? '';
            });

            return base;
        },

        persistState() {
            const state = { visible: this.visible };

            MODES.forEach((mode) => {
                const timer = this.timers[mode];
                state[mode] = {
                    targetSeconds: timer.targetSeconds,
                    accumulatedMs: timer.accumulatedMs,
                    runningAt: timer.runningAt,
                    startedAtEpoch: timer.startedAtEpoch,
                    completed: timer.completed,
                    label: timer.label,
                };
            });

            try {
                localStorage.setItem(storageKey, JSON.stringify(state));
            } catch {
                // Storage may be unavailable (private mode); timers still run in memory.
            }
        },

        isVisible(mode) {
            return this.visible.includes(mode);
        },

        toggleVisibility(mode) {
            if (this.isVisible(mode)) {
                if (this.visible.length === 1) {
                    return;
                }

                this.visible = this.visible.filter((value) => value !== mode);
            } else {
                this.visible = MODES.filter((value) => this.visible.includes(value) || value === mode);
            }

            this.persistState();
        },

        ensureLoop() {
            if (this.rafId !== null) {
                return;
            }

            const loop = () => {
                this.now = Date.now();
                this.checkCompletions();

                if (MODES.some((mode) => this.timers[mode].runningAt)) {
                    this.rafId = requestAnimationFrame(loop);
                } else {
                    this.rafId = null;
                }
            };

            this.rafId = requestAnimationFrame(loop);
        },

        elapsedMs(mode) {
            const timer = this.timers[mode];

            return timer.accumulatedMs + (timer.runningAt ? this.now - timer.runningAt : 0);
        },

        isRunning(mode) {
            return this.timers[mode].runningAt !== null;
        },

        displayMs(mode) {
            const timer = this.timers[mode];
            const elapsed = this.elapsedMs(mode);

            return timer.targetSeconds !== null
                ? Math.max(0, timer.targetSeconds * 1000 - elapsed)
                : elapsed;
        },

        displayTime(mode) {
            return format(this.displayMs(mode));
        },

        displayChars(mode) {
            return format(this.displayMs(mode)).split('');
        },

        millisChars(mode) {
            if (this.timers[mode].targetSeconds !== null) {
                return [];
            }

            return String(Math.floor(Math.max(0, this.elapsedMs(mode)) % 1000))
                .padStart(3, '0')
                .split('');
        },

        progress(mode) {
            const timer = this.timers[mode];

            if (timer.targetSeconds === null) {
                return 0;
            }

            return Math.min(1, this.elapsedMs(mode) / (timer.targetSeconds * 1000));
        },

        start(mode) {
            const timer = this.timers[mode];

            if (timer.runningAt) {
                return;
            }

            if (timer.targetSeconds === null && mode !== 'stopwatch') {
                return;
            }

            if (timer.completed) {
                this.reset(mode);
            }

            const now = Date.now();
            timer.runningAt = now;

            if (timer.startedAtEpoch === null) {
                timer.startedAtEpoch = now;
            }

            this.messages[mode] = null;
            this.now = now;
            this.persistState();
            this.ensureLoop();
        },

        pause(mode) {
            const timer = this.timers[mode];

            if (!timer.runningAt) {
                return;
            }

            timer.accumulatedMs += Date.now() - timer.runningAt;
            timer.runningAt = null;
            this.now = Date.now();
            this.persistState();
        },

        toggle(mode) {
            if (this.isRunning(mode)) {
                this.pause(mode);
            } else {
                this.start(mode);
            }
        },

        reset(mode) {
            const timer = this.timers[mode];
            timer.accumulatedMs = 0;
            timer.runningAt = null;
            timer.startedAtEpoch = null;
            timer.completed = false;
            this.messages[mode] = null;
            this.persistState();
        },

        setTarget(mode, seconds) {
            const timer = this.timers[mode];

            if (timer.runningAt || timer.accumulatedMs > 0) {
                return;
            }

            timer.targetSeconds = seconds;
            timer.completed = false;

            if (mode === 'countdown') {
                this.syncCountdownInput();
            }

            this.persistState();
        },

        setPreset(minutes) {
            this.setTarget('focus', minutes * 60);
        },

        setCustomFocus(minutes) {
            const parsed = Math.round(Number(minutes));

            if (!Number.isFinite(parsed) || parsed < 1) {
                return;
            }

            this.setTarget('focus', Math.min(parsed, 180) * 60);
            this.customFocus = null;
        },

        syncCountdownInput() {
            const total = this.timers.countdown.targetSeconds ?? 0;
            this.countdownInput = {
                hours: Math.floor(total / 3600),
                minutes: Math.floor((total % 3600) / 60),
                seconds: total % 60,
            };
        },

        syncCountdownTarget() {
            const { hours, minutes, seconds } = this.countdownInput;
            const total = Number(hours) * 3600 + Number(minutes) * 60 + Number(seconds);

            this.setTarget('countdown', total > 0 ? total : null);
            this.syncCountdownInput();
        },

        checkCompletions() {
            ['focus', 'countdown'].forEach((mode) => {
                const timer = this.timers[mode];

                if (!timer.runningAt || timer.targetSeconds === null) {
                    return;
                }

                if (this.elapsedMs(mode) >= timer.targetSeconds * 1000) {
                    timer.accumulatedMs = timer.targetSeconds * 1000;
                    timer.runningAt = null;
                    timer.completed = true;
                    this.persistState();
                    this.playChime();
                    this.attemptSave(mode, this.snapshot(mode, true));
                }
            });
        },

        snapshot(mode, completed = false) {
            const timer = this.timers[mode];
            const elapsed = timer.accumulatedMs + (timer.runningAt ? Date.now() - timer.runningAt : 0);
            const targetMs = timer.targetSeconds !== null ? timer.targetSeconds * 1000 : null;
            const durationMs = completed && targetMs !== null ? targetMs : elapsed;
            const durationSeconds = Math.max(1, Math.round(durationMs / 1000));
            const startedAtEpoch = timer.startedAtEpoch ?? Date.now() - durationMs;

            return {
                mode: timer.mode,
                label: timer.label || null,
                duration_seconds: durationSeconds,
                target_seconds: timer.targetSeconds,
                started_at: new Date(startedAtEpoch).toISOString(),
                ended_at: new Date(startedAtEpoch + durationMs).toISOString(),
            };
        },

        async finish(mode) {
            if (this.elapsedMs(mode) < 1000) {
                return;
            }

            await this.attemptSave(mode, this.snapshot(mode), true);
        },

        async attemptSave(mode, payload, resetAfter = false) {
            if (this.guest) {
                if (resetAfter) {
                    this.reset(mode);
                }

                this.messages[mode] = {
                    type: 'info',
                    text: 'Sign in to save this session to your history.',
                };

                return;
            }

            this.saving[mode] = true;
            const { ok } = await saveSession(payload);
            this.saving[mode] = false;

            if (resetAfter) {
                this.reset(mode);
            }

            this.messages[mode] = ok
                ? { type: 'success', text: 'Saved to your history.' }
                : { type: 'error', text: 'Could not save this session. Please try again.' };
        },

        playChime() {
            if (!this.soundEnabled) {
                return;
            }

            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;

                if (!AudioContext) {
                    return;
                }

                const context = new AudioContext();
                const oscillator = context.createOscillator();
                const gain = context.createGain();

                oscillator.type = 'sine';
                oscillator.frequency.value = 880;
                gain.gain.setValueAtTime(0.001, context.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.2, context.currentTime + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.6);

                oscillator.connect(gain).connect(context.destination);
                oscillator.start();
                oscillator.stop(context.currentTime + 0.6);
                oscillator.onended = () => context.close();
            } catch {
                // Audio is best-effort; ignore environments that block it.
            }
        },
    };
}
