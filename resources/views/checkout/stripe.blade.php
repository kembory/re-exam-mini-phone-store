@extends('layouts.app')

@section('title', 'Payment')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-modern border-0 shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="fas fa-lock text-success mb-3" style="font-size: 3rem;"></i>
                    <h3 class="fw-bold mb-2">Secure Payment</h3>
                    <p class="text-muted">Enter your card details to complete purchase</p>
                </div>

                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Amount to pay:</strong> ${{ number_format($total, 2) }}
                </div>

                <form id="payment-form">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-credit-card me-1"></i>Card Information
                        </label>
                        <div id="card-element" class="form-control" style="height: 40px; padding-top: 10px; border-radius: 10px;"></div>
                        <div id="card-errors" class="text-danger mt-2" role="alert"></div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" id="submit-button" class="btn btn-accent btn-modern btn-lg">
                            <span id="button-text">
                                <i class="fas fa-lock me-2"></i>Pay ${{ number_format($total, 2) }}
                            </span>
                            <span id="spinner" class="d-none">
                                <i class="fas fa-spinner fa-spin"></i> Processing...
                            </span>
                        </button>
                        <a href="{{ route('checkout.index') }}" class="btn btn-outline-secondary btn-modern">
                            <i class="fas fa-arrow-left me-2"></i>Back to Checkout
                        </a>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>
                        Your payment is secured with 256-bit SSL encryption
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('{{ env('STRIPE_KEY') }}');
    const elements = stripe.elements();

    const cardElement = elements.create('card', {
        style: {
            base: {
                fontSize: '16px',
                color: '#32325d',
                fontFamily: '"Inter", sans-serif',
                '::placeholder': {
                    color: '#aab7c4'
                }
            },
            invalid: {
                color: '#fa755a',
                iconColor: '#fa755a'
            }
        }
    });

    cardElement.mount('#card-element');

    cardElement.on('change', function(event) {
        const displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');
    const buttonText = document.getElementById('button-text');
    const spinner = document.getElementById('spinner');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        submitButton.disabled = true;
        buttonText.classList.add('d-none');
        spinner.classList.remove('d-none');

        const {paymentMethod, error} = await stripe.createPaymentMethod({
            type: 'card',
            card: cardElement,
        });

        if (error) {
            document.getElementById('card-errors').textContent = error.message;
            submitButton.disabled = false;
            buttonText.classList.remove('d-none');
            spinner.classList.add('d-none');
        } else {
            // Send paymentMethod.id to server
            fetch('{{ route("stripe.payment") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    payment_method_id: paymentMethod.id
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '/order/confirm/' + data.order_id;
                } else {
                    document.getElementById('card-errors').textContent = data.message;
                    submitButton.disabled = false;
                    buttonText.classList.remove('d-none');
                    spinner.classList.add('d-none');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                submitButton.disabled = false;
                buttonText.classList.remove('d-none');
                spinner.classList.add('d-none');
            });
        }
    });
</script>
@endsection
