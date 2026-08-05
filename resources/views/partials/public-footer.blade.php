<footer class="footer-safa mt-auto">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4">
                <a class="brand mb-3" href="{{ route('home') }}">
                    <span class="brand-logo">S</span>
                    <span>
                        {{ setting('site_name', 'SAFA') }}
                        <small>Earn & Grow</small>
                    </span>
                </a>
                <p class="text-muted mt-3 mb-3">{{ setting('site_tagline', 'Complete simple online tasks and earn real rewards. Instant withdrawals, daily bonuses and a rewarding referral program.') }}</p>
                <div class="d-flex gap-2">
                    @if (setting('social_facebook'))
                        <a class="btn btn-icon btn-outline" href="{{ setting('social_facebook') }}" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
                    @endif
                    @if (setting('social_instagram'))
                        <a class="btn btn-icon btn-outline" href="{{ setting('social_instagram') }}" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a>
                    @endif
                    @if (setting('social_telegram'))
                        <a class="btn btn-icon btn-outline" href="{{ setting('social_telegram') }}" target="_blank" rel="noopener"><i class="fa-brands fa-telegram"></i></a>
                    @endif
                    @if (setting('social_twitter'))
                        <a class="btn btn-icon btn-outline" href="{{ setting('social_twitter') }}" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a>
                    @endif
                    @if (setting('social_youtube'))
                        <a class="btn btn-icon btn-outline" href="{{ setting('social_youtube') }}" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i></a>
                    @endif
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="fw-bold mb-3">Platform</h6>
                <ul class="list-unstyled d-grid gap-2">
                    <li><a href="{{ route('tasks.index') }}">Browse Tasks</a></li>
                    <li><a href="{{ route('leaderboard') }}">Leaderboard</a></li>
                    <li><a href="{{ route('register') }}">Start Earning</a></li>
                    <li><a href="{{ route('home') }}#referrals">Referral Program</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="fw-bold mb-3">Support</h6>
                <ul class="list-unstyled d-grid gap-2">
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('home') }}#faq">FAQ</a></li>
                    <li><a href="{{ route('home') }}#how-it-works">How It Works</a></li>
                    @php($terms = \App\Models\CmsPage::where('status', true)->get())
                    @foreach ($terms as $pg)
                        <li><a href="{{ route('cms.page', $pg->slug) }}">{{ $pg->title }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-4">
                <h6 class="fw-bold mb-3">Stay in the loop</h6>
                <p class="text-muted small">New tasks drop every day. Follow us to never miss a reward.</p>
                <div class="text-muted small d-grid gap-2">
                    @if (setting('support_email'))
                        <span><i class="fa-solid fa-envelope me-2"></i>{{ setting('support_email') }}</span>
                    @endif
                    @if (setting('support_phone'))
                        <span><i class="fa-solid fa-phone me-2"></i>{{ setting('support_phone') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-top pt-3 d-flex flex-wrap justify-content-between gap-2 text-muted small" style="border-color: var(--sf-border) !important;">
            <span>&copy; {{ date('Y') }} {{ setting('site_name', 'SAFA') }}. All rights reserved.</span>
            <span>Made with <i class="fa-solid fa-heart text-danger"></i> for hard-working earners.</span>
        </div>
    </div>
</footer>
