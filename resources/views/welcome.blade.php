<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tijarat ERP – Smarter Accounts, Stronger Business</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="The first cloud-based ERP designed for traditional South Asian accounting businesses." />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            400: '#f0c14b',
                            500: '#d4a017',
                            600: '#b8860b'
                        },
                        dark: {
                            900: '#0a0a0a',
                            800: '#111111',
                            700: '#1a1a1a'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', system-ui, sans-serif;
        }

        .gradient-gold {
            background: linear-gradient(135deg, #f0c14b 0%, #d4a017 50%, #b8860b 100%);
        }

        .text-gradient-gold {
            background: linear-gradient(135deg, #f0c14b, #ffd700, #d4a017);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .glow-gold {
            box-shadow: 0 0 30px rgba(212, 160, 23, 0.3);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(212, 160, 23, 0.25);
        }

        /* Modal animations */
        .modal-overlay {
            transition: opacity 0.25s ease;
        }
        .modal-content {
            transition: transform 0.25s ease, opacity 0.25s ease;
        }
        .modal-overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }
        .modal-overlay.hidden .modal-content {
            transform: scale(0.95) translateY(10px);
            opacity: 0;
        }
    </style>
</head>

<body class="bg-dark-900 text-white antialiased">
    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-dark-900/90 backdrop-blur-md border-b border-gold-500/20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between">
            <a href="#home" class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="Tijarat ERP" class="h-10 sm:h-12 w-auto" />
            </a>
            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="#features" class="hover:text-gold-400 transition">Features</a>
                <a href="#why-us" class="hover:text-gold-400 transition">Why Tijarat</a>
                <a href="#contact" class="hover:text-gold-400 transition">Contact</a>
            </div>
            <a href="#contact"
                class="gradient-gold text-dark-900 font-semibold px-4 py-2 rounded-lg text-sm hover:opacity-90 transition glow-gold">Book
                Free Demo</a>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="pt-28 pb-16 md:pt-36 md:pb-24 relative overflow-hidden">
        <div
            class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-gold-500/10 via-transparent to-transparent">
        </div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 relative">
            <div class="text-center max-w-3xl mx-auto">
                <p class="text-gold-400 font-semibold tracking-widest text-sm uppercase mb-4">Smarter Accounts •
                    Stronger Business</p>
                <img src="{{ asset('images/logo.png') }}" alt="Tijarat ERP Logo" class="mx-auto h-24 sm:h-32 mb-6" />
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight mb-4">
                    Enterprise Accounting<br />
                    <span class="text-gradient-gold">Without Changing Your Tradition</span>
                </h1>
                <p class="text-gray-300 text-lg md:text-xl mb-8 max-w-2xl mx-auto">
                    The first cloud-based ERP designed specifically for traditional South Asian accounting businesses.
                    Manage your business with modern technology while keeping the accounting methods you already trust.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#contact"
                        class="gradient-gold text-dark-900 font-bold px-8 py-4 rounded-xl text-lg hover:opacity-90 transition glow-gold inline-flex items-center justify-center gap-2">
                        <i class="fas fa-calendar-check"></i> Book Your Free Demo Today
                    </a>
                    <a href="https://wa.me/923330947474" target="_blank"
                        class="border-2 border-gold-500 text-gold-400 font-semibold px-8 py-4 rounded-xl text-lg hover:bg-gold-500/10 transition inline-flex items-center justify-center gap-2">
                        <i class="fab fa-whatsapp"></i> WhatsApp Us
                    </a>
                </div>
                <div class="mt-10 flex flex-wrap justify-center gap-6 text-sm text-gray-400">
                    <span class="flex items-center gap-2"><i class="fas fa-check-circle text-gold-400"></i> Cloud
                        Solution</span>
                    <span class="flex items-center gap-2"><i class="fas fa-check-circle text-gold-400"></i> Multi
                        Branches</span>
                    <span class="flex items-center gap-2"><i class="fas fa-check-circle text-gold-400"></i> English &
                        Roman Urdu</span>
                    <span class="flex items-center gap-2"><i class="fas fa-check-circle text-gold-400"></i> Mobile
                        Friendly</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Benefits -->
    <section class="py-12 bg-dark-800/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="p-4">
                    <div
                        class="w-14 h-14 mx-auto mb-3 rounded-full bg-gold-500/10 flex items-center justify-center text-gold-400 text-2xl">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3 class="font-bold text-white">Accurate Accounting</h3>
                    <p class="text-gray-400 text-sm mt-1">Trusted traditional methods</p>
                </div>
                <div class="p-4">
                    <div
                        class="w-14 h-14 mx-auto mb-3 rounded-full bg-gold-500/10 flex items-center justify-center text-gold-400 text-2xl">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>
                    <h3 class="font-bold text-white">Smart Inventory</h3>
                    <p class="text-gray-400 text-sm mt-1">Real-time stock control</p>
                </div>
                <div class="p-4">
                    <div
                        class="w-14 h-14 mx-auto mb-3 rounded-full bg-gold-500/10 flex items-center justify-center text-gold-400 text-2xl">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="font-bold text-white">Powerful Reports</h3>
                    <p class="text-gray-400 text-sm mt-1">One-click insights</p>
                </div>
                <div class="p-4">
                    <div
                        class="w-14 h-14 mx-auto mb-3 rounded-full bg-gold-500/10 flex items-center justify-center text-gold-400 text-2xl">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <h3 class="font-bold text-white">Secure & Reliable</h3>
                    <p class="text-gray-400 text-sm mt-1">Your data protected</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="py-16 md:py-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-12">
                <p class="text-gold-400 font-semibold tracking-wider text-sm uppercase mb-2">Powerful Features</p>
                <h2 class="text-3xl md:text-4xl font-extrabold">Designed for Traditional Accounting Businesses</h2>
                <p class="text-gray-400 mt-3 max-w-2xl mx-auto">Everything you need to run your business modernly –
                    without leaving the methods you know and trust.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fas fa-cloud-arrow-up"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Cloud Solution</h3>
                    <p class="text-gray-400 text-sm">Access your accounts from anywhere, anytime. No installation
                        needed.</p>
                </div>
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Multi Branches</h3>
                    <p class="text-gray-400 text-sm">Manage multiple branches from one dashboard with complete control.
                    </p>
                </div>
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Multi Language</h3>
                    <p class="text-gray-400 text-sm">Full support for English & Roman Urdu – work in the language you
                        prefer.</p>
                </div>
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Role & Permission</h3>
                    <p class="text-gray-400 text-sm">Control who sees what. Secure access for every team member.</p>
                </div>
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Financial Reporting</h3>
                    <p class="text-gray-400 text-sm">Day Book, Party Ledger, Profit & Loss, Balance Sheet – one click.
                    </p>
                </div>
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Confidential Data</h3>
                    <p class="text-gray-400 text-sm">Bank-grade security and encryption for your sensitive business
                        data.</p>
                </div>
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fas fa-mobile-screen-button"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Mobile Friendly</h3>
                    <p class="text-gray-400 text-sm">Full dashboard on your phone. Manage business on the go.</p>
                </div>
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">QR & WhatsApp Share</h3>
                    <p class="text-gray-400 text-sm">Share ledgers and invoices via WhatsApp with QR code support.</p>
                </div>
                <div class="bg-dark-800 border border-gold-500/20 rounded-2xl p-6 card-hover">
                    <div
                        class="w-12 h-12 rounded-xl bg-gold-500/15 flex items-center justify-center text-gold-400 text-xl mb-4">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">One-Click Reports</h3>
                    <p class="text-gray-400 text-sm">Generate any report instantly – no waiting, no complexity.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us -->
    <section id="why-us" class="py-16 md:py-24 bg-dark-800/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-gold-400 font-semibold tracking-wider text-sm uppercase mb-2">Why Choose Tijarat ERP
                    </p>
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-6">Traditional Accounting.<br /><span
                            class="text-gradient-gold">Modern Cloud Technology.</span></h2>
                    <ul class="space-y-4">
                        <li class="flex gap-3">
                            <i class="fas fa-check text-gold-400 mt-1"></i>
                            <div>
                                <strong class="text-white">Built for South Asian businesses</strong>
                                <p class="text-gray-400 text-sm">Party Ledger, Day Book, Journal Entries – exactly how
                                    you work.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <i class="fas fa-check text-gold-400 mt-1"></i>
                            <div>
                                <strong class="text-white">360° Business Dashboard</strong>
                                <p class="text-gray-400 text-sm">Sales, Purchases, Cash Flow, Receivables & Payables at
                                    a glance.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <i class="fas fa-check text-gold-400 mt-1"></i>
                            <div>
                                <strong class="text-white">Offline + Online Support</strong>
                                <p class="text-gray-400 text-sm">Work even with limited internet. Data syncs when you
                                    are back online.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <i class="fas fa-check text-gold-400 mt-1"></i>
                            <div>
                                <strong class="text-white">Dedicated Support</strong>
                                <p class="text-gray-400 text-sm">5+ years of industry experience. We help you automate
                                    & grow.</p>
                            </div>
                        </li>
                    </ul>
                    <a href="#contact"
                        class="inline-flex items-center gap-2 mt-8 gradient-gold text-dark-900 font-bold px-6 py-3 rounded-xl hover:opacity-90 transition">
                        Start Free Demo <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="bg-dark-900 border border-gold-500/30 rounded-2xl p-8 glow-gold">
                    <div class="flex items-center gap-4 mb-6">
                        <img src="{{ asset('images/habib.jpg') }}" alt="Habib Ahmad Paracha"
                            class="w-20 h-20 rounded-full object-cover border-2 border-gold-500" />
                        <div>
                            <h3 class="font-bold text-xl">Habib Ahmad Paracha</h3>
                            <p class="text-gold-400 text-sm">Senior Software Engineer</p>
                        </div>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed mb-4">
                        Senior Laravel Developer with <strong class="text-white">5+ years of experience</strong>
                        building ERP, POS, CRM, Accounting, and Travel Booking systems. Specialized in Laravel, PHP,
                        MySQL, REST APIs, AWS deployment, and scalable business applications.
                    </p>
                    <p class="text-gray-400 text-sm italic">"Helping businesses automate and streamline operations
                        while respecting traditional accounting practices."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="gradient-gold rounded-2xl p-8 md:p-12 text-center text-dark-900">
                <h2 class="text-2xl md:text-3xl font-extrabold mb-3">Ready to Modernize Your Accounts?</h2>
                <p class="mb-6 text-dark-800 font-medium">Book a free demo today and see how Tijarat ERP can transform
                    your business – without changing the way you work.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#contact"
                        class="bg-dark-900 text-gold-400 font-bold px-8 py-3 rounded-xl hover:bg-dark-800 transition inline-flex items-center justify-center gap-2">
                        <i class="fas fa-calendar-check"></i> Book Free Demo
                    </a>
                    <a href="tel:+923330947474"
                        class="bg-white/20 font-bold px-8 py-3 rounded-xl hover:bg-white/30 transition inline-flex items-center justify-center gap-2">
                        <i class="fas fa-phone"></i> +92 333 0947474
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer / Contact -->
    <footer id="contact" class="bg-dark-800 border-t border-gold-500/20 pt-16 pb-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid md:grid-cols-2 gap-12 mb-12">
                <div>
                    <img src="{{ asset('images/logo.png') }}" alt="Tijarat ERP" class="h-16 mb-4" />
                    <p class="text-gray-400 mb-6 max-w-md">
                        A complete cloud ERP solution for modern businesses that value traditional accounting methods.
                    </p>
                    <div class="space-y-3 text-sm">
                        <a href="mailto:habibparacha.619@gmail.com"
                            class="flex items-center gap-3 text-gray-300 hover:text-gold-400 transition">
                            <i class="fas fa-envelope w-5 text-gold-400"></i> habibparacha.619@gmail.com
                        </a>
                        <a href="tel:+923330947474"
                            class="flex items-center gap-3 text-gray-300 hover:text-gold-400 transition">
                            <i class="fas fa-phone w-5 text-gold-400"></i> +92 333 0947474
                        </a>
                        <a href="https://linkedin.com/in/habibahmadparacha" target="_blank"
                            class="flex items-center gap-3 text-gray-300 hover:text-gold-400 transition">
                            <i class="fab fa-linkedin w-5 text-gold-400"></i> linkedin.com/in/habibahmadparacha
                        </a>
                        <a href="https://wa.me/923330947474" target="_blank"
                            class="flex items-center gap-3 text-gray-300 hover:text-gold-400 transition">
                            <i class="fab fa-whatsapp w-5 text-gold-400"></i> WhatsApp Chat
                        </a>
                    </div>
                </div>
                <div>
                    <h3 class="font-bold text-xl mb-4 text-gold-400">Book Your Free Demo</h3>
                    <p class="text-gray-400 text-sm mb-6">Fill the form or contact us directly. We will schedule a
                        personalized walkthrough.</p>
                    <form id="demoForm" class="space-y-4">
                        @csrf
                        <div style="position: absolute; left: -9999px; top: -9999px;" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>

                        <input type="text" name="name" placeholder="Your Name" required
                            class="w-full bg-dark-900 border border-gold-500/30 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-gold-500" />

                        <input type="tel" name="phone" placeholder="Phone / WhatsApp Number" required
                            class="w-full bg-dark-900 border border-gold-500/30 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-gold-500" />

                        <input type="text" name="business_name" placeholder="Business Name (optional)"
                            class="w-full bg-dark-900 border border-gold-500/30 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-gold-500" />

                        <button type="submit" id="submitBtn"
                            class="w-full gradient-gold text-dark-900 font-bold py-3 rounded-lg hover:opacity-90 transition">
                            Request Free Demo
                        </button>
                    </form>
                </div>
            </div>
            <div
                class="border-t border-gold-500/20 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-500">
                <p>© 2026 Tijarat ERP. All rights reserved.</p>
                <p class="text-center md:text-right">
                    Developed By <strong class="text-gold-400">Habib Ahmad Paracha</strong><br />
                    <span class="text-xs">Senior Software Engineer • Senior Laravel Developer</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/923330947474?text=Hi%2C%20I%20am%20interested%20in%20Tijarat%20ERP%20demo" target="_blank"
        class="fixed bottom-6 right-6 w-14 h-14 bg-green-500 rounded-full flex items-center justify-center text-white text-2xl shadow-lg hover:bg-green-600 transition z-50"
        aria-label="WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Professional Response Modal -->
    <div id="responseModal" class="modal-overlay fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm hidden">
        <div class="modal-content bg-dark-800 border border-gold-500/30 rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
            <!-- Icon header -->
            <div id="modalIconWrap" class="pt-8 pb-4 flex justify-center">
                <div id="modalIcon" class="w-16 h-16 rounded-full flex items-center justify-center text-3xl">
                    <!-- icon injected by JS -->
                </div>
            </div>

            <!-- Content -->
            <div class="px-6 pb-2 text-center">
                <h3 id="modalTitle" class="text-xl font-bold text-white mb-2"></h3>
                <p id="modalMessage" class="text-gray-300 text-sm leading-relaxed"></p>
            </div>

            <!-- Actions -->
            <div class="px-6 py-6 flex flex-col sm:flex-row gap-3 justify-center">
                <button id="modalCloseBtn" type="button"
                    class="gradient-gold text-dark-900 font-bold px-6 py-2.5 rounded-xl hover:opacity-90 transition">
                    OK
                </button>
            </div>
        </div>
    </div>

<script>
    const API_BASE_URL = "https://tijaraterp.com/demo/public"; // change to your actual Laravel API domain

    // Modal helpers
    const modal = document.getElementById('responseModal');
    const modalIcon = document.getElementById('modalIcon');
    const modalTitle = document.getElementById('modalTitle');
    const modalMessage = document.getElementById('modalMessage');
    const modalCloseBtn = document.getElementById('modalCloseBtn');

    function showModal({ type, title, message }) {
        modalIcon.className = 'w-16 h-16 rounded-full flex items-center justify-center text-3xl';

        if (type === 'success') {
            modalIcon.classList.add('bg-green-500/20', 'text-green-400');
            modalIcon.innerHTML = '<i class="fas fa-check-circle"></i>';
        } else if (type === 'exists') {
            modalIcon.classList.add('bg-amber-500/20', 'text-amber-400');
            modalIcon.innerHTML = '<i class="fas fa-user-check"></i>';
        } else if (type === 'error') {
            modalIcon.classList.add('bg-red-500/20', 'text-red-400');
            modalIcon.innerHTML = '<i class="fas fa-exclamation-circle"></i>';
        } else {
            modalIcon.classList.add('bg-gold-500/20', 'text-gold-400');
            modalIcon.innerHTML = '<i class="fas fa-info-circle"></i>';
        }

        modalTitle.textContent = title;
        modalMessage.innerHTML = message;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function hideModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    modalCloseBtn.addEventListener('click', hideModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) hideModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) hideModal();
    });

    // Form submit
    document.getElementById('demoForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        const form = this;
        const submitBtn = document.getElementById('submitBtn');

        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';

        try {
            const response = await fetch(`${API_BASE_URL}/api/demo-request`, {
                method: "POST",
                headers: {
                    "Accept": "application/json"
                    // no CSRF token or Content-Type needed — browser sets
                    // multipart boundary automatically for FormData
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (response.ok) {
                showModal({
                    type: 'success',
                    title: 'Request Submitted!',
                    message: data.message || 'Thank you! Your free demo request has been received. We will contact you shortly.'
                });
                form.reset();
            } else if (response.status === 422) {
                let errors = '';
                if (data.errors) {
                    errors = Object.values(data.errors)
                        .map(error => `• ${error[0]}`)
                        .join('<br>');
                } else {
                    errors = data.message || 'Please check the form and try again.';
                }

                showModal({
                    type: 'error',
                    title: 'Validation Error',
                    message: errors
                });
            } else if (response.status === 409) {
                showModal({
                    type: 'exists',
                    title: 'Already Registered',
                    message: data.message || 'This phone number is already registered for a demo. Our team will contact you soon.'
                });
            } else {
                showModal({
                    type: 'error',
                    title: 'Something Went Wrong',
                    message: data.message || 'Unable to process your request. Please try again later or contact us on WhatsApp.'
                });
            }

        } catch (error) {
            console.error(error);
            showModal({
                type: 'error',
                title: 'Connection Error',
                message: 'Unable to connect to the server. Please check your internet connection and try again.'
            });
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Request Free Demo';
        }
    });
</script>

</html>