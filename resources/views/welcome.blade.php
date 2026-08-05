@extends('layouts.app')

@section('content')

{{-- ============ HERO ============ --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <span class="hero-badge mb-3">
                    <i class="fa-solid fa-fire text-danger"></i> {{ number_format($stats['total_users']) }}+ users earning daily
                </span>
                <h1 class="display-4 fw-800 lh-tight mb-3">
                    Turn free time into<br>
                    <span class="text-gradient">real money.</span>
                </h1>
                <p class="lead text-muted mb-4">
                    Complete simple social media & online tasks — subscribe, watch, follow, like — and earn rewards you can withdraw anytime, anywhere.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">
                        <i class="fa-solid fa-rocket me-2"></i>Start Earning Free
                    </a>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline btn-lg px-4">
                        <i class="fa-solid fa-list-check me-2"></i>Browse Tasks
                    </a>
                </div>
                <div class="hero-stats row row-cols-3 g-2">
                    <div class="hero-stat">
                        <div class="value text-gradient"><span data-count="{{ $stats['completed_tasks'] }}">0</span></div>
                        <div class="small text-muted">Tasks Completed</div>
                    </div>
                    <div class="hero-stat">
                        <div class="value text-gradient"><span data-count="{{ $stats['total_paid'] }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div>
                        <div class="small text-muted">Paid to Users</div>
                    </div>
                    <div class="hero-stat">
                        <div class="value text-gradient"><span data-count="{{ $stats['total_tasks'] }}">0</span></div>
                        <div class="small text-muted">Active Tasks</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <div class="position-relative text-center">
                    <div class="hero-orbs">
                        <div class="orb orb-1"></div>
                        <div class="orb orb-2"></div>
                        <div class="orb orb-3"></div>
                    </div>

                    <div class="card card-glass card-glass-hover p-4 mx-auto" style="max-width: 420px;">
                        <div class="balance-card text-start mb-3">
                            <div class="label mb-1">Total Balance</div>
                            <div class="amount">{{ setting('currency_symbol', '$') }}1,284.50</div>
                            <div class="d-flex justify-content-between small mt-3">
                                <span><i class="fa-solid fa-circle-check me-1"></i>8 tasks done today</span>
                                <span><i class="fa-solid fa-bolt me-1"></i>Streak 5</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2 text-start">
                            <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background: var(--sf-bg-soft);">
                                <span><i class="fa-brands fa-youtube text-danger me-2"></i>YouTube Subscribe</span>
                                <span class="badge bg-soft-success">+{{ setting('currency_symbol', '$') }}2.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background: var(--sf-bg-soft);">
                                <span><i class="fa-brands fa-instagram" style="color:#d946ef;" me-2"></i>Instagram Follow</span>
                                <span class="badge bg-soft-success">+{{ setting('currency_symbol', '$') }}1.50</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background: var(--sf-bg-soft);">
                                <span><i class="fa-brands fa-telegram text-info me-2"></i>Telegram Join</span>
                                <span class="badge bg-soft-success">+{{ setting('currency_symbol', '$') }}1.00</span>
                            </div>
                        </div>

                        <a href="{{ route('tasks.index') }}" class="btn btn-primary w-100 mt-3">
                            <i class="fa-solid fa-play me-1"></i> Complete a task
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ TRUST BAND ============ --}}
<section class="py-4">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3 reveal">
                <div class="card card-neumorphic py-3 px-2 h-100">
                    <i class="fa-solid fa-shield-halved text-gradient fs-4 mb-2"></i>
                    <div class="fw-700">Secure Payments</div>
                    <div class="small text-muted">Encrypted & protected</div>
                </div>
            </div>
            <div class="col-6 col-md-3 reveal">
                <div class="card card-neumorphic py-3 px-2 h-100">
                    <i class="fa-solid fa-bolt text-gradient fs-4 mb-2"></i>
                    <div class="fw-700">Instant Payouts</div>
                    <div class="small text-muted">UPI, bank & crypto</div>
                </div>
            </div>
            <div class="col-6 col-md-3 reveal">
                <div class="card card-neumorphic py-3 px-2 h-100">
                    <i class="fa-solid fa-headset text-gradient fs-4 mb-2"></i>
                    <div class="fw-700">24/7 Support</div>
                    <div class="small text-muted">We've got your back</div>
                </div>
            </div>
            <div class="col-6 col-md-3 reveal">
                <div class="card card-neumorphic py-3 px-2 h-100">
                    <i class="fa-solid fa-gift text-gradient fs-4 mb-2"></i>
                    <div class="fw-700">Daily Bonuses</div>
                    <div class="small text-muted">Check-in & rewards</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ HOW IT WORKS ============ --}}
<section class="py-5" id="how-it-works">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow"><i class="fa-solid fa-compass"></i> How It Works</span>
            <h2 class="section-title mt-2">Earning has never been easier</h2>
            <p class="text-muted mx-auto" style="max-width: 560px;">Four simple steps between you and your next payout.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card card-glass card-glass-hover p-4 h-100 text-center">
                    <span class="step-number mx-auto mb-3">1</span>
                    <h5 class="fw-700">Create account</h5>
                    <p class="text-muted small mb-0">Sign up free with email or mobile in under a minute.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card card-glass card-glass-hover p-4 h-100 text-center">
                    <span class="step-number mx-auto mb-3">2</span>
                    <h5 class="fw-700">Pick a task</h5>
                    <p class="text-muted small mb-0">Choose from YouTube, Instagram, Telegram, surveys & more.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card card-glass card-glass-hover p-4 h-100 text-center">
                    <span class="step-number mx-auto mb-3">3</span>
                    <h5 class="fw-700">Complete & submit</h5>
                    <p class="text-muted small mb-0">Follow instructions and submit proof for instant review.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card card-glass card-glass-hover p-4 h-100 text-center">
                    <span class="step-number mx-auto mb-3">4</span>
                    <h5 class="fw-700">Withdraw rewards</h5>
                    <p class="text-muted small mb-0">Cash out via UPI, Paytm, bank transfer, PayPal or USDT.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ CATEGORIES ============ --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 reveal">
            <div>
                <span class="section-eyebrow"><i class="fa-solid fa-layer-group"></i> Categories</span>
                <h2 class="section-title mt-2">Tasks for every platform</h2>
            </div>
            <a href="{{ route('tasks.index') }}" class="btn btn-soft d-none d-md-inline-flex">All tasks <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-3">
            @php
                $cats = [
                    ['icon' => 'fa-brands fa-youtube', 'cls' => 'yt', 'name' => 'YouTube', 'desc' => 'Subscribe, watch, like & comment'],
                    ['icon' => 'fa-brands fa-instagram', 'cls' => 'ig', 'name' => 'Instagram', 'desc' => 'Follow, like, comment & story views'],
                    ['icon' => 'fa-brands fa-telegram', 'cls' => 'tg', 'name' => 'Telegram', 'desc' => 'Join channels, groups & react'],
                    ['icon' => 'fa-brands fa-facebook-f', 'cls' => 'fb', 'name' => 'Facebook', 'desc' => 'Like pages, posts & share'],
                    ['icon' => 'fa-brands fa-tiktok', 'cls' => 'tt', 'name' => 'TikTok', 'desc' => 'Follow, like & watch videos'],
                    ['icon' => 'fa-brands fa-x-twitter', 'cls' => 'tw', 'name' => 'Twitter / X', 'desc' => 'Follow, like & retweet'],
                    ['icon' => 'fa-solid fa-globe', 'cls' => 'web', 'name' => 'Websites', 'desc' => 'Visit & click for rewards'],
                    ['icon' => 'fa-solid fa-mobile-screen-button', 'cls' => 'app', 'name' => 'App Install', 'desc' => 'Install & open apps'],
                    ['icon' => 'fa-solid fa-clipboard-question', 'cls' => 'survey', 'name' => 'Surveys', 'desc' => 'Answer & earn'],
                ];
            @endphp
            @foreach ($cats as $c)
                <div class="col-6 col-md-4 col-lg-4 reveal">
                    <div class="card card-glass card-glass-hover p-3 d-flex align-items-center gap-3 h-100 flex-row">
                        <span class="platform-icon {{ $c['cls'] }}"><i class="{{ $c['icon'] }}"></i></span>
                        <div>
                            <div class="fw-700">{{ $c['name'] }}</div>
                            <div class="small text-muted">{{ $c['desc'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ LATEST TASKS ============ --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 reveal">
            <div>
                <span class="section-eyebrow"><i class="fa-solid fa-bolt"></i> Latest Tasks</span>
                <h2 class="section-title mt-2">Fresh earning opportunities</h2>
            </div>
            <a href="{{ route('tasks.index') }}" class="btn btn-soft">View all <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-3">
            @forelse ($latestTasks as $task)
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="card task-card card-glass card-glass-hover p-3 h-100 d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <span class="task-icon" style="background: linear-gradient(135deg, {{ $task->category->color ?? '#6366f1' }}, #8b5cf6);">
                                <i class="{{ $task->category->icon ?? 'fa-solid fa-circle' }}"></i>
                            </span>
                            <span class="badge bg-soft-warning"><i class="fa-solid fa-clock me-1"></i>{{ $task->estimated_time }} min</span>
                        </div>
                        <h6 class="fw-700 mb-1">{{ \Illuminate\Support\Str::limit($task->title, 42) }}</h6>
                        <p class="small text-muted mb-2 flex-grow-1">{{ \Illuminate\Support\Str::limit($task->description ?? 'Complete this task and get rewarded.', 60) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="task-reward">{{ money($task->reward) }}</span>
                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-primary btn-sm">Start</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fa-solid fa-inbox"></i></div>
                        <h5>New tasks coming soon</h5>
                        <p class="text-muted">Check back shortly or join and get notified.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ TOP EARNERS ============ --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow"><i class="fa-solid fa-trophy"></i> Leaderboard</span>
            <h2 class="section-title mt-2">Our top earners this month</h2>
        </div>
        <div class="row g-3 justify-content-center">
            @foreach ($topEarners->take(5) as $i => $earner)
                <div class="col-md-6 col-lg-2 reveal">
                    <div class="card card-glass card-glass-hover p-4 text-center h-100 {{ $i === 0 ? 'border-warning' : '' }}">
                        <span class="rank-medal {{ $i === 0 ? 'rank-1' : ($i === 1 ? 'rank-2' : ($i === 2 ? 'rank-3' : 'rank-n')) }} mx-auto mb-3">{{ $i + 1 }}</span>
                        <img src="{{ $earner->avatar_url }}" class="avatar avatar-lg mx-auto mb-2" alt="{{ $earner->name }}">
                        <h6 class="fw-700 mb-0 text-truncate">{{ $earner->name }}</h6>
                        <div class="small text-muted">{{ $earner->tasks_completed }} tasks</div>
                        <div class="text-gradient fw-800 mt-2">{{ money($earner->total_earned) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ REFERRAL ============ --}}
<section class="py-5" id="referrals">
    <div class="container">
        <div class="card bg-gradient text-white border-0 rounded-4 p-4 p-md-5 position-relative overflow-hidden reveal">
            <div class="position-relative">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="badge bg-white bg-opacity-25 mb-3"><i class="fa-solid fa-user-group me-1"></i> Referral Program</span>
                        <h2 class="fw-800 mb-3">Earn up to <span class="text-warning">{{ $referralLevels[0]['percent'] }}%</span> for every friend you bring</h2>
                        <p class="opacity-75 mb-4">Share your unique link, earn instant signup bonuses, and collect commission every time your referrals complete tasks — up to 3 levels deep.</p>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($referralLevels as $lvl)
                                <div class="card bg-white bg-opacity-10 border-0 px-3 py-2">
                                    <div class="small opacity-75">{{ $lvl['level'] }}</div>
                                    <div class="fw-800 fs-5">{{ $lvl['percent'] }}%</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <div class="card bg-white bg-opacity-10 border-0 p-4 mx-auto" style="max-width: 360px;">
                            <i class="fa-solid fa-qrcode fs-1 mb-3 opacity-75"></i>
                            <h5 class="fw-700">Ready to invite friends?</h5>
                            <p class="small opacity-75 mb-3">Get your personal referral link after registering.</p>
                            <a href="{{ route('register') }}" class="btn btn-light">Claim your link <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow"><i class="fa-solid fa-comments"></i> Testimonials</span>
            <h2 class="section-title mt-2">Loved by thousands of earners</h2>
        </div>
        <div class="row g-3">
            @php
                $testimonials = [
                    ['name' => 'Priya M.', 'role' => 'Student', 'stars' => 5, 'text' => 'I earn my monthly pocket money here. The YouTube and Instagram tasks are super easy and payouts to my UPI are always on time!'],
                    ['name' => 'Rohit K.', 'role' => 'Freelancer', 'stars' => 5, 'text' => 'Best micro-task site I have tried. The spin wheel and daily check-ins are a nice bonus on top of task earnings.'],
                    ['name' => 'Ananya S.', 'role' => 'Homemaker', 'stars' => 4, 'text' => 'Very simple to use even on my phone. Referral earnings have become a steady side income for our family.'],
                    ['name' => 'Vikram T.', 'role' => 'College Student', 'stars' => 5, 'text' => 'Tasks are verified fast and the dashboard looks amazing. Withdrew via PhonePe in just a few minutes after approval.'],
                ];
            @endphp
            @foreach ($testimonials as $t)
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="card card-neumorphic p-4 h-100">
                        <div class="text-warning mb-3">
                            @for ($s = 1; $s <= 5; $s++)
                                <i class="fa-solid fa-star {{ $s <= $t['stars'] ? '' : 'opacity-25' }}"></i>
                            @endfor
                        </div>
                        <p class="text-muted small flex-grow-1">"{{ $t['text'] }}"</p>
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://api.dicebear.com/7.x/initials/svg?seed={{ urlencode($t['name']) }}" class="avatar avatar-sm" alt="{{ $t['name'] }}">
                            <div class="lh-sm">
                                <div class="fw-700">{{ $t['name'] }}</div>
                                <div class="small text-muted">{{ $t['role'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="py-5" id="faq">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow"><i class="fa-solid fa-circle-question"></i> FAQ</span>
            <h2 class="section-title mt-2">Frequently asked questions</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8 reveal">
                <div class="accordion" id="faqAccordion">
                    @php
                        $faqs = [
                            ['q' => 'Is SAFA really free to join?', 'a' => 'Yes! Creating an account is completely free. You can start earning immediately with no deposits required.'],
                            ['q' => 'How much can I earn per task?', 'a' => 'Rewards vary by task complexity and platform, typically from a fraction of a dollar to several dollars per task. Easy tasks like follows and likes pay small amounts, while surveys and app installs pay more.'],
                            ['q' => 'How do I withdraw my earnings?', 'a' => 'Go to your Wallet, choose a withdrawal method (UPI, Paytm, PhonePe, Google Pay, Bank Transfer, PayPal, Binance Pay or USDT), enter the details and submit. Withdrawals are processed after admin approval.'],
                            ['q' => 'How long does task verification take?', 'a' => 'Most submissions are reviewed within a few hours. You can track the status of every submission in "My Submissions".'],
                            ['q' => 'Can I refer my friends?', 'a' => 'Absolutely! Share your personal referral link. You earn a signup bonus instantly and a commission on every task your referrals complete — up to 3 levels deep.'],
                            ['q' => 'Is my personal information safe?', 'a' => 'Your data is encrypted and protected with the latest security practices. We never share your information with third parties.'],
                        ];
                    @endphp
                    @foreach ($faqs as $i => $faq)
                        <div class="card card-glass mb-2 p-0 border-0">
                            <button class="btn w-100 text-start d-flex justify-content-between align-items-center p-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                                <span class="fw-700">{{ $faq['q'] }}</span>
                                <i class="fa-solid fa-chevron-down text-gradient"></i>
                            </button>
                            <div id="faq{{ $i }}" class="collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                                <div class="p-3 pt-0 text-muted">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ MOBILE APP ============ --}}
<section class="py-5">
    <div class="container">
        <div class="card bg-gradient text-white border-0 rounded-4 overflow-hidden reveal">
            <div class="row align-items-center g-4 p-4 p-md-5">
                <div class="col-lg-7">
                    <span class="badge bg-white bg-opacity-25 mb-3"><i class="fa-solid fa-mobile-screen-button me-1"></i> Mobile App</span>
                    <h2 class="fw-800 mb-3">Earn on the go with the SAFA app</h2>
                    <p class="opacity-75 mb-4">Get push notifications for new tasks, one-tap check-ins and faster task completion — all from your pocket.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-dark btn-lg"><i class="fa-brands fa-apple me-2"></i>App Store</a>
                        <a href="#" class="btn btn-light btn-lg"><i class="fa-brands fa-google-play me-2"></i>Google Play</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center d-none d-lg-block">
                    <i class="fa-solid fa-mobile-screen-button opacity-75" style="font-size: 7rem;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="py-5">
    <div class="container text-center reveal">
        <h2 class="section-title mb-3">Ready to start earning?</h2>
        <p class="text-muted mx-auto mb-4" style="max-width: 520px;">Join {{ setting('site_name', 'SAFA') }} today — it's free, fast and fun.</p>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5"><i class="fa-solid fa-rocket me-2"></i>Create Free Account</a>
            <a href="{{ route('login') }}" class="btn btn-outline btn-lg px-5">Log In</a>
        </div>
    </div>
</section>

@endsection
