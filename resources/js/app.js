import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.themeToggle = () => ({
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        document.documentElement.style.colorScheme = this.dark ? 'dark' : 'light';
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
    },
});

let pomodoroAudioContext = null;

window.pomodoroTimer = () => ({
    mode: 'work',
    duration: 25 * 60,
    remaining: 25 * 60,
    running: false,
    intervalId: null,
    endTime: null,
    audioError: false,

    init() {
        const saved = JSON.parse(localStorage.getItem('pomodoro') || 'null');

        if (saved) {
            this.mode = saved.mode === 'break' ? 'break' : 'work';
            this.duration = this.mode === 'work' ? 25 * 60 : 5 * 60;

            if (saved.running && saved.endTime) {
                this.remaining = Math.max(0, Math.ceil((saved.endTime - Date.now()) / 1000));
                this.running = this.remaining > 0;
                if (this.running) {
                    this.startInterval();
                }
            } else {
                this.remaining = Number.isInteger(saved.remaining)
                    ? saved.remaining
                    : this.duration;
                this.running = false;
            }
        }

        this.persist();
    },

    persist() {
        localStorage.setItem('pomodoro', JSON.stringify({
            mode: this.mode,
            remaining: this.remaining,
            running: this.running,
            endTime: this.running ? this.endTime : null,
        }));
    },

    toggle() {
        if (this.running) {
            this.pause();
            return;
        }

        this.prepareAudio();
        this.running = true;
        this.endTime = Date.now() + (this.remaining * 1000);
        this.startInterval();
        this.persist();
    },

    startInterval() {
        clearInterval(this.intervalId);
        this.intervalId = setInterval(() => {
            this.remaining = Math.max(0, Math.ceil((this.endTime - Date.now()) / 1000));

            if (this.remaining === 0) {
                this.running = false;
                clearInterval(this.intervalId);
                this.intervalId = null;
                this.persist();
                this.playAlarm();

                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification(this.mode === 'work' ? 'Pomodoro complete' : 'Break complete', {
                        body: this.mode === 'work'
                            ? 'Time to take a 5-minute break.'
                            : 'Time to start the next 25-minute focus session.',
                    });
                }
            } else {
                this.persist();
            }
        }, 250);
    },

    pause() {
        this.running = false;
        clearInterval(this.intervalId);
        this.intervalId = null;
        this.persist();
    },

    reset() {
        this.running = false;
        clearInterval(this.intervalId);
        this.intervalId = null;
        this.remaining = this.duration;
        this.endTime = null;
        this.persist();
    },

    switchMode(mode) {
        this.mode = mode;
        this.duration = mode === 'work' ? 25 * 60 : 5 * 60;
        this.remaining = this.duration;
        this.running = false;
        this.endTime = null;
        clearInterval(this.intervalId);
        this.intervalId = null;
        this.persist();
    },

    prepareAudio() {
        if (!('AudioContext' in window)) {
            this.audioError = true;
            return;
        }

        try {
            pomodoroAudioContext ??= new AudioContext();
        } catch {
            this.audioError = true;
            return;
        }

        pomodoroAudioContext.resume()
            .then(() => {
                this.audioError = false;
            })
            .catch(() => {
                this.audioError = true;
            });
    },

    playAlarm() {
        if (!pomodoroAudioContext) {
            this.audioError = true;
            return;
        }

        pomodoroAudioContext.resume()
            .then(() => {
                const startAt = pomodoroAudioContext.currentTime;

                [660, 880, 660].forEach((frequency, index) => {
                    const oscillator = pomodoroAudioContext.createOscillator();
                    const gain = pomodoroAudioContext.createGain();
                    const toneStart = startAt + (index * 0.28);

                    oscillator.type = 'sine';
                    oscillator.frequency.value = frequency;
                    gain.gain.setValueAtTime(0.0001, toneStart);
                    gain.gain.exponentialRampToValueAtTime(0.2, toneStart + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, toneStart + 0.22);

                    oscillator.connect(gain);
                    gain.connect(pomodoroAudioContext.destination);
                    oscillator.start(toneStart);
                    oscillator.stop(toneStart + 0.23);
                });
            })
            .catch(() => {
                this.audioError = true;
            });
    },

    formattedTime() {
        const minutes = Math.floor(this.remaining / 60);
        const seconds = this.remaining % 60;
        return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    },

    progress() {
        return this.duration > 0
            ? ((this.duration - this.remaining) / this.duration) * 100
            : 0;
    },
});

Alpine.start();

// PWA Install Prompt
let deferredPrompt;
let installBtn;

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;

    if (installBtn) return;

    installBtn = document.createElement('button');
    installBtn.type = 'button';
    installBtn.textContent = '📱 تثبيت التطبيق';
    installBtn.className = 'fixed z-50 px-4 py-2 text-white transition bg-indigo-600 rounded-lg shadow-lg bottom-20 right-4 hover:bg-indigo-700';
    installBtn.onclick = async () => {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        if (outcome === 'accepted') {
            installBtn.remove();
            installBtn = null;
        }
        deferredPrompt = null;
    };
    document.body.appendChild(installBtn);
});

window.addEventListener('appinstalled', () => {
    if (installBtn) {
        installBtn.remove();
        installBtn = null;
    }
    deferredPrompt = null;
});

// Service Worker Registration
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js');
    });
}