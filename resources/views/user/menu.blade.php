@extends('layouts.app')

@section('title', 'Menu Makanan - Vending Food')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">🍔 Menu Makanan</h1>
            <p class="text-muted">Pilih makanan favorit Anda</p>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="search-container">
        <form action="{{ route('menu.index') }}" method="GET" class="search-form">
            <div class="search-input-wrapper">
                <span class="search-icon">🔍</span>
                <input type="text" name="search" class="form-control search-input" 
                    placeholder="Cari makanan..." value="{{ $search ?? '' }}" autocomplete="off">
                @if($search)
                    <a href="{{ route('menu.index') }}" class="search-clear">✕</a>
                @endif
            </div>
            <button type="submit" class="btn btn-primary search-btn">Cari</button>
        </form>
        @if($search)
            <p class="search-result text-muted">
                Hasil pencarian untuk "<strong>{{ $search }}</strong>" - {{ $foods->count() }} makanan ditemukan
            </p>
        @endif
    </div>

    @if($foods->isEmpty())
        <div class="card text-center empty-state">
            <div class="empty-icon">🍽️</div>
            <h2>Tidak Ada Makanan Tersedia</h2>
            <p class="text-muted">Mohon maaf, saat ini tidak ada makanan yang tersedia.</p>
        </div>
    @else

        @auth
            {{-- Authenticated User - Can Order --}}
            <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                @csrf

                <div class="food-grid">
                    @foreach($foods as $food)
                        <div class="food-card" data-price="{{ $food->price }}">
                            @if($food->image)
                                <img src="{{ asset($food->image) }}" alt="{{ $food->name }}" class="food-image">
                            @else
                                <div class="food-image food-placeholder">🍔</div>
                            @endif

                            <div class="food-content">
                                <h3 class="food-name">{{ $food->name }}</h3>

                                <div class="food-meta">
                                    <span class="food-price">Rp {{ number_format($food->price, 0, ',', '.') }}</span>
                                    <span class="badge {{ $food->stock > 5 ? 'badge-success' : 'badge-warning' }}">
                                        Stok: {{ $food->stock }}
                                    </span>
                                </div>

                                <div class="qty-controls">
                                    <button type="button" class="btn btn-secondary qty-btn" data-action="decrease"
                                        data-food-id="{{ $food->id }}">−</button>
                                    <input type="number" name="items[{{ $loop->index }}][quantity]" class="form-control qty-input"
                                        value="0" min="0" max="{{ $food->stock }}" data-food-id="{{ $food->id }}">
                                    <button type="button" class="btn btn-secondary qty-btn" data-action="increase"
                                        data-food-id="{{ $food->id }}" data-max="{{ $food->stock }}">+</button>
                                    <input type="hidden" name="items[{{ $loop->index }}][food_id]" value="{{ $food->id }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Fixed bottom order summary -->
                <div id="orderSummary" class="order-bar">
                    <div class="order-bar-content">
                        <div class="order-info">
                            <span id="totalItems" class="text-muted">0 item</span>
                            <span class="order-total">
                                Rp <span id="totalPrice">0</span>
                            </span>
                        </div>
                        <button type="submit" class="btn btn-success order-btn">
                            🛒 Pesan Sekarang
                        </button>
                    </div>
                </div>
            </form>
        @else
            {{-- Guest User - View Only --}}
            <div class="food-grid">
                @foreach($foods as $food)
                    <div class="food-card">
                        @if($food->image)
                            <img src="{{ asset($food->image) }}" alt="{{ $food->name }}" class="food-image">
                        @else
                            <div class="food-image food-placeholder">🍔</div>
                        @endif

                        <div class="food-content">
                            <h3 class="food-name">{{ $food->name }}</h3>

                            <div class="food-meta">
                                <span class="food-price">Rp {{ number_format($food->price, 0, ',', '.') }}</span>
                                <span class="badge {{ $food->stock > 5 ? 'badge-success' : 'badge-warning' }}">
                                    Stok: {{ $food->stock }}
                                </span>
                            </div>

                            <a href="{{ route('register') }}" class="btn btn-primary guest-order-btn">
                                Daftar untuk Pesan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Guest CTA Banner -->
            <div class="guest-cta">
                <div class="guest-cta-content">
                    <div>
                        <strong>Mau pesan makanan?</strong>
                        <span class="text-muted">Daftar gratis untuk mulai memesan</span>
                    </div>
                    <div class="guest-cta-buttons">
                        <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar Gratis</a>
                    </div>
                </div>
            </div>
        @endauth

    @endif

    @push('styles')
        <style>
            .page-header {
                margin-bottom: 1rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            /* Search Styles */
            .search-container {
                margin-bottom: 1.5rem;
            }

            .search-form {
                display: flex;
                gap: 0.5rem;
                align-items: center;
            }

            .search-input-wrapper {
                position: relative;
                flex: 1;
                max-width: 400px;
            }

            .search-icon {
                position: absolute;
                left: 1rem;
                top: 50%;
                transform: translateY(-50%);
                font-size: 1rem;
            }

            .search-input {
                padding-left: 2.75rem !important;
                padding-right: 2.5rem !important;
            }

            .search-clear {
                position: absolute;
                right: 0.75rem;
                top: 50%;
                transform: translateY(-50%);
                color: #94a3b8;
                text-decoration: none;
                font-size: 0.875rem;
                padding: 0.25rem;
            }

            .search-clear:hover {
                color: #64748b;
            }

            .search-btn {
                white-space: nowrap;
            }

            .search-result {
                margin-top: 0.75rem;
                font-size: 0.9rem;
            }

            @media (max-width: 576px) {
                .search-form {
                    flex-direction: column;
                    align-items: stretch;
                }

                .search-input-wrapper {
                    max-width: 100%;
                }

                .search-btn {
                    width: 100%;
                }
            }

            .empty-state {
                padding: 4rem 2rem;
            }

            .empty-icon {
                font-size: 4rem;
                margin-bottom: 1rem;
            }

            .empty-state h2 {
                font-size: 1.5rem;
                font-weight: 600;
                color: #0f172a;
                margin-bottom: 0.5rem;
            }

            .food-grid {
                margin-bottom: 6rem;
            }

            .food-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 4rem;
                background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            }

            .food-meta {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1rem;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .qty-controls {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .qty-btn {
                padding: 0.5rem 0.875rem;
                font-size: 1rem;
                min-width: 40px;
            }

            .qty-input {
                width: 60px;
                text-align: center;
                padding: 0.5rem;
            }

            .order-bar {
                display: none;
            }

            .order-bar-content {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
            }

            .order-info {
                display: flex;
                align-items: center;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .order-total {
                font-size: 1.5rem;
                font-weight: 700;
                color: #0f172a;
            }

            .order-btn {
                font-size: 1rem;
                padding: 0.875rem 2rem;
                white-space: nowrap;
            }

            .guest-order-btn {
                width: 100%;
                justify-content: center;
            }

            .guest-cta {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: #ffffff;
                border-top: 1px solid #e2e8f0;
                padding: 1rem 2rem;
                box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
                z-index: 100;
            }

            .guest-cta-content {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .guest-cta-buttons {
                display: flex;
                gap: 0.5rem;
            }

            /* Mobile Responsive */
            @media (max-width: 768px) {
                .page-header {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .page-title {
                    font-size: 1.5rem;
                }

                .food-grid {
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }

                .food-image {
                    height: 200px;
                }

                .order-bar-content {
                    flex-direction: column;
                    text-align: center;
                }

                .order-btn {
                    width: 100%;
                }

                .guest-cta-content {
                    flex-direction: column;
                    text-align: center;
                }

                .guest-cta-buttons {
                    width: 100%;
                }

                .guest-cta-buttons .btn {
                    flex: 1;
                }
            }

            /* Tablet */
            @media (min-width: 769px) and (max-width: 1024px) {
                .food-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }
        </style>
    @endpush

    @auth
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const form = document.getElementById('orderForm');
                    const orderSummary = document.getElementById('orderSummary');
                    const totalItemsEl = document.getElementById('totalItems');
                    const totalPriceEl = document.getElementById('totalPrice');

                    function formatNumber(num) {
                        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    }

                    function updateSummary() {
                        let totalItems = 0;
                        let totalPrice = 0;

                        document.querySelectorAll('.qty-input').forEach(input => {
                            const qty = parseInt(input.value) || 0;
                            if (qty > 0) {
                                const card = input.closest('.food-card');
                                const price = parseInt(card.dataset.price);
                                totalItems += qty;
                                totalPrice += qty * price;
                            }
                        });

                        totalItemsEl.textContent = totalItems + ' item';
                        totalPriceEl.textContent = formatNumber(totalPrice);
                        orderSummary.style.display = totalItems > 0 ? 'block' : 'none';
                    }

                    document.querySelectorAll('.qty-btn').forEach(btn => {
                        btn.addEventListener('click', function () {
                            const foodId = this.dataset.foodId;
                            const input = document.querySelector(`.qty-input[data-food-id="${foodId}"]`);
                            const action = this.dataset.action;
                            const max = parseInt(this.dataset.max) || parseInt(input.max);
                            let value = parseInt(input.value) || 0;

                            if (action === 'increase' && value < max) {
                                value++;
                            } else if (action === 'decrease' && value > 0) {
                                value--;
                            }

                            input.value = value;
                            updateSummary();
                        });
                    });

                    document.querySelectorAll('.qty-input').forEach(input => {
                        input.addEventListener('change', updateSummary);
                    });

                    form.addEventListener('submit', function (e) {
                        const items = [];
                        document.querySelectorAll('.qty-input').forEach((input, index) => {
                            const qty = parseInt(input.value) || 0;
                            if (qty > 0) {
                                const foodId = document.querySelector(`input[name="items[${index}][food_id]"]`).value;
                                items.push({ food_id: foodId, quantity: qty });
                            }
                        });

                        if (items.length === 0) {
                            e.preventDefault();
                            alert('Pilih minimal 1 makanan untuk memesan');
                            return;
                        }

                        const hiddenContainer = document.createElement('div');
                        items.forEach((item, i) => {
                            hiddenContainer.innerHTML += `
                            <input type="hidden" name="items[${i}][food_id]" value="${item.food_id}">
                            <input type="hidden" name="items[${i}][quantity]" value="${item.quantity}">
                        `;
                        });

                        form.querySelectorAll('[name^="items"]').forEach(el => el.remove());
                        form.appendChild(hiddenContainer);
                    });
                });
            </script>
        @endpush
    @endauth
@endsection