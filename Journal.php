<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Sri Lankan Journal of Sport Sciences | Faculty of Applied Sciences, Sabaragamuwa University of Sri Lanka</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Sri Lankan Journal of Sport Sciences (SLJSS), Faculty of Applied Sciences, Sabaragamuwa University of Sri Lanka." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
  <style>
    :root { --primary:#0b3b75; --primary-2:#0f5ea8; --accent:#f28a1e; --accent-dark:#c2610c; --accent-soft:#fff4e6; --font-body:"Source Sans 3","Segoe UI",Helvetica,Arial,sans-serif; --font-heading:"Source Serif 4",Georgia,"Times New Roman",serif; --text:#1f2937; --muted:#6b7280; --line:#e5e7eb; --soft:#f7f9fc; --card:#ffffff; --success:#0f766e; --warning-bg:#fff7ed; --warning-border:#fed7aa; --shadow:0 12px 30px rgba(15,23,42,0.08); --radius:16px; --container:1180px; }
    * { box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body { margin:0; font-family:Arial,Helvetica,sans-serif; color:var(--text); background:#ffffff; line-height:1.65; }
    img { max-width:100%; height:auto; display:block; }
    a { color:var(--primary-2); text-decoration:none; }
    a:hover { text-decoration:underline; }
    .container { width:min(100% - 32px,var(--container)); margin:0 auto; }
    .sr-only { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }

    /* Top navigation */
    .sd-topbar { background:#ffffff; border-top:3px solid #1f5f87; border-bottom:1px solid #e5e7eb; position:sticky; top:0; z-index:1000; }
    .sd-topbar-row { min-height:108px; display:flex; align-items:center; gap:34px; }
    .sd-brand { display:flex; align-items:center; gap:14px; text-decoration:none; flex-shrink:0; min-width:420px; }
    .sd-brand img { width:340px; max-height:92px; object-fit:contain; display:block; }
    .sd-brand span { display:none; }
    .journal-top-title { font-size:20px; font-weight:800; line-height:1.15; color:#003b70; max-width:280px; flex-shrink:0; }
    .sd-nav { margin-left:auto; display:flex; align-items:center; gap:24px; }
    .sd-link { color:#111827; font-size:16px; font-weight:700; text-decoration:none; white-space:nowrap; }
    .sd-link:hover { color:#005b96; }
    .sd-search { width:58px; height:42px; border:1px solid #e5e7eb; border-radius:999px; background:#f8fafc; display:flex; align-items:center; justify-content:center; }
    .sd-search svg { width:16px; height:16px; stroke:#64748b; fill:none; stroke-width:2; }
    .sd-search input { display:none; }
    .sd-menu-btn { display:none; width:42px; height:42px; border:1px solid var(--line); border-radius:10px; background:#fff; padding:8px; }
    .sd-menu-btn span { display:block; height:2px; background:var(--primary); margin:5px 0; }

    /* Hero */
    .journal-hero { background:linear-gradient(135deg,rgba(11,59,117,0.95),rgba(15,94,168,0.88)),radial-gradient(circle at top right,rgba(244,162,97,0.32),transparent 34%); color:#ffffff; }
    .journal-hero-row { display:flex; align-items:flex-start; gap:40px; padding-top:35px; padding-bottom:40px; }
    .journal-cover { background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.22); border-radius:12px; padding:14px; box-shadow:0 18px 45px rgba(0,0,0,0.22); width:300px; max-width:100%; margin-top:0; transform:none; }
    .journal-cover img { width:100%; height:auto; border-radius:12px; object-fit:contain; background:#fff; display:block; }
    .journal-title { margin:0; max-width:820px; font-size:clamp(34px,5vw,58px); line-height:1.05; letter-spacing:-0.05em; }
    .journal-sub { margin:14px 0 0; font-size:19px; color:rgba(255,255,255,0.88); }
    .journal-tags { display:flex; flex-wrap:wrap; gap:10px; margin-top:22px; }
    .tag { display:inline-flex; align-items:center; padding:7px 12px; border-radius:999px; font-size:13px; font-weight:800; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.22); color:#fff; }
    .journal-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:28px; }
    .btn { display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:10px 18px; border-radius:999px; font-weight:800; border:1px solid transparent; cursor:pointer; transition:transform .15s ease,box-shadow .15s ease,background .15s ease; }
    .btn:hover { text-decoration:none; transform:translateY(-1px); }
    .btn-primary { background:var(--accent); color:#111827; box-shadow:0 12px 26px rgba(244,162,97,0.26); }
    .btn-outline { color:#ffffff; border-color:rgba(255,255,255,0.55); background:rgba(255,255,255,0.08); }
    .btn-outline.dark { color:var(--primary); border-color:#cbd5e1; background:#ffffff; }
    .journal-kpis { display:grid; grid-template-columns:repeat(4,minmax(120px,1fr)); gap:12px; margin-top:30px; }
    .kpi-item { background:rgba(255,255,255,0.13); border:1px solid rgba(255,255,255,0.18); border-radius:14px; padding:14px; }
    .kpi-top { color:rgba(255,255,255,0.78); font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.08em; }
    .kpi-val { margin-top:4px; font-size:16px; font-weight:900; }

    /* Tabs */
    .journal-tabs { background:#ffffff; border-bottom:1px solid var(--line); box-shadow:0 8px 18px rgba(15,23,42,0.04); }
    .tabs-row { display:flex; align-items:center; gap:4px; overflow-x:auto; scrollbar-width:thin; }
    .tab { display:inline-flex; align-items:center; min-height:58px; padding:0 16px; color:#374151; font-weight:800; white-space:nowrap; border-bottom:3px solid transparent; }
    .tab.active,.tab:hover { color:var(--primary); border-bottom-color:var(--accent); text-decoration:none; }
    .journal-search { background:#f8fafc; border-bottom:1px solid var(--line); }
    .search-row { display:flex; align-items:center; justify-content:space-between; gap:18px; padding:20px 0; }
    .search-form { display:flex; width:min(620px,100%); gap:10px; }
    .search-form input { flex:1; min-width:0; border:1px solid #cbd5e1; border-radius:999px; padding:11px 16px; font-size:15px; outline:none; background:#fff; }
    .search-form .btn { color:var(--primary); border-color:#cbd5e1; background:#fff; }
    .quick-links { display:flex; gap:14px; flex-wrap:wrap; font-weight:800; font-size:14px; }

    /* Layout */
    .sd-layout { display:grid; grid-template-columns:285px minmax(0,1fr); gap:28px; padding:34px 0 58px; align-items:start; }
    .sd-left { position:static; }
    .card { background:var(--card); border:1px solid var(--line); border-radius:var(--radius); box-shadow:0 4px 18px rgba(15,23,42,0.04); }
    .filter { padding:20px; margin-bottom:18px; }
    .filter-title { margin:0 0 12px; color:var(--primary); font-size:17px; }
    .filter-list { list-style:none; padding:0; margin:0; }
    .filter-list li + li { border-top:1px solid #eef2f7; }
    .filter-list a { display:block; padding:8px 0; color:#374151; font-size:14px; font-weight:700; line-height:1.4; }
    .sd-right { min-width:0; }
    .section-heading { margin:0 0 16px; color:#111827; font-size:26px; letter-spacing:-0.03em; }
    .sd-article { padding:22px; margin-bottom:16px; }
    .meta-line { display:flex; flex-wrap:wrap; align-items:center; gap:8px; margin-bottom:10px; }
    .badge { display:inline-flex; align-items:center; padding:4px 9px; border-radius:999px; background:#eef2ff; color:#3730a3; font-size:12px; font-weight:900; }
    .badge.oa { background:#ecfdf5; color:#047857; }
    .badge.cat { background:#eff6ff; color:var(--primary); }
    .date { color:var(--muted); font-size:13px; font-weight:700; }
    .title { margin:0 0 6px; font-size:21px; line-height:1.35; letter-spacing:-0.025em; }
    .title a { color:#111827; }
    .authors { color:var(--muted); font-size:14px; }
    .actions { margin-top:12px; font-weight:800; font-size:14px; }
    .sep { color:#cbd5e1; padding:0 7px; }
    .content-card { padding:28px; margin-top:26px; overflow:hidden; }
    .content-card h3 { margin:0 0 14px; color:var(--primary); font-size:25px; letter-spacing:-0.03em; }
    .content-card h4 { color:#111827; margin:24px 0 10px; }
    .content-card p { margin:0 0 14px; color:#374151; }
    .content-card ul,.content-card ol { padding-left:22px; margin-top:8px; }
    .content-card li { margin-bottom:8px; }

    /* Author guideline block */
    .authors-guide { padding:0; overflow:hidden; }
    .guide-header { padding:30px 32px; background:linear-gradient(135deg,rgba(11,59,117,0.98),rgba(15,94,168,0.94)),radial-gradient(circle at top right,rgba(244,162,97,0.28),transparent 35%); color:#fff; }
    .guide-header h3 { color:#fff; margin:0 0 8px; font-size:30px; }
    .guide-header p { max-width:760px; margin:0; color:rgba(255,255,255,0.86); }
    .guide-body { padding:28px 32px 32px; background:#fff; }
    .guide-summary { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; margin-bottom:26px; }
    .summary-box { padding:18px; border:1px solid #dbeafe; background:#f8fbff; border-radius:14px; }
    .summary-box strong { display:block; color:var(--primary); font-size:14px; margin-bottom:4px; }
    .summary-box span { color:#374151; font-weight:800; font-size:15px; }
    .guide-section { padding:24px 0; border-top:1px solid var(--line); }
    .guide-section:first-of-type { border-top:0; padding-top:0; }
    .guide-section h4 { margin:0 0 12px; color:var(--primary); font-size:22px; letter-spacing:-0.02em; }
    .guide-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; }
    .type-card { border:1px solid var(--line); border-radius:14px; padding:18px; background:#ffffff; }
    .type-card h5 { margin:0 0 8px; color:#111827; font-size:17px; }
    .type-card p { color:#4b5563; font-size:14px; margin:0 0 12px; }
    .mini-list { list-style:none; padding:0; margin:0; }
    .mini-list li { display:flex; justify-content:space-between; gap:12px; padding:8px 0; border-top:1px dashed #e5e7eb; color:#374151; font-size:14px; margin:0; }
    .mini-list strong { color:#111827; }
    .two-col { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .soft-panel { border:1px solid var(--line); background:var(--soft); border-radius:14px; padding:18px; }
    .soft-panel h5 { margin:0 0 10px; color:#111827; font-size:17px; }
    .guideline-table-wrap { overflow-x:auto; border:1px solid var(--line); border-radius:14px; }
    .guideline-table { width:100%; border-collapse:collapse; min-width:560px; background:#fff; }
    .guideline-table th,.guideline-table td { padding:13px 15px; border-bottom:1px solid var(--line); text-align:left; vertical-align:top; font-size:15px; }
    .guideline-table th { width:32%; background:#f1f5f9; color:var(--primary); }
    .guideline-table tr:last-child th,.guideline-table tr:last-child td { border-bottom:0; }
    .process-list { counter-reset:process; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; list-style:none; padding:0; margin:0; }
    .process-list li { counter-increment:process; position:relative; margin:0; padding:14px 14px 14px 52px; border:1px solid var(--line); border-radius:14px; background:#fff; font-weight:800; color:#374151; }
    .process-list li::before { content:counter(process); position:absolute; left:14px; top:13px; width:26px; height:26px; display:grid; place-items:center; border-radius:50%; background:var(--primary); color:#fff; font-size:13px; }
    .notice { padding:16px 18px; border-radius:14px; border:1px solid #bfdbfe; background:#eff6ff; color:#1e3a8a; font-weight:700; overflow-wrap:anywhere; }
    .warning { border-color:var(--warning-border); background:var(--warning-bg); color:#9a3412; }
    .submit-box { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:16px; border-radius:16px; background:#f8fafc; border:1px solid var(--line); margin-top:4px; }
    .submit-box strong { display:block; font-size:18px; color:#111827; }
    .submit-box span { color:var(--muted); font-size:14px; }

    /* Editorial board preview */
    .editor-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .editor-card { padding:16px; border:1px solid var(--line); border-radius:14px; background:#fff; }
    .editor-card strong { display:block; color:#111827; }
    .editor-card span { display:block; color:var(--muted); font-size:14px; margin-top:4px; }

    /* Footer */
    .footer { background:#0f172a; color:#e5e7eb; }
    .footer-grid { display:flex; justify-content:space-between; gap:24px; padding:34px 0; }
    .brand-line { font-weight:900; color:#fff; margin-bottom:6px; }
    .muted { color:#aab4c3; font-size:14px; }
    .footer a { color:#e5e7eb; }
    .footer-nav { display:flex; gap:16px; flex-wrap:wrap; font-weight:800; align-items:start; }
    .copyright { border-top:1px solid rgba(255,255,255,0.12); text-align:center; padding:16px; color:#aab4c3; font-size:13px; }

    /* Full-width author guideline alignment fix */
    .full-author-wrapper { padding:0 0 58px; }
    .full-author-wrapper .authors-guide { width:100%; max-width:100%; margin:0; padding:0; overflow:hidden; }
    .authors-guide,.authors-guide * { box-sizing:border-box; }
    .authors-guide .guide-header,.authors-guide .guide-body,.authors-guide .guide-section,.authors-guide .guide-grid,.authors-guide .two-col,.authors-guide .process-list,.authors-guide .submit-box { width:100%; max-width:100%; margin-left:0; margin-right:0; }
    .authors-guide .guide-grid { grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); }
    .authors-guide .two-col { grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); }
    .authors-guide .process-list { grid-template-columns:repeat(auto-fit,minmax(245px,1fr)); }
    .authors-guide .type-card,.authors-guide .soft-panel,.authors-guide .summary-box { min-width:0; max-width:100%; }
    .authors-guide .guideline-table-wrap { width:100%; max-width:100%; overflow-x:auto; }
    .authors-guide .guideline-table { width:100%; min-width:0; table-layout:fixed; word-break:break-word; }
    .authors-guide .submit-box { display:flex; align-items:center; justify-content:space-between; gap:18px; flex-wrap:wrap; }

    /* Responsive */
    @media (max-width:980px) {
      .sd-nav { display:none; }
      .sd-menu-btn { display:block; }
      .journal-hero-row { grid-template-columns:160px 1fr; }
      .journal-kpis,.guide-summary,.guide-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
      .sd-layout { grid-template-columns:1fr; }
      .sd-left { position:static; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
      .filter { margin-bottom:0; }
      .search-row { align-items:stretch; flex-direction:column; }
    }
    @media (max-width:720px) {
      .container { width:min(100% - 22px,var(--container)); }
      .sd-topbar-row { min-height:66px; }
      .sd-brand img { width:250px; max-height:70px; }
      .sd-brand { min-width:0; }
      .sd-brand span { font-size:13px; }
      .journal-hero-row { grid-template-columns:1fr; padding:34px 0; }
      .journal-cover { width:min(180px,70%); }
      .journal-kpis,.guide-summary,.guide-grid,.two-col,.process-list,.editor-grid,.sd-left { grid-template-columns:1fr; }
      .search-form { flex-direction:column; }
      .guide-header,.guide-body,.content-card { padding-left:20px; padding-right:20px; }
      .submit-box { align-items:stretch; flex-direction:column; }
      .authors-guide .guide-summary { grid-template-columns:1fr; }
      .authors-guide .guide-header,.authors-guide .guide-body { padding-left:18px; padding-right:18px; }
      .authors-guide .guideline-table th,.authors-guide .guideline-table td { display:block; width:100%; }
      .authors-guide .guideline-table th { border-bottom:0; }
      .footer-grid { flex-direction:column; }
    }

    /* Open Access Policy */
    .open-access-card { position:relative; }
    .open-access-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; margin:18px 0; }
    .open-access-box { border:1px solid var(--line); background:var(--soft); border-radius:14px; padding:18px; }
    .open-access-box h4 { margin-top:0; }
    .fee-table-wrap { overflow-x:auto; margin-top:10px; }
    .fee-table { width:100%; border-collapse:collapse; background:#fff; border:1px solid var(--line); border-radius:10px; overflow:hidden; }
    .fee-table th,.fee-table td { padding:11px 13px; border-bottom:1px solid var(--line); text-align:left; font-size:14px; }
    .fee-table th { background:#eef6ff; color:var(--primary); }
    .fee-table tr:last-child td { border-bottom:0; }
    .policy-small { margin:10px 0 0 !important; font-size:13px; color:var(--muted) !important; }
    .policy-note { margin:18px 0; padding:16px 18px; border:1px solid #bfdbfe; border-radius:14px; background:#eff6ff; color:#1e3a8a; }
    .license-panel { display:flex; align-items:center; gap:14px; flex-wrap:wrap; padding:16px; border:1px solid var(--line); border-radius:14px; background:#f8fafc; }
    .license-panel img { width:88px; height:31px; display:block; }
    .license-panel p { margin:0; }
    .cc-license { display:flex; align-items:center; justify-content:center; gap:12px; flex-wrap:wrap; padding:14px 16px; text-align:center; font-size:13px; color:#aab4c3; border-top:1px solid rgba(255,255,255,0.08); }
    .cc-license img { width:88px; height:31px; display:block; }
    .cc-license a { color:#e5e7eb; text-decoration:none; }
    .cc-license a:hover { text-decoration:underline; }
    @media (max-width:720px) { .open-access-grid { grid-template-columns:1fr; } .license-panel { align-items:flex-start; } }

    /* Detailed Editorial Board */
    .editorial-board-section .board-group { margin-top:28px; }
    .editorial-board-section .board-group > h4 { margin:0 0 14px; padding-bottom:8px; border-bottom:2px solid #e5e7eb; color:var(--primary); font-size:20px; }
    .editorial-grid-detailed { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .editorial-grid-detailed .editor-card { padding:20px; border-left:4px solid var(--primary-2); box-shadow:0 4px 14px rgba(15,23,42,0.04); }
    .editorial-grid-detailed .editor-card strong { color:var(--primary); font-size:17px; line-height:1.35; }
    .editorial-grid-detailed .editor-card .editor-role { color:#0f5ea8; font-weight:800; margin-top:7px; margin-bottom:4px; }
    .editorial-grid-detailed .editor-card span { line-height:1.5; }
    @media (max-width:720px) { .editorial-grid-detailed { grid-template-columns:1fr; } }

    /* Top journal search and quick links */
    .top-journal-tools { background:#f8fafc; border-top:1px solid var(--line); border-bottom:1px solid var(--line); }
    .top-journal-tools-row { display:flex; align-items:center; justify-content:space-between; gap:24px; padding:10px 0; }
    .top-search-form { flex:1 1 620px; max-width:700px; }
    .top-quick-links { flex:0 0 auto; align-items:center; white-space:nowrap; }
    .top-quick-links a { color:#005b96; font-weight:800; }
    .top-quick-links a:hover { color:var(--primary); text-decoration:underline; }
    @media (max-width:980px) {
      .top-journal-tools-row { flex-direction:column; align-items:stretch; gap:10px; }
      .top-search-form { max-width:none; flex-basis:auto; }
      .top-quick-links { justify-content:flex-start; flex-wrap:wrap; white-space:normal; }
    }
    @media (max-width:720px) { .top-search-form { flex-direction:column; } }

    .top-submit-btn { display:inline-flex; align-items:center; justify-content:center; padding:8px 16px; border-radius:1000px; background:var(--primary); color:#fff !important; font-weight:800; text-decoration:none !important; border:1px solid var(--primary); transition:background .15s ease,transform .15s ease; }
    .top-submit-btn:hover { background:var(--primary-2); border-color:var(--primary-2); color:#fff !important; transform:translateY(-1px); }
    .top-reviewer-btn { display:inline-flex; align-items:center; justify-content:center; padding:8px 16px; border-radius:999px; background:#ffffff; color:var(--primary) !important; border:1px solid var(--primary); font-weight:800; text-decoration:none !important; transition:background .15s ease,color .15s ease,transform .15s ease; }
    .top-reviewer-btn:hover { background:var(--primary); color:#ffffff !important; transform:translateY(-1px); }

    /* Journal details in About section */
    .about-details-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; margin:14px 0 24px; }
    .about-detail-card { padding:16px 18px; border:1px solid var(--line); border-radius:14px; background:var(--soft); }
    .about-detail-card strong { display:block; color:var(--primary); font-size:13px; text-transform:uppercase; letter-spacing:.05em; margin-bottom:5px; }
    .about-detail-card span { display:block; color:#111827; font-size:16px; font-weight:800; }
    @media (max-width:720px) { .about-details-grid { grid-template-columns:1fr; } }

    /* ===== Professional typography ===== */
    body { font-family:var(--font-body); font-size:16px; line-height:1.7; -webkit-font-smoothing:antialiased; text-rendering:optimizeLegibility; }
    button,input { font-family:inherit; }
    h1,h2,h3,h4,h5,.journal-title,.section-heading,.title,.filter-title { font-family:var(--font-heading); font-weight:700; }
    .journal-title { font-size:clamp(32px,4.4vw,50px); line-height:1.12; letter-spacing:-0.02em; }
    .journal-sub { font-size:18px; font-weight:400; letter-spacing:.01em; }
    .section-heading { font-size:28px; letter-spacing:-0.01em; }
    .title { font-size:20px; line-height:1.35; letter-spacing:-0.01em; }
    .filter-title { font-size:17px; }
    .content-card h3 { font-size:26px; letter-spacing:-0.01em; }
    .content-card h4 { font-size:19px; color:#0b2a52; }
    .guide-header h3 { font-size:30px; letter-spacing:-0.01em; }
    .guide-section h4 { font-size:22px; letter-spacing:-0.01em; }
    .type-card h5,.soft-panel h5 { font-family:var(--font-heading); font-size:16.5px; font-weight:700; }
    .editorial-board-section .board-group > h4 { font-size:20px; }
    .editorial-grid-detailed .editor-card strong { font-family:var(--font-heading); font-size:17px; }
    .sd-link { font-size:15px; font-weight:600; letter-spacing:.01em; }
    .tag,.badge,.btn { font-weight:600; letter-spacing:.02em; }
    .badge { font-size:11.5px; text-transform:uppercase; letter-spacing:.06em; }
    .date,.authors { font-weight:500; }
    .filter-list a { font-weight:600; }
    .kpi-top,.about-detail-card strong { font-weight:700; letter-spacing:.07em; }
    .about-detail-card span,.summary-box span { font-weight:700; }
    .actions { font-weight:600; }
    .guideline-table th { font-weight:700; }
    .process-list li,.notice { font-weight:600; }
    .brand-line { font-family:var(--font-heading); font-weight:700; font-size:17px; }
    .content-card p,.content-card li { font-size:16px; }

    /* ===== Brand orange accents ===== */
    a:hover { color:var(--accent-dark); }
    .sd-topbar { border-top:4px solid var(--accent); }
    .journal-hero { border-bottom:4px solid var(--accent); }
    .sd-link { position:relative; padding:6px 0; }
    .sd-link::after { content:""; position:absolute; left:0; right:0; bottom:-2px; height:2px; background:var(--accent); transform:scaleX(0); transform-origin:left; transition:transform .2s ease; }
    .sd-link:hover { color:var(--primary); }
    .sd-link:hover::after { transform:scaleX(1); }
    .top-submit-btn { background:var(--accent); border-color:var(--accent); color:#1b1305 !important; }
    .top-submit-btn:hover { background:var(--accent-dark); border-color:var(--accent-dark); color:#ffffff !important; }
    .top-quick-links a:not(.top-reviewer-btn):hover { color:var(--accent-dark); }
    .tag::before { content:""; width:7px; height:7px; border-radius:50%; background:var(--accent); margin-right:8px; }
    .section-heading::after,.content-card > h3::after,.guide-header h3::after { content:""; display:block; width:56px; height:3px; border-radius:2px; background:var(--accent); margin-top:10px; }
    .filter-title { padding-bottom:10px; border-bottom:2px solid var(--accent); margin-bottom:6px; }
    .filter-list a { transition:color .15s ease,padding-left .15s ease; }
    .filter-list a:hover { color:var(--accent-dark); padding-left:6px; text-decoration:none; }
    .badge.cat { background:var(--accent-soft); color:var(--accent-dark); }
    .sd-article { border-left:4px solid var(--accent); }
    .actions a { color:var(--primary-2); }
    .actions a:hover { color:var(--accent-dark); }
    .content-card ul li::marker { color:var(--accent); }
    .guide-header { border-bottom:4px solid var(--accent); }
    .summary-box { border-left:4px solid var(--accent); }
    .type-card { border-top:3px solid var(--accent); }
    .editorial-grid-detailed .editor-card { border-left-color:var(--accent); }
    .editorial-grid-detailed .editor-card .editor-role { color:var(--accent-dark); }
    .fee-table th { border-bottom:2px solid var(--accent); }
    .policy-note { border-color:#fbd9ae; border-left:4px solid var(--accent); background:var(--accent-soft); color:#7a3e07; }
    .footer { border-top:4px solid var(--accent); }
    .footer a:hover { color:var(--accent); }
    .cc-license a:hover { color:var(--accent); }
  </style>
</head>

<body>
  <!-- Top Bar -->
  <header class="sd-topbar" role="banner">
    <div class="container sd-topbar-row">
      <a class="sd-brand" href="#">
        <img src="images/logo.png" alt="SLJSS logo">
        <span>Sri Lankan Journal of Sport Sciences</span>
      </a>

      <nav class="sd-nav" aria-label="Site navigation">
        <a href="#articles" class="sd-link">Articles &amp; Issues</a>
        <a href="#about" class="sd-link">About</a>
        <a href="#open-access" class="sd-link">Open Access</a>
        <a href="#authors" class="sd-link">Guide for Authors</a>
        <a href="#board" class="sd-link">Editorial Board</a>
        <a href="#contact" class="sd-link">Contact</a>
        <a href="../CMT/public/login.php" class="top-submit-btn">Submit</a>
      </nav>

      <button class="sd-menu-btn" type="button" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>

    <div class="top-journal-tools">
      <div class="container top-journal-tools-row">
        <form action="#" class="search-form top-search-form" role="search">
          <label for="top-journal-search" class="sr-only">Search within this journal</label>
          <input id="top-journal-search" type="search" placeholder="Search within this journal…">
          <button class="btn btn-outline dark" type="submit">Search</button>
        </form>

        <div class="quick-links top-quick-links">
          <a href="#articles">Latest articles</a>
          <a href="#about">Aims &amp; Scope</a>
          <a href="mailto:sljss@appsc.sab.ac.lk?subject=Application%20to%20Join%20as%20a%20Reviewer%20-%20SLJSS"
             class="top-reviewer-btn">Join as a Reviewer</a>
        </div>
      </div>
    </div>
  </header>

  <!-- Journal Hero -->
  <section class="journal-hero">
    <div class="container journal-hero-row">
      <div class="journal-cover">
        <img src="images/SLJSS copy.png" alt="Journal cover">
      </div>

      <div class="journal-meta">
        <h1 class="journal-title">Sri Lankan Journal of Sport Sciences</h1>
        <p class="journal-sub">Faculty of Applied Sciences, Sabaragamuwa University of Sri Lanka</p>

        <div class="journal-tags">
          <span class="tag">International Journal</span>
          <span class="tag">Peer Reviewed</span>
          <span class="tag">Open Access</span>
          <span class="tag">Biannual Publication</span>
        </div>

        <div class="journal-actions"></div>
      </div>
    </div>
  </section>

  <!-- Main Layout -->
  <main class="sd-layout container">
    <aside class="sd-left">
      <div class="filter card">
        <h3 class="filter-title">Journal Scope</h3>
        <ul class="filter-list">
          <li><a href="#about">Sport Sciences</a></li>
          <li><a href="#about">Physical Education</a></li>
          <li><a href="#about">Exercise Physiology</a></li>
          <li><a href="#about">Biomechanics and Movement Analysis</a></li>
          <li><a href="#about">Sports Psychology</a></li>
          <li><a href="#about">Sports Coaching and Training Methodology</a></li>
          <li><a href="#about">Sports Nutrition and Health Promotion</a></li>
          <li><a href="#about">Strength and Conditioning</a></li>
          <li><a href="#about">Sports Medicine and Rehabilitation</a></li>
          <li><a href="#about">Motor Learning and Skill Acquisition</a></li>
          <li><a href="#about">Sports Management and Administration</a></li>
          <li><a href="#about">Recreation and Leisure Studies</a></li>
          <li><a href="#about">Adapted Physical Education and Inclusive Sports</a></li>
          <li><a href="#about">Physical Activity and Public Health</a></li>
          <li><a href="#about">Sports Technology and Performance Analysis</a></li>
          <li><a href="#about">Sports Sociology and Anthropology</a></li>
          <li><a href="#about">Sports Pedagogy and Curriculum Studies</a></li>
          <li><a href="#about">Data Analytics, Artificial Intelligence, and Technology Applications in Sports</a></li>
        </ul>
      </div>

      <div class="filter card">
        <h3 class="filter-title">For Authors</h3>
        <ul class="filter-list">
          <li><a href="#manuscript-types">Manuscript Types</a></li>
          <li><a href="#formatting">Formatting Requirements</a></li>
          <li><a href="#ethics">Ethics and AI Use</a></li>
          <li><a href="#review-process">Review Process</a></li>
          <li><a href="#submission">Submission</a></li>
        </ul>
      </div>
    </aside>

    <section class="sd-right" id="articles">
      <h2 class="section-heading">Latest Articles</h2>

      <article class="sd-article card">
        <div class="meta-line">
          <span class="badge cat">Sport Sciences</span>
          <span class="badge oa">Open access</span>
        </div>
        <h3 class="title">The first issue is coming soon</h3>
        <div class="authors">
          Published articles will appear here once the inaugural issue is released. SLJSS is published online in June and December each year.
        </div>
        <div class="actions">
          <a class="lnk" href="#authors">Guide for Authors</a>
          <span class="sep">•</span>
          <a class="lnk" href="#submission">Submit a manuscript</a>
        </div>
      </article>

      <section id="about" class="content-card card">
        <h3>About the Journal</h3>
        <h4>Introduction</h4>
        <p>
          The Sri Lankan Journal of Sport Sciences (SLJSS) is a multidisciplinary, peer-reviewed platform dedicated to
          advancing scientific knowledge and professional practice in the fields of Sport Sciences, Physical Education,
          and Sports Management. It is an international, open-access scholarly publication published by the Department of
          Sport Sciences and Physical Education, Faculty of Applied Sciences, Sabaragamuwa University of Sri Lanka.
        </p>
        <p>
          The journal provides a dynamic academic forum for researchers, educators, practitioners, coaches, policymakers,
          and industry professionals to disseminate high-quality research and innovative practices related to human
          performance, physical activity, sports training, health promotion, sports coaching, exercise science,
          biomechanics, sports psychology, sports pedagogy, recreation, and sports management.
        </p>
        <p>
          By integrating diverse disciplines within the sport sciences domain, the journal seeks to promote
          interdisciplinary collaboration, encourage evidence-based practice, facilitate scientific communication, and
          contribute to the development of sport, physical education, and athlete performance at national and
          international levels.
        </p>

        <h4>Journal Details</h4>
        <div class="about-details-grid">
          <div class="about-detail-card">
            <strong>Review Model</strong>
            <span>Double blind</span>
          </div>
          <div class="about-detail-card">
            <strong>Publication Frequency</strong>
            <span>Biannual (June and December)</span>
          </div>
          <div class="about-detail-card">
            <strong>Language</strong>
            <span>English</span>
          </div>
          <div class="about-detail-card">
            <strong>Publishing Model</strong>
            <span>Open Access (online)</span>
          </div>
        </div>

        <h4>Rationale</h4>
        <p>
          The rapid growth of research, professional practice, and innovation in Sport Sciences, Physical Education, and
          Sports Management has created an increasing demand for scholarly platforms that encourage interdisciplinary
          collaboration and evidence-based problem-solving. Many existing journals are limited to highly specialized
          areas, restricting the dissemination of research that integrates multiple dimensions of sports and physical
          activity sciences.
        </p>
        <p>
          SLJSS addresses this gap by providing a unified academic platform that promotes collaboration and knowledge
          exchange among researchers, educators, coaches, practitioners, and policymakers working across diverse
          sport-related disciplines. It enhances the visibility of applied and interdisciplinary research, particularly
          from emerging research communities, and supports innovative and practical solutions to contemporary challenges
          in sport, recreation, physical activity, and human performance at national and international levels.
        </p>

        <h4>Aims and Scope</h4>
        <p>
          The journal accepts original research articles, review papers, short communications, case studies, technical
          reports, and scholarly perspectives in the following areas:
        </p>
        <div class="two-col">
          <ul>
            <li>Sport Sciences</li>
            <li>Physical Education</li>
            <li>Exercise Physiology</li>
            <li>Biomechanics and Movement Analysis</li>
            <li>Sports Psychology</li>
            <li>Sports Coaching and Training Methodology</li>
            <li>Sports Nutrition and Health Promotion</li>
            <li>Strength and Conditioning</li>
            <li>Sports Medicine and Rehabilitation</li>
          </ul>
          <ul>
            <li>Motor Learning and Skill Acquisition</li>
            <li>Sports Management and Administration</li>
            <li>Recreation and Leisure Studies</li>
            <li>Adapted Physical Education and Inclusive Sports</li>
            <li>Physical Activity and Public Health</li>
            <li>Sports Technology and Performance Analysis</li>
            <li>Sports Sociology and Anthropology</li>
            <li>Sports Pedagogy and Curriculum Studies</li>
            <li>Data Analytics, Artificial Intelligence, and Technology Applications in Sports</li>
          </ul>
        </div>
        <p>
          The scope of the journal remains flexible to accommodate emerging disciplines, interdisciplinary research, and
          innovative developments related to sport, physical activity, health, and human performance.
        </p>

        <h4>Types of Contributions</h4>
        <p>
          SLJSS welcomes original research articles, empirical studies, literature reviews, case studies, conceptual
          models, technical reports, discussions on contemporary issues in sport, and book reviews. This diversity of
          content is intended to promote evidence-based practice, enhance academic discourse, and support innovation
          within the sport and physical education domain.
        </p>

        <h4>Objectives</h4>
        <ul>
          <li>To provide a multidisciplinary platform for the publication of high-quality research in Sport Sciences, Physical Education, Sports Coaching, Exercise Science, and Sports Management.</li>
          <li>To encourage interdisciplinary collaboration among researchers, educators, coaches, and practitioners in addressing contemporary challenges related to sports performance, physical activity, health, and recreation.</li>
          <li>To enhance the visibility, accessibility, and dissemination of sport-related research, particularly from developing countries and regional academic institutions.</li>
          <li>To promote evidence-based practices and innovative approaches that contribute to athlete development, physical education, health promotion, sports participation, and sustainable sports management.</li>
          <li>To support the advancement of scientific knowledge and professional practice in sport and physical activity through high academic and ethical standards.</li>
          <li>To uphold a rigorous peer-review process that ensures scientific integrity, transparency, originality, and scholarly excellence in all published work.</li>
        </ul>

        <h4>Editorial and Review Policy</h4>
        <ul>
          <li>All submitted manuscripts undergo a double-blind peer-review process conducted by independent subject experts.</li>
          <li>The Editorial Board comprises specialists representing the journal’s core disciplines to ensure fair, unbiased, and accurate evaluation of submissions.</li>
          <li>The journal adheres to ethical publishing standards in line with the Committee on Publication Ethics (COPE) guidelines, covering authorship, citation practices, plagiarism, data integrity, and conflicts of interest.</li>
          <li>Accepted articles are published online, with printed formats subject to institutional approval and resource availability.</li>
          <li>Special issues may be published periodically on current or emerging scientific themes relevant to the scope of the journal.</li>
        </ul>
      </section>

      <section id="open-access" class="content-card card open-access-card">
        <h3>Open Access Policy</h3>

        <p>
          The Sri Lankan Journal of Sport Sciences (SLJSS) is a fully open-access journal. All published articles are
          freely and permanently accessible online without subscription barriers. This policy supports the wide
          dissemination of research findings, enhanced visibility, and greater academic and societal impact.
        </p>

        <div class="open-access-grid">
          <div class="open-access-box">
            <h4>Publication Charges</h4>
            <div class="fee-table-wrap">
              <table class="fee-table">
                <thead>
                  <tr><th>Author Type</th><th>Publication Fee</th></tr>
                </thead>
                <tbody>
                  <tr><td>Local</td><td>LKR 5,000 per manuscript</td></tr>
                  <tr><td>Foreign</td><td>USD 50</td></tr>
                </tbody>
              </table>
            </div>
            <p class="policy-small">
              Publication charges apply to accepted manuscripts from the second year onward.
            </p>
          </div>

          <div class="open-access-box">
            <h4>What the Charge Covers</h4>
            <p>
              The charge helps cover essential costs related to manuscript processing, peer-review management,
              editorial workflow, online hosting, and publication.
            </p>
          </div>
        </div>

        <div class="policy-note">
          <strong>Editorial independence:</strong>
          Payment of the publication charge does not influence editorial or peer-review decisions. Decisions are based
          solely on the scientific merit, originality, and relevance of the submitted work.
        </div>

        <h4>Fee Waivers and Reductions</h4>
        <p>
          The publication charge may be reviewed and revised by the University authorities from time to time. Fee
          waivers or reductions may be considered in special circumstances, subject to approval by the Editorial Board.
        </p>

        <h4>Copyright Policy</h4>
        <ul>
          <li>Copyright of all articles published in SLJSS remains with the author(s).</li>
          <li>Authors grant the publisher, the Department of Sport Sciences and Physical Education, Faculty of Applied Sciences, Sabaragamuwa University of Sri Lanka, a non-exclusive license to publish, reproduce, and disseminate the work.</li>
          <li>Authors retain the right to reuse, archive, and distribute their work in any medium, provided that appropriate acknowledgment is given to SLJSS as the original place of publication.</li>
        </ul>

        <h4>Creative Commons License</h4>
        <div class="license-panel">
          <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="license noopener noreferrer">
            <img src="https://licensebuttons.net/l/by/4.0/88x31.png" alt="Creative Commons Attribution 4.0 International License">
          </a>
          <p>
            Published works are licensed under the
            <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="license noopener noreferrer">
              Creative Commons Attribution 4.0 International License (CC BY 4.0)</a>,
            which permits unrestricted use, distribution, and reproduction in any medium, provided the original work is properly cited.
          </p>
        </div>
      </section>

        <section id="board" class="content-card card editorial-board-section">
        <h3>Editorial Board</h3>

        <p>
          The Editorial Board of the Sri Lankan Journal of Sport Sciences consists of experienced academics
          and researchers representing the major disciplines covered by the journal. Appointments are made by
          the Vice-Chancellor, based on the recommendations of the Faculty Board and the Senate, for a term of
          three years, with eligibility for reappointment subject to institutional policy.
        </p>

        <div class="board-group">
          <h4>Editorial Leadership</h4>

          <div class="editor-grid editorial-grid-detailed">
            <div class="editor-card">
              <strong>Prof. A.W.S. Chandana</strong>
              <span class="editor-role">Editor in Chief</span>
              <span>Sabaragamuwa University of Sri Lanka (SUSL)</span>
            </div>

            <div class="editor-card">
              <strong>Dr. S. Othalawa</strong>
              <span class="editor-role">Deputy Editor in Chief</span>
              <span>Sabaragamuwa University of Sri Lanka (SUSL)</span>
            </div>
          </div>
        </div>

        <div class="board-group">
          <h4>Associate Editors</h4>

          <div class="editor-grid editorial-grid-detailed">
            <div class="editor-card">
              <strong>Dr. S. Joniton</strong>
              <span class="editor-role">Physical Education</span>
              <span>Department of Sports Sciences and Physical Education</span>
              <span>Faculty of Applied Sciences</span>
              <span>Sabaragamuwa University of Sri Lanka (SUSL)</span>
            </div>

            <div class="editor-card">
              <strong>Dr. S. Othalawa</strong>
              <span class="editor-role">Sport Science</span>
              <span>Sabaragamuwa University of Sri Lanka (SUSL)</span>
            </div>

            <div class="editor-card">
              <strong>Assoc. Prof. Issadee Kutintara</strong>
              <span class="editor-role">Sport Management</span>
              <span>Thailand</span>
            </div>
          </div>
        </div>

        <div class="board-group">
          <h4>Editorial Assistants</h4>

          <div class="editor-grid editorial-grid-detailed">
            <div class="editor-card">
              <strong>Mrs. W.A.W.S. Rupasinghe</strong>
              <span class="editor-role">Editorial Assistant</span>
              <span>Sabaragamuwa University of Sri Lanka (SUSL)</span>
            </div>
          </div>
        </div>

        <div class="board-group">
          <h4>Editorial Board Members</h4>

          <div class="editor-grid editorial-grid-detailed">
            <div class="editor-card">
              <strong>Prof. Chathuranga Ranasinghe</strong>
              <span>University of Colombo, Sri Lanka</span>
            </div>
            <div class="editor-card">
              <strong>Prof. Pedro E. Alcaraz</strong>
              <span>Spain</span>
            </div>
            <div class="editor-card">
              <strong>Prof. Geof Dickson</strong>
              <span>Australia</span>
            </div>
            <div class="editor-card">
              <strong>Prof. S. Sabanath</strong>
              <span>University of Jaffna, Sri Lanka</span>
            </div>
            <div class="editor-card">
              <strong>Prof. Rajesh Kumar</strong>
              <span>India</span>
            </div>
            <div class="editor-card">
              <strong>Prof. Issadee Kutintara</strong>
              <span>Thailand</span>
            </div>
            <div class="editor-card">
              <strong>Prof. P. Rajinikumar</strong>
              <span>India</span>
            </div>
            <div class="editor-card">
              <strong>Dr. Sibi Walter</strong>
              <span>New Zealand</span>
            </div>
            <div class="editor-card">
              <strong>Dr. Thomas T. Freitas</strong>
              <span>Portugal</span>
            </div>
            <div class="editor-card">
              <strong>Dr. Soufiane Kaabi</strong>
              <span>Tunisia</span>
            </div>
            <div class="editor-card">
              <strong>Dr. K. Paramasivam</strong>
              <span>India</span>
            </div>
            <div class="editor-card">
              <strong>Dr. Oliver Napila Gomez</strong>
              <span>Philippines</span>
            </div>
            <div class="editor-card">
              <strong>Dr. Nguyen Tra Giang</strong>
              <span>Vietnam</span>
            </div>
          </div>
        </div>
      </section>

      </section>
    </section>
  </main>

  <!-- Full-width Guide for Authors -->
  <div class="container full-author-wrapper">
    <section id="authors" class="content-card authors-guide card">
      <div class="guide-header">
        <h3>Guide for Authors</h3>
        <p>
          Submissions to SLJSS must be original, not previously published, and not under consideration for publication
          elsewhere. Manuscripts must be written in English, properly formatted, and prepared according to the journal’s
          editorial, ethical and peer-review requirements.
        </p>
      </div>

      <div class="guide-body">
        <div class="guide-summary">
          <div class="summary-box">
            <strong>Submission Format</strong>
            <span>Microsoft Word or PDF</span>
          </div>
          <div class="summary-box">
            <strong>Review Process</strong>
            <span>Double-blind peer review</span>
          </div>
          <div class="summary-box">
            <strong>Submission Email</strong>
            <span>sljss@appsc.sab.ac.lk</span>
          </div>
        </div>

        <div class="guide-section" id="manuscript-types">
          <h4>Manuscript Types</h4>
          <div class="guide-grid">
            <div class="type-card">
              <h5>Research Article</h5>
              <p>Full-length original empirical or theoretical investigation presenting novel findings that make a significant contribution to knowledge within the journal’s scope.</p>
              <ul class="mini-list">
                <li><strong>Words</strong><span>4,000–8,000</span></li>
                <li><strong>References</strong><span>Max. 80</span></li>
                <li><strong>Abstract</strong><span>200–250 words</span></li>
              </ul>
            </div>

            <div class="type-card">
              <h5>Review Article</h5>
              <p>Critical and comprehensive evaluation of existing literature that identifies research gaps and future directions. Systematic reviews and meta-analyses are particularly encouraged.</p>
              <ul class="mini-list">
                <li><strong>Words</strong><span>5,000–10,000</span></li>
                <li><strong>References</strong><span>No strict limit</span></li>
                <li><strong>Abstract</strong><span>200–250 words</span></li>
              </ul>
            </div>

            <div class="type-card">
              <h5>Short Communication</h5>
              <p>Brief, timely and significant contributions to sport science, physical education and sport management, presenting complete and conclusive findings.</p>
              <ul class="mini-list">
                <li><strong>Words</strong><span>Below 3,000</span></li>
                <li><strong>Figures/Tables</strong><span>Up to 5</span></li>
                <li><strong>References</strong><span>8–20</span></li>
                <li><strong>Abstract</strong><span>Max. 100 words</span></li>
              </ul>
            </div>
          </div>
          <p style="margin-top:14px;font-size:14px;color:#4b5563;">
            Word limits exclude the abstract, references, tables and figures.
          </p>
        </div>

        <div class="guide-section">
          <h4>Organization of the Manuscript</h4>
          <div class="two-col">
            <div class="soft-panel">
              <h5>Main Sections</h5>
              <ul>
                <li>Title Page (including authors and affiliations)</li>
                <li>Abstract and Keywords</li>
                <li>Introduction</li>
                <li>Objective</li>
                <li>Materials and Methods</li>
                <li>Results and Discussion</li>
                <li>Conclusion</li>
              </ul>
            </div>

            <div class="soft-panel">
              <h5>End Matter</h5>
              <ul>
                <li>Author Contribution</li>
                <li>Acknowledgments / Funding (optional)</li>
                <li>References</li>
                <li>Annexures (optional)</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="guide-section" id="formatting">
          <h4>Formatting Requirements</h4>
          <div class="guideline-table-wrap">
            <table class="guideline-table">
              <tbody>
                <tr><th>Font</th><td>Times New Roman, 12-point</td></tr>
                <tr><th>Line Spacing</th><td>1.15 line spacing</td></tr>
                <tr><th>Paper Size</th><td>A4 paper</td></tr>
                <tr><th>Margins</th><td>Top 1”, Bottom 1”, Left 1”, Right 1”</td></tr>
                <tr><th>Line Numbering</th><td>Continuous line numbering is required to facilitate peer review.</td></tr>
                <tr><th>Section Numbering</th><td>Number sections and subsections clearly (e.g., 1, 1.1, 1.1.1). The abstract is not numbered. All headings should be bold.</td></tr>
                <tr><th>Language</th><td>Clear, concise and grammatically correct English.</td></tr>
                <tr><th>References</th><td><a href="https://apastyle.apa.org/style-grammar-guidelines/references" target="_blank" rel="noopener noreferrer">APA style, 7th edition</a>, arranged alphabetically. Multiple works by the same author in the same year are distinguished by letters (e.g., 2024a, 2024b).</td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="guide-section">
          <h4>Title Page, Abstract and Keywords</h4>
          <div class="two-col">
            <div class="soft-panel">
              <h5>Title Page</h5>
              <p>The title page should be a separate page and include:</p>
              <ul>
                <li><strong>Title:</strong> concise and informative; avoid abbreviations and formulae if possible.</li>
                <li><strong>Authors and affiliations:</strong> initials followed by last name; affiliations indicated with superscript letters, with full postal addresses, country and e-mail addresses.</li>
                <li><strong>Corresponding author:</strong> the author responsible for correspondence during review, publication and post-publication, with email and telephone number including country/area code.</li>
              </ul>
            </div>

            <div class="soft-panel">
              <h5>Abstract and Keywords</h5>
              <p>
                The abstract should be concise and factual (maximum 250 words), summarizing the purpose, principal
                results and major conclusions. It must stand alone and should not include references.
              </p>
              <p>
                Provide a maximum of five keywords immediately after the abstract. Avoid general or plural terms and
                conjunctions such as “and” or “of”.
              </p>
            </div>
          </div>
        </div>

        <div class="guide-section">
          <h4>Content of the Main Sections</h4>
          <div class="two-col">
            <div class="soft-panel">
              <h5>Introduction and Literature Review</h5>
              <p>
                Provide background to the research problem, clearly state the research objectives, and include a concise
                review of relevant theoretical and empirical literature to identify knowledge gaps. A separate
                Literature Review section may be included where appropriate, particularly for review articles or
                interdisciplinary studies.
              </p>
            </div>

            <div class="soft-panel">
              <h5>Methods, Results and Conclusions</h5>
              <p>
                Describe procedures, materials and methodologies in sufficient detail to allow reproducibility.
                Present findings clearly and discuss them in relation to the objectives, hypotheses or existing
                literature. Summarize the main conclusions and their significance, relevance and contribution to the field.
              </p>
            </div>
          </div>
        </div>

        <div class="guide-section">
          <h4>Tables, Figures and References</h4>
          <ul>
            <li>Tables and figures should be embedded within the manuscript text.</li>
            <li>Each table and figure must have a descriptive caption, be clearly numbered and be cited in the text.</li>
            <li>They may be placed close to their first citation or at the end of the manuscript after the references.</li>
            <li>References must follow <a href="https://apastyle.apa.org/style-grammar-guidelines/references" target="_blank" rel="noopener noreferrer">APA 7th edition</a> and be listed alphabetically.</li>
          </ul>
        </div>

        <div class="guide-section">
          <h4>Language Accuracy</h4>
          <p>
            SLJSS emphasizes high standards of linguistic accuracy. Authors are strongly encouraged to have their
            manuscripts reviewed by a competent English language editor or an experienced colleague before submission.
            Proof of language editing from a recognized service should be submitted with the cover letter, and all
            editing costs are the responsibility of the authors. Manuscripts with language deficiencies that
            substantially hinder scientific evaluation may be rejected prior to peer review.
          </p>
        </div>

        <div class="guide-section" id="ethics">
          <h4>Ethics, Similarity and AI Use Policy</h4>
          <div class="two-col">
            <div class="soft-panel">
              <h5>Plagiarism Policy</h5>
              <p>
                SLJSS maintains a zero-tolerance policy towards plagiarism and unethical use of published or
                unpublished material. All submissions are screened using Turnitin or equivalent software. Similarity
                reports are evaluated qualitatively and quantitatively, with attention to the nature and source of
                overlap (e.g., methods, references, common phrases).
              </p>
              <div class="notice warning">
                Guideline values: similarity above 20% is rejected without resubmission; 15–30% may be returned for revision; below 15% is generally acceptable, subject to editorial judgment.
              </div>
            </div>

            <div class="soft-panel">
              <h5>AI Use Policy</h5>
              <p>
                Authors must disclose any use of AI tools. AI may be used only for language editing or formatting
                support. AI tools cannot be listed as authors. Manuscripts are considered only if AI use is properly
                declared and complies with journal policy.
              </p>
              <div class="notice">
                AI-generated research data, results, analyses, figures, tables or graphs are strictly prohibited.
              </div>
            </div>
          </div>

          <h4 style="margin-top:24px;">Publication Ethics</h4>
          <p>
            SLJSS is a double-blind peer-reviewed journal committed to the highest standards of publication ethics.
            Editors, authors, reviewers and the publisher are all expected to comply with these standards.
          </p>
          <div class="guide-grid">
            <div class="type-card">
              <h5>Editors</h5>
              <ul>
                <li>Ensure the quality, integrity and relevance of published content.</li>
                <li>Decide solely on scientific merit, originality, clarity and relevance.</li>
                <li>Treat all submissions fairly, without discrimination.</li>
                <li>Maintain confidentiality of manuscripts and reviewer identities.</li>
                <li>Manage conflicts of interest and keep commercial or funding considerations out of decisions.</li>
                <li>Maintain transparent procedures for complaints, appeals, corrections and retractions.</li>
              </ul>
            </div>

            <div class="type-card">
              <h5>Authors</h5>
              <ul>
                <li>Submit original, accurately reported and properly referenced work.</li>
                <li>Avoid plagiarism, data fabrication, falsification and duplicate submission.</li>
                <li>Reflect contributions accurately; all authors approve the final manuscript.</li>
                <li>Acknowledge funding and non-author contributions.</li>
                <li>Declare any actual or potential conflicts of interest.</li>
                <li>Ensure no copyright infringement or defamatory or unlawful material.</li>
              </ul>
            </div>

            <div class="type-card">
              <h5>Reviewers</h5>
              <ul>
                <li>Review objectively and constructively within the agreed timeframe.</li>
                <li>Maintain confidentiality of manuscripts and related materials.</li>
                <li>Report suspected plagiarism, duplicate publication or ethical concerns.</li>
                <li>Declare conflicts of interest that may affect impartiality.</li>
                <li>Avoid using unpublished information for personal advantage.</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="guide-section" id="review-process">
          <h4>Editorial and Peer Review Process</h4>
          <ol class="process-list">
            <li>Initial screening / desk review</li>
            <li>Plagiarism, AI use and ethics check</li>
            <li>Assignment to Associate Editor</li>
            <li>Double-blind peer review</li>
            <li>Reviewer evaluation</li>
            <li>Editorial decision</li>
            <li>Revision by authors</li>
            <li>Re-review, if required</li>
            <li>Final decision</li>
            <li>Copyediting and online publication</li>
          </ol>
          <p style="margin-top:14px;">
            The Associate Editor invites independent reviewers with subject expertise; reviewers normally submit their
            reports within three weeks. Reviewers recommend acceptance, minor revision, major revision or rejection.
            Authors submit a revised version with a detailed response to reviewers’ comments, and may provide justified
            rebuttals where appropriate. Revised manuscripts may be sent for further review, typically to at least one
            of the original reviewers. The Editor-in-Chief makes the final decision and may reject manuscripts that do
            not comply with journal policies or ethical standards at any stage.
          </p>

          <h4 style="margin-top:24px;">Peer Review Evaluation Criteria</h4>
          <div class="two-col">
            <ul>
              <li><strong>Title:</strong> clarity and suitability for the content</li>
              <li><strong>Abstract:</strong> concise, informative and representative</li>
              <li><strong>Introduction / Background:</strong> sufficient context and justification</li>
              <li><strong>Objectives / Research Questions:</strong> clear and well-defined</li>
              <li><strong>Literature Review:</strong> adequate coverage of relevant studies</li>
              <li><strong>Methodology:</strong> appropriate, rigorous and clearly explained</li>
            </ul>
            <ul>
              <li><strong>Results and Discussion:</strong> accuracy, clarity and logical interpretation</li>
              <li><strong>Conclusions and Implications:</strong> clearly stated and supported by findings</li>
              <li><strong>Originality and Contribution:</strong> significance and novelty</li>
              <li><strong>References:</strong> completeness, accuracy and adherence to journal style</li>
              <li><strong>Formatting and Language:</strong> compliance with guidelines and clarity</li>
              <li><strong>Ethical Considerations:</strong> plagiarism checks, authorship and conflicts of interest</li>
            </ul>
          </div>
        </div>

        <div class="guide-section">
          <h4>Submission Preparation Checklist</h4>
          <div class="two-col">
            <ul>
              <li>The manuscript is original, not published elsewhere, and not under consideration for another journal.</li>
              <li>The manuscript is anonymized for double-blind review (no author names or affiliations in the main text).</li>
              <li>The submission file is in Microsoft Word or PDF format.</li>
            </ul>
            <ul>
              <li>The manuscript follows SLJSS author guidelines.</li>
              <li>All authors have read and agreed to the journal’s terms and conditions.</li>
              <li>The maximum similarity index (plagiarism) is 15%.</li>
            </ul>
          </div>
        </div>

        <div class="guide-section">
          <h4>Article Withdrawal Policy</h4>
          <p>
            Manuscripts may be withdrawn by the corresponding author at any time before formal publication (before
            assignment to an issue and online release). Withdrawal requests must be submitted in writing to the
            Editorial Office, accompanied by a signed statement from all co-authors confirming their agreement.
          </p>
          <p>
            The Editorial Office and Publisher reserve the right to reject or withdraw a manuscript at any stage if
            violations of publishing ethics are identified, including plagiarism, duplicate submission, data
            fabrication, unethical research practices, or serious errors that invalidate the work. Once an article has
            been published, withdrawal is handled in accordance with the journal’s correction, retraction or expression
            of concern procedures, following internationally accepted publication ethics guidelines.
          </p>
        </div>

        <div class="guide-section" id="submission">
          <h4>Submission of Manuscripts</h4>
          <div class="submit-box">
            <div>
              <strong>Submit your manuscript to the Editor-in-Chief</strong>
              <span>Email: <a href="mailto:sljss@appsc.sab.ac.lk">sljss@appsc.sab.ac.lk</a>. The submitted manuscript will be acknowledged within one week upon receipt.</span>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="footer" id="contact">
    <div class="container footer-grid">
      <div>
        <div class="brand-line">Sri Lankan Journal of Sport Sciences</div>
        <div class="muted">Department of Sport Sciences and Physical Education, Faculty of Applied Sciences</div>
        <div class="muted">Sabaragamuwa University of Sri Lanka</div>
        <div class="muted">ISSN Print: XXXX-XXXX | ISSN Online: YYYY-YYYY</div>
        <div class="muted">Email: <a href="mailto:sljss@appsc.sab.ac.lk">sljss@appsc.sab.ac.lk</a></div>
      </div>

      <nav class="footer-nav" aria-label="Footer navigation">
        <a href="#about">About</a>
        <a href="#open-access">Open Access</a>
        <a href="#board">Editorial Board</a>
        <a href="#contact">Contact</a>
      </nav>
    </div>

    <div class="cc-license">
      <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="license noopener noreferrer">
        <img src="https://licensebuttons.net/l/by/4.0/88x31.png" alt="Creative Commons Attribution 4.0 International License">
      </a>
      <span>
        Except where otherwise noted, published content is licensed under the
        <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="license noopener noreferrer">Creative Commons Attribution 4.0 International License</a>.
      </span>
    </div>

    <div class="copyright">
      © 2026 Faculty of Applied Sciences, Sabaragamuwa University of Sri Lanka.
    </div>
  </footer>
</body>
</html>
