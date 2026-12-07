/**
 * Public Pages Real-Time Delta Polling Manager (2s interval)
 * Menyinkronkan Landing Page, Halaman Kampanye & Donasi (Doa + Daftar Program),
 * dan Kalender Kegiatan Publik secara ringan dan stateless.
 */

const initPublicRealtime = () => {
    const root = document.querySelector("[data-public-realtime]");
    if (!root) {
        return;
    }

    let config;
    try {
        config = JSON.parse(root.getAttribute("data-public-realtime") || "{}");
    } catch (err) {
        return;
    }

    if (!config.url) {
        return;
    }

    const baseIntervalMs =
        Number(config.intervalMs) > 0 ? Number(config.intervalMs) : 2000;
    let currentVersion = String(config.version || "");
    let currentScopes = Object.assign({}, config.scopes || {});
    const page = String(config.page || "");

    let inFlight = false;
    let timerId = null;
    let backoffMs = baseIntervalMs;

    const scheduleNext = (delayMs) => {
        clearTimeout(timerId);
        if (
            document.visibilityState === "visible" &&
            navigator.onLine !== false
        ) {
            timerId = setTimeout(runPoll, delayMs);
        }
    };

    const updateText = (selector, value) => {
        if (value === undefined || value === null) return;
        const el = document.querySelector(selector);
        if (el && el.textContent !== String(value)) {
            el.textContent = String(value);
        }
    };

    const renderDonorPass = (donors, isAriaHidden) => {
        const pass = document.createElement("div");
        pass.className = "flex items-center gap-3 pr-3 sm:gap-3.5 sm:pr-3.5";
        if (isAriaHidden) {
            pass.setAttribute("aria-hidden", "true");
        }

        const svgNs = "http://www.w3.org/2000/svg";

        donors.forEach((donor) => {
            const card = document.createElement('div');
            card.className = 'shrink-0 rounded-2xl border border-slate-200/80 bg-white px-3.5 py-2.5 sm:px-4 sm:py-3 flex items-center gap-3 shadow-xs hover:shadow-sm transition';

            const avatarWrap = document.createElement("div");
            avatarWrap.className =
                "flex size-9 sm:size-10 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-700";

            const svg = document.createElementNS(svgNs, "svg");
            svg.setAttribute("class", "size-4 sm:size-[18px]");
            svg.setAttribute("viewBox", "0 0 24 24");
            svg.setAttribute("fill", "currentColor");
            svg.setAttribute("aria-hidden", "true");

            const path = document.createElementNS(svgNs, "path");
            path.setAttribute(
                "d",
                "M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z",
            );
            svg.appendChild(path);
            avatarWrap.appendChild(svg);

            const info = document.createElement("div");
            const nameEl = document.createElement("p");
            nameEl.className =
                "font-bold text-xs sm:text-sm text-foreground leading-tight whitespace-nowrap";
            nameEl.textContent = donor.name || "Hamba Allah";

            const metaEl = document.createElement("p");
            metaEl.className =
                "mt-0.5 text-2xs sm:text-xs text-slate-500 font-medium whitespace-nowrap tabular";
            metaEl.textContent = `Donasi ${donor.amount || "Rp0"} • ${donor.time || "-"}`;

            info.appendChild(nameEl);
            info.appendChild(metaEl);
            card.appendChild(avatarWrap);
            card.appendChild(info);
            pass.appendChild(card);
        });

        return pass;
    };

    const applyLandingUpdate = (data) => {
        if (data.impactStats) {
            updateText(
                '[data-impact-stat="tahun-akumulasi"]',
                `Akumulasi s.d. ${data.impactStats.tahun_akumulasi}`,
            );
            updateText(
                '[data-impact-stat="total-dana"]',
                data.impactStats.total_dana_formatted,
            );
            updateText(
                '[data-impact-stat="anak-asuh"]',
                data.impactStats.anak_asuh_formatted,
            );
            updateText(
                '[data-impact-stat="program-aktif"]',
                data.impactStats.program_aktif_formatted,
            );
        }

        if (data.programUtama) {
            const p = data.programUtama;
            updateText("[data-program-utama-judul]", p.judul);
            updateText(
                "[data-program-utama-donatur]",
                `${new Intl.NumberFormat("id-ID").format(Number(p.donatur || 0))} Donatur`,
            );
            updateText("[data-program-utama-persentase]", `${p.persentase}%`);
            updateText("[data-program-utama-terkumpul]", p.terkumpul);
            updateText("[data-program-utama-target]", p.target);

            const bar = document.querySelector("[data-program-utama-bar]");
            if (bar) {
                bar.style.width = `${p.persentase}%`;
            }

            const link = document.querySelector("[data-program-utama-url]");
            if (link && p.url) {
                link.setAttribute("href", p.url);
            }
        }

        if (Array.isArray(data.recentDonors)) {
            const donorTrack = document.querySelector(
                "[data-landing-donors-track]",
            );
            const donorSection = document.querySelector(
                "[data-landing-donors-section]",
            );
            if (donorTrack && donorSection) {
                if (data.recentDonors.length > 0) {
                    donorTrack.replaceChildren(
                        renderDonorPass(data.recentDonors, false),
                        renderDonorPass(data.recentDonors, true),
                    );
                    donorSection.classList.remove("hidden");
                } else {
                    donorSection.classList.add("hidden");
                }
            }
        }

        if (Array.isArray(data.paketKilat)) {
            window.dispatchEvent(
                new CustomEvent("public:landing-paket-kilat", {
                    detail: data.paketKilat,
                }),
            );
        }

        if (Array.isArray(data.kegiatanMendatang)) {
            window.dispatchEvent(
                new CustomEvent("public:landing-agenda", {
                    detail: data.kegiatanMendatang,
                }),
            );
        }

        if (data.alokasiDana) {
            updateText("[data-landing-alokasi-badge]", data.alokasiDana.badge);
            window.dispatchEvent(
                new CustomEvent("public:landing-alokasi", {
                    detail: data.alokasiDana,
                }),
            );
        }
    };

    const applyKampanyeUpdate = (data) => {
        if (Array.isArray(data.recentDoa)) {
            window.dispatchEvent(
                new CustomEvent("public:kampanye-doa-update", {
                    detail: data.recentDoa,
                }),
            );
        }

        const nextScopes = data.scopes || {};
        if (
            nextScopes.kampanye !== undefined &&
            nextScopes.kampanye !== currentScopes.kampanye
        ) {
            window.dispatchEvent(
                new CustomEvent("public:kampanye-list-changed", {
                    detail: data.kampanyeIds || [],
                }),
            );
        }
        currentScopes = Object.assign({}, currentScopes, nextScopes);
    };

    const applyKalenderUpdate = (data) => {
        if (Array.isArray(data.events)) {
            window.dispatchEvent(
                new CustomEvent("public:kalender-events-update", {
                    detail: data.events,
                }),
            );
        }
    };

    const runPoll = async () => {
        if (
            inFlight ||
            document.visibilityState !== "visible" ||
            navigator.onLine === false
        ) {
            return;
        }

        inFlight = true;
        try {
            const url = new URL(config.url, window.location.origin);
            url.searchParams.set("v", currentVersion);

            const response = await fetch(url.toString(), {
                method: "GET",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (response.status === 429 || !response.ok) {
                backoffMs = Math.min(15000, Math.max(backoffMs * 2, 4000));
                return;
            }

            const data = await response.json();
            backoffMs = baseIntervalMs;

            if (!data) {
                return;
            }

            if (data.version) {
                currentVersion = String(data.version);
            }

            if (!data.changed) {
                return;
            }

            window.dispatchEvent(
                new CustomEvent("public:realtime-update", {
                    detail: { page, data },
                }),
            );

            if (page === "landing") {
                applyLandingUpdate(data);
            } else if (page === "kampanye") {
                applyKampanyeUpdate(data);
            } else if (page === "kalender") {
                applyKalenderUpdate(data);
            }
        } catch (err) {
            backoffMs = Math.min(15000, Math.max(backoffMs * 2, 4000));
        } finally {
            inFlight = false;
            scheduleNext(backoffMs);
        }
    };

    document.addEventListener("visibilitychange", () => {
        if (document.visibilityState === "visible") {
            backoffMs = baseIntervalMs;
            runPoll();
        } else {
            clearTimeout(timerId);
        }
    });

    window.addEventListener("online", () => {
        backoffMs = baseIntervalMs;
        runPoll();
    });

    scheduleNext(baseIntervalMs);
};

initPublicRealtime();
