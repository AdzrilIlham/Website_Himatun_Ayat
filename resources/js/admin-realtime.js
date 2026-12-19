/**
 * Admin Panel Real-Time Delta Polling Manager (1.5s interval)
 * Menjaga notifikasi topbar, badge sidebar, toast alerts, dashboard, dan tabel admin tetap sinkron
 * tanpa me-reload halaman dan tanpa mereset idle timeout admin.
 */

import './admin-notification-toast';

const initAdminRealtime = () => {
    const root = document.querySelector('[data-admin-realtime]');
    if (!root) {
        return;
    }

    let config;
    try {
        config = JSON.parse(root.getAttribute('data-admin-realtime') || '{}');
    } catch (err) {
        return;
    }

    if (!config.pulseUrl) {
        return;
    }

    const baseIntervalMs = Number(config.intervalMs) > 0 ? Number(config.intervalMs) : 1500;
    let currentVersion = String(config.version || '');
    let currentScopes = Object.assign({}, config.scopes || {});
    let lastDonasiId = Number(config.latestDonasiId || 0);
    let lastPengajuanId = Number(config.latestPengajuanId || 0);
    let lastEventSeq = Number(config.latestEventSeq || 0);
    const pageScope = String(config.pageScope || 'global');
    const seenEventKeys = new Set();

    let inFlight = false;
    let timerId = null;
    let backoffMs = baseIntervalMs;
    let stopped = false;

    const scheduleNext = (delayMs) => {
        if (stopped) {
            return;
        }
        clearTimeout(timerId);
        if (document.visibilityState === 'visible' && navigator.onLine !== false) {
            timerId = setTimeout(runPulse, delayMs);
        }
    };

    const updateSidebarBadge = (selector, count) => {
        const el = document.querySelector(selector);
        if (!el) {
            return;
        }

        const safeCount = Math.max(0, Number(count) || 0);
        el.textContent = safeCount > 99 ? '99+' : String(safeCount);
        el.classList.toggle('hidden', safeCount <= 0);
    };

    const refreshDashboard = async () => {
        if (!config.dashboardUrl) {
            return;
        }

        try {
            const response = await fetch(config.dashboardUrl, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.status === 401 || response.status === 419) {
                const payload = await response.json().catch(() => ({}));
                stopped = true;
                clearTimeout(timerId);
                window.location.href = payload.redirect || config.loginUrl || '/login';
                return;
            }

            if (!response.ok) {
                return;
            }

            const dashboardData = await response.json();
            window.dispatchEvent(new CustomEvent('admin:realtime-dashboard', { detail: dashboardData }));
        } catch (err) {
            // Biarkan pulse berikutnya mencoba ulang secara otomatis
        }
    };

    const handleChangedPayload = (data, wasInitialHydrate) => {
        const prevScopes = currentScopes;
        currentVersion = String(data.version || currentVersion);
        currentScopes = Object.assign({}, data.scopes || currentScopes);

        const notifications = data.notifications || {};
        if (Number(notifications.latest_donasi_id || 0) > lastDonasiId) {
            lastDonasiId = Number(notifications.latest_donasi_id);
        }
        if (Number(notifications.latest_pengajuan_id || 0) > lastPengajuanId) {
            lastPengajuanId = Number(notifications.latest_pengajuan_id);
        }
        if (Number(data.latest_event_seq || 0) > lastEventSeq) {
            lastEventSeq = Number(data.latest_event_seq);
        }

        updateSidebarBadge('[data-realtime-sidebar-badge="donasi"]', notifications.pending_donasi_count);
        updateSidebarBadge('[data-realtime-sidebar-badge="pengajuan"]', notifications.pending_pengajuan_count);

        window.dispatchEvent(new CustomEvent('admin:realtime-notifications', { detail: notifications }));

        if (!wasInitialHydrate && Array.isArray(data.new_events)) {
            data.new_events.forEach((ev) => {
                if (!ev || !ev.key || seenEventKeys.has(ev.key)) {
                    return;
                }
                seenEventKeys.add(ev.key);
                if (typeof window.adminNotifyToast === 'function') {
                    window.adminNotifyToast(ev);
                } else if (typeof window.adminToast === 'function') {
                    window.adminToast(ev.message, ev.type || 'info', 5500);
                }
            });
        }

        if (wasInitialHydrate) {
            return;
        }

        const donasiChanged = prevScopes.donasi !== currentScopes.donasi;
        const pengajuanChanged = prevScopes.pengajuan !== currentScopes.pengajuan;
        const kampanyeChanged = prevScopes.kampanye !== currentScopes.kampanye;
        const beritaChanged = prevScopes.berita !== currentScopes.berita;
        const anakAsuhChanged = prevScopes.anak_asuh !== currentScopes.anak_asuh;
        const anyScopeChanged = donasiChanged || pengajuanChanged || kampanyeChanged || beritaChanged || anakAsuhChanged;

        if (!anyScopeChanged) {
            return;
        }

        if (pageScope === 'dashboard') {
            refreshDashboard();
        } else if (pageScope === 'kelola-donasi' && (donasiChanged || kampanyeChanged)) {
            if (typeof window.refreshAdminFilterScope === 'function') {
                window.refreshAdminFilterScope('kelola-donasi');
            }
        } else if (pageScope === 'pengajuan-kegiatan' && (pengajuanChanged || beritaChanged)) {
            if (typeof window.refreshAdminFilterScope === 'function') {
                window.refreshAdminFilterScope('pengajuan-kegiatan');
            }
        }
    };

    const runPulse = async () => {
        if (stopped || inFlight || document.visibilityState !== 'visible' || navigator.onLine === false) {
            return;
        }

        inFlight = true;
        try {
            const url = new URL(config.pulseUrl, window.location.origin);
            url.searchParams.set('v', currentVersion);
            url.searchParams.set('since_seq', String(lastEventSeq));
            url.searchParams.set('since_donasi_id', String(lastDonasiId));
            url.searchParams.set('since_pengajuan_id', String(lastPengajuanId));
            if (currentVersion === '') {
                url.searchParams.set('initial', '1');
            }

            const response = await fetch(url.toString(), {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.status === 401 || response.status === 419) {
                const payload = await response.json().catch(() => ({}));
                stopped = true;
                clearTimeout(timerId);
                window.location.href = payload.redirect || config.loginUrl || '/login';
                return;
            }

            if (response.status === 429) {
                backoffMs = Math.min(12000, Math.max(backoffMs * 2, 3000));
                return;
            }

            if (!response.ok) {
                backoffMs = Math.min(10000, Math.max(backoffMs * 2, 3000));
                return;
            }

            const wasInitialHydrate = currentVersion === '';
            const data = await response.json();
            backoffMs = baseIntervalMs;

            if (data && data.changed) {
                handleChangedPayload(data, wasInitialHydrate);
            } else if (data && data.version) {
                currentVersion = String(data.version);
            }
        } catch (err) {
            backoffMs = Math.min(10000, Math.max(backoffMs * 2, 3000));
        } finally {
            inFlight = false;
            scheduleNext(backoffMs);
        }
    };

    window.addEventListener('admin:realtime-version-update', (event) => {
        if (event?.detail?.version) {
            currentVersion = String(event.detail.version);
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            backoffMs = baseIntervalMs;
            runPulse();
        } else {
            clearTimeout(timerId);
        }
    });

    window.addEventListener('online', () => {
        backoffMs = baseIntervalMs;
        runPulse();
    });

    if (currentVersion === '' && document.visibilityState === 'visible' && navigator.onLine !== false) {
        runPulse();
    } else {
        scheduleNext(baseIntervalMs);
    }
};

initAdminRealtime();
