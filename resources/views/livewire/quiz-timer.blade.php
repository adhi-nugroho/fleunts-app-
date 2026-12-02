<span x-data="quizTimer({{ $minutes * 60 }})" x-text="clock" x-cloak class="font-bold tabular-nums"
    :class="remaining < 60 ? 'text-red-600' :
        (remaining < 300 ? 'text-orange-600' : (remaining < 600 ? 'text-yellow-500' : 'text-emerald-600'))">{{ sprintf('%02d:00', $minutes) }}</span>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('quizTimer', (total) => {
            let timer = null;

            return {
                clock: '--:--',
                remaining: total,
                deadline: 0,
                init() {
                    this.restart();

                    this.onRestart = () => this.restart();
                    window.addEventListener('timer-restart', this.onRestart);
                },
                destroy() {
                    clearInterval(timer);
                    window.removeEventListener('timer-restart', this.onRestart);
                },
                restart() {
                    clearInterval(timer);
                    this.deadline = Date.now() + total * 1000;
                    this.update();
                    timer = setInterval(() => this.update(), 1000);
                },
                update() {
                    this.remaining = Math.max(0, Math.round((this.deadline - Date.now()) / 1000));

                    const minutes = String(Math.floor(this.remaining / 60)).padStart(2, '0');
                    const seconds = String(this.remaining % 60).padStart(2, '0');
                    this.clock = `${minutes}:${seconds}`;

                    if (this.remaining === 0) {
                        clearInterval(timer);
                        window.dispatchEvent(new CustomEvent('quiz-timeout'));
                    }
                },
            };
        });
    });
</script>
