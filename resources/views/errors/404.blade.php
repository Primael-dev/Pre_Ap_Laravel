<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable — Présence App</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #DADEE1; --surface: #FFFFFF; --border: #C8CDD1;
            --primary: #09C8EA; --primary-dark: #07A8C5; --primary-light: #E0F9FC;
            --text: #111111; --muted: #666666;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: var(--bg); font-family: 'DM Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .wrapper { text-align: center; max-width: 420px; width: 100%; }
        .error-code { font-size: 7rem; font-weight: 700; color: var(--primary); letter-spacing: -0.05em; line-height: 1; opacity: 0.2; margin-bottom: 1rem; }
        .icon { width: 64px; height: 64px; background: var(--primary-light); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: var(--primary-dark); }
        h1 { font-size: 1.4rem; font-weight: 700; color: var(--text); letter-spacing: -0.02em; margin-bottom: 0.5rem; }
        p { color: var(--muted); font-size: 0.9rem; line-height: 1.6; margin-bottom: 2rem; }
        .btn-home { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--primary); color: var(--text); border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: background 0.15s; box-shadow: 0 2px 8px rgba(9,200,234,0.3); }
        .btn-home:hover { background: var(--primary-dark); color: white; }
        .btn-back { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: white; color: var(--muted); border: 1px solid var(--border); border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.9rem; margin-left: 0.75rem; transition: all 0.2s; }
        .btn-back:hover { color: var(--text); border-color: var(--text); }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="error-code">404</div>
    <div class="icon">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35M11 8v3M11 14h.01"/></svg>
    </div>
    <h1>Page introuvable</h1>
    <p>La page que vous recherchez n'existe pas ou a été déplacée.</p>
    <div>
        <a href="{{ url('/dashboard') }}" class="btn-home">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Tableau de bord
        </a>
        <a href="javascript:history.back()" class="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
            Retour
        </a>
    </div>
</div>
</body>
</html>