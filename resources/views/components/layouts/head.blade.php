<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Bank Sampah Digital' }} · Bank Sampah Digital</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
{{-- MVP: Tailwind via CDN agar tidak perlu npm. Untuk produksi, pindahkan ke Vite (npm run build). --}}
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>
    :root { --ink:#12312B; --leaf:#1E7F5C; --leaf-dark:#17644A; --wash:#F1F5F3; --coin:#F2A93B; --line:#DCE5E0; --danger:#B93A27; }
    body { font-family:'Public Sans',system-ui,sans-serif; background:var(--wash); color:#1c2b27; }
    h1,h2,h3,.display { font-family:'Bricolage Grotesque','Public Sans',sans-serif; letter-spacing:-.01em; }
    [x-cloak] { display:none !important; }
    .card { background:#fff; border:1px solid var(--line); border-radius:10px; }
    .btn { display:inline-flex; align-items:center; justify-content:center; gap:.4rem; padding:.55rem 1rem; border-radius:8px; font-weight:600; font-size:.875rem; transition:background .15s; cursor:pointer; }
    .btn-primary { background:var(--leaf); color:#fff; } .btn-primary:hover { background:var(--leaf-dark); }
    .btn-ghost { background:#fff; border:1px solid #c5d3cc; } .btn-ghost:hover { background:var(--wash); }
    .btn-danger { background:var(--danger); color:#fff; } .btn-danger:hover { background:#982e1e; }
    .btn-sm { padding:.35rem .7rem; font-size:.8rem; }
    .btn:disabled { opacity:.5; cursor:not-allowed; }
    .input { width:100%; border:1px solid #c5d3cc; border-radius:8px; padding:.5rem .75rem; background:#fff; font-size:.9rem; }
    .input:focus-visible, .btn:focus-visible, a:focus-visible { outline:2px solid var(--leaf); outline-offset:2px; }
    .label { display:block; font-size:.82rem; font-weight:600; margin-bottom:.3rem; color:#34483f; }
    .hint { font-size:.78rem; color:#6b7f76; margin-top:.25rem; }
    .err { font-size:.8rem; color:var(--danger); margin-top:.25rem; }
    table.data { width:100%; font-size:.875rem; border-collapse:collapse; }
    table.data th { text-align:left; font-weight:600; padding:.6rem .9rem; border-bottom:1px solid var(--line); color:#4a5d56; background:#f7faf8; white-space:nowrap; }
    table.data td { padding:.65rem .9rem; border-bottom:1px solid #edf2ef; vertical-align:top; }
    table.data tr:last-child td { border-bottom:0; }
    .num { text-align:right; font-variant-numeric:tabular-nums; }
    .badge { display:inline-block; padding:.12rem .55rem; border-radius:999px; font-size:.74rem; font-weight:600; }
    .badge-green { background:#DDF1E7; color:#14573F; } .badge-amber { background:#FCEBCB; color:#7A4B05; }
    .badge-red { background:#F7DAD4; color:#8A2A1A; } .badge-gray { background:#E6ECE9; color:#44564F; }
    .navlink { display:block; padding:.5rem .85rem; border-radius:8px; font-size:.9rem; color:#cfe3da; }
    .navlink:hover { background:rgba(255,255,255,.08); color:#fff; }
    .navlink-active { background:rgba(255,255,255,.14); color:#fff; font-weight:600; }
</style>
