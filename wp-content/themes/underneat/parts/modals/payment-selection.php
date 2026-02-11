<?php
/**
 * Payment Selection Modal
 */
?>
<div id="modal-payment-selection" class="un-modal">
    <div class="un-modal-overlay"></div>
    <div class="un-modal-content">
        <button class="un-modal-close">&times;</button>

        <div class="modal-header text-center">
            <h3>Choose Payment Method</h3>
            <p>Select how you would like to pay for your order.</p>
        </div>

        <div class="payment-options-grid">
            <button class="payment-option-btn" data-payment="cod">
                <span class="icon">💵</span>
                <span class="text">Cash on Delivery</span>
                <span class="arrow">→</span>
            </button>

            <button class="payment-option-btn" data-payment="card">
                <span class="icon">💳</span>
                <span class="text">Credit / Debit Card</span>
                <span class="arrow">→</span>
            </button>

            <button class="payment-option-btn" data-payment="esewa">
                <span class="icon" style="color: #60bb46;">e</span>
                <span class="text">eSewa</span>
                <span class="arrow">→</span>
            </button>

            <button class="payment-option-btn" data-payment="khalti">
                <span class="icon" style="color: #5c2d91;">K</span>
                <span class="text">Khalti</span>
                <span class="arrow">→</span>
            </button>
        </div>

        <div class="mt-4 text-center">
            <button class="btn btn-brand w-100 payment-option-btn justify-content-center" data-payment="checkout"
                style="background: var(--un-brand-red, #ff4d6d); color: white; border: none;">
                Proceed to Checkout
            </button>
        </div>

        <p class="secure-note text-center mt-3">
            <span class="icon">🔒</span> 100% Secure Payment
        </p>
    </div>
</div>

<style>
    #modal-payment-selection .un-modal-content {
        max-width: 450px;
        padding: 40px;
        border-radius: 24px;
        background: linear-gradient(135deg, #ffffff 0%, #fff0f5 100%);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .payment-options-grid {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 25px;
    }

    .payment-option-btn {
        display: flex;
        align-items: center;
        background: #fff;
        border: 2px solid #f0f0f0;
        padding: 15px 20px;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        transition: all 0.3s ease;
        cursor: pointer;
        text-align: left;
        width: 100%;
    }

    .payment-option-btn:hover {
        border-color: var(--un-brand-pink, #ffbdc9);
        background: #fffafa;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .payment-option-btn .icon {
        font-size: 1.5rem;
        margin-right: 15px;
        width: 30px;
        text-align: center;
    }

    .payment-option-btn .text {
        flex-grow: 1;
    }

    .payment-option-btn .arrow {
        color: #ccc;
        font-weight: 300;
        transition: transform 0.3s ease;
    }

    .payment-option-btn:hover .arrow {
        transform: translateX(5px);
        color: var(--un-brand-pink, #ffbdc9);
    }

    .secure-note {
        font-size: 0.9rem;
        color: #888;
        margin-top: 25px;
    }
</style>