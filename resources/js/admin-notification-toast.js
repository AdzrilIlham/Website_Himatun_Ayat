/**
 * Admin Live Notification Toast Manager & Web Audio Subtle Chime
 * Menampilkan kartu notifikasi interaktif ("notif lewat") di pojok kanan atas
 * lengkap dengan animasi slide-in, progress bar auto-dismiss, klik-ke-halaman,
 * batas tumpukan (max 4 kartu), dan suara ping lembut dengan kontrol mute.
 */

const SOUND_MUTE_STORAGE_KEY = 'admin_notif_sound_muted';
const SVG_NS = 'http://www.w3.org/2000/svg';

const ICON_PRESETS = {
    wallet: {
        wrapClass: 'bg-amber-50 text-amber-600 border border-amber-200',
        badgeClass: 'bg-amber-100 text-amber-800 border border-amber-200/80',
        progressClass: 'bg-amber-500',
        paths: [
            'M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3',
        ],
    },
    receipt: {
        wrapClass: 'bg-emerald-50 text-emerald-600 border border-emerald-200',
        badgeClass: 'bg-emerald-100 text-emerald-800 border border-emerald-200/80',
        progressClass: 'bg-emerald-500',
        paths: [
            'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        ],
    },
    calendar: {
        wrapClass: 'bg-blue-50 text-blue-600 border border-blue-200',
        badgeClass: 'bg-blue-100 text-blue-800 border border-blue-200/80',
        progressClass: 'bg-brand-600',
        paths: [
            'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
        ],
    },
    info: {
        wrapClass: 'bg-slate-100 text-slate-700 border border-slate-200',
        badgeClass: 'bg-slate-100 text-slate-700 border border-slate-200',
        progressClass: 'bg-brand-600',
        paths: [
            'M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75v-.7V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0',
        ],
    },
};

class AdminNotifSound {
    constructor() {
        this.audioCtx = null;
    }

    isMuted() {
        try {
            return localStorage.getItem(SOUND_MUTE_STORAGE_KEY) === 'true';
        } catch (err) {
            return false;
        }
    }

    setMuted(muted) {
        try {
            localStorage.setItem(SOUND_MUTE_STORAGE_KEY, muted ? 'true' : 'false');
        } catch (err) {
            // Abaikan jika storage tidak tersedia
        }
    }

    toggle() {
        const nextMuted = !this.isMuted();
        this.setMuted(nextMuted);
        if (!nextMuted) {
            this.play();
        }
        return nextMuted;
    }

    play() {
        if (this.isMuted() || typeof window === 'undefined') {
            return;
        }

        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) {
            return;
        }

        try {
            if (!this.audioCtx) {
                this.audioCtx = new AudioContextClass();
            }

            if (this.audioCtx.state === 'suspended') {
                this.audioCtx.resume().catch(() => {});
            }

            const now = this.audioCtx.currentTime;
            this.playTone(880, now, 0.09, 0.055);
            this.playTone(1174.66, now + 0.075, 0.13, 0.065);
        } catch (err) {
            // Abaikan pembatasan autoplay browser
        }
    }

    playTone(frequency, startTime, durationSec, peakGain) {
        if (!this.audioCtx) return;

        const oscillator = this.audioCtx.createOscillator();
        const gainNode = this.audioCtx.createGain();

        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(frequency, startTime);

        gainNode.gain.setValueAtTime(0.0001, startTime);
        gainNode.gain.exponentialRampToValueAtTime(peakGain, startTime + 0.015);
        gainNode.gain.exponentialRampToValueAtTime(0.0001, startTime + durationSec);

        oscillator.connect(gainNode);
        gainNode.connect(this.audioCtx.destination);

        oscillator.start(startTime);
        oscillator.stop(startTime + durationSec + 0.02);
    }
}

class AdminNotificationToastManager {
    constructor(soundManager) {
        this.containerId = 'admin-notification-toast-container';
        this.maxVisible = 4;
        this.defaultDuration = 6500;
        this.counter = 0;
        this.sound = soundManager;
    }

    show(eventOrMessage, options = {}) {
        const container = document.getElementById(this.containerId);
        if (!container) {
            return null;
        }

        const payload = typeof eventOrMessage === 'string'
            ? { title: 'Notifikasi Baru', message: eventOrMessage }
            : (eventOrMessage || {});

        const duration = Number(options.duration) > 0 ? Number(options.duration) : this.defaultDuration;
        const toastId = `admin-notif-toast-${++this.counter}`;

        const activeToasts = container.querySelectorAll('[data-admin-notif-toast]');
        if (activeToasts.length >= this.maxVisible) {
            const oldest = activeToasts[0];
            if (oldest && typeof oldest._dismissToast === 'function') {
                oldest._dismissToast(true);
            } else if (oldest) {
                oldest.remove();
            }
        }

        const toastEl = this.buildToastCard(toastId, payload);
        container.appendChild(toastEl);

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                toastEl.classList.remove('translate-x-8', 'opacity-0', 'scale-[0.98]');
                toastEl.classList.add('translate-x-0', 'opacity-100', 'scale-100');
            });
        });

        this.attachLifecycle(toastEl, duration);

        if (options.silent !== true) {
            this.sound.play();
        }

        return toastEl;
    }

    buildToastCard(toastId, payload) {
        const iconKey = Object.prototype.hasOwnProperty.call(ICON_PRESETS, payload.icon) ? payload.icon : 'info';
        const preset = ICON_PRESETS[iconKey];
        const targetUrl = typeof payload.url === 'string' && payload.url !== '' && payload.url !== '#' ? payload.url : null;

        const card = document.createElement('div');
        card.id = toastId;
        card.setAttribute('data-admin-notif-toast', '');
        card.setAttribute('role', 'status');
        card.setAttribute('aria-labelledby', `${toastId}-title`);
        card.className = 'pointer-events-auto relative overflow-hidden rounded-2xl border border-border bg-card shadow-xl shadow-slate-900/10 ring-1 ring-black/5 transition-all duration-300 ease-out transform translate-x-8 opacity-0 scale-[0.98] hover:border-brand-400' + (targetUrl ? ' cursor-pointer' : '');

        if (targetUrl) {
            card.addEventListener('click', (e) => {
                if (e.target.closest('[data-notif-toast-close]')) {
                    return;
                }
                window.location.href = targetUrl;
            });
        }

        const body = document.createElement('div');
        body.className = 'p-3.5 sm:p-4 flex items-start gap-3';

        const iconBox = document.createElement('div');
        iconBox.className = `size-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5 ${preset.wrapClass}`;
        iconBox.appendChild(this.createSvg('24', '24', '0 0 24 24', 'size-4.5', preset.paths));

        const content = document.createElement('div');
        content.className = 'flex-1 min-w-0';

        const headerRow = document.createElement('div');
        headerRow.className = 'flex items-start justify-between gap-2';

        const titleGroup = document.createElement('div');
        titleGroup.className = 'flex flex-wrap items-center gap-1.5 min-w-0';

        const titleEl = document.createElement('p');
        titleEl.id = `${toastId}-title`;
        titleEl.className = 'text-xs font-extrabold text-foreground truncate';
        titleEl.textContent = String(payload.title || 'Notifikasi Baru');
        titleGroup.appendChild(titleEl);

        if (payload.badge) {
            const badgeEl = document.createElement('span');
            badgeEl.className = `px-1.5 py-0.5 rounded-md text-[10px] font-bold leading-none ${preset.badgeClass}`;
            badgeEl.textContent = String(payload.badge);
            titleGroup.appendChild(badgeEl);
        }

        const rightMeta = document.createElement('div');
        rightMeta.className = 'flex items-center gap-1.5 shrink-0';

        const timeEl = document.createElement('span');
        timeEl.className = 'text-[10px] font-medium text-muted-foreground';
        timeEl.textContent = 'Baru saja';

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.setAttribute('data-notif-toast-close', '');
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.className = 'inline-flex items-center justify-center size-5 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted transition cursor-pointer';
        closeBtn.appendChild(this.createSvg('24', '24', '0 0 24 24', 'size-3.5', ['M6 18 18 6', 'M6 6l12 12']));

        rightMeta.appendChild(timeEl);
        rightMeta.appendChild(closeBtn);
        headerRow.appendChild(titleGroup);
        headerRow.appendChild(rightMeta);

        const messageEl = document.createElement('p');
        messageEl.className = 'text-xs text-muted-foreground-1 mt-1 line-clamp-2 leading-relaxed';
        messageEl.textContent = String(payload.message || '');

        content.appendChild(headerRow);
        content.appendChild(messageEl);

        if (targetUrl) {
            const actionRow = document.createElement('div');
            actionRow.className = 'mt-1.5 inline-flex items-center gap-1 text-[11px] font-bold text-brand-700';
            actionRow.textContent = 'Lihat & Tindak Lanjuti →';
            content.appendChild(actionRow);
        }

        body.appendChild(iconBox);
        body.appendChild(content);
        card.appendChild(body);

        const progressTrack = document.createElement('div');
        progressTrack.className = 'h-0.5 w-full bg-muted overflow-hidden';

        const progressBar = document.createElement('div');
        progressBar.setAttribute('data-notif-toast-progress', '');
        progressBar.className = `h-full w-full origin-left ${preset.progressClass}`;
        progressTrack.appendChild(progressBar);
        card.appendChild(progressTrack);

        return card;
    }

    createSvg(width, height, viewBox, className, paths) {
        const svg = document.createElementNS(SVG_NS, 'svg');
        svg.setAttribute('class', className);
        svg.setAttribute('width', width);
        svg.setAttribute('height', height);
        svg.setAttribute('viewBox', viewBox);
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('stroke-width', '2');
        svg.setAttribute('stroke-linecap', 'round');
        svg.setAttribute('stroke-linejoin', 'round');
        svg.setAttribute('aria-hidden', 'true');

        paths.forEach((d) => {
            const path = document.createElementNS(SVG_NS, 'path');
            path.setAttribute('d', d);
            svg.appendChild(path);
        });

        return svg;
    }

    attachLifecycle(card, duration) {
        let timerId = null;
        let remaining = duration;
        let startTime = Date.now();
        let dismissed = false;

        const progressBar = card.querySelector('[data-notif-toast-progress]');
        const closeBtn = card.querySelector('[data-notif-toast-close]');

        const dismiss = (immediate = false) => {
            if (dismissed) return;
            dismissed = true;
            clearTimeout(timerId);

            if (immediate) {
                card.remove();
                return;
            }

            card.classList.remove('translate-x-0', 'opacity-100', 'scale-100');
            card.classList.add('translate-x-8', 'opacity-0', 'scale-[0.98]');
            setTimeout(() => {
                if (card.isConnected) {
                    card.remove();
                }
            }, 300);
        };

        card._dismissToast = dismiss;

        const startProgress = (ms) => {
            if (!progressBar) return;
            const ratio = Math.max(0, Math.min(1, ms / duration));
            progressBar.style.transition = 'none';
            progressBar.style.transform = `scaleX(${ratio})`;
            progressBar.offsetHeight;
            progressBar.style.transition = `transform ${ms}ms linear`;
            progressBar.style.transform = 'scaleX(0)';
        };

        const pauseProgress = () => {
            if (!progressBar) return;
            const ratio = Math.max(0, Math.min(1, remaining / duration));
            progressBar.style.transition = 'none';
            progressBar.style.transform = `scaleX(${ratio})`;
        };

        const schedule = (ms) => {
            clearTimeout(timerId);
            startTime = Date.now();
            startProgress(ms);
            timerId = setTimeout(() => dismiss(false), ms);
        };

        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                dismiss(false);
            });
        }

        card.addEventListener('mouseenter', () => {
            if (dismissed) return;
            clearTimeout(timerId);
            remaining = Math.max(0, remaining - (Date.now() - startTime));
            pauseProgress();
        });

        card.addEventListener('mouseleave', () => {
            if (dismissed || !card.isConnected) return;
            schedule(Math.max(remaining, 600));
        });

        schedule(duration);
    }
}

const adminNotifSound = new AdminNotifSound();
const adminNotificationToastManager = new AdminNotificationToastManager(adminNotifSound);

window.adminNotifyToast = (event, options = {}) => adminNotificationToastManager.show(event, options);
window.adminNotifSound = adminNotifSound;

export { adminNotifSound, adminNotificationToastManager };
