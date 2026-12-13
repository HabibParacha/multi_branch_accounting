
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accountra - Smart Accounting Software</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
    --primary:#2563eb;
    --dark:#0f172a;
    --light:#f8fafc;
    --success:#10b981;
}

body{
    font-family: Inter, sans-serif;
    color: #334155;
}

.navbar{
    background:#fff;
}

.hero{
    background: linear-gradient(135deg,#eff6ff,#ffffff);
    padding:120px 0;
}

.hero h1{
    font-size:4rem;
    font-weight:800;
    color:var(--dark);
}

.hero p{
    font-size:1.2rem;
}

.hero-card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
}

.feature-card{
    border:none;
    border-radius:20px;
    transition:.3s;
    height:100%;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.feature-card:hover{
    transform:translateY(-8px);
}

.icon-box{
    width:65px;
    height:65px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#eff6ff;
    color:var(--primary);
    font-size:1.8rem;
    margin-bottom:20px;
}

.stats{
    background:var(--dark);
    color:white;
}

.stat-number{
    font-size:2.5rem;
    font-weight:800;
}

.cta{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    border-radius:30px;
}

.footer{
    background:#0f172a;
    color:#94a3b8;
}
.developer-image{
    width:280px;
    height:280px;
    object-fit:cover;
    border-radius:50%;
    border:8px solid #ffffff;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
    transition:all .3s ease;
}

.developer-image:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 50px rgba(0,0,0,.20);
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg py-3 sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 text-primary" href="#">
            Accountra
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="#features" class="nav-link">Features</a></li>
                <li class="nav-item"><a href="#reports" class="nav-link">Reports</a></li>
                <li class="nav-item"><a href="#developer" class="nav-link">Contact</a></li>
            </ul>

            <a href="{{ route('login') }}" class="btn btn-outline-primary ms-lg-3">
                Login
            </a>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <span class="badge bg-primary mb-3">
                    Modern Accounting Software
                </span>

                <h1>
                    Manage Accounting Without Complexity
                </h1>

                <p class="text-muted my-4">
                    Journal entries, ledgers, balance sheets, trial balances,
                    customer accounts, reports, and user management —
                    everything your business needs in one place.
                </p>

                <div class="d-flex gap-3">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">
                        Get Started
                    </a>

                    <a href="#features" class="btn btn-light btn-lg px-4 border">
                        Learn More
                    </a>
                </div>
            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="hero-card">
                    <h5 class="fw-bold mb-4">Dashboard Overview</h5>

                    <div class="row g-3">

                        <div class="col-6">
                            <div class="p-3 rounded bg-light">
                                <small>Total Parties</small>
                                <h3>1,254</h3>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-3 rounded bg-light">
                                <small>Journal Entries</small>
                                <h3>8,521</h3>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 rounded bg-light">
                                <small>Financial Status</small>
                                <div class="progress mt-3" style="height:10px;">
                                    <div class="progress-bar bg-success" style="width:78%"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5" id="features">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Powerful Features</h2>
            <p class="text-muted">
                Everything required to manage your business accounting.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <h5>Journal Entries</h5>
                    <p>Create and manage accounting transactions effortlessly.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box">
                        <i class="bi bi-bar-chart"></i>
                    </div>
                    <h5>Financial Reports</h5>
                    <p>Balance Sheet, Trial Balance and General Ledger reports.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5>Party Management</h5>
                    <p>Manage customers, suppliers and account balances.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5>Roles & Permissions</h5>
                    <p>Control user access with advanced permissions.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box">
                        <i class="bi bi-file-earmark"></i>
                    </div>
                    <h5>Document Storage</h5>
                    <p>Attach and manage receipts, invoices and documents.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card border-primary">
                    <div class="icon-box bg-success-subtle text-success">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h5>Inventory Management</h5>
                    <span class="badge bg-success">Coming Soon</span>
                    <p class="mt-3">Integrated inventory tracking and stock management.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Stats -->
<section class="stats py-5">
    <div class="container">
        <div class="row text-center">

            <div class="col-md-4">
                <div class="stat-number">100%</div>
                <p>Accurate Reporting</p>
            </div>

            <div class="col-md-4">
                <div class="stat-number">24/7</div>
                <p>Cloud Access</p>
            </div>

            <div class="col-md-4">
                <div class="stat-number">Secure</div>
                <p>Role-Based Security</p>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5">
    <div class="container">
        <div class="cta p-5 text-center">

            <h2 class="fw-bold">
                Ready to Simplify Your Accounting?
            </h2>

            <p class="mb-4">
                Start managing financial records, reports and parties from a single platform.
            </p>

            <a href="{{ route('login') }}" class="btn btn-light btn-lg px-5">
                Get Started Today
            </a>

        </div>
    </div>
</section>


<section class="py-5 bg-light" id="developer">
    <div class="container">

        <div class="row align-items-center justify-content-center">

            <!-- Profile Image -->
            <div class="col-lg-4 text-center mb-4 mb-lg-0">

                <img src="{{ asset('images/habib_ahamd_paracha.jpeg') }}"
                     alt="Habib Ahmad Paracha"
                     class="developer-image">

            </div>

            <!-- Developer Details -->
            <div class="col-lg-7">

                <span class="badge bg-primary mb-3">
                    Developed By
                </span>

                <h2 class="fw-bold mb-2">
                    Habib Ahmad Paracha
                </h2>

                <h5 class="text-primary mb-4">
                    Senior Software Engineer
                </h5>

                <p class="text-muted">
                    Senior Laravel Developer with 5+ years of experience building
                    ERP, POS, CRM, Accounting, and Travel Booking systems.
                    Specialized in Laravel, PHP, MySQL, REST APIs, AWS deployment,
                    and scalable business applications.
                </p>

                <div class="row mt-4">

                    <div class="col-md-6 mb-3">
                        <i class="bi bi-envelope-fill text-primary"></i>
                        habibparacha.619@gmail.com
                    </div>

                    <div class="col-md-6 mb-3">
                        <i class="bi bi-telephone-fill text-primary"></i>
                        +92 333 0947474
                    </div>

                    <div class="col-md-12">
                        <i class="bi bi-linkedin text-primary"></i>
                        <a href="https://linkedin.com/in/habibahmadparacha/"
                           target="_blank"
                           class="text-decoration-none">
                            linkedin.com/in/habibahmadparacha
                        </a>
                    </div>

                </div>

                <div class="mt-4">
                    <a href="mailto:habibparacha.619@gmail.com"
                       class="btn btn-primary me-2">
                        Contact Me
                    </a>

                    <a href="https://linkedin.com/in/habibahmadparacha/"
                       target="_blank"
                       class="btn btn-outline-primary">
                        LinkedIn Profile
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>
<!-- Footer -->
<footer class="footer py-4">
    <div class="container text-center">
        © 2026 Accountra. All Rights Reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

