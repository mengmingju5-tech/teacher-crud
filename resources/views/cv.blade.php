<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $cv['name'] }} | CV</title>
    <style>
        :root {
            --navy:#18273c;
            --navy-dark:#111d2e;
            --blue:#2879b8;
            --ink:#25313e;
            --muted:#6d7988;
            --line:#dce2e8;
            --paper:#fff;
            --canvas:#e9edf1;
        }
        * { box-sizing:border-box; }
        body {
            min-height:100vh;
            margin:0;
            padding:16px;
            background:var(--canvas);
            color:var(--ink);
            font:12px/1.45 "Segoe UI", Arial, sans-serif;
        }
        .resume {
            display:grid;
            grid-template-columns:220px minmax(0, 1fr);
            width:min(760px, 100%);
            margin:0 auto;
            background:var(--paper);
            box-shadow:0 10px 32px rgb(22 37 56 / 16%);
        }
        .sidebar {
            padding:22px 17px;
            background:var(--navy);
            color:#fff;
        }
        .photo-wrap {
            width:118px;
            height:118px;
            margin:0 auto 23px;
            overflow:hidden;
            border:5px solid #2879b8;
            border-radius:50%;
            background:#d6e0e9;
        }
        .photo {
            display:block;
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:top;
        }
        .sidebar-section { margin-bottom:18px; }
        .sidebar-section:last-child { margin-bottom:0; }
        .sidebar h2 {
            margin:0 0 8px;
            padding-bottom:5px;
            border-bottom:1px solid rgb(255 255 255 / 20%);
            color:#fff;
            font-size:10px;
            font-weight:750;
            letter-spacing:1.2px;
            text-transform:uppercase;
        }
        .contact-list, .skills-list, .language-list {
            margin:0;
            padding:0;
            list-style:none;
        }
        .contact-list li { margin-bottom:8px; overflow-wrap:anywhere; }
        .contact-list li:last-child { margin-bottom:0; }
        .contact-label {
            display:block;
            color:#91bad9;
            font-size:8px;
            font-weight:700;
            letter-spacing:.8px;
            text-transform:uppercase;
        }
        .skills-list li, .language-list li {
            position:relative;
            margin:5px 0;
            padding-left:11px;
            color:#e4eaf0;
        }
        .skills-list li::before, .language-list li::before {
            position:absolute;
            top:.6em;
            left:0;
            width:4px;
            height:4px;
            border-radius:50%;
            background:#6eb0df;
            content:"";
        }
        .main { min-width:0; }
        .banner {
            min-height:132px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            padding:22px 30px;
            background:linear-gradient(120deg, var(--navy-dark), #29435f);
            color:#fff;
        }
        .banner h1 {
            margin:0;
            font-size:30px;
            font-weight:700;
            letter-spacing:1px;
            line-height:1.1;
            text-transform:uppercase;
        }
        .banner p {
            margin:7px 0 0;
            color:#b9c9d9;
            font-size:10px;
            font-weight:700;
            letter-spacing:1px;
            text-transform:uppercase;
        }
        .content { padding:17px 30px 22px; }
        .section { margin-bottom:15px; }
        .section:last-child { margin-bottom:0; }
        .section-heading {
            display:flex;
            align-items:center;
            gap:9px;
            margin:0 0 7px;
            padding-bottom:4px;
            border-bottom:1px solid var(--line);
            color:#26364a;
            font-size:10px;
            font-weight:750;
            letter-spacing:1px;
            text-transform:uppercase;
        }
        .summary { margin:0; color:#526071; }
        .personal-info {
            display:grid;
            grid-template-columns:repeat(3, minmax(0, 1fr));
            gap:10px;
        }
        .personal-info-item { min-width:0; }
        .personal-info-label {
            display:block;
            color:var(--muted);
            font-size:9px;
            font-weight:700;
            text-transform:uppercase;
        }
        .experience-item { margin-bottom:12px; }
        .experience-item:last-child { margin-bottom:0; }
        .entry-heading {
            display:flex;
            justify-content:space-between;
            align-items:baseline;
            gap:12px;
        }
        .entry-title { margin:0; font-size:12px; font-weight:700; }
        .entry-period {
            flex:0 0 auto;
            color:var(--blue);
            font-size:9px;
            font-weight:700;
        }
        .entry-subtitle { margin:2px 0 0; color:var(--muted); }
        .experience-item ul {
            margin:5px 0 0;
            padding-left:15px;
            color:#526071;
        }
        .experience-item li { margin:2px 0; padding-left:2px; }
        .education-list { display:grid; gap:9px; }
        .education-item {
            display:grid;
            grid-template-columns:minmax(0, 1fr) auto;
            align-items:start;
            gap:10px;
        }
        .education-item .entry-title { font-size:11px; }
        .education-item .entry-period { padding-top:1px; }
        .print-button {
            display:block;
            margin:14px auto 0;
            padding:8px 17px;
            border:0;
            border-radius:4px;
            background:var(--navy);
            color:#fff;
            font:inherit;
            cursor:pointer;
        }
        .print-button:hover { background:var(--blue); }
        @media (max-width:640px) {
            body { padding:0; background:#fff; }
            .resume { grid-template-columns:1fr; box-shadow:none; }
            .sidebar {
                display:grid;
                grid-template-columns:120px minmax(0, 1fr);
                gap:8px 16px;
                padding:18px;
            }
            .photo-wrap { grid-row:1 / span 3; width:104px; height:104px; margin:0 auto; }
            .sidebar-section { margin-bottom:6px; }
            .sidebar-section:last-child { margin-bottom:0; }
            .banner { min-height:105px; padding:18px 22px; }
            .banner h1 { font-size:25px; }
            .content { padding:16px 20px 20px; }
            .personal-info { grid-template-columns:1fr; gap:5px; }
        }
        @media print {
            @page { size:A4; margin:9mm; }
            body { min-height:0; padding:0; background:#fff; }
            .resume { width:100%; box-shadow:none; }
            .print-button { display:none; }
            .sidebar, .banner { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .section, .experience-item, .education-item { break-inside:avoid; }
        }
    </style>
</head>
<body>
<main class="resume">
    <aside class="sidebar">
        @if ($cv['photo'])
            <div class="photo-wrap">
                <img class="photo" src="{{ asset($cv['photo']) }}" alt="Photo of {{ $cv['name'] }}">
            </div>
        @endif

        <section class="sidebar-section">
            <h2>Contact</h2>
            <ul class="contact-list">
                @foreach ($cv['contact'] as $label => $value)
                    <li>
                        <span class="contact-label">{{ $label }}</span>
                        <span>{{ $value }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="sidebar-section">
            <h2>Technical Skills</h2>
            <ul class="skills-list">
                @foreach ($cv['skills'] as $skill)
                    <li>{{ $skill }}</li>
                @endforeach
            </ul>
        </section>

        <section class="sidebar-section">
            <h2>Languages</h2>
            <ul class="language-list">
                @foreach ($cv['languages'] as $language)
                    <li>{{ $language }}</li>
                @endforeach
            </ul>
        </section>
    </aside>

    <div class="main">
        <header class="banner">
            <h1>{{ $cv['name'] }}</h1>
            <p>{{ $cv['title'] }}</p>
        </header>

        <div class="content">
            <section class="section">
                <h2 class="section-heading">Profile Summary</h2>
                <p class="summary">{{ $cv['summary'] }}</p>
            </section>

            <section class="section">
                <h2 class="section-heading">Personal Information</h2>
                <div class="personal-info">
                    @foreach ($cv['Personal Information'] as $label => $value)
                        <div class="personal-info-item">
                            <span class="personal-info-label">{{ $label }}</span>
                            <span>{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="section">
                <h2 class="section-heading">Education</h2>
                <div class="education-list">
                    @foreach ($cv['education'] as $edu)
                        <article class="education-item">
                            <div>
                                <h3 class="entry-title">{{ $edu['degree'] }}</h3>
                                <p class="entry-subtitle">{{ $edu['school'] }}</p>
                            </div>
                            <span class="entry-period">{{ $edu['period'] }}</span>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="section">
                <h2 class="section-heading">Experience</h2>
                @foreach ($cv['experience'] as $job)
                    <article class="experience-item">
                        <div class="entry-heading">
                            <h3 class="entry-title">{{ $job['role'] }}</h3>
                            <span class="entry-period">{{ $job['period'] }}</span>
                        </div>
                        <p class="entry-subtitle">{{ $job['company'] }}</p>
                        <ul>
                            @foreach ($job['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </section>
        </div>
    </div>
</main>
<button class="print-button" onclick="window.print()">Save as PDF</button>
</body>
</html>
