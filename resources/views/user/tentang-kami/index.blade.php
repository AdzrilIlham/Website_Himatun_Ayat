@extends('layouts.user')

@section('content')
    <div class="overflow-x-hidden" data-page-animations>

        <!-- ====================================================================== -->
        <!-- 1. HERO SECTION: PROFIL LEMBAGA & LOGO RESMI                          -->
        <!-- ====================================================================== -->
        <section class="relative pt-4 sm:pt-10 lg:pt-14 pb-6 sm:pb-14 lg:pb-20" data-animate-hero>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-b from-transparent to-white"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-12 lg:gap-14 items-center">

                    <!-- Tampilan Mobile: Hanya gambar mengayomi.png agar tidak menumpuk teks -->
                    <div class="block lg:hidden w-full" data-hero-media>
                        <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                            <div class="aspect-[4/3] bg-slate-100">
                                <img src="{{ asset('images/Asset/mengayomi.png') }}" alt="Mengayomi Anak Yatim dan Dhuafa"
                                    class="w-full h-full object-cover">
                            </div>
                            <div class="bg-brand-900 px-3.5 py-2.5 flex items-center justify-between gap-2">
                                <span class="text-white font-bold text-xs tracking-tight leading-snug">
                                    Mengayomi 50+ Anak Yatim &amp; Dhuafa
                                </span>
                                <span class="shrink-0 bg-brand-200 text-brand-900 font-extrabold px-2 py-0.5 rounded text-2xs tracking-wide tabular">
                                    SEJAK 2006
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Teks: Hanya Tampil di Desktop (di Mobile dihapus agar tidak menumpuk) -->
                    <div class="hidden lg:block lg:col-span-7 space-y-6 text-left">
                        <x-tentang-kami.section-badge>
                            PROFIL LEMBAGA &amp; LEGALITAS
                        </x-tentang-kami.section-badge>

                        <h1 class="text-4xl xl:text-[3.25rem] font-extrabold text-slate-900 leading-[1.12] tracking-tight"
                            data-hero-heading>
                            Profil Lembaga &amp; Legalitas Hukum Resmi Yayasan Himmatun Ayat Bandung
                        </h1>

                        <p class="text-base text-slate-600 leading-relaxed font-normal max-w-xl"
                            data-hero-description>
                            Membangun masa depan generasi yatim, piatu, dan dhuafa Kota Bandung berlandaskan tata kelola
                            amanah, legitimasi negara yang transparan, serta pembinaan akhlak karimah yang berkesinambungan.
                        </p>

                        <!-- Action Links -->
                        <div class="flex flex-wrap items-center gap-3 pt-1" data-hero-cta>
                            <a href="#struktur-organisasi" class="btn btn-primary rounded-full px-6 py-2.5 text-sm">
                                Struktur Organisasi
                            </a>
                            <a href="#legalitas" class="btn btn-secondary rounded-full px-6 py-2.5 text-sm">
                                Dokumen Legalitas
                            </a>
                        </div>

                        <!-- Ringkasan Fakta Lembaga -->
                        <div class="pt-6 border-t border-slate-200 grid grid-cols-3 gap-6 max-w-xl">
                            <div>
                                <p class="text-2xl font-extrabold text-brand-900 tabular">2005</p>
                                <p class="text-xs font-medium text-slate-500 mt-1">Tahun Berdiri</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-brand-900 tabular">2 Asrama</p>
                                <p class="text-xs font-medium text-slate-500 mt-1">Cikutra &amp; Cibiru</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-brand-900 tabular">AHU 2022</p>
                                <p class="text-xs font-medium text-slate-500 mt-1">Badan Hukum Sah</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Lambang / Logo Yayasan (Desktop) -->
                    <div class="hidden lg:flex lg:col-span-5 justify-center items-center" data-hero-media
                        data-3d-hero-container>
                        <div class="w-full rounded-3xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                            <!-- Stage Logo (Frame tetap tegak, hanya logo yang interaktif 3D tilt) -->
                            <div class="relative bg-slate-50/80 px-8 py-10 flex items-center justify-center"
                                style="background-image: radial-gradient(rgba(45, 106, 79, 0.12) 1px, transparent 1px); background-size: 20px 20px;">
                                <div class="relative cursor-pointer" data-3d-hero-target data-tilt-3d data-tilt-max="12" data-tilt-scale="1.04">
                                    <img src="{{ asset('images/logo-himmatun-ayat.avif') }}" alt="Logo Resmi Yayasan Himmatun Ayat"
                                        class="w-72 xl:w-80 max-w-full h-auto object-contain drop-shadow-md"
                                        data-tilt-layer="20">
                                </div>
                            </div>

                            <!-- Footer Identitas Resmi -->
                            <div class="bg-brand-900 px-6 py-4 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-bold text-white tracking-tight leading-snug">
                                        Yayasan Himmatun Ayat Bandung
                                    </p>
                                    <p class="text-xs text-brand-200 mt-0.5 tabular">
                                        Akta Notaris No. 01 &bull; Kemenkumham RI
                                    </p>
                                </div>
                                <span class="shrink-0 bg-brand-200 text-brand-900 font-extrabold px-2.5 py-1 rounded-md text-2xs tracking-wide uppercase">
                                    Resmi
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- ====================================================================== -->
        <!-- 2. SEJARAH SINGKAT & KOMITMEN                                          -->
        <!-- ====================================================================== -->
        <section class="relative py-12 sm:py-16 lg:py-20 bg-slate-50 border-t border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-12 lg:gap-16 items-center">

                    <!-- Kolom Kiri: Foto Komitmen & Badge Sejak 2006 (Desktop) -->
                    <div class="hidden lg:block lg:col-span-6" data-animate="fade-scale" data-animate-distance="24"
                        data-animate-duration="0.75" data-animate-start="top 84%">
                        <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                            <div class="aspect-[4/3] bg-slate-100">
                                <img src="{{ asset('images/Asset/mengayomi.png') }}" alt="Mengayomi Anak Yatim dan Dhuafa"
                                    class="w-full h-full object-cover">
                            </div>
                            <div class="bg-brand-900 px-6 py-4 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-white font-bold text-base sm:text-lg tracking-tight leading-snug">
                                        Mengayomi 50+ Anak Yatim &amp; Dhuafa
                                    </p>
                                    <p class="text-xs text-brand-200 mt-0.5">
                                        Pengasuhan berbasis kekeluargaan di Kota &amp; Kabupaten Bandung
                                    </p>
                                </div>
                                <span class="shrink-0 bg-brand-200 text-brand-900 font-extrabold px-3 py-1 rounded-md text-xs tracking-wide tabular">
                                    SEJAK 2006
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Uraian Sejarah & 2 Metric Cards -->
                    <div class="lg:col-span-6 space-y-5 sm:space-y-6" data-animate-group="fade-up"
                        data-animate-distance="22" data-animate-duration="0.7" data-animate-stagger="0.12"
                        data-animate-start="top 84%">
                        <x-tentang-kami.section-badge icon="history">
                            SEJARAH SINGKAT &amp; KOMITMEN
                        </x-tentang-kami.section-badge>

                        <h2
                            class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Dedikasi Luhur Memuliakan Anak Yatim Sejak 2005
                        </h2>

                        <p class="text-sm text-slate-600 leading-relaxed font-normal">
                            Yayasan Himmatun Ayat Bandung didirikan atas dasar keprihatinan mendalam terhadap nasib
                            anak-anak yatim dan dhuafa di wilayah Bandung Raya yang terancam putus sekolah serta kehilangan
                            figur pembimbing karakter. Berdiri secara resmi pada tahun 2005, yayasan berkomitmen menyediakan
                            ekosistem pengasuhan berbasis kekeluargaan (<em>family-based care</em>).
                        </p>

                        <p class="text-sm text-slate-600 leading-relaxed font-normal">
                            Kami meyakini bahwa menyantuni anak yatim tidak cukup hanya dengan bantuan logistik sesaat.
                            Pendekatan kami bertumpu pada pengasuhan holistik: penanaman akidah yang kokoh, akses pendidikan
                            formal hingga jenjang perguruan tinggi, tahfidz Al-Qur'an terstruktur, serta pembekalan
                            vokasional agar mereka mandiri saat menginjak usia dewasa.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2" data-animate-group="fade-scale"
                            data-animate-distance="18" data-animate-duration="0.65" data-animate-stagger="0.12"
                            data-animate-start="top 88%">
                            <x-tentang-kami.stat-card value="100%" label="Amanah Penyaluran Donatur" />
                            <x-tentang-kami.stat-card value="2 Asrama" label="Cikutra Putra &amp; Cibiru Putri" />
                        </div>
                    </div>

                </div>

            </div>
        </section>


        <!-- ====================================================================== -->
        <!-- 3. VISI & MISI PERJUANGAN LEMBAGA                                      -->
        <!-- ====================================================================== -->
        <section class="relative py-14 sm:py-20 lg:py-24 bg-white border-t border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14 space-y-3" data-animate-group="fade-up"
                    data-animate-distance="22" data-animate-duration="0.7" data-animate-stagger="0.1"
                    data-animate-start="top 85%">
                    <x-tentang-kami.section-badge icon="direction">
                        ARAH &amp; LANDASAN GERAK
                    </x-tentang-kami.section-badge>

                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Visi &amp; Misi Perjuangan Lembaga
                    </h2>

                    <p class="text-sm text-slate-600 leading-relaxed max-w-xl mx-auto">
                        Pilar fundamental dalam mewujudkan peradaban generasi yatim berilmu, mandiri, dan bermoral mulia.
                    </p>
                </div>

                <!-- Two-Column Layout: Left (Visi Card) & Right (4 Misi Cards Grid) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-stretch">

                    <!-- Left: Visi Utama Big Card -->
                    <div class="lg:col-span-5 flex" data-animate="fade-scale" data-animate-distance="24"
                        data-animate-duration="0.8" data-animate-start="top 82%">
                        <div
                            class="relative w-full rounded-2xl bg-brand-900 text-white p-6 sm:p-8 lg:p-9 flex flex-col justify-between overflow-hidden border border-brand-800">

                            <!-- Top Content: Badge, Quote & Paragraph -->
                            <div class="relative z-10 max-w-[68%]">
                                <span
                                    class="inline-block px-3 py-1 rounded-md text-2xs font-bold uppercase tracking-wider bg-brand-800 border border-brand-700 text-brand-100">
                                    VISI UTAMA
                                </span>

                                <blockquote
                                    class="text-lg sm:text-xl lg:text-[1.4rem] font-bold leading-snug text-white mt-4 sm:mt-5 tracking-tight">
                                    “Menjadi lembaga filantropi dan pengasuhan anak yatim terdepan, amanah, profesional, dan
                                    berakhlak mulia di Jawa Barat.”
                                </blockquote>

                                <p
                                    class="text-xs sm:text-sm text-brand-100/85 leading-relaxed mt-3 sm:mt-4 font-normal">
                                    Sebuah komitmen jangka panjang melahirkan generasi dhuafa yang bertransformasi dari
                                    penerima manfaat (<em>mustahik</em>) menjadi insan mandiri pemberi manfaat
                                    (<em>muzakki</em>).
                                </p>
                            </div>

                            <!-- Bottom Left: Pak Yusuf Name & Role -->
                            <div class="relative z-10 max-w-[56%] sm:max-w-[58%] pt-12 sm:pt-16">
                                <h4 class="text-base sm:text-lg font-bold text-white tracking-tight">
                                    Pak Yusuf
                                </h4>
                                <p class="text-xs text-brand-200 font-medium mt-0.5">
                                    Ketua Yayasan Himmatun Ayat Bandung
                                </p>
                            </div>

                            <!-- Pak Yusuf Illustration -->
                            <div class="absolute bottom-0 -right-3 sm:-right-4 w-[62%] sm:w-[58%] lg:w-[64%] max-w-[330px] pointer-events-none z-0">
                                <img src="{{ asset('images/Asset/yusuf-flip.avif') }}" alt="Pak Yusuf Hamdani"
                                    class="w-full h-auto object-contain object-bottom translate-y-1">
                            </div>

                        </div>
                    </div>

                    <!-- Right: 4 Misi Cards Grid -->
                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5" data-animate-group="fade-up"
                        data-animate-distance="24" data-animate-duration="0.75" data-animate-stagger="0.12"
                        data-animate-start="top 82%">

                        <!-- Misi 01 -->
                        <x-tentang-kami.misi-card number="01" title="Pendidikan Formal Unggul"
                            description="Menjamin 100% anak asuh menyelesaikan wajib belajar 12 tahun hingga beasiswa penuh perguruan tinggi negeri maupun swasta terakreditasi."
                            tag="Bebas Putus Sekolah" icon="education" />

                        <!-- Misi 02 -->
                        <x-tentang-kami.misi-card number="02" title="Pembinaan Karakter Tangguh"
                            description="Membentuk jiwa kepemimpinan, kedisiplinan, integritas sosial, serta kesiapan mental melalui pendampingan psikologis berkala."
                            tag="Konseling & Mentorship" icon="character" />

                        <!-- Misi 03 -->
                        <x-tentang-kami.misi-card number="03" title="Tahfidz & Akidah Islam"
                            description="Menyelenggarakan kurikulum intensif tahsin, tahfidz Al-Qur'an juz 30, hafalan hadits pilihan, serta penanaman adab harian islami."
                            tag="Sanad & Pembinaan Santri" icon="quran" />

                        <!-- Misi 04 -->
                        <x-tentang-kami.misi-card number="04" title="Kemandirian Ekonomi Santri"
                            description="Memberikan kursus literasi digital, wirausaha kreatif, kejuruan teknik, serta inkubasi bisnis mini untuk alumni asrama."
                            tag="Kesiapan Kerja Nyata" icon="business" />

                    </div>

                </div>

            </div>
        </section>


        <!-- ====================================================================== -->
        <!-- 4. TATA KELOLA & STRUKTUR ORGANISASI                                   -->
        <!-- ====================================================================== -->
        <section id="struktur-organisasi" class="relative py-16 sm:py-20 lg:py-28 bg-brand-900 text-white overflow-hidden scroll-mt-20">

            <!-- Watermark Pattern Crescent Moons (Subtle, tanpa efek cahaya/glow) -->
            <div class="absolute inset-0 opacity-[0.04] pointer-events-none"
                style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cpath fill='%23ffffff' d='M40 18a22 22 0 1 0 0 44 20 20 0 1 1 0-44z'/%3E%3C/svg%3E&quot;); background-size: 80px 80px;">
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" data-org-tree>

                <!-- Section Header: Sesuai Kop Bagan Organisasi Resmi -->
                <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16 space-y-3" data-animate-group="fade-up"
                    data-animate-distance="22" data-animate-duration="0.75" data-animate-stagger="0.1"
                    data-animate-start="top 85%">

                    <x-tentang-kami.section-badge icon="organization" variant="dark">
                        TATA KELOLA &amp; STRUKTUR ORGANISASI
                    </x-tentang-kami.section-badge>

                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight uppercase">
                        Struktur Organisasi Yayasan Himmatun Ayat Bandung
                    </h2>

                    <div class="inline-flex flex-wrap items-center justify-center gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-950/60 border border-brand-700 text-2xs sm:text-xs text-brand-100 font-semibold tracking-wide tabular">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-300"></span>
                            AHU-0012596.AH.01.04 TAHUN 2022
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-950/60 border border-brand-700 text-2xs sm:text-xs text-brand-100 font-semibold tracking-wide tabular">
                            AKTA NOTARIS NO. 5022061332101212 TGL 13 JUNI 2022
                        </span>
                    </div>

                    <p class="text-2xs sm:text-xs text-brand-200 font-medium tracking-wide uppercase tabular">
                        Jl. Cibiru Indah 7 RT/RW 04/14 &bull; Tlp. 085862033063 Desa Cibiru Wetan Cileunyi Kab. Bandung
                    </p>

                    <p class="text-xs sm:text-sm text-brand-100/85 leading-relaxed max-w-xl mx-auto font-normal pt-1">
                        Dikelola secara amanah berlandaskan musyawarah, pengawasan syariah independen, serta pembagian tugas profesional.
                    </p>
                </div>

                <!-- Shared SVG Definitions for Water Pipeline Liquid -->
                <svg class="absolute w-0 h-0 pointer-events-none -z-10" aria-hidden="true" focusable="false">
                    <defs>
                        <linearGradient id="pipeWaterGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#95D5B2" />
                            <stop offset="50%" stop-color="#52B788" />
                            <stop offset="100%" stop-color="#74C69D" />
                        </linearGradient>
                    </defs>
                </svg>

                <!-- ============================================================== -->
                <!-- TIER 1: DEWAN PEMBINA                                          -->
                <!-- ============================================================== -->
                <div class="flex flex-col items-center relative" data-animate="fade-up" data-animate-distance="24"
                    data-animate-duration="0.75" data-animate-start="top 84%">

                    <div
                        class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-brand-800 border border-brand-700 text-brand-100 text-2xs font-bold tracking-wider uppercase mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-300"></span>
                        DEWAN PEMBINA
                    </div>

                    <x-tentang-kami.pengurus-card number="01" name="Imran Rosadi, S.Ag." role="Pembina"
                        :image="asset('images/Asset/Imran.avif')" icon="leader" :featured="true" />
                </div>

                <!-- ============================================================== -->
                <!-- TIER 2: DEWAN PENGAWAS (2 Pengawas Sesuai Bagan Resmi)        -->
                <!-- ============================================================== -->
                <div class="relative max-w-3xl mx-auto w-full" data-animate-group="fade-up" data-animate-distance="24"
                    data-animate-duration="0.75" data-animate-stagger="0.12" data-animate-start="top 84%">

                    <!-- Clean Tree Connector: Pembina -> 2 Pengawas -->
                    <div class="hidden sm:block relative w-full h-16 sm:h-20" data-pipe-connector="1">
                        <svg viewBox="0 0 1000 80" preserveAspectRatio="none" class="w-full h-full overflow-visible pipe-connector">
                            <path d="M 500 0 L 500 32 Q 500 40 490 40 L 260 40 Q 250 40 250 48 L 250 80" class="pipe-track" />
                            <path d="M 500 0 L 500 32 Q 500 40 510 40 L 740 40 Q 750 40 750 48 L 750 80" class="pipe-track" />
                            <circle cx="500" cy="40" r="4" class="pipe-node-track" />
                            <circle cx="250" cy="76" r="4" class="pipe-node-track" />
                            <circle cx="750" cy="76" r="4" class="pipe-node-track" />

                            <path d="M 500 0 L 500 32 Q 500 40 490 40 L 260 40 Q 250 40 250 48 L 250 80" class="pipe-water" />
                            <path d="M 500 0 L 500 32 Q 500 40 510 40 L 740 40 Q 750 40 750 48 L 750 80" class="pipe-water" />
                            <circle cx="500" cy="40" r="3.5" class="pipe-node-water" />
                            <circle cx="250" cy="76" r="3.5" class="pipe-node-water" />
                            <circle cx="750" cy="76" r="3.5" class="pipe-node-water" />
                        </svg>
                    </div>

                    <!-- Mobile vertical connector (< sm) -->
                    <div class="sm:hidden w-8 h-10 mx-auto my-1" data-pipe-connector="1-m">
                        <svg viewBox="0 0 40 60" preserveAspectRatio="none" class="w-full h-full overflow-visible pipe-connector">
                            <path d="M 20 0 L 20 60" class="pipe-track" />
                            <circle cx="20" cy="56" r="3.5" class="pipe-node-track" />
                            <path d="M 20 0 L 20 60" class="pipe-water" />
                            <circle cx="20" cy="56" r="3" class="pipe-node-water" />
                        </svg>
                    </div>

                    <!-- 2 Columns Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2">

                        <!-- Pengawas 1: Ust. Atep Kaokabadin, S.Pd.I. -->
                        <div class="flex flex-col items-center px-4">
                            <div
                                class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-brand-800 border border-brand-700 text-brand-100 text-2xs font-bold tracking-wider uppercase mb-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-300"></span>
                                PENGAWAS
                            </div>
                            <x-tentang-kami.pengurus-card number="02" name="Ust. Atep Kaokabadin, S.Pd.I." role="Pengawas"
                                :image="asset('images/Asset/atep.avif')" icon="leader" :featured="true" />
                        </div>

                        <!-- Pengawas 2: H. Lily Koswara -->
                        <div class="flex flex-col items-center px-4 mt-6 sm:mt-0">
                            <div
                                class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-brand-800 border border-brand-700 text-brand-100 text-2xs font-bold tracking-wider uppercase mb-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-300"></span>
                                PENGAWAS
                            </div>
                            <x-tentang-kami.pengurus-card number="03" name="H. Lily Koswara" role="Pengawas"
                                :image="asset('images/Asset/Daslim.png')" icon="leader" :featured="true" />
                        </div>

                    </div>

                    <!-- Clean Tree Connector: 2 Pengawas -> Ketua -->
                    <div class="hidden sm:block relative w-full h-16 sm:h-20 mt-2" data-pipe-connector="2">
                        <svg viewBox="0 0 1000 80" preserveAspectRatio="none" class="w-full h-full overflow-visible pipe-connector">
                            <path d="M 250 0 L 250 32 Q 250 40 260 40 L 490 40 Q 500 40 500 48 L 500 80" class="pipe-track" />
                            <path d="M 750 0 L 750 32 Q 750 40 740 40 L 510 40 Q 500 40 500 48 L 500 80" class="pipe-track" />
                            <circle cx="250" cy="4" r="4" class="pipe-node-track" />
                            <circle cx="750" cy="4" r="4" class="pipe-node-track" />
                            <circle cx="500" cy="40" r="4" class="pipe-node-track" />
                            <circle cx="500" cy="76" r="4" class="pipe-node-track" />

                            <path d="M 250 0 L 250 32 Q 250 40 260 40 L 490 40 Q 500 40 500 48 L 500 80" class="pipe-water" />
                            <path d="M 750 0 L 750 32 Q 750 40 740 40 L 510 40 Q 500 40 500 48 L 500 80" class="pipe-water" />
                            <circle cx="250" cy="4" r="3.5" class="pipe-node-water" />
                            <circle cx="750" cy="4" r="3.5" class="pipe-node-water" />
                            <circle cx="500" cy="40" r="3.5" class="pipe-node-water" />
                            <circle cx="500" cy="76" r="3.5" class="pipe-node-water" />
                        </svg>
                    </div>

                    <!-- Mobile vertical connector (< sm) -->
                    <div class="sm:hidden w-8 h-10 mx-auto my-1" data-pipe-connector="2-m">
                        <svg viewBox="0 0 40 60" preserveAspectRatio="none" class="w-full h-full overflow-visible pipe-connector">
                            <path d="M 20 0 L 20 60" class="pipe-track" />
                            <circle cx="20" cy="56" r="3.5" class="pipe-node-track" />
                            <path d="M 20 0 L 20 60" class="pipe-water" />
                            <circle cx="20" cy="56" r="3" class="pipe-node-water" />
                        </svg>
                    </div>
                </div>

                <!-- ============================================================== -->
                <!-- TIER 3: KETUA YAYASAN                                          -->
                <!-- ============================================================== -->
                <div class="flex flex-col items-center relative" data-animate="fade-up" data-animate-distance="24"
                    data-animate-duration="0.75" data-animate-start="top 84%">

                    <div
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-brand-200 text-brand-900 text-2xs font-extrabold tracking-wider uppercase mb-3">
                        <svg class="w-3.5 h-3.5 text-brand-900" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z"
                                clip-rule="evenodd" />
                        </svg>
                        KETUA YAYASAN
                    </div>

                    <x-tentang-kami.pengurus-card number="04" name="Ust. Yusuf Hamdani, S.Pd.I." role="Ketua Yayasan"
                        :image="asset('images/Asset/Yusuf.avif')" icon="leader" :featured="true" />
                </div>

                <!-- ============================================================== -->
                <!-- TIER 4: PENGURUS HARIAN (Sekretaris - Pendidikan - Bendahara) -->
                <!-- ============================================================== -->
                <div class="relative max-w-5xl mx-auto w-full" data-animate-group="fade-up" data-animate-distance="24"
                    data-animate-duration="0.75" data-animate-stagger="0.12" data-animate-start="top 84%">

                    <!-- Clean Tree Connector: Ketua -> 3 Pengurus Harian -->
                    <div class="hidden md:block relative w-full h-16 sm:h-20" data-pipe-connector="3">
                        <svg viewBox="0 0 1000 80" preserveAspectRatio="none" class="w-full h-full overflow-visible pipe-connector">
                            <path d="M 500 0 L 500 32 Q 500 40 490 40 L 176.7 40 Q 166.7 40 166.7 48 L 166.7 80" class="pipe-track" />
                            <path d="M 500 0 L 500 80" class="pipe-track" />
                            <path d="M 500 0 L 500 32 Q 500 40 510 40 L 823.3 40 Q 833.3 40 833.3 48 L 833.3 80" class="pipe-track" />
                            <circle cx="500" cy="40" r="4" class="pipe-node-track" />
                            <circle cx="166.7" cy="76" r="4" class="pipe-node-track" />
                            <circle cx="500" cy="76" r="4" class="pipe-node-track" />
                            <circle cx="833.3" cy="76" r="4" class="pipe-node-track" />

                            <path d="M 500 0 L 500 32 Q 500 40 490 40 L 176.7 40 Q 166.7 40 166.7 48 L 166.7 80" class="pipe-water" />
                            <path d="M 500 0 L 500 80" class="pipe-water" />
                            <path d="M 500 0 L 500 32 Q 500 40 510 40 L 823.3 40 Q 833.3 40 833.3 48 L 833.3 80" class="pipe-water" />
                            <circle cx="500" cy="40" r="3.5" class="pipe-node-water" />
                            <circle cx="166.7" cy="76" r="3.5" class="pipe-node-water" />
                            <circle cx="500" cy="76" r="3.5" class="pipe-node-water" />
                            <circle cx="833.3" cy="76" r="3.5" class="pipe-node-water" />
                        </svg>
                    </div>

                    <!-- Mobile vertical connector (< md) -->
                    <div class="md:hidden w-8 h-10 mx-auto my-1" data-pipe-connector="3-m">
                        <svg viewBox="0 0 40 60" preserveAspectRatio="none" class="w-full h-full overflow-visible pipe-connector">
                            <path d="M 20 0 L 20 60" class="pipe-track" />
                            <circle cx="20" cy="56" r="3.5" class="pipe-node-track" />
                            <path d="M 20 0 L 20 60" class="pipe-water" />
                            <circle cx="20" cy="56" r="3" class="pipe-node-water" />
                        </svg>
                    </div>

                    <!-- 3 Columns Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3">

                        <!-- 1. Sekretaris: Asep Dedi, A.Ma. -->
                        <div class="flex flex-col items-center px-3">
                            <div
                                class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-brand-800 border border-brand-700 text-brand-100 text-2xs font-bold tracking-wider uppercase mb-2">
                                SEKRETARIS
                            </div>
                            <x-tentang-kami.pengurus-card number="05" name="Asep Dedi, A.Ma." role="Sekretaris"
                                :image="asset('images/Asset/AseoDedi.webp')" icon="manager" />
                        </div>

                        <!-- 2. Pendidikan: Ust. Cical Irmansyah, Lc. -->
                        <div class="flex flex-col items-center px-3 mt-6 md:mt-0">
                            <div
                                class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-brand-800 border border-brand-700 text-brand-100 text-2xs font-bold tracking-wider uppercase mb-2">
                                PENDIDIKAN
                            </div>
                            <x-tentang-kami.pengurus-card number="06" name="Ust. Cical Irmansyah, Lc."
                                role="Pendidikan" :image="asset('images/Asset/CicalIrmansyah.webp')" icon="manager" />
                        </div>

                        <!-- 3. Bendahara: Euis Nuraeni, S.Pd.I. -->
                        <div class="flex flex-col items-center px-3 mt-6 md:mt-0">
                            <div
                                class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-brand-800 border border-brand-700 text-brand-100 text-2xs font-bold tracking-wider uppercase mb-2">
                                BENDAHARA
                            </div>
                            <x-tentang-kami.pengurus-card number="07" name="Euis Nuraeni, S.Pd.I." role="Bendahara"
                                :image="asset('images/Asset/EuisNuraeni.webp')" icon="manager" />
                        </div>

                    </div>

                    <!-- Clean Tree Connector: Pendidikan -> 2 Divisi Operasional -->
                    <div class="hidden md:block relative w-full h-16 sm:h-20" data-pipe-connector="4">
                        <svg viewBox="0 0 1000 80" preserveAspectRatio="none" class="w-full h-full overflow-visible pipe-connector">
                            <path d="M 500 0 L 500 32 Q 500 40 490 40 L 260 40 Q 250 40 250 48 L 250 80" class="pipe-track" />
                            <path d="M 500 0 L 500 32 Q 500 40 510 40 L 740 40 Q 750 40 750 48 L 750 80" class="pipe-track" />
                            <circle cx="500" cy="40" r="4" class="pipe-node-track" />
                            <circle cx="250" cy="76" r="4" class="pipe-node-track" />
                            <circle cx="750" cy="76" r="4" class="pipe-node-track" />

                            <path d="M 500 0 L 500 32 Q 500 40 490 40 L 260 40 Q 250 40 250 48 L 250 80" class="pipe-water" />
                            <path d="M 500 0 L 500 32 Q 500 40 510 40 L 740 40 Q 750 40 750 48 L 750 80" class="pipe-water" />
                            <circle cx="500" cy="40" r="3.5" class="pipe-node-water" />
                            <circle cx="250" cy="76" r="3.5" class="pipe-node-water" />
                            <circle cx="750" cy="76" r="3.5" class="pipe-node-water" />
                        </svg>
                    </div>

                    <!-- Mobile vertical connector (< md) -->
                    <div class="md:hidden w-8 h-10 mx-auto my-1" data-pipe-connector="4-m">
                        <svg viewBox="0 0 40 60" preserveAspectRatio="none" class="w-full h-full overflow-visible pipe-connector">
                            <path d="M 20 0 L 20 60" class="pipe-track" />
                            <circle cx="20" cy="56" r="3.5" class="pipe-node-track" />
                            <path d="M 20 0 L 20 60" class="pipe-water" />
                            <circle cx="20" cy="56" r="3" class="pipe-node-water" />
                        </svg>
                    </div>
                </div>

                <!-- ============================================================== -->
                <!-- TIER 5: BIDANG & DIVISI OPERASIONAL (HUMAS & WIRAUSAHA)       -->
                <!-- ============================================================== -->
                <div class="relative max-w-5xl mx-auto w-full" data-animate-group="fade-up" data-animate-distance="26"
                    data-animate-duration="0.75" data-animate-stagger="0.1" data-animate-start="top 84%">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 items-stretch">

                        <!-- DIVISI HUMAS (3 Anggota: Apid, Hj. Lilis, Pak Harli) -->
                        <div class="flex flex-col rounded-2xl bg-brand-950/50 border border-brand-700/70 p-5 sm:p-6">

                            <div class="flex items-center justify-between mb-5 pb-3 border-b border-brand-800">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-brand-800 border border-brand-600/50 text-brand-100 text-xs font-bold tracking-wider uppercase">
                                    <span class="w-2 h-2 rounded-full bg-brand-300"></span>
                                    DIVISI HUMAS
                                </div>
                                <span class="text-2xs text-brand-200 font-semibold uppercase tracking-wide tabular">
                                    3 Anggota Pelaksana
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="flex flex-col items-center">
                                    <x-tentang-kami.pengurus-card number="08" name="Apid" role="Humas"
                                        :image="asset('images/Asset/Daslim.png')" icon="manager" />
                                </div>

                                <div class="flex flex-col items-center">
                                    <x-tentang-kami.pengurus-card number="09" name="Hj. Lilis" role="Humas"
                                        :image="asset('images/Asset/Juhaeriyah.png')" icon="manager" />
                                </div>

                                <div class="flex flex-col items-center">
                                    <x-tentang-kami.pengurus-card number="10" name="Pak Harli" role="Humas"
                                        :image="asset('images/Asset/Daslim.png')" icon="manager" />
                                </div>
                            </div>
                        </div>

                        <!-- DIVISI WIRAUSAHA (2 Anggota: Herdianto, Rian Setiawan) -->
                        <div class="flex flex-col rounded-2xl bg-brand-950/50 border border-brand-700/70 p-5 sm:p-6">

                            <div class="flex items-center justify-between mb-5 pb-3 border-b border-brand-800">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-brand-800 border border-brand-600/50 text-brand-100 text-xs font-bold tracking-wider uppercase">
                                    <span class="w-2 h-2 rounded-full bg-brand-400"></span>
                                    DIVISI WIRAUSAHA
                                </div>
                                <span class="text-2xs text-brand-200 font-semibold uppercase tracking-wide tabular">
                                    2 Anggota Pelaksana
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-sm sm:max-w-none mx-auto w-full my-auto">
                                <div class="flex flex-col items-center">
                                    <x-tentang-kami.pengurus-card number="11" name="Herdianto" role="Wirausaha"
                                        :image="asset('images/Asset/Daslim.png')" icon="manager" />
                                </div>

                                <div class="flex flex-col items-center">
                                    <x-tentang-kami.pengurus-card number="12" name="Rian Setiawan" role="Wirausaha"
                                        :image="asset('images/Asset/Daslim.png')" icon="manager" />
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>


        <!-- ====================================================================== -->
        <!-- 5. DOKUMEN HUKUM & LISENSI RESMI NEGARA                                -->
        <!-- ====================================================================== -->
        <section id="legalitas" class="relative py-14 sm:py-20 lg:py-24 bg-white scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Section Header -->
                <div class="max-w-3xl mb-8 sm:mb-10 space-y-3" data-animate-group="fade-up" data-animate-distance="22"
                    data-animate-duration="0.7" data-animate-stagger="0.1" data-animate-start="top 85%">

                    <x-tentang-kami.section-badge icon="legal">
                        LEGALITAS &amp; LEGAL STANDING LEMBAGA
                    </x-tentang-kami.section-badge>

                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Dokumen Hukum &amp; Lisensi Resmi Negara
                    </h2>

                    <p class="text-sm text-slate-600 leading-relaxed font-normal">
                        Yayasan Himmatun Ayat Bandung beroperasi penuh di bawah payung hukum Republik Indonesia dan diaudit
                        secara berkala oleh kementerian terkait guna menjamin transparansi serta kepatuhan syariah yang
                        mutlak.
                    </p>
                </div>

                <!-- 4 Legal Trust Metric Cards -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 mb-10 sm:mb-14" data-animate-group="fade-scale"
                    data-animate-distance="16" data-animate-duration="0.6" data-animate-stagger="0.08"
                    data-animate-start="top 85%">

                    <div
                        class="rounded-2xl p-3.5 sm:p-4 bg-slate-50 border border-slate-200 hover:border-brand-300 transition-colors duration-200 flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-700 text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5M4.5 21V10.5M3 21h18M5.25 6h13.5" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 leading-tight">Kemenkumham RI</p>
                            <p class="text-2xs text-slate-600 mt-0.5 leading-snug">Badan Hukum Sah Permanen</p>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl p-3.5 sm:p-4 bg-slate-50 border border-slate-200 hover:border-brand-300 transition-colors duration-200 flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-700 text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 leading-tight">Akta Notaris</p>
                            <p class="text-2xs text-slate-600 mt-0.5 leading-snug tabular">No. 01 Tgl 07 Juni 2022</p>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl p-3.5 sm:p-4 bg-slate-50 border border-slate-200 hover:border-brand-300 transition-colors duration-200 flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-700 text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 leading-tight">SK Pengesahan</p>
                            <p class="text-2xs text-slate-600 mt-0.5 leading-snug tabular">AHU-0012596.AH.01.04</p>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl p-3.5 sm:p-4 bg-slate-50 border border-slate-200 hover:border-brand-300 transition-colors duration-200 flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-brand-700 text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.09 1.976 1.053 1.976 2.188V8.25m-12 0v11.25c0 1.135.845 2.098 1.976 2.188 1.18.094 2.37.142 3.564.142s2.384-.048 3.564-.142c1.131-.09 1.976-1.053 1.976-2.188V8.25" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 leading-tight">Daftar Yayasan</p>
                            <p class="text-2xs text-slate-600 mt-0.5 leading-snug tabular">AHU-0018990.AH.01.12</p>
                        </div>
                    </div>

                </div>

                <!-- Dynamic Legalitas & Sertifikat Cards -->
                @if($sertifikats->isNotEmpty())
                    @if($sertifikats->count() <= 5)
                        <div class="{{ $sertifikats->count() === 1 ? 'max-w-2xl mx-auto' : 'grid grid-cols-1 md:grid-cols-2 gap-6' }}"
                            data-animate="fade-up" data-animate-distance="24"
                            data-animate-duration="0.75" data-animate-start="top 82%">

                            @foreach($sertifikats as $sertifikat)
                                <x-tentang-kami.dokumen-hukum-card
                                    :modalId="'modal-sertifikat-' . $sertifikat->id"
                                    :icon="$sertifikat->icon"
                                    :badgeText="$sertifikat->badge_text"
                                    :badgeVariant="$sertifikat->badge_variant"
                                    :title="$sertifikat->judul"
                                    :nomor="$sertifikat->nomor ?? ''"
                                    :deskripsi="$sertifikat->deskripsi ?? ''"
                                    :image="$sertifikat->gambar_url"
                                    :imageAlt="$sertifikat->judul"
                                    :footerText="$sertifikat->footer_text ?? ''" />
                            @endforeach

                        </div>
                    @else
                        @php
                            $sertifikatSlides = $sertifikats->chunk(5)->values();
                            $totalSlides = $sertifikatSlides->count();
                        @endphp
                        <div x-data="{
                                currentSlide: 0,
                                totalSlides: {{ $totalSlides }},
                                touchStartX: 0,
                                prev() {
                                    this.currentSlide = this.currentSlide > 0 ? this.currentSlide - 1 : this.totalSlides - 1;
                                },
                                next() {
                                    this.currentSlide = this.currentSlide < this.totalSlides - 1 ? this.currentSlide + 1 : 0;
                                },
                                handleTouchStart(e) {
                                    this.touchStartX = e.changedTouches[0].screenX;
                                },
                                handleTouchEnd(e) {
                                    const diff = e.changedTouches[0].screenX - this.touchStartX;
                                    if (diff < -50) this.next();
                                    if (diff > 50) this.prev();
                                }
                            }"
                            @touchstart.passive="handleTouchStart($event)"
                            @touchend.passive="handleTouchEnd($event)"
                            data-animate="fade-up" data-animate-distance="24"
                            data-animate-duration="0.75" data-animate-start="top 82%">

                            <!-- Slider Controls Header -->
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                                <p class="text-xs font-semibold text-slate-600">
                                    Menampilkan maksimal 5 dokumen per slide •
                                    <span class="text-brand-800" x-text="'Slide ' + (currentSlide + 1) + ' dari ' + totalSlides"></span>
                                    <span class="text-slate-400">({{ $sertifikats->count() }} total dokumen)</span>
                                </p>
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="prev()"
                                            aria-label="Slide sertifikat sebelumnya"
                                            class="size-9 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:text-brand-700 flex items-center justify-center transition cursor-pointer shadow-2xs">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                            @click="next()"
                                            aria-label="Slide sertifikat berikutnya"
                                            class="size-9 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:text-brand-700 flex items-center justify-center transition cursor-pointer shadow-2xs">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Slider Track -->
                            <div class="overflow-hidden">
                                <div class="flex transition-transform duration-500 ease-out"
                                     :style="'transform: translateX(-' + (currentSlide * 100) + '%)'">
                                    @foreach($sertifikatSlides as $slideItems)
                                        <div class="w-full shrink-0 grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                                            @foreach($slideItems as $sertifikat)
                                                <x-tentang-kami.dokumen-hukum-card
                                                    :modalId="'modal-sertifikat-' . $sertifikat->id"
                                                    :icon="$sertifikat->icon"
                                                    :badgeText="$sertifikat->badge_text"
                                                    :badgeVariant="$sertifikat->badge_variant"
                                                    :title="$sertifikat->judul"
                                                    :nomor="$sertifikat->nomor ?? ''"
                                                    :deskripsi="$sertifikat->deskripsi ?? ''"
                                                    :image="$sertifikat->gambar_url"
                                                    :imageAlt="$sertifikat->judul"
                                                    :footerText="$sertifikat->footer_text ?? ''" />
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Dot Indicators -->
                            <div class="flex items-center justify-center gap-2 mt-6">
                                @for($i = 0; $i < $totalSlides; $i++)
                                    <button type="button"
                                            @click="currentSlide = {{ $i }}"
                                            aria-label="Pilih slide {{ $i + 1 }}"
                                            :class="currentSlide === {{ $i }} ? 'w-7 bg-brand-700' : 'w-2.5 bg-slate-300 hover:bg-slate-400'"
                                            class="h-2.5 rounded-full transition-all duration-300 cursor-pointer"></button>
                                @endfor
                            </div>
                        </div>
                    @endif
                @else
                    <div class="max-w-2xl mx-auto rounded-2xl bg-slate-50 border border-slate-200 p-8 text-center">
                        <p class="text-sm font-semibold text-slate-700">Dokumen legalitas &amp; sertifikat sedang dalam proses pembaruan.</p>
                        <p class="text-xs text-slate-500 mt-1">Silakan hubungi pengurus yayasan apabila membutuhkan salinan dokumen resmi.</p>
                    </div>
                @endif

            </div>
        </section>

    </div>
@endsection
