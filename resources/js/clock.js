export function digitalClock({ hour24 = false } = {}) {
    return {
        hour24,
        time: '--:--:--',
        period: '',
        intervalId: null,

        init() {
            const formatter = new Intl.DateTimeFormat('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: !this.hour24,
            });

            const tick = () => {
                const parts = formatter.formatToParts(new Date());
                const value = (type) => parts.find((part) => part.type === type)?.value ?? '';

                this.time = `${value('hour')}:${value('minute')}:${value('second')}`;
                this.period = value('dayPeriod').toUpperCase();
            };

            tick();
            this.intervalId = setInterval(tick, 250);
        },

        destroy() {
            if (this.intervalId) {
                clearInterval(this.intervalId);
            }
        },
    };
}
