@extends('layouts.app')

@section('title', 'Checkout - ' . $event->title)

@section('content')
    <div class="container py-5">
        <div class="row g-5">

            {{-- COLUNA DA ESQUERDA --}}
            <div class="col-md-7 col-lg-8">
                <h4 class="mb-3 fw-bold">Checkout</h4>

                <form action="{{ route('events.purchase', $event->id) }}" method="POST" id="checkout-form">
                    @csrf

                    <div class="card shadow-sm border-0 rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="mb-4">Escolhe o método de pagamento</h5>

                            <div class="d-grid gap-3">
                                {{-- Opção Cartão --}}
                                <label class="payment-option card p-3 border-2 cursor-pointer selected-method"
                                    id="label-cc">
                                    <div class="d-flex align-items-center">
                                        <input type="radio" name="payment_method" value="credit_card"
                                            class="form-check-input me-3" checked>
                                        <div>
                                            <h6 class="mb-0 fw-bold"><i class="bi bi-credit-card-2-front me-2"></i>Cartão de
                                                Crédito</h6>
                                            <small class="text-muted">Visa, Mastercard, American Express</small>
                                        </div>
                                    </div>
                                    {{-- Detalhes --}}
                                    <div class="payment-details mt-3 ps-4" id="details-cc">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <input type="text" name="card_number" class="form-control bg-light"
                                                    placeholder="Número do Cartão" required>
                                            </div>
                                            <div class="col-6">
                                                <input type="text" name="card_expiry" class="form-control bg-light"
                                                    placeholder="MM/YY" required>
                                            </div>
                                            <div class="col-6">
                                                <input type="text" name="card_cvc" class="form-control bg-light"
                                                    placeholder="CVC" required>
                                            </div>
                                        </div>
                                    </div>
                                </label>

                                {{-- Opção MBWAY --}}
                                <label class="payment-option card p-3 border-2 cursor-pointer" id="label-mbway">
                                    <div class="d-flex align-items-center">
                                        <input type="radio" name="payment_method" value="mbway"
                                            class="form-check-input me-3">
                                        <div>
                                            <h6 class="mb-0 fw-bold"><i class="bi bi-phone me-2"></i>MBWAY</h6>
                                            <small class="text-muted">Paga com o teu telemóvel</small>
                                        </div>
                                    </div>
                                    <div class="payment-details mt-3 ps-4 d-none" id="details-mbway">
                                        <input type="tel" name="mbway_phone" class="form-control bg-light"
                                            placeholder="Nº de Telemóvel (+351)" required>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('events.show', $event->id) }}" class="text-decoration-none text-muted">
                            <i class="bi bi-arrow-left me-1"></i> Cancelar e Voltar
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow fw-bold">
                            Pagar <span id="pay-btn-amount">{{ number_format($event->price, 2) }}</span> €
                        </button>
                    </div>
                </form>
            </div>

            {{-- COLUNA DA DIREITA --}}
            <div class="col-md-5 col-lg-4">
                <div class="position-sticky" style="top: 2rem;">
                    <h4 class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-primary">Resumo</span>
                    </h4>
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ $event->image_path ? asset('storage/' . $event->image_path) : 'https://placehold.co/600x200' }}"
                            class="card-img-top" style="height: 150px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="my-0 fw-bold">{{ $event->title }}</h6>
                            <small class="text-muted">{{ $event->start_date->format('d M Y, H:i') }}</small>

                            <hr class="my-3">

                            <div class="d-flex justify-content-between mb-2">
                                <span>Bilhete Normal</span>
                                <strong>{{ number_format($event->price, 2) }} €</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-muted small">
                                <span>Taxas de processamento</span>
                                <span>0.00 €</span>
                            </div>
                        </div>
                        <div class="card-footer bg-light p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Total</span>
                                <span class="h4 mb-0 fw-bold text-primary">{{ number_format($event->price, 2) }} €</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/checkout.js') }}"></script>
@endpush