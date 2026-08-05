@extends('layouts.app')

@section('title', 'Contact Us - ' . setting('site_name', 'SAFA'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow"><i class="fa-solid fa-headset"></i> Contact</span>
            <h1 class="section-title mt-2">We're here to help</h1>
            <p class="text-muted">Questions, feedback or issues? Drop us a message.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4">
                <div class="d-grid gap-3">
                    @if (setting('support_email'))
                        <div class="card card-neumorphic p-4 d-flex align-items-center gap-3 flex-row">
                            <i class="fa-solid fa-envelope text-gradient fs-3"></i>
                            <div>
                                <div class="small text-muted">Email</div>
                                <a class="fw-700" href="mailto:{{ setting('support_email') }}">{{ setting('support_email') }}</a>
                            </div>
                        </div>
                    @endif
                    @if (setting('support_phone'))
                        <div class="card card-neumorphic p-4 d-flex align-items-center gap-3 flex-row">
                            <i class="fa-solid fa-phone text-gradient fs-3"></i>
                            <div>
                                <div class="small text-muted">Phone</div>
                                <a class="fw-700" href="tel:{{ setting('support_phone') }}">{{ setting('support_phone') }}</a>
                            </div>
                        </div>
                    @endif
                    @if (setting('social_telegram'))
                        <div class="card card-neumorphic p-4 d-flex align-items-center gap-3 flex-row">
                            <i class="fa-brands fa-telegram text-gradient fs-3"></i>
                            <div>
                                <div class="small text-muted">Telegram</div>
                                <a class="fw-700" href="{{ setting('social_telegram') }}" target="_blank" rel="noopener">Join our channel</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card card-glass p-4 p-md-5">
                    @if (session('contact_sent'))
                        <div class="alert alert-success">Thanks! Your message has been received.</div>
                    @endif
                    <form method="POST" action="{{ route('contact') }}">
                        @csrf
                        <div class="d-grid gap-3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Subject</label>
                                <select class="form-select" name="subject">
                                    <option>General Question</option>
                                    <option>Task & Earnings</option>
                                    <option>Withdrawal Support</option>
                                    <option>Deposit Support</option>
                                    <option>Report a Problem</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Message</label>
                                <textarea class="form-control" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary py-3">Send Message <i class="fa-solid fa-paper-plane ms-1"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
