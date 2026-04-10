<x-app-layout>
    <x-slot name="header">
       
    </x-slot>

   
    <style>
        :root {
            --cream:   #e2e8f0;
            --paper:   #0a0a0f;
            --ink:     #111118;
            --ink2:    #1e1e2e;
            --muted:   #64748b;
            --rule:    #1e1e2e;
            --red:     #6ee7b7;
            --gold:    #818cf8;
            --font-h:  'Playfair Display', Georgia, serif;
            --font-b:  'Epilogue', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        .pj-wrap {
            background: var(--paper);
            color: var(--ink);
            font-family: var(--font-b);
            min-height: 100vh;
        }

        /* ── Masthead ── */
        .masthead {
            background: #111118;
            color: var(--cream);
            padding: 3rem 5rem 2.5rem;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--rule);
        }
        .masthead::before {
            content: 'PROJECTS';
            position: absolute;
            right: -1rem;
            top: 50%;
            transform: translateY(-50%);
            font-family: var(--font-h);
            font-size: 10rem;
            font-weight: 900;
            color: rgba(255,255,255,0.04);
            letter-spacing: -0.05em;
            pointer-events: none;
            white-space: nowrap;
        }
        .masthead-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 0.8rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-weight: 500;
            transition: color 0.2s;
        }
        .back-btn:hover { color: var(--cream); }
        .issue-info {
            text-align: right;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.4);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            line-height: 1.8;
        }
        .masthead h1 {
            font-family: var(--font-h);
            font-size: clamp(3rem, 7vw, 5.5rem);
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.02em;
            color: #6ee7b7
        }
        .masthead h1 em {
            font-style: italic;
            color: transparent;
            -webkit-text-stroke: 1px rgba(255,255,255,0.5);
        }
        .masthead-sub {
            margin-top: 1rem;
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
            font-weight: 300;
            letter-spacing: 0.05em;
        }

        /* ── Rule line ── */
        .rule-bar {
            height: 3px;
            background: linear-gradient(90deg, #6ee7b7 0%, #6ee7b7 40%, #818cf8 40%, #818cf8 100%);
        }

        /* ── Main content ── */
        .pj-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 5rem;
        }

        /* ── Filter bar ── */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--rule);
            flex-wrap: wrap;
        }
        .filter-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--muted);
            font-weight: 600;
        }
        .filter-btn {
            padding: 0.35rem 0.9rem;
            border: 1px solid var(--rule);
            border-radius: 3px;
            background: transparent;
            font-family: var(--font-b);
            font-size: 0.78rem;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: 0.05em;
        }
        .filter-btn:hover, .filter-btn.active {
            background: #6ee7b7;
            color: #0a0a0f;
            border-color: #6ee7b7;
        }
        .project-count {
            margin-left: auto;
            font-size: 0.78rem;
            color: var(--muted);
            letter-spacing: 0.05em;
        }

        /* ── Featured project ── */
        .featured-project {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
            padding-bottom: 3rem;
            border-bottom: 1px solid var(--rule);
            animation: fadeIn 0.5s ease both;
        }
        .featured-thumb {
            aspect-ratio: 16/10;
            background: linear-gradient(135deg, #1a1814 0%, #2d2a24 100%);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            overflow: hidden;
            position: relative;
        }
        .featured-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .featured-badge {
            position: absolute;
            top: 1rem; left: 1rem;
            background: #6ee7b7;
            color: #0a0a0f;
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.25rem 0.6rem;
            border-radius: 2px;
        }
        .featured-body { display: flex; flex-direction: column; justify-content: center; }
        .featured-num {
            font-family: var(--font-h);
            font-size: 4rem;
            font-weight: 900;
            color: #1e1e2e;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        .featured-tags { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .ptag {
            font-size: 0.68rem;
            padding: 0.2rem 0.6rem;
            border: 1px solid #1e1e2e;
            border-radius: 2px;
            color: #6ee7b7;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .featured-title {
            font-family: var(--font-h);
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
            color: var(--cream);
        }
        .featured-desc {
            font-size: 0.95rem;
            color: var(--muted);
            line-height: 1.75;
            font-weight: 300;
            margin-bottom: 1.5rem;
        }
        .pj-links { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .pj-btn {
            padding: 0.6rem 1.25rem;
            font-family: var(--font-b);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 3px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .pj-btn-dark { background: #6ee7b7; color: #0a0a0f; }
        .pj-btn-dark:hover { background: #4dd4a0; }
        .pj-btn-outline { border: 1px solid #1e1e2e; color: var(--cream); }
        .pj-btn-outline:hover { border-color: #6ee7b7; color: #6ee7b7; }

        /* ── Grid projects ── */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }
        .project-card {
            display: flex;
            flex-direction: column;
            animation: fadeIn 0.5s ease both;
        }
        .project-card:nth-child(2) { animation-delay: 0.1s; }
        .project-card:nth-child(3) { animation-delay: 0.2s; }
        .project-card:nth-child(4) { animation-delay: 0.3s; }

        .card-thumb {
            aspect-ratio: 4/3;
            background: #111118;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            overflow: hidden;
            margin-bottom: 1rem;
            border: 1px solid #1e1e2e;
            transition: transform 0.3s;
        }
        .card-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .project-card:hover .card-thumb { transform: translateY(-3px); }

        .card-num {
            font-family: var(--font-h);
            font-size: 0.8rem;
            color: #6ee7b7;
            margin-bottom: 0.4rem;
        }
        .card-tags { display: flex; gap: 0.4rem; flex-wrap: wrap; margin-bottom: 0.5rem; }
        .card-title {
            font-family: var(--font-h);
            font-size: 1.15rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 0.5rem;
            letter-spacing: -0.01em;
            color: var(--cream);
        }
        .card-desc {
            font-size: 0.82rem;
            color: var(--muted);
            line-height: 1.65;
            font-weight: 300;
            flex: 1;
        }
        .card-link {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            margin-top: 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #6ee7b7;
            text-decoration: none;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: gap 0.2s;
        }
        .card-link:hover { gap: 0.6rem; }

        /* ── Empty state ── */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 5rem 2rem;
            border: 1px dashed var(--rule);
            border-radius: 4px;
            color: var(--muted);
        }
        .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; }

        /* ── Footer ── */
        .pj-footer {
            background: #111118;
            color: var(--muted);
            text-align: center;
            padding: 1.5rem;
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border-top: 1px solid #1e1e2e;
        }
        .pj-footer a { color: #6ee7b7; text-decoration: none; }
        .pj-footer a:hover { color: var(--cream); }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 900px) {
            .masthead, .pj-content { padding: 2rem 1.5rem; }
            .featured-project { grid-template-columns: 1fr; gap: 1.5rem; }
            .projects-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .projects-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="pj-wrap">

        {{-- Masthead --}}
        <div class="masthead">
            <div class="masthead-top">
                <a href="{{ route('home') }}" class="back-btn">← Portfolio</a>
                <div class="issue-info">
                    Erickson.dev<br>
                    {{ now()->format('Y') }} Edition
                </div>
            </div>
            <h1>Things I've <em>Built</em></h1>
            <p class="masthead-sub">A curated collection of projects & works</p>
        </div>

        <div class="rule-bar"></div>

        <div class="pj-content">

            {{-- Filter bar --}}
            <div class="filter-bar">
                <span class="filter-label">Filter:</span>
                <button class="filter-btn active" onclick="filterProjects('all', this)">All</button>
                <button class="filter-btn" onclick="filterProjects('Laravel', this)">Laravel</button>
                <button class="filter-btn" onclick="filterProjects('Java', this)">Java</button>
                <button class="filter-btn" onclick="filterProjects('WordPress', this)">WordPress</button>
                <button class="filter-btn" onclick="filterProjects('Arduino', this)">Arduino</button>
                <span class="project-count">{{ $projects->count() }} {{ Str::plural('project', $projects->count()) }}</span>
            </div>

            @if($projects->isEmpty())
                <div class="projects-grid">
                    <div class="empty-state">
                        <div class="icon">🚧</div>
                        <p>No projects yet. Add some from the admin panel!</p>
                    </div>
                </div>
            @else
                @php $featured = $projects->first(); $rest = $projects->skip(1); @endphp

                {{-- Featured --}}
                <div class="featured-project" data-tags="{{ $featured->tags }}">
                    <div class="featured-thumb">
                        @if($featured->thumbnail)
                            <img src="{{ asset('image/' . $featured->thumbnail) }}" alt="{{ $featured->title }}">
                        @else
                            💻
                        @endif
                        <span class="featured-badge">Featured</span>
                    </div>
                    <div class="featured-body">
                        <div class="featured-num">01</div>
                        @if($featured->tags)
                            <div class="featured-tags">
                                @foreach(explode(',', $featured->tags) as $tag)
                                    <span class="ptag">{{ trim($tag) }}</span>
                                @endforeach
                            </div>
                        @endif
                        <h2 class="featured-title">{{ $featured->title }}</h2>
                        <p class="featured-desc">{{ $featured->description }}</p>
                        <div class="pj-links">
                            @if($featured->project_url)
                                <a href="{{ $featured->project_url }}" target="_blank" class="pj-btn pj-btn-dark">🔗 View Project</a>
                            @endif
                            @if($featured->github_url)
                                <a href="{{ $featured->github_url }}" target="_blank" class="pj-btn pj-btn-outline">🐙 GitHub</a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Rest --}}
                <div class="projects-grid" id="projects-grid">
                    @foreach($rest as $i => $project)
                        <div class="project-card" data-tags="{{ $project->tags }}">
                            <div class="card-thumb">
                                @if($project->thumbnail)
                                    <img src="{{ asset('image/' . $project->thumbnail) }}" alt="{{ $project->title }}">
                                @else
                                    💻
                                @endif
                            </div>
                            <div class="card-num">{{ str_pad($i + 2, 2, '0', STR_PAD_LEFT) }}</div>
                            @if($project->tags)
                                <div class="card-tags">
                                    @foreach(explode(',', $project->tags) as $tag)
                                        <span class="ptag">{{ trim($tag) }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <h3 class="card-title">{{ $project->title }}</h3>
                            <p class="card-desc">{{ $project->description }}</p>
                            <div class="pj-links" style="margin-top:0.75rem; gap:0.5rem;">
                                @if($project->project_url)
                                    <a href="{{ $project->project_url }}" target="_blank" class="card-link">View →</a>
                                @endif
                                @if($project->github_url)
                                    <a href="{{ $project->github_url }}" target="_blank" class="card-link" style="color:var(--ink2)">GitHub →</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>

        <div class="pj-footer">
            <a href="{{ route('home') }}">← Back to Portfolio</a>
            &nbsp;·&nbsp;
            Erickson.dev · {{ now()->format('Y') }}
        </div>

    </div>

    <script>
        function filterProjects(tag, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('.project-card').forEach(card => {
                const tags = card.dataset.tags || '';
                card.style.display = (tag === 'all' || tags.toLowerCase().includes(tag.toLowerCase())) ? 'flex' : 'none';
            });
        }
    </script>

</x-app-layout>