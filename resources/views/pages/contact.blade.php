@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="display-5 fw-bold text-center mb-3">Get In Touch</h1>
        <p class="lead text-center text-muted">We'd love to hear from you</p>
    </div>
</div>

<div class="row g-5">
    <div class="col-lg-5">
        <div class="card card-modern border-0 shadow-sm p-4 h-100">
            <h4 class="fw-bold mb-4">Contact Information</h4>

            <div class="mb-4">
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="fas fa-map-marker-alt text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Address</h6>
                        <p class="text-muted mb-0">123 Main Street<br>Phnom Penh, Cambodia</p>
                    </div>
                </div>

                <div class="d-flex align-items-start mb-3">
                    <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="fas fa-phone text-success"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Phone</h6>
                        <p class="text-muted mb-0">+855 12 345 678</p>
                    </div>
                </div>

                <div class="d-flex align-items-start mb-3">
                    <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="fas fa-envelope text-info"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Email</h6>
                        <p class="text-muted mb-0">info@phoneminishop.com</p>
                    </div>
                </div>

                <div class="d-flex align-items-start">
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="fas fa-clock text-warning"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Business Hours</h6>
                        <p class="text-muted mb-0">Mon - Sat: 9:00 AM - 6:00 PM<br>Sunday: Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-modern border-0 shadow-sm p-4">
            <h4 class="fw-bold mb-4">Send Us a Message</h4>

            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" id="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" style="border-radius: 10px;" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email *</label>
                        <input type="email" name="email" id="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" style="border-radius: 10px;" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="subject" class="form-label fw-semibold">Subject *</label>
                        <input type="text" name="subject" id="subject" class="form-control form-control-lg @error('subject') is-invalid @enderror"
                               value="{{ old('subject') }}" style="border-radius: 10px;" required>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="message" class="form-label fw-semibold">Message *</label>
                        <textarea name="message" id="message" rows="6" class="form-control form-control-lg @error('message') is-invalid @enderror"
                                  style="border-radius: 10px;" required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary-modern btn-modern btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
