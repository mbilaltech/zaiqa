@extends('layouts.app')

@section('title', 'Point of Sale')

@section('styles')
<style>
    .category-scroll {
        display: flex;
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 10px;
    }
    .category-btn {
        flex: 0 0 auto;
        margin-right: 10px;
    }
    .menu-item-card {
        cursor: pointer;
        transition: transform 0.2s;
        height: 100%;
        background-color: #222 !important;
        border: 1px solid #333 !important;
    }
    .menu-item-card:hover {
        transform: scale(1.02);
        border-color: var(--zaiqa-orange) !important;
    }
    .menu-item-card .card-title {
        color: white !important;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }
    .menu-item-card .card-text {
        color: #00aaff !important;
        font-size: 1.2rem;
        font-weight: 700;
    }
    .cart-container {
        position: sticky;
        top: 20px;
    }
    #cart-items {
        max-height: 400px;
        overflow-y: auto;
    }
    @media (max-width: 768px) {
        .cart-container {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: white;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            padding: 10px;
            top: auto;
        }
        #cart-items {
            display: none;
        }
        .main-content {
            padding-bottom: 100px;
        }
    }
</style>
@endsection

@section('content')
<div class="row">
    <!-- Menu Section -->
    <div class="col-md-8">
        <div class="category-scroll mb-4">
            <button class="btn btn-outline-primary active category-btn" data-category="all">All Items</button>
            @foreach($categories as $category)
                <button class="btn btn-outline-primary category-btn" data-category="cat-{{ $category->id }}">{{ $category->name }}</button>
            @endforeach
        </div>

        <div class="row g-3" id="menu-container">
            @foreach($categories as $category)
                @foreach($category->menuItems as $item)
                    <div class="col-6 col-md-4 col-lg-3 menu-item-div cat-{{ $category->id }}">
                        <div class="card menu-item-card" 
                             data-item-id="{{ $item->id }}" 
                             data-item-name="{{ e($item->name) }}" 
                             data-item-price="{{ $item->price }}"
                             onclick="addToCart(this)">
                            <div class="card-body text-center">
                                <h6 class="card-title mb-1 text-truncate">{{ $item->name }}</h6>
                                <p class="card-text text-primary fw-bold">{{ \App\Models\Setting::get('currency_symbol', 'Rs.') }} {{ number_format($item->price) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

    <!-- Cart Section -->
    <div class="col-md-4">
        <div class="cart-container card">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Current Order</h5>
                <button class="btn btn-sm btn-outline-light d-md-none" onclick="toggleCart()">
                    <i class="bi bi-chevron-up" id="cart-toggle-icon"></i>
                </button>
            </div>
            <div class="card-body">
                <div id="cart-items" class="mb-3">
                    <p class="text-center text-muted py-5">Cart is empty</p>
                </div>

                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="subtotal-display">{{ \App\Models\Setting::get('currency_symbol', 'Rs.') }} 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax ({{ $taxPercentage }}%):</span>
                        <span id="tax-display">{{ \App\Models\Setting::get('currency_symbol', 'Rs.') }} 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                        <span>Total:</span>
                        <span id="total-display">{{ \App\Models\Setting::get('currency_symbol', 'Rs.') }} 0</span>
                    </div>

                    <button class="btn btn-primary w-100 btn-large" onclick="openOrderModal()" id="checkout-btn" disabled>
                        Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Complete Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="order-form">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Order Type</label>
                        <select class="form-select" name="type" required>
                            <option value="Dine-In">Dine-In</option>
                            <option value="Takeaway">Takeaway</option>
                            <option value="Delivery">Delivery</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Customer Name (Optional)</label>
                        <input type="text" class="form-control" name="customer_name">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="confirm-order-btn">Confirm Order</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let cart = [];
    const taxPercentage = parseFloat("{{ (float)$taxPercentage }}");
    const fbrPosFee = parseFloat("{{ (float)$fbrPosFee }}");

    const currencySymbol = '{{ \App\Models\Setting::get("currency_symbol", "Rs.") }}';

    function addToCart(element) {
        const id = parseInt(element.getAttribute('data-item-id'));
        const name = element.getAttribute('data-item-name');
        const price = parseFloat(element.getAttribute('data-item-price'));

        const existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({ id, name, price, quantity: 1 });
        }
        updateCartUI();
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        updateCartUI();
    }

    function updateQuantity(id, delta) {
        const item = cart.find(item => item.id === id);
        if (item) {
            item.quantity += delta;
            if (item.quantity <= 0) {
                removeFromCart(id);
            } else {
                updateCartUI();
            }
        }
    }

    function updateCartUI() {
        const cartItemsDiv = document.getElementById('cart-items');
        if (cart.length === 0) {
            cartItemsDiv.innerHTML = '<p class="text-center text-muted py-5">Cart is empty</p>';
            document.getElementById('checkout-btn').disabled = true;
        } else {
            let html = '<ul class="list-group list-group-flush">';
            cart.forEach(item => {
                html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0" style="background: transparent; border-bottom: 1px solid #333; color: #e0e0e0;">
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-white">${item.name}</h6>
                            <small class="text-muted">${currencySymbol} ${item.price} x ${item.quantity}</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="btn-group btn-group-sm me-2">
                                <button class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, -1)">-</button>
                                <button class="btn btn-outline-secondary" disabled style="color: white;">${item.quantity}</button>
                                <button class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, 1)">+</button>
                            </div>
                            <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${item.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </li>
                `;
            });
            html += '</ul>';
            cartItemsDiv.innerHTML = html;
            document.getElementById('checkout-btn').disabled = false;
        }

        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * (taxPercentage / 100);
        const total = subtotal + tax + fbrPosFee;

        document.getElementById('subtotal-display').innerText = `${currencySymbol} ${subtotal.toLocaleString()}`;
        document.getElementById('subtotal-display').style.color = "white";
        
        document.getElementById('tax-display').innerText = `${currencySymbol} ${tax.toLocaleString()}`;
        document.getElementById('tax-display').style.color = "white";
        
        // Add FBR Fee display if not exists
        let feeRow = document.getElementById('fbr-fee-row');
        if (!feeRow) {
            const totalDisplayRow = document.getElementById('total-display').parentElement;
            feeRow = document.createElement('div');
            feeRow.id = 'fbr-fee-row';
            feeRow.className = 'd-flex justify-content-between mb-2';
            feeRow.innerHTML = `<span>FBR Fee:</span><span id="fbr-fee-display" style="color: white;">${currencySymbol} ${fbrPosFee}</span>`;
            totalDisplayRow.parentNode.insertBefore(feeRow, totalDisplayRow);
        }

        document.getElementById('total-display').innerText = `${currencySymbol} ${total.toLocaleString()}`;
        document.getElementById('total-display').style.color = "var(--zaiqa-orange)";
    }

    function toggleCart() {
        const cartItems = document.getElementById('cart-items');
        const icon = document.getElementById('cart-toggle-icon');
        if (cartItems.style.display === 'block') {
            cartItems.style.display = 'none';
            icon.classList.replace('bi-chevron-down', 'bi-chevron-up');
        } else {
            cartItems.style.display = 'block';
            icon.classList.replace('bi-chevron-up', 'bi-chevron-down');
        }
    }

    function openOrderModal() {
        const myModal = new bootstrap.Modal(document.getElementById('orderModal'));
        myModal.show();
    }

    // Category Filter
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const cat = this.getAttribute('data-category');
            if (cat === 'all') {
                document.querySelectorAll('.menu-item-div').forEach(div => div.style.display = 'block');
            } else {
                document.querySelectorAll('.menu-item-div').forEach(div => {
                    div.style.display = div.classList.contains(cat) ? 'block' : 'none';
                });
            }
        });
    });

    // Form Submission
    document.getElementById('order-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const confirmBtn = document.getElementById('confirm-order-btn');
        confirmBtn.disabled = true;
        confirmBtn.innerText = 'Processing...';

        const formData = new FormData(this);
        const subtotalValue = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const taxValue = subtotalValue * (taxPercentage / 100);
        const totalValue = subtotalValue + taxValue + fbrPosFee;

        const data = {
            type: formData.get('type'),
            customer_name: formData.get('customer_name'),
            items: cart,
            subtotal: subtotalValue,
            grand_total: totalValue
        };

        fetch("{{ route('pos.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                // Open Merged Bill & KOT in one window
                const printUrl = `{{ url('orders') }}/${result.order_id}/print`;
                window.open(printUrl, '_blank', 'width=400,height=800');

                // Clear cart and reload POS
                alert('Order placed successfully! Printing Bill & KOT...');
                window.location.reload();
            } else {
                alert('Error: ' + result.message);
                confirmBtn.disabled = false;
                confirmBtn.innerText = 'Confirm Order';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Something went wrong!');
            confirmBtn.disabled = false;
            confirmBtn.innerText = 'Confirm Order';
        });
    });
</script>
@endsection
