export function createTimer({ onTick, onComplete } = {}) {
    let rafId = null;
    let wallStart = null;
    let segmentStart = 0;
    let accumulated = 0;
    let active = false;
    let targetMs = null;

    const elapsedMs = () => accumulated + (active ? performance.now() - segmentStart : 0);

    const emit = () => onTick?.(elapsedMs());

    const result = () => {
        const durationSeconds = Math.max(1, Math.round(elapsedMs() / 1000));
        const endedAt = new Date();
        const startedAt = wallStart ?? new Date(endedAt.getTime() - durationSeconds * 1000);

        return { startedAt, endedAt, durationSeconds };
    };

    function frame() {
        emit();

        if (targetMs !== null && elapsedMs() >= targetMs) {
            onComplete?.(finish());

            return;
        }

        rafId = requestAnimationFrame(frame);
    }

    function start() {
        if (active) {
            return;
        }

        if (wallStart === null) {
            wallStart = new Date();
        }

        segmentStart = performance.now();
        active = true;
        rafId = requestAnimationFrame(frame);
    }

    function pause() {
        if (!active) {
            return;
        }

        accumulated += performance.now() - segmentStart;
        active = false;

        if (rafId !== null) {
            cancelAnimationFrame(rafId);
        }

        rafId = null;
        emit();
    }

    function finish() {
        pause();
        const snapshot = result();
        wallStart = null;

        return snapshot;
    }

    function reset() {
        if (rafId !== null) {
            cancelAnimationFrame(rafId);
        }

        rafId = null;
        active = false;
        accumulated = 0;
        wallStart = null;
        targetMs = null;
        emit();
    }

    function setTarget(seconds) {
        targetMs = seconds ? seconds * 1000 : null;
    }

    return {
        start,
        pause,
        finish,
        reset,
        setTarget,
        elapsedMs,
        get running() {
            return active;
        },
        get hasStarted() {
            return wallStart !== null;
        },
    };
}
