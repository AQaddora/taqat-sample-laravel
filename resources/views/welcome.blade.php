<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TAQAT Hosting — Laravel Sample</title>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--amber:#f59e0b;--amber-dark:#d97706;--bg:#0c0a09;--surface:#1c1917;--surface2:#292524;--text:#fef3c7;--muted:#a8a29e}
body{background:var(--bg);color:var(--text);font-family:system-ui,sans-serif;min-height:100vh;display:flex;flex-direction:column}
a{color:var(--amber);text-decoration:none}
.header{background:var(--surface);border-bottom:1px solid var(--surface2);padding:1rem 2rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:10}
.logo{font-size:1.2rem;font-weight:800}.accent{color:var(--amber)}
.nav{display:flex;gap:1rem;align-items:center}.nav a{color:var(--muted);font-size:.9rem;transition:color .2s}
.btn{background:var(--amber);color:var(--bg)!important;padding:.35rem .9rem;border-radius:6px;font-weight:600}
.hero{max-width:1000px;margin:0 auto;padding:5rem 2rem 3rem;text-align:center}
.badge{display:inline-block;background:var(--surface);border:1px solid var(--amber);color:var(--amber);font-size:.75rem;padding:.3rem .9rem;border-radius:99px;text-transform:uppercase;letter-spacing:.05em;margin-bottom:1.5rem}
h1{font-size:clamp(2.5rem,5vw,3.5rem);font-weight:800;line-height:1.2;margin-bottom:1rem}
.sub{color:var(--muted);font-size:1.05rem;max-width:550px;margin:0 auto 2rem}
.features{max-width:1000px;margin:0 auto 2rem;padding:0 2rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem}
.card{background:var(--surface);border:1px solid var(--surface2);border-radius:12px;padding:1.5rem}
.card-icon{font-size:1.75rem;margin-bottom:.75rem}
.card-title{font-weight:700;margin-bottom:.4rem}
.card-desc{color:var(--muted);font-size:.875rem;line-height:1.6}
.info-section{max-width:1000px;margin:0 auto 2rem;padding:0 2rem}
.info-section h2{font-size:1.2rem;font-weight:700;margin-bottom:1rem}
.info-table{width:100%;border-collapse:collapse;background:var(--surface);border-radius:12px;overflow:hidden;border:1px solid var(--surface2)}
.info-table td{padding:.75rem 1rem;border-top:1px solid var(--surface2);font-size:.875rem}
.info-table td:first-child{color:var(--amber);font-family:monospace;background:var(--surface2);width:160px}
.info-table td:last-child{color:var(--muted)}
.arabic{background:var(--surface);border-top:1px solid var(--surface2);border-bottom:1px solid var(--surface2);padding:3rem 2rem;margin:1rem 0}
.arabic-inner{max-width:750px;margin:0 auto;text-align:right;direction:rtl}
.arabic h2{font-size:2rem;font-weight:800;color:var(--amber);margin-bottom:1rem}
.arabic p{color:var(--muted);line-height:2;font-size:1rem;margin-bottom:1.5rem}
.arabic a{display:inline-block;background:var(--amber);color:var(--bg);padding:.6rem 1.5rem;border-radius:8px;font-weight:700}
footer{background:var(--surface);border-top:1px solid var(--surface2);margin-top:auto;padding:1.25rem 2rem}
.footer-inner{max-width:1000px;margin:0 auto;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem}
.footer-links{display:flex;gap:1.25rem}
.footer-links a{color:var(--muted);font-size:.875rem}
.footer-links a:hover{color:var(--amber)}
.footer-copy{color:var(--muted);font-size:.75rem}
</style>
</head>
<body>
<header class="header">
  <div class="logo">⚡ TAQAT <span class="accent">Hosting</span></div>
  <nav class="nav"><a href="https://taqat.academy">Academy</a><a href="https://sso.taqat.work" class="btn">Sign In</a></nav>
</header>
<div class="hero">
  <div class="badge">Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</div>
  <h1>Full-Stack PHP<br><span class="accent">The Laravel Way</span></h1>
  <p class="sub">A production-quality Laravel sample deployed on TAQAT Hosting with zero config — no DB setup, no key rotation, just push and go.</p>
</div>
<div class="features">
  <div class="card"><div class="card-icon">🔑</div><div class="card-title">Auto APP_KEY</div><div class="card-desc">TAQAT Hosting auto-generates and sets APP_KEY so your app boots securely without any manual configuration.</div></div>
  <div class="card"><div class="card-icon">🗄️</div><div class="card-title">SQLite Zero-Config</div><div class="card-desc">This sample uses SQLite — no external database required. Migrations run automatically on deploy via the Procfile release command.</div></div>
  <div class="card"><div class="card-icon">⚡</div><div class="card-title">Nixpacks Builder</div><div class="card-desc">Composer install, PHP extension detection, and process management are all handled automatically by Nixpacks.</div></div>
  <div class="card"><div class="card-icon">🌍</div><div class="card-title">Auto APP_URL</div><div class="card-desc">The platform sets APP_URL to your subdomain automatically — asset() and route() helpers just work.</div></div>
</div>
<div class="info-section">
  <h2>Runtime Info</h2>
  <table class="info-table">
    <tr><td>Laravel</td><td>{{ app()->version() }}</td></tr>
    <tr><td>PHP</td><td>{{ PHP_VERSION }}</td></tr>
    <tr><td>Environment</td><td>{{ app()->environment() }}</td></tr>
    <tr><td>Server Time</td><td>{{ now()->toIso8601String() }}</td></tr>
    <tr><td>DB Driver</td><td>{{ config('database.default') }}</td></tr>
  </table>
</div>
<div class="arabic">
  <div class="arabic-inner">
    <h2>قوة Laravel على منصة طاقت</h2>
    <p>يدعم طاقت للاستضافة إطار Laravel بالكامل مع تهيئة تلقائية للمتغيرات الأساسية مثل APP_KEY وAPP_URL، ودعم متكامل لقواعد البيانات وتشغيل عمليات الترحيل تلقائياً عند النشر.</p>
    <a href="https://taqat.academy">ابدأ مشروعك ←</a>
  </div>
</div>
<footer><div class="footer-inner">
  <span style="font-weight:700">⚡ TAQAT Academy</span>
  <div class="footer-links"><a href="https://taqat.academy">Academy</a><a href="https://sso.taqat.work">SSO Login</a><a href="https://brightgaza.com">Bright Gaza</a></div>
  <span class="footer-copy">Stack: Laravel · Hosted on TAQAT Hosting</span>
</div></footer>
</body>
</html>
