@extends('layouts.app')

@section('title', 'Dummy Payment Checkout - JobsGet')

@section('content')
    <div class="mb-3">
        <a href="{{ route('hr.subscription.plans') }}" class="text-decoration-none text-brand">
            <i class="bi bi-arrow-left me-1"></i>Back to Plans
        </a>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-5">
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <span class="badge bg-info-subtle text-info-emphasis mb-2">Order Summary</span>
                    <h4 class="fw-bold mb-1">{{ $plan->name }}</h4>
                    <p class="text-muted small mb-3">{{ $plan->description }}</p>

                    <ul class="list-group list-group-flush mb-3 small">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Job Post Limit</span>
                            <strong>{{ $plan->job_limit }} jobs</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Validity</span>
                            <strong>{{ $plan->duration_days }} days</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Total Payable</span>
                            <strong class="fs-5 text-brand">&#8377;{{ number_format($plan->price, 2) }}</strong>
                        </li>
                    </ul>

                    <div class="alert alert-warning small mb-0">
                        <i class="bi bi-shield-check me-1"></i>
                        <strong>Dummy Payment Mode:</strong> This is a simulated checkout for demo testing. No real money is charged.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Select Dummy Payment Method</h4>
                    <p class="text-muted small mb-4">Complete this dummy payment to activate your plan and post jobs.</p>

                    <form action="{{ route('hr.subscription.purchase', $plan) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                            <div class="d-flex flex-column gap-2">
                                @foreach($paymentMethods as $method)
                                    <div class="form-check border rounded p-3">
                                        <input
                                            class="form-check-input ms-0 me-2"
                                            type="radio"
                                            name="payment_method"
                                            id="pm_{{ $loop->index }}"
                                            value="{{ $method }}"
                                            @checked(old('payment_method', 'Dummy Card') === $method)
                                        >
                                        <label class="form-check-label fw-semibold" for="pm_{{ $loop->index }}">
                                            @if($method === 'Dummy Card')
                                                <i class="bi bi-credit-card me-1 text-brand"></i>Credit / Debit Card (Dummy)
                                            @elseif($method === 'Dummy UPI')
                                                <i class="bi bi-qr-code me-1 text-brand"></i>UPI Payment (Dummy)
                                            @else
                                                <i class="bi bi-bank me-1 text-brand"></i>Net Banking (Dummy)
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('payment_method')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Dummy Card Fields --}}
                        <div id="cardFields" class="payment-section">
                            <div class="mb-3">
                                <label for="card_number" class="form-label fw-semibold">Dummy Card Number</label>
                                <input
                                    type="text"
                                    id="card_number"
                                    name="card_number"
                                    class="form-control @error('card_number') is-invalid @enderror"
                                    value="{{ old('card_number', '4242 4242 4242 4242') }}"
                                    placeholder="4242 4242 4242 4242"
                                >
                                @error('card_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label for="card_expiry" class="form-label fw-semibold">Expiry (MM/YY)</label>
                                    <input
                                        type="text"
                                        id="card_expiry"
                                        name="card_expiry"
                                        class="form-control @error('card_expiry') is-invalid @enderror"
                                        value="{{ old('card_expiry', '12/28') }}"
                                        placeholder="12/28"
                                    >
                                    @error('card_expiry')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label for="card_cvv" class="form-label fw-semibold">Dummy CVV</label>
                                    <input
                                        type="text"
                                        id="card_cvv"
                                        name="card_cvv"
                                        class="form-control @error('card_cvv') is-invalid @enderror"
                                        value="{{ old('card_cvv', '123') }}"
                                        placeholder="123"
                                    >
                                    @error('card_cvv')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Dummy UPI Fields --}}
                        <div id="upiFields" class="payment-section d-none">
                            <div class="mb-3">
                                <label for="upi_id" class="form-label fw-semibold">Dummy UPI ID</label>
                                <input
                                    type="text"
                                    id="upi_id"
                                    name="upi_id"
                                    class="form-control @error('upi_id') is-invalid @enderror"
                                    value="{{ old('upi_id', 'technova@okaxis') }}"
                                    placeholder="company@upi"
                                >
                                @error('upi_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Dummy NetBanking Fields --}}
                        <div id="netbankingFields" class="payment-section d-none">
                            <div class="mb-3">
                                <label for="bank_name" class="form-label fw-semibold">Select Demo Bank</label>
                                <select id="bank_name" name="bank_name" class="form-select @error('bank_name') is-invalid @enderror">
                                    <option value="HDFC Demo Bank" @selected(old('bank_name') === 'HDFC Demo Bank')>HDFC Demo Bank</option>
                                    <option value="SBI Demo Bank" @selected(old('bank_name') === 'SBI Demo Bank')>SBI Demo Bank</option>
                                    <option value="ICICI Demo Bank" @selected(old('bank_name') === 'ICICI Demo Bank')>ICICI Demo Bank</option>
                                    <option value="Axis Demo Bank" @selected(old('bank_name') === 'Axis Demo Bank')>Axis Demo Bank</option>
                                </select>
                                @error('bank_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                <i class="bi bi-lock-fill me-1"></i>Pay &#8377;{{ number_format($plan->price, 0) }} (Dummy) &amp; Activate
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const radios = document.querySelectorAll('input[name="payment_method"]');
            const cardFields = document.getElementById('cardFields');
            const upiFields = document.getElementById('upiFields');
            const netbankingFields = document.getElementById('netbankingFields');

            function togglePaymentFields() {
                const selected = document.querySelector('input[name="payment_method"]:checked')?.value;
                cardFields.classList.toggle('d-none', selected !== 'Dummy Card');
                upiFields.classList.toggle('d-none', selected !== 'Dummy UPI');
                netbankingFields.classList.toggle('d-none', selected !== 'Dummy NetBanking');
            }

            radios.forEach(r => r.addEventListener('change', togglePaymentFields));
            togglePaymentFields();
        })();
    </script>
@endpush
