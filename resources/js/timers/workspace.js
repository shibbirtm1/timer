import { createTimer } from './useTimer';
import { saveSession } from '../lib/session';

export function timerWorkspace({ guest = false, initialMode = 'focus', presets = [15, 25, 50] } = {}) {
    return {
        guest,
        mode: initialMode,
        modes: [
            { value: 'focus', label: 'Focus' },
            { value: 'countdown', label: 'Countdown' },
            { value: 'stopwatch', label: 'Stopwatch' },
        ],
        presets,
        running: false,
        saving: false,
        elapsedMs: 0,
        label: '',
        targetSeconds: 25 * 60,
        countdown: { hours: 0, minutes: 25, seconds: 0 },
        flash: null,
        timer: null,

        init() {
            this.timer = createTimer({
                onTick: (ms) => {
                    this.elapsedMs = ms;
                },
                onComplete: (snapshot) => {
                    this.running = false;
                    this.persist(snapshot);
                },
            });

            this.applyMode();
        },

        selectMode(mode) {
            if (mode === this.mode) {
                return;
            }

            this.mode = mode;
            this.flash = null;
            this.timer.reset();
            this.elapsedMs = 0;
            this.running = false;
            this.applyMode();
        },

        applyMode() {
            if (this.mode === 'focus') {
                this.targetSeconds = this.presets[1] * 60;
            } else if (this.mode === 'countdown') {
                const total = this.targetSeconds ?? this.presets[1] * 60;
                this.countdown = {
                    hours: Math.floor(total / 3600),
                    minutes: Math.floor((total % 3600) / 60),
                    seconds: total % 60,
                };
                this.syncCountdownTarget();
            } else {
                this.targetSeconds = null;
            }

            this.timer.setTarget(this.targetSeconds);
        },

        setPreset(minutes) {
            if (this.mode !== 'focus' || this.elapsedMs > 0) {
                return;
            }

            this.targetSeconds = minutes * 60;
            this.timer.setTarget(this.targetSeconds);
        },

        syncCountdownTarget() {
            const { hours, minutes, seconds } = this.countdown;
            const total = Number(hours) * 3600 + Number(minutes) * 60 + Number(seconds);

            this.targetSeconds = total > 0 ? total : null;
            this.timer.setTarget(this.targetSeconds);
        },

        toggle() {
            if (this.running) {
                this.timer.pause();
                this.running = false;

                return;
            }

            if (this.elapsedMs === 0) {
                this.timer.setTarget(this.targetSeconds);
            }

            this.flash = null;
            this.timer.start();
            this.running = true;
        },

        finishNow() {
            if (this.elapsedMs === 0) {
                return;
            }

            const snapshot = this.timer.finish();
            this.running = false;
            this.persist(snapshot);
        },

        resetTimer() {
            this.timer.reset();
            this.elapsedMs = 0;
            this.running = false;
        },

        async persist(snapshot) {
            const payload = {
                mode: this.mode,
                label: this.label || null,
                duration_seconds: snapshot.durationSeconds,
                target_seconds: this.mode === 'stopwatch' ? null : this.targetSeconds,
                started_at: snapshot.startedAt.toISOString(),
                ended_at: snapshot.endedAt.toISOString(),
            };

            if (this.guest) {
                this.flash = { type: 'info', message: 'Sign in to save this session to your history.' };
                this.resetTimer();

                return;
            }

            this.saving = true;
            const { ok } = await saveSession(payload);
            this.saving = false;

            if (ok) {
                this.flash = { type: 'success', message: 'Session saved to your history.' };
                this.label = '';
                this.resetTimer();
            } else {
                this.flash = { type: 'error', message: 'Could not save this session. Please try again.' };
            }
        },

        displayTime() {
            const ms = this.mode === 'stopwatch'
                ? this.elapsedMs
                : Math.max(0, (this.targetSeconds ?? 0) * 1000 - this.elapsedMs);

            return this.mode === 'stopwatch' ? this.formatWithMilliseconds(ms) : this.format(ms);
        },

        format(ms) {
            const total = Math.max(0, Math.floor(ms / 1000));
            const hours = Math.floor(total / 3600);
            const minutes = Math.floor((total % 3600) / 60);
            const seconds = total % 60;

            return [hours, minutes, seconds]
                .map((value) => String(value).padStart(2, '0'))
                .join(':');
        },

        formatWithMilliseconds(ms) {
            const total = Math.max(0, ms);
            const hours = Math.floor(total / 3600000);
            const minutes = Math.floor((total % 3600000) / 60000);
            const seconds = Math.floor((total % 60000) / 1000);
            const millis = Math.floor(total % 1000);

            return [
                String(hours).padStart(2, '0'),
                String(minutes).padStart(2, '0'),
                String(seconds).padStart(2, '0'),
            ].join(':') + '.' + String(millis).padStart(3, '0');
        },

        progress() {
            if (!this.targetSeconds) {
                return 0;
            }

            return Math.min(1, this.elapsedMs / (this.targetSeconds * 1000));
        },
    };
}
