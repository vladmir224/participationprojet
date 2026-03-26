<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Digital Event 2026 - Projets</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,900&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo-fee.jpg') }}">
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: '#1b1464',
                            secondary: '#fcc419',
                        }
                    }
                }
            }
        </script>
        <style>
            .glass { background: rgba(255,255,255,0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
            body { font-family: 'Figtree', sans-serif; background: #f9fafb; }
            #projects-carousel::-webkit-scrollbar { display: none; }
            #projects-carousel { scrollbar-width: none; -ms-overflow-style: none; }

            /* ===== RESPONSIVE ===== */
            @media (max-width: 768px) {
                .hero-title { font-size: 2.5rem !important; }
                .hero-subtitle { font-size: 1rem !important; }
                .hero-logos { gap: 16px !important; }
                .hero-logos img { height: 64px !important; }
                .stats-grid { grid-template-columns: 1fr !important; gap: 12px !important; }
                .section-title { font-size: 1.75rem !important; }
                #projects-carousel { padding: 8px 16px 20px !important; }
                .project-card { flex: 0 0 280px !important; }
                .nav-carousel-btn { width: 38px !important; height: 38px !important; }
            }
            @media (max-width: 480px) {
                .hero-title { font-size: 1.9rem !important; }
                .hero-py { padding-top: 3rem !important; padding-bottom: 3rem !important; }
                .hero-cta { padding: 12px 24px !important; font-size: 10px !important; }
                .stats-card { padding: 20px !important; }
                .project-card { flex: 0 0 88vw !important; }
            }
        </style>
    </head>
    <body class="antialiased text-gray-900">

        <!-- Hero Section -->
        <header class="bg-primary text-white relative overflow-hidden hero-py" style="padding-top:5rem; padding-bottom:5rem; padding-left:1.5rem; padding-right:1.5rem;">
            <div class="absolute inset-0 opacity-10">
                <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 L100 0 L100 100 Z" fill="currentColor"></path>
                </svg>
            </div>
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="flex flex-col md:flex-row items-center justify-center gap-8 mb-10 hero-logos">
                    <img src="{{ asset('logo/logo-fee-2.jpg') }}" alt="Logo Pôle Vie" class="h-24 md:h-32 w-auto object-contain drop-shadow-2xl">
                    <div class="text-center">
                        <h1 class="font-extrabold tracking-tighter uppercase leading-none hero-title" style="font-size:clamp(2rem, 6vw, 4.5rem);">
                            UGLC <span class="text-secondary tracking-widest block mt-3 font-normal italic opacity-80 uppercase leading-none" style="font-size:clamp(1rem, 3vw, 1.75rem);">ÉVÉNEMENTS</span>
                        </h1>
                    </div>
                    <img src="{{ asset('logo/logo-fee.jpg') }}" alt="Logo UGLC" class="h-24 md:h-32 w-auto object-contain drop-shadow-2xl">
                </div>

                <p class="text-center font-bold leading-relaxed mb-10 hero-subtitle" style="font-size:clamp(0.9rem, 2.5vw, 1.3rem); color:rgba(200,210,255,0.9); max-width:560px; margin-left:auto; margin-right:auto;">
                    Université Général Lansana Conté de Sonfonia Conakry<br>
                    Pôle VIE UGLC<br>
                    FORUM DE L'ÉTUDIANT ENTREPRENEUR
                </p>
                <div class="flex justify-center">
                    <a href="#projets" class="hero-cta bg-secondary text-primary font-black uppercase tracking-widest rounded-xl transition-all hover:scale-105 shadow-lg shadow-secondary/20" style="padding:14px 32px; font-size:11px; text-decoration:none; display:inline-block;">
                        Voir les Projets
                    </a>
                </div>
            </div>
        </header>

        <!-- ===== IMAGE SLIDER ===== -->
        <section style="background:#0f172a; padding:0; position:relative; overflow:hidden;">
            <div id="slider" style="display:flex; transition:transform 0.6s cubic-bezier(0.25,0.46,0.45,0.94); will-change:transform;">
                @php
                    $slides = [
                        'WhatsApp Image 2026-03-26 at 01.55.41.jpeg',
                        'WhatsApp Image 2026-03-26 at 01.55.42 (1).jpeg',
                        'WhatsApp Image 2026-03-26 at 01.55.42.jpeg',
                    ];
                @endphp
                @foreach($slides as $slide)
                    <div style="flex:0 0 100%; position:relative;">
                        <img src="{{ asset('slide/' . $slide) }}" alt="Forum UGLC"
                             style="width:100%; height:clamp(220px, 45vw, 520px); object-fit:cover; display:block; opacity:0.92;">
                        <!-- Gradient overlay -->
                        <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(15,23,42,0.2) 0%, rgba(15,23,42,0.5) 100%);"></div>
                    </div>
                @endforeach
            </div>

            <!-- Prev / Next arrows -->
            <button onclick="changeSlide(-1)" style="position:absolute; left:16px; top:50%; transform:translateY(-50%); width:44px; height:44px; background:rgba(255,255,255,0.15); backdrop-filter:blur(6px); border:1px solid rgba(255,255,255,0.25); border-radius:50%; color:white; display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:10; transition:background 0.2s;" onmouseover="this.style.background='rgba(252,196,25,0.8)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button onclick="changeSlide(1)" style="position:absolute; right:16px; top:50%; transform:translateY(-50%); width:44px; height:44px; background:rgba(255,255,255,0.15); backdrop-filter:blur(6px); border:1px solid rgba(255,255,255,0.25); border-radius:50%; color:white; display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:10; transition:background 0.2s;" onmouseover="this.style.background='rgba(252,196,25,0.8)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>

            <!-- Dots indicator -->
            <div id="slider-dots" style="position:absolute; bottom:16px; left:50%; transform:translateX(-50%); display:flex; gap:8px; z-index:10;">
                @foreach($slides as $i => $slide)
                    <button onclick="goToSlide({{ $i }})" id="dot-{{ $i }}"
                            style="width:{{ $i === 0 ? '28px' : '10px' }}; height:10px; border-radius:999px; background:{{ $i === 0 ? '#fcc419' : 'rgba(255,255,255,0.4)' }}; border:none; cursor:pointer; transition:all 0.3s; padding:0;"></button>
                @endforeach
            </div>

            <!-- Badge overlay -->
            <!-- <div style="position:absolute; top:20px; left:50%; transform:translateX(-50%); background:rgba(252,196,25,0.9); color:#1b1464; padding:6px 20px; border-radius:999px; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:0.2em; white-space:nowrap; z-index:10;">
                📸 Forum de l'Étudiant Entrepreneur
            </div> -->
        </section>

        <script>
            let currentSlide = 0;
            const totalSlides = {{ count($slides) }};
            const slider = document.getElementById('slider');

            function updateDots(index) {
                for (let i = 0; i < totalSlides; i++) {
                    const dot = document.getElementById('dot-' + i);
                    dot.style.width = i === index ? '28px' : '10px';
                    dot.style.background = i === index ? '#fcc419' : 'rgba(255,255,255,0.4)';
                }
            }

            function goToSlide(index) {
                currentSlide = (index + totalSlides) % totalSlides;
                slider.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';
                updateDots(currentSlide);
            }

            function changeSlide(dir) {
                goToSlide(currentSlide + dir);
            }

            // Auto-play every 4s
            setInterval(() => changeSlide(1), 4000);
        </script>
        <!-- ===== END SLIDER ===== -->

        <!-- Stats Overview -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6" style="margin-top:-2.5rem; padding-bottom:4rem;">
            <div class="stats-grid" style="display:grid; grid-template-columns:repeat(3, 1fr); gap:1.5rem;">
                <div class="glass stats-card p-8 rounded-3xl shadow-xl border border-white flex flex-col items-center">
                    <span class="font-black text-primary mb-2 tracking-tighter" style="font-size:clamp(2rem, 5vw, 3rem);">{{ $totalParticipants }}</span>
                    <span class="text-gray-500 uppercase tracking-widest font-bold" style="font-size:11px;">Participants</span>
                </div>
                <div class="glass stats-card p-8 rounded-3xl shadow-xl border border-white flex flex-col items-center">
                    <span class="font-black text-primary mb-2 tracking-tighter" style="font-size:clamp(2rem, 5vw, 3rem);">{{ $totalProjects }}</span>
                    <span class="text-gray-500 uppercase tracking-widest font-bold" style="font-size:11px;">Projets Digitaux</span>
                </div>
                <div class="glass stats-card p-8 rounded-3xl shadow-xl border border-white flex flex-col items-center">
                    <span class="font-black text-primary mb-2 tracking-tighter" style="font-size:clamp(2rem, 5vw, 3rem);">{{ $statsByCategory->count() }}</span>
                    <span class="text-gray-500 uppercase tracking-widest font-bold" style="font-size:11px;">Thématiques</span>
                </div>
            </div>
        </section>

        <!-- Projects Carousel -->
        <section id="projets" class="bg-white" style="padding-top:4rem; padding-bottom:5rem;">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:2.5rem; flex-wrap:wrap; gap:16px;">
                    <div>
                        <h2 class="section-title font-bold" style="font-size:clamp(1.5rem, 4vw, 2.5rem); margin-bottom:12px;">Projets en Compétition</h2>
                        <div style="height:8px; width:80px; background:#fcc419; border-radius:999px;"></div>
                    </div>
                    <!-- Navigation buttons -->
                    <div style="display:flex; gap:10px;">
                        <button class="nav-carousel-btn" onclick="document.getElementById('projects-carousel').scrollBy({left:-320, behavior:'smooth'})" style="width:44px; height:44px; border-radius:50%; background:#f3f4f6; border:1px solid #e5e7eb; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;" onmouseover="this.style.background='#1b1464'; this.querySelector('svg').style.color='white'" onmouseout="this.style.background='#f3f4f6'; this.querySelector('svg').style.color='inherit'">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button class="nav-carousel-btn" onclick="document.getElementById('projects-carousel').scrollBy({left:320, behavior:'smooth'})" style="width:44px; height:44px; border-radius:50%; background:#1b1464; color:white; border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;" onmouseover="this.style.background='#fcc419'; this.style.color='#1b1464'" onmouseout="this.style.background='#1b1464'; this.style.color='white'">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Scrollable carousel -->
            <div id="projects-carousel" style="display:flex; gap:20px; overflow-x:auto; padding:8px 24px 24px; scroll-snap-type:x mandatory; -webkit-overflow-scrolling:touch;">
                @forelse($participants as $participant)
                    <div class="project-card" style="flex:0 0 300px; scroll-snap-align:start; background:#f9fafb; border-radius:22px; border:1px solid #f3f4f6; overflow:hidden; transition:box-shadow 0.3s, transform 0.3s;" onmouseover="this.style.boxShadow='0 16px 40px rgba(0,0,0,0.12)'; this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                        <div style="padding:24px;">
                            <span style="display:inline-block; background:rgba(252,196,25,0.15); color:#1b1464; font-size:9px; padding:4px 12px; border-radius:999px; font-weight:900; text-transform:uppercase; letter-spacing:0.15em; border:1px solid rgba(252,196,25,0.3); margin-bottom:14px;">
                                {{ $participant->category ?: '—' }}
                            </span>
                            <h3 style="font-size:1.1rem; font-weight:900; color:#111827; text-transform:uppercase; letter-spacing:0.03em; margin-bottom:10px; line-height:1.3;">{{ $participant->project_name }}</h3>
                            <p style="color:#6b7280; font-size:13px; font-style:italic; margin-bottom:20px; line-height:1.6; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                                "{{ $participant->project_description ?: 'Présentation en cours de préparation...' }}"
                            </p>
                            <div style="display:flex; align-items:center; padding-top:16px; border-top:1px solid #f3f4f6;">
                                <div style="width:38px; height:38px; background:#1b1464; border-radius:10px; display:flex; align-items:center; justify-content:center; color:white; font-weight:900; font-size:13px; margin-right:10px; flex-shrink:0;">
                                    {{ strtoupper(substr($participant->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p style="font-size:13px; font-weight:700; color:#111827; margin:0;">{{ $participant->name }}</p>
                                    <p style="font-size:9px; color:#9ca3af; text-transform:uppercase; font-weight:700; letter-spacing:0.1em; margin:0;">Porteur de projet</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="flex:0 0 100%; max-width:600px; margin:0 auto; text-align:center; padding:60px 32px; background:#f9fafb; border-radius:24px; border:2px dashed #e5e7eb;">
                        <p style="color:#9ca3af; font-size:1.1rem;">Ouverture des inscriptions prochainement...</p>
                    </div>
                @endforelse
            </div>
        </section>

        <footer style="background:#0f172a; color:rgba(255,255,255,0.4); padding:2.5rem 1.5rem; text-align:center;">
            <p style="font-size:12px;">&copy; 2026 UGLC Event Management System. Tous droits réservés.</p>
        </footer>
    </body>
</html>
