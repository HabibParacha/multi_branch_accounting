<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accountra — Simple Accounting Software</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
  :root{
    --ink:#171b26;
    --ink-soft:#4b5263;
    --muted:#8a8f9c;
    --line:#e7e8ec;
    --bg:#fafaf8;
    --surface:#f2f3f6;
    --accent:#3b5bdb;
    --accent-soft:#eef1fc;
    --good:#1f9d6b;
    --good-soft:#eaf7f0;
    --radius:14px;
    --max:1140px;
  }

  *{box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    margin:0;
    font-family:'Inter',-apple-system,BlinkMacSystemFont,sans-serif;
    color:var(--ink);
    background:var(--bg);
    -webkit-font-smoothing:antialiased;
    line-height:1.55;
  }
  .mono{
    font-family:'IBM Plex Mono', monospace;
    letter-spacing:.02em;
  }
  .wrap{
    max-width:var(--max);
    margin:0 auto;
    padding:0 28px;
  }
  a{color:inherit; text-decoration:none;}
  img{max-width:100%; display:block;}
  h1,h2,h3{margin:0; letter-spacing:-0.02em;}
  p{margin:0;}

  .eyebrow{
    font-size:.78rem;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.09em;
    color:var(--accent);
    display:flex;
    align-items:center;
    gap:10px;
  }
  .eyebrow::before{
    content:"";
    width:16px; height:1px;
    background:var(--accent);
  }

  /* ---------- NAV ---------- */
  .nav{
    position:sticky; top:0; z-index:50;
    background:rgba(250,250,248,.92);
    backdrop-filter:blur(8px);
    border-bottom:1px solid var(--line);
  }
  .nav .wrap{
    display:flex; align-items:center; justify-content:space-between;
    height:72px;
  }
  .brand{
    display:flex; align-items:center; gap:9px;
    font-weight:700; font-size:1.18rem;
  }
  .brand .mark{
    width:26px; height:26px;
    border-radius:7px;
    background:var(--ink);
    color:#fff;
    display:flex; align-items:center; justify-content:center;
    font-family:'IBM Plex Mono', monospace;
    font-size:.72rem;
    font-weight:600;
  }
  .nav-links{
    display:flex; align-items:center; gap:34px;
    font-size:.93rem; font-weight:500; color:var(--ink-soft);
  }
  .nav-links a:hover{color:var(--ink);}
  .nav-cta{display:flex; align-items:center; gap:18px;}

  .btn{
    display:inline-flex; align-items:center; justify-content:center;
    padding:11px 20px;
    border-radius:9px;
    font-weight:600;
    font-size:.93rem;
    border:1px solid transparent;
    cursor:pointer;
    transition:.18s ease;
  }
  .btn-primary{background:var(--ink); color:#fff;}
  .btn-primary:hover{background:#000;}
  .btn-ghost{color:var(--ink-soft);}
  .btn-ghost:hover{color:var(--ink);}
  .btn-outline{border-color:var(--line); color:var(--ink); background:#fff;}
  .btn-outline:hover{border-color:var(--ink);}
  .btn-lg{padding:14px 26px; font-size:1rem; border-radius:10px;}

  /* ---------- HERO ---------- */
  .hero{
    padding:96px 0 70px;
    border-bottom:1px solid var(--line);
  }
  .hero .wrap{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:64px;
    align-items:center;
  }
  .hero h1{
    font-size:3.35rem;
    font-weight:800;
    line-height:1.08;
    color:var(--ink);
  }
  .hero h1 em{
    font-style:normal;
    color:var(--accent);
  }
  .hero p.lead{
    margin-top:22px;
    font-size:1.1rem;
    color:var(--ink-soft);
    max-width:460px;
  }
  .hero-actions{
    margin-top:34px;
    display:flex; gap:14px; align-items:center;
  }
  .hero-note{
    margin-top:18px;
    font-size:.85rem;
    color:var(--muted);
  }

  /* hero mock ledger card */
  .mock{
    background:#fff;
    border:1px solid var(--line);
    border-radius:18px;
    box-shadow:0 30px 60px -25px rgba(23,27,38,.18);
    overflow:hidden;
  }
  .mock-head{
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 22px;
    border-bottom:1px solid var(--line);
  }
  .mock-head .dots{display:flex; gap:6px;}
  .mock-head .dots span{width:8px; height:8px; border-radius:50%; background:var(--line);}
  .mock-head .title{font-size:.82rem; font-weight:600; color:var(--ink-soft);}
  .mock-body{padding:24px 22px 26px;}
  .mock-row{
    display:flex; align-items:center; justify-content:space-between;
    padding:13px 0;
    border-bottom:1px dashed var(--line);
    font-size:.88rem;
  }
  .mock-row:last-child{border-bottom:none;}
  .mock-row .who{display:flex; align-items:center; gap:10px; color:var(--ink);}
  .mock-row .who .avatar{
    width:30px; height:30px; border-radius:50%;
    background:var(--accent-soft); color:var(--accent);
    display:flex; align-items:center; justify-content:center;
    font-size:.74rem; font-weight:700;
  }
  .mock-row .sub{font-size:.78rem; color:var(--muted); margin-top:1px;}
  .mock-row .amt{font-weight:700; font-family:'IBM Plex Mono', monospace; font-size:.86rem;}
  .amt.credit{color:var(--good);}
  .amt.debit{color:var(--ink);}
  .mock-foot{
    display:flex; align-items:center; justify-content:space-between;
    padding:16px 22px;
    background:var(--surface);
    font-size:.85rem;
  }
  .mock-foot .bal{font-weight:700; font-family:'IBM Plex Mono', monospace;}

  /* ---------- LOGO / TRUST STRIP ---------- */
  .trust{
    padding:34px 0;
    border-bottom:1px solid var(--line);
  }
  .trust .wrap{
    display:flex; align-items:center; justify-content:space-between;
    gap:30px;
    flex-wrap:wrap;
  }
  .trust-label{font-size:.82rem; color:var(--muted);}
  .trust-items{
    display:flex; gap:36px;
    font-size:.92rem; font-weight:600; color:var(--ink-soft);
    flex-wrap:wrap;
  }

  /* ---------- FEATURE ROWS (Zoho-style alternating) ---------- */
  .feature-row{
    padding:90px 0;
    border-bottom:1px solid var(--line);
  }
  .feature-row .wrap{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
  }
  .feature-row.reverse .wrap{
    grid-template-columns:1fr 1fr;
  }
  .feature-row.reverse .panel{
    order:1;
  }
  .feature-row.reverse .feature-text{
    order:2;
  }
  .feature-text h2{
    font-size:2.1rem;
    font-weight:700;
    margin-top:14px;
    line-height:1.18;
  }
  .feature-text p.desc{
    margin-top:16px;
    font-size:1.02rem;
    color:var(--ink-soft);
    max-width:440px;
  }
  .feature-list{
    margin-top:24px;
    display:flex; flex-direction:column; gap:13px;
  }
  .feature-list li{
    list-style:none;
    display:flex; align-items:flex-start; gap:11px;
    font-size:.94rem;
    color:var(--ink);
  }
  .feature-list .tick{
    width:18px; height:18px; border-radius:50%;
    background:var(--good-soft); color:var(--good);
    display:flex; align-items:center; justify-content:center;
    font-size:.65rem; font-weight:700;
    flex-shrink:0; margin-top:2px;
  }

  .panel{
    background:#fff;
    border:1px solid var(--line);
    border-radius:16px;
    padding:26px;
    box-shadow:0 24px 50px -28px rgba(23,27,38,.16);
  }
  .panel-label{
    font-size:.76rem; font-weight:600; color:var(--muted);
    text-transform:uppercase; letter-spacing:.06em;
    margin-bottom:14px;
  }

  /* bar chart panel */
  .bars{display:flex; align-items:flex-end; gap:10px; height:140px; padding-top:10px;}
  .bars .bar{
    flex:1; background:var(--surface); border-radius:6px 6px 0 0;
    position:relative;
  }
  .bars .bar.up{background:var(--accent-soft);}
  .bars .bar .fill{
    position:absolute; bottom:0; left:0; right:0;
    background:var(--ink); border-radius:6px 6px 0 0;
  }
  .bars .bar.up .fill{background:var(--accent);}
  .bars-labels{display:flex; gap:10px; margin-top:8px;}
  .bars-labels span{flex:1; text-align:center; font-size:.7rem; color:var(--muted);}

  /* permission table panel */
  .perm-table{width:100%; border-collapse:collapse; font-size:.84rem;}
  .perm-table th{
    text-align:left; font-size:.72rem; color:var(--muted);
    text-transform:uppercase; letter-spacing:.05em;
    padding-bottom:10px; font-weight:600;
  }
  .perm-table td{padding:11px 0; border-top:1px solid var(--line); color:var(--ink-soft);}
  .perm-table td:first-child{color:var(--ink); font-weight:600;}
  .chip{
    display:inline-flex; align-items:center; justify-content:center;
    width:20px; height:20px; border-radius:6px; font-size:.7rem;
  }
  .chip.on{background:var(--good-soft); color:var(--good);}
  .chip.off{background:var(--surface); color:var(--muted);}

  /* document panel */
  .doc-row{display:flex; align-items:center; gap:12px; padding:11px 0; border-top:1px solid var(--line);}
  .doc-row:first-of-type{border-top:none;}
  .doc-icon{
    width:34px; height:34px; border-radius:8px;
    background:var(--surface); color:var(--ink-soft);
    display:flex; align-items:center; justify-content:center;
    font-size:.95rem; flex-shrink:0;
  }
  .doc-icon.pdf{background:#fdeeee; color:#c0392b;}
  .doc-icon.img{background:var(--accent-soft); color:var(--accent);}
  .doc-meta{flex:1; min-width:0;}
  .doc-meta .name{font-size:.86rem; font-weight:600; color:var(--ink);}
  .doc-meta .size{font-size:.76rem; color:var(--muted);}

  /* ---------- COMPACT FEATURE GRID ---------- */
  .grid-section{padding:90px 0;}
  .section-head{
    max-width:600px; margin:0 auto 56px; text-align:center;
  }
  .section-head h2{font-size:2.1rem; font-weight:700; margin-top:14px;}
  .section-head p{margin-top:14px; color:var(--ink-soft); font-size:1.02rem;}
  .section-head .eyebrow{justify-content:center;}
  .section-head .eyebrow::before{display:none;}

  .mini-grid{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:1px;
    background:var(--line);
    border:1px solid var(--line);
    border-radius:16px;
    overflow:hidden;
  }
  .mini-card{
    background:#fff;
    padding:32px 28px;
  }
  .mini-card .num{
    font-family:'IBM Plex Mono', monospace;
    font-size:.78rem;
    color:var(--muted);
  }
  .mini-card h3{
    font-size:1.08rem; font-weight:700;
    margin-top:14px;
  }
  .mini-card p{
    margin-top:10px; font-size:.92rem; color:var(--ink-soft);
  }
  .mini-card.soon{position:relative;}
  .mini-card.soon .badge-soon{
    position:absolute; top:28px; right:24px;
    font-size:.68rem; font-weight:700;
    color:var(--accent); background:var(--accent-soft);
    padding:4px 9px; border-radius:20px;
  }

  /* ---------- CTA ---------- */
  .cta-section{
    padding:30px 0 100px;
  }
  .cta-box{
    background:var(--ink);
    border-radius:22px;
    padding:64px 60px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:40px;
    color:#fff;
  }
  .cta-box h2{font-size:1.9rem; font-weight:700; max-width:480px; line-height:1.2;}
  .cta-box p{margin-top:10px; color:#b8bdc9; font-size:1rem;}
  .cta-box .btn-primary{background:#fff; color:var(--ink);}
  .cta-box .btn-primary:hover{background:#eee;}

  /* ---------- DEVELOPER ---------- */
  .dev-section{
    padding:90px 0;
    border-top:1px solid var(--line);
    background:var(--surface);
  }
  .dev-section .wrap{
    display:grid;
    grid-template-columns:240px 1fr;
    gap:56px;
    align-items:center;
  }
  .dev-photo{
    width:200px; height:200px;
    border-radius:50%;
    object-fit:cover;
    border:6px solid #fff;
    box-shadow:0 18px 40px -18px rgba(23,27,38,.3);
  }
  .dev-card h2{font-size:1.6rem; font-weight:700; margin-top:10px;}
  .dev-card .role{color:var(--accent); font-weight:600; font-size:.95rem; margin-top:4px;}
  .dev-card p.bio{margin-top:16px; color:var(--ink-soft); max-width:560px;}
  .dev-meta{
    margin-top:22px;
    display:flex; gap:28px; flex-wrap:wrap;
    font-size:.9rem; color:var(--ink-soft);
  }
  .dev-meta span{display:flex; align-items:center; gap:8px;}
  .dev-actions{margin-top:24px; display:flex; gap:12px;}

  /* ---------- FOOTER ---------- */
  .footer{
    padding:40px 0;
    border-top:1px solid var(--line);
  }
  .footer .wrap{
    display:flex; align-items:center; justify-content:space-between;
    font-size:.85rem; color:var(--muted);
  }
  .footer .brand{font-size:.95rem;}

  /* ---------- RESPONSIVE ---------- */
  @media (max-width: 900px){
    .hero .wrap{grid-template-columns:1fr; gap:46px;}
    .hero h1{font-size:2.5rem;}
    .feature-row .wrap{grid-template-columns:1fr; gap:36px;}
    .feature-row.reverse .panel,
    .feature-row.reverse .feature-text{order:initial;}
    .feature-row{padding:64px 0;}
    .mini-grid{grid-template-columns:1fr;}
    .dev-section .wrap{grid-template-columns:1fr; text-align:center; justify-items:center;}
    .dev-meta{justify-content:center;}
    .dev-actions{justify-content:center;}
    .cta-box{flex-direction:column; text-align:center; padding:48px 30px;}
    .nav-links{display:none;}
    .trust-items{gap:20px;}
  }

  :focus-visible{outline:2px solid var(--accent); outline-offset:2px;}
</style>
</head>
<body>

<!-- NAV -->
<nav class="nav">
  <div class="wrap">
    <a class="brand" href="#">
      <span class="mark">AC</span>
      Accountra
    </a>
    <div class="nav-links">
      <a href="#features">Features</a>
      <a href="#reports">Reports</a>
      <a href="#security">Security</a>
      <a href="#developer">About</a>
    </div>
    <div class="nav-cta">
      <a href="{{ route('login') }}" class="btn btn-ghost">Log in</a>
      <a href="{{ route('register') }}" class="btn btn-primary">Start free</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="wrap">
    <div>
      <span class="eyebrow">Accounting software</span>
      <h1>Bookkeeping that finally feels <em>light.</em></h1>
      <p class="lead">Accountra gives small shops and growing businesses one calm place for ledgers, parties, and reports — without the chart of accounts you'll never use.</p>
      <div class="hero-actions">
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Start free</a>
        <a href="#features" class="btn btn-outline btn-lg">See how it works</a>
      </div>
      <p class="hero-note">No credit card required · Set up your first ledger in minutes</p>
    </div>

    <div class="mock">
      <div class="mock-head">
        <span class="title">Daily Ledger — Jun 23</span>
        <div class="dots"><span></span><span></span><span></span></div>
      </div>
      <div class="mock-body">
        <div class="mock-row">
          <div class="who">
            <span class="avatar">RF</span>
            <div>
              Rua Fashion
              <div class="sub">Invoice payment</div>
            </div>
          </div>
          <span class="amt credit">+ 18,500</span>
        </div>
        <div class="mock-row">
          <div class="who">
            <span class="avatar">MZ</span>
            <div>
              MZK Traders
              <div class="sub">Supplier payment</div>
            </div>
          </div>
          <span class="amt debit">− 9,200</span>
        </div>
        <div class="mock-row">
          <div class="who">
            <span class="avatar">FT</span>
            <div>
              Falak Travel
              <div class="sub">Booking received</div>
            </div>
          </div>
          <span class="amt credit">+ 32,000</span>
        </div>
      </div>
      <div class="mock-foot">
        <span>Today's balance</span>
        <span class="bal">Rs 41,300</span>
      </div>
    </div>
  </div>
</section>

<!-- TRUST STRIP -->
<section class="trust">
  <div class="wrap">
    <span class="trust-label">Built for the way local businesses actually keep books</span>
    <div class="trust-items">
      <span>Retail shops</span>
      <span>Distributors</span>
      <span>Travel agencies</span>
      <span>Trading houses</span>
      <span>Service providers</span>
    </div>
  </div>
</section>

<!-- FEATURE ROW 1: Journal & Ledger -->
<section class="feature-row" id="features">
  <div class="wrap">
    <div class="feature-text">
      <span class="eyebrow">Journal &amp; ledger</span>
      <h2>Every entry, exactly where you'd expect it.</h2>
      <p class="desc">Record debits and credits in seconds. Accountra keeps a running daily ledger so you always know where the day's money went — no double-entry jargon required.</p>
      <ul class="feature-list">
        <li><span class="tick">✓</span> Quick journal entries with auto-balancing</li>
        <li><span class="tick">✓</span> Daily ledger view across every party</li>
        <li><span class="tick">✓</span> Attach receipts and invoices to any entry</li>
      </ul>
    </div>
    <div class="panel">
      <div class="panel-label">This week's activity</div>
      <div class="bars">
        <div class="bar up"><div class="fill" style="height:55%"></div></div>
        <div class="bar"><div class="fill" style="height:30%"></div></div>
        <div class="bar up"><div class="fill" style="height:72%"></div></div>
        <div class="bar"><div class="fill" style="height:40%"></div></div>
        <div class="bar up"><div class="fill" style="height:88%"></div></div>
        <div class="bar"><div class="fill" style="height:25%"></div></div>
        <div class="bar up"><div class="fill" style="height:60%"></div></div>
      </div>
      <div class="bars-labels">
        <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
      </div>
    </div>
  </div>
</section>

<!-- FEATURE ROW 2: Reports -->
<section class="feature-row reverse" id="reports">
  <div class="wrap">
    <div class="panel">
      <div class="panel-label">Documents on this entry</div>
      <div class="doc-row">
        <div class="doc-icon pdf"><i class="bi bi-file-earmark-pdf"></i></div>
        <div class="doc-meta">
          <div class="name">invoice-2456.pdf</div>
          <div class="size">214 KB · Added today</div>
        </div>
      </div>
      <div class="doc-row">
        <div class="doc-icon img"><i class="bi bi-file-earmark-image"></i></div>
        <div class="doc-meta">
          <div class="name">receipt-scan.jpg</div>
          <div class="size">1.1 MB · Added today</div>
        </div>
      </div>
      <div class="doc-row">
        <div class="doc-icon"><i class="bi bi-file-earmark-text"></i></div>
        <div class="doc-meta">
          <div class="name">delivery-note.docx</div>
          <div class="size">48 KB · Added yesterday</div>
        </div>
      </div>
    </div>
    <div class="feature-text">
      <span class="eyebrow">Reports</span>
      <h2>Reports that actually answer your question.</h2>
      <p class="desc">Balance sheets, trial balances, and party statements generate instantly from your ledger — filtered by date, party, or branch, with no spreadsheet exports needed.</p>
      <ul class="feature-list">
        <li><span class="tick">✓</span> Trial balance and balance sheet, always current</li>
        <li><span class="tick">✓</span> Filter by date range, party, or account</li>
        <li><span class="tick">✓</span> Inline previews for every attached file</li>
      </ul>
    </div>
  </div>
</section>

<!-- FEATURE ROW 3: Roles & Permissions -->
<section class="feature-row" id="security">
  <div class="wrap">
    <div class="feature-text">
      <span class="eyebrow">Roles &amp; permissions</span>
      <h2>Give your team access, not control.</h2>
      <p class="desc">Set exactly what each teammate can see and do — cashiers enter sales, managers approve entries, and only you can touch the reports.</p>
      <ul class="feature-list">
        <li><span class="tick">✓</span> Granular, per-module permissions</li>
        <li><span class="tick">✓</span> Unlimited team members on every plan</li>
        <li><span class="tick">✓</span> Full activity history for every account</li>
      </ul>
    </div>
    <div class="panel">
      <div class="panel-label">Role: Cashier</div>
      <table class="perm-table">
        <tr><th>Module</th><th>View</th><th>Edit</th></tr>
        <tr><td>Journal entries</td><td><span class="chip on">✓</span></td><td><span class="chip on">✓</span></td></tr>
        <tr><td>Parties</td><td><span class="chip on">✓</span></td><td><span class="chip off">–</span></td></tr>
        <tr><td>Reports</td><td><span class="chip off">–</span></td><td><span class="chip off">–</span></td></tr>
        <tr><td>User management</td><td><span class="chip off">–</span></td><td><span class="chip off">–</span></td></tr>
      </table>
    </div>
  </div>
</section>

<!-- COMPACT GRID -->
<section class="grid-section">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">Everything else</span>
      <h2>The rest of the toolkit</h2>
      <p>The smaller things that still make a difference day to day.</p>
    </div>
    <div class="mini-grid">
      <div class="mini-card">
        <div class="num mono">01</div>
        <h3>Party management</h3>
        <p>Track customers and suppliers with running balances and full transaction history.</p>
      </div>
      <div class="mini-card">
        <div class="num mono">02</div>
        <h3>Multi-user login</h3>
        <p>Add staff and partners with their own logins, scoped to exactly what they need.</p>
      </div>
      <div class="mini-card">
        <div class="num mono">03</div>
        <h3>Cloud access</h3>
        <p>Your books, available from the shop counter or your phone at home — always in sync.</p>
      </div>
      <div class="mini-card">
        <div class="num mono">04</div>
        <h3>Document storage</h3>
        <p>Keep receipts and invoices attached to the entries they belong to, not in a separate folder.</p>
      </div>
      <div class="mini-card">
        <div class="num mono">05</div>
        <h3>Flexible hosting</h3>
        <p>Run it on Accountra's cloud or your own server — your data, your choice.</p>
      </div>
      <div class="mini-card soon">
        <div class="num mono">06</div>
        <span class="badge-soon">Coming soon</span>
        <h3>Inventory tracking</h3>
        <p>Stock levels and movements, tied directly to your sales and purchase entries.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="wrap">
    <div class="cta-box">
      <div>
        <h2>Your books, without the learning curve.</h2>
        <p>Set up your first ledger today — it takes less time than your morning tea.</p>
      </div>
      <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Start free</a>
    </div>
  </div>
</section>

<!-- DEVELOPER -->
<section class="dev-section" id="developer">
  <div class="wrap">
    <img src="{{ asset('images/habib_ahamd_paracha.jpeg') }}" alt="Habib Ahmad Paracha" class="dev-photo">
    <div class="dev-card">
      <span class="eyebrow">Built by</span>
      <h2>Habib Ahmad Paracha</h2>
      <p class="role">Senior Laravel Developer</p>
      <p class="bio">5–6+ years building ERP, POS, CRM, accounting, and fleet management systems. Accountra started as a simple idea: small shop owners don't need a complex chart of accounts — they need a ledger that just makes sense.</p>
      <div class="dev-meta">
        <span><i class="bi bi-envelope-fill"></i> habibparacha.619@gmail.com</span>
        <span><i class="bi bi-telephone-fill"></i> +92 333 0947474</span>
      </div>
      <div class="dev-actions">
        <a href="mailto:habibparacha.619@gmail.com" class="btn btn-primary">Contact me</a>
        <a href="https://linkedin.com/in/habibahmadparacha/" target="_blank" class="btn btn-outline">LinkedIn profile</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="wrap">
    <span class="brand">Accountra</span>
    <span>© 2026 Accountra. All rights reserved.</span>
  </div>
</footer>

</body>
</html>