<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            
        </h2>
    </x-slot>

     {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">

    <style>
        /* ─── Reset & Base ─── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #0a0a0f;
            --surface:  #111118;
            --border:   #1e1e2e;
            --accent:   #6ee7b7;
            --accent2:  #818cf8;
            --text:     #e2e8f0;
            --muted:    #64748b;
            --font-h:   'Syne', sans-serif;
            --font-b:   'DM Sans', sans-serif;
        }

        .portfolio-wrap {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-b);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ─── Noise overlay ─── */
        .portfolio-wrap::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
            opacity: 0.4;
        }

        section { position: relative; z-index: 1; }


        /* ─── Hero ─── */
        .hero {
            min-height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 6rem 4rem;
            position: relative;
        }
        .hero::after {
            content: '';
            position: absolute;
            top: -10rem;
            right: -10rem;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(110,231,183,0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 0.35rem 1rem;
            font-size: 0.8rem;
            color: var(--accent);
            margin-bottom: 2rem;
            width: fit-content;
            animation: fadeUp 0.6s ease both;
        }
        .hero-tag span { width:6px; height:6px; background:var(--accent); border-radius:50%; display:inline-block; animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.3} }

        .hero h1 {
            font-family: var(--font-h);
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -0.04em;
            animation: fadeUp 0.6s 0.1s ease both;
        }
        .hero h1 em {
            font-style: normal;
            color: var(--accent);
        }
        .hero-sub {
            margin-top: 1.5rem;
            color: var(--muted);
            font-size: 1.125rem;
            max-width: 480px;
            line-height: 1.7;
            font-weight: 300;
            animation: fadeUp 0.6s 0.2s ease both;
        }
        .hero-cta {
            margin-top: 2.5rem;
            display: flex;
            gap: 1rem;
            animation: fadeUp 0.6s 0.3s ease both;
        }
        .btn-primary {
            background: var(--accent);
            color: #0a0a0f;
            padding: 0.75rem 1.75rem;
            border-radius: 8px;
            font-weight: 700;
            font-family: var(--font-h);
            font-size: 0.9rem;
            text-decoration: none;
            transition: opacity 0.2s, transform 0.2s;
            display: inline-block;
        }
        .btn-primary:hover { opacity: 0.85; transform: translateY(-2px); }
        .btn-outline {
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.75rem 1.75rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            transition: border-color 0.2s, transform 0.2s;
            display: inline-block;
        }
        .btn-outline:hover { border-color: var(--muted); transform: translateY(-2px); }

        @keyframes fadeUp {
            from { opacity:0; transform: translateY(20px); }
            to   { opacity:1; transform: translateY(0); }
        }

        /* ─── Section shared ─── */
        .section {
            padding: 6rem 4rem;
            max-width: 1100px;
            margin: 0 auto;
        }
        .section-label {
            font-size: 0.75rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--accent);
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        .section-title {
            font-family: var(--font-h);
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            margin-bottom: 1rem;
        }
        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 0 4rem;
        }

       /* ABOUT */
        .about-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 3rem;
            align-items: start;
            margin-top: 2.5rem;
            margin-bottom: 2.5rem;
        }
        .about-photo-wrap {
            position: relative;
            width: fit-content;
        }
        .about-photo {
            width: 260px;
            height: 320px;
            object-fit: cover;
            border-radius: 16px;
            border: 2px solid var(--border);
            filter: grayscale(15%);
            display: block;
        }
        .photo-badge {
            position: absolute;
            bottom: -1rem;
            left: 50%;
            transform: translateX(-50%);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 0.4rem 1rem;
            font-size: 0.75rem;
            color: var(--accent);
            white-space: nowrap;
            font-weight: 500;
        }
        .about-text p {
            color: var(--muted);
            line-height: 1.8;
            font-weight: 300;
            font-size: 1rem;
        }
        .about-text p + p { margin-top: 1rem; }
        .about-closing {
            margin-top: 1.5rem !important;
            color: var(--text) !important;
            font-weight: 500 !important;
        }
        .about-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .about-grid { grid-template-columns: 1fr; }
            .about-photo { width: 100%; height: 280px; }
            .about-stats { grid-template-columns: repeat(2, 1fr); }
        }

        /* ─── Skills ─── */
        .skills-bg {
            background: var(--surface);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
            margin-top: 3rem;
        }
        .skill-pill {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.2rem 1rem;
            text-align: center;
            background: var(--bg);
            transition: border-color 0.2s, transform 0.2s;
            cursor: default;
        }
        .skill-pill:hover { border-color: var(--accent2); transform: translateY(-4px); }
        .skill-pill .icon { font-size: 1.75rem; margin-bottom: 0.5rem; }
        .skill-pill .name { font-size: 0.875rem; font-weight: 500; color: var(--text); }
        .skill-pill .level { font-size: 0.7rem; color: var(--muted); margin-top: 0.25rem; }

        /* ─── Projects ─── */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }
        .project-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.25s, border-color 0.25s;
            display: flex;
            flex-direction: column;
        }
        .project-card:hover { transform: translateY(-6px); border-color: var(--accent2); }
        .project-thumb {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
        }
        .thumb-1 { background: linear-gradient(135deg, #1a1a2e, #16213e); }
        .thumb-2 { background: linear-gradient(135deg, #0f2027, #203a43); }
        .thumb-3 { background: linear-gradient(135deg, #1a0a2e, #2e1a3e); }
        .project-body { padding: 1.5rem; flex: 1; display: flex; flex-direction: column; }
        .project-tags { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.75rem; }
        .tag {
            font-size: 0.7rem;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            background: rgba(110,231,183,0.1);
            color: var(--accent);
            font-weight: 500;
        }
        .project-title {
            font-family: var(--font-h);
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .project-desc { font-size: 0.875rem; color: var(--muted); line-height: 1.6; flex: 1; }
        .project-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 1.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--accent2);
            text-decoration: none;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .project-link:hover { color: var(--text); }

        /* ─── Contact ─── */
        .contact-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 4rem;
            margin-top: 3rem;
            text-align: center;
            font-size: 1rem;
            margin-bottom: 15px;
            position: relative;
        }
        /* GLOW EFFECT */
        .contact-wrap::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 2px;
            background: linear-gradient(120deg, #38bdf8, #6366f1, #22c55e);
            -webkit-mask: 
                linear-gradient(#fff 0 0) content-box, 
                linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        /* HOVER EFFECT */
        .contact-wrap:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(56, 189, 248, 0.2);
        }
        .contact-wrap p { color: var(--muted); font-weight: 300; max-width: 500px; margin: 1rem auto 2rem; line-height: 1.7; }
        .contact-skills {
            font-size: 0.9rem;
            color: #94a3b8;
            margin-bottom: 25px;
        }

        .contact-links { display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; }
        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.7rem 1.3rem;
            color: var(--text);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: border-color 0.2s, color 0.2s, transform 0.2s;
        }
        /* LINK HOVER */
        .contact-links a:hover {
            background: #38bdf8;
            color: #000;
            transform: translateY(-3px);
        }
        /* .contact-link:hover { border-color: var(--accent); color: var(--accent); transform: translateY(-2px); } */

        /* ─── Footer ─── */
        .pf-footer {
            text-align: center;
            padding: 2.5rem 4rem;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.8rem;
        }
        .pf-footer span { color: var(--accent); }

        /* ─── Responsive ─── */
        @media (max-width: 768px) {
            .pf-nav { padding: 1.25rem 1.5rem; }
            .pf-nav ul { gap: 1.2rem; }
            .hero, .section { padding: 4rem 1.5rem; }
            .divider { margin: 0 1.5rem; }
            .about-grid { grid-template-columns: 1fr; gap: 2.5rem; }
            .contact-wrap { padding: 2.5rem 1.5rem; }
        }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }
    </style>

    <div class="portfolio-wrap">

        {{-- HERO --}}
        <section class="hero" id="home">
            <div class="hero-tag">
                <span></span> Open to opportunities
            </div>
            <h1>
                Hi, I'm <em>Erickson</em>.<br>I build for the web.
            </h1>
            <p class="hero-sub">
                IT student and passionate Laravel & WordPress developer creating clean, fast, and user-focused web applications. Based in the Philippines.
            </p>
            <div class="hero-cta">
                <a href="#projects" class="btn-primary">View My Work</a>
                <a href="#contact" class="btn-outline">Get in Touch</a>
            </div>
        </section>

        <hr class="divider">

       {{-- ABOUT --}}
        <section id="about" class="section">
            <div class="reveal">
                <p class="section-label">About</p>
                <h2 class="section-title">Who I am</h2>
            </div>

            {{-- Photo + Text --}}
            <div class="about-grid reveal">

                {{-- Photo --}}
                <div class="about-photo-wrap">
                    <img
                        src="{{ asset('images/profilePic.jpg') }}"
                        alt="Erickson"
                        class="about-photo"
                    >
                    <div class="photo-badge">
                        <span>💻</span> Open to Work
                    </div>
                </div>

                {{-- Text --}}
                <div class="about-text">
                    <p>
                        Hi! I'm Ralph Erickson J. Adal, a passionate IT student with a growing interest in web development. I enjoy building modern, user-friendly websites and continuously improving my skills in both front-end and back-end development.
                    </p>
                    <p>
                        I've gained experience with HTML, CSS, JavaScript, PHP, Laravel, WordPress, Java, and Arduino. I love turning ideas into real, functional projects that solve problems and create meaningful user experiences.
                    </p>
                    <p>
                        I'm eager to learn, explore new technologies, and take on real-world challenges. Detail-oriented and always open to feedback — my goal is to become a skilled web developer who contributes to impactful projects.
                    </p>
                    <p class="about-closing">Let's build something amazing together!</p>
                </div>
            </div>

            {{-- Stats --}}
            <div class="about-stats reveal">
                <div class="stat-card">
                    <div class="num">10+</div>
                    <div class="label">Projects Completed</div>
                </div>
                <div class="stat-card">
                    <div class="num">3+</div>
                    <div class="label">Years Coding</div>
                </div>
                <div class="stat-card">
                    <div class="num">5+</div>
                    <div class="label">Technologies Used</div>
                </div>
                <div class="stat-card">
                    <div class="num">∞</div>
                    <div class="label">Cups of Coffee</div>
                </div>
            </div>
        </section>

        <hr class="divider">

       {{-- SKILLS --}}
        <div class="skills-bg">
            <section id="skills" class="section">
                <div class="reveal">
                    <p class="section-label">Skills</p>
                    <h2 class="section-title">What I work with</h2>
                </div>
                <div class="skills-grid reveal">

                    {{-- Web Development --}}
                    <div class="skill-pill">
                        <div class="icon">🐘</div>
                        <div class="name">PHP</div>
                        <div class="level">Advanced</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">🔴</div>
                        <div class="name">Laravel</div>
                        <div class="level">Advanced</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">🗄️</div>
                        <div class="name">MySQL</div>
                        <div class="level">Intermediate</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">⚡</div>
                        <div class="name">JavaScript</div>
                        <div class="level">Intermediate</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">🎨</div>
                        <div class="name">Tailwind CSS</div>
                        <div class="level">Advanced</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">🐙</div>
                        <div class="name">Git & GitHub</div>
                        <div class="level">Intermediate</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">☕</div>
                        <div class="name">Java</div>
                        <div class="level">Intermediate</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">🌐</div>
                        <div class="name">WordPress</div>
                        <div class="level">Intermediate</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">🤖</div>
                        <div class="name">Arduino</div>
                        <div class="level">Intermediate</div>
                    </div>
                    <div class="skill-pill">
                        <div class="icon">🖼️</div>
                        <div class="name">Visual Assistant</div>
                        <div class="level">Certified</div>
                    </div>

                </div>
            </section>
        </div>

        <hr class="divider">

       {{-- PROJECTS --}}
        <section id="projects" class="section">
            <div class="reveal">
                <p class="section-label">Projects</p>
                <h2 class="section-title">Things I've built</h2>
            </div>
            <div class="projects-grid reveal">

                @forelse($projects as $project)
                    <div class="project-card">
                        <div class="project-thumb thumb-1">
                            @if($project->thumbnail)
                                <img src="{{ asset('image/' . $project->thumbnail) }}" 
                                    alt="{{ $project->title }}"
                                    style="width:100%;height:100%;object-fit:cover;">
                            @else
                                💻
                            @endif
                        </div>
                        <div class="project-body">
                            @if($project->tags)
                                <div class="project-tags">
                                    @foreach(explode(',', $project->tags) as $tag)
                                        <span class="tag">{{ trim($tag) }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <h3 class="project-title">{{ $project->title }}</h3>
                            <p class="project-desc">{{ $project->description }}</p>
                            <a href="{{ route('projects.index') }}" class="project-link">
                                View Project →
                            </a>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--muted);">No projects yet.</p>
                @endforelse

            </div>

            <div style="text-align:center; margin-top:2.5rem;" class="reveal">
                <a href="{{ route('projects.index') }}" class="btn-outline">
                    View All Projects →
                </a>
            </div>
        </section>

                {{-- Project 3 --}}
                <div class="project-card">
                    <div class="project-thumb thumb-3">🎓</div>
                    <div class="project-body">
                        <div class="project-tags">
                            <span class="tag">Laravel</span>
                            <span class="tag">REST API</span>
                            <span class="tag">Vue.js</span>
                        </div>
                        <h3 class="project-title">Student Portal</h3>
                        <p class="project-desc">A school management system with student records, grade tracking, and automated report generation for IT departments.</p>
                        <a href="#" class="project-link">View Project →</a>
                    </div>
                </div>

            </div>
        </section>

        <hr class="divider">

        {{-- CONTACT --}}
        <section id="contact" class="section">
            <div class="reveal">
                <p class="section-label">Contact</p>
                <h2 class="section-title">Let's work together</h2>
            </div>
            <div class="contact-wrap reveal">
                <h3 style="font-family:var(--font-h); font-size:1.5rem; font-weight:700; color: #bae6fd">Have a project in mind? Let’s make it happen.</h3>
                <p>
                    I build clean and functional websites using Laravel, WordPress, and modern web technologies.
                    I'm open to projects, collaborations, and opportunities to grow and learn.
                </p>
                <p class="contact-skills">
                    Laravel • WordPress • PHP • MySQL • HTML • CSS • JavaScript
                </p>
                <div class="contact-links">
                    <a href="mailto:ericksonadal092289@gmail.com" target="_blank" class="contact-link">
                        📧 Gmail
                    </a>
                    <a href="https://www.facebook.com/aspire2012" target="_blank" class="contact-link">
                        📘 Facebook
                    </a>
                    <a href="https://github.com/erick8922" target="_blank" class="contact-link">
                        🐙 GitHub
                    </a>
                    <a href="https://www.linkedin.com/in/ralph-erickson-adal-b12601187/" target="_blank" class="contact-link">
                        💼 LinkedIn
                    </a>
                    <a href="#" class="contact-link">
                        📄 Resume
                    </a>
                </div>
                <p class="contact-note">Usually responds within 24 hours</p>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="pf-footer">
            Designed & built by <span>Erickson</span> · {{ date('Y') }} · Powered by Laravel
        </footer>

    </div>

    {{-- Scroll reveal script --}}
    <script>
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        reveals.forEach(el => observer.observe(el));
    </script>
</x-app-layout>
