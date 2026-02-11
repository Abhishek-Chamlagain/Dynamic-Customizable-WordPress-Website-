<?php
/**
 * Return Request Modal - Aesthetic Table-Form Edition
 */
?>
<div class="un-modal" id="modal-return-request">
    <div class="un-modal-overlay"></div>
    <div class="un-modal-content rounded-4 p-0 shadow-2xl bg-white overflow-hidden border-0">
        <button class="un-modal-close">×</button>

        <div class="modal-header-gradient p-4 text-white text-center">
            <h2 class="h3 fw-800 mb-2">Return Request</h2>
            <p class="mb-0 opacity-80">We're here to help. Please fill out the form below to begin.</p>
        </div>

        <div style="padding: 20px;">
            <form id="return-request-form" class="aesthetic-table-form">
                <!-- FORM TABLE STRUCTURE -->
                <div class="form-table">
                    <!-- Row: Order ID -->
                    <div class="table-row">
                        <div class="table-label">
                            <label>Order ID <span class="required">*</span></label>
                        </div>
                        <div class="table-input">
                            <input type="text" name="order_id" placeholder="e.g., #UN-98765" required>
                        </div>
                    </div>

                    <!-- Row: Product Name -->
                    <div class="table-row">
                        <div class="table-label">
                            <label>Product Name <span class="required">*</span></label>
                        </div>
                        <div class="table-input">
                            <input type="text" name="product_name" placeholder="What are you returning?" required>
                        </div>
                    </div>

                    <!-- Row: Purchase Date -->
                    <div class="table-row">
                        <div class="table-label">
                            <label>Purchase Date <span class="required">*</span></label>
                        </div>
                        <div class="table-input">
                            <input type="date" name="purchase_date" required>
                        </div>
                    </div>

                    <!-- Row: Phone Number -->
                    <div class="table-row">
                        <div class="table-label">
                            <label>Phone Number <span class="required">*</span></label>
                        </div>
                        <div class="table-input">
                            <input type="tel" name="phone_number" placeholder="+91 XXXXX XXXXX" required>
                        </div>
                    </div>

                    <!-- Row: Reason -->
                    <div class="table-row">
                        <div class="table-label">
                            <label>Reason <span class="required">*</span></label>
                        </div>
                        <div class="table-input">
                            <select name="reason" required>
                                <option value="">Please select a reason</option>
                                <option value="size_issue">Sizing Issue (Too small/large)</option>
                                <option value="damaged">Damaged or Defective Item</option>
                                <option value="wrong_item">Received Incorrect Item</option>
                                <option value="changed_mind">Quality not as expected</option>
                                <option value="other">Other Reason</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row: Description (Full Width) -->
                    <div class="table-row no-border">
                        <div class="table-label">
                            <label>Details</label>
                        </div>
                        <div class="table-input">
                            <textarea name="problem_description" rows="3"
                                placeholder="Tell us a bit more..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-actions mt-5 pt-4">
                    <button type="submit" class="btn-premium-submit">
                        <span>Submit Return Request</span>
                        <i class="un-icon-arrow">→</i>
                    </button>
                    <div id="return-form-msg" class="mt-4 text-center status-msg"></div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    :root {
        --un-accent: #ff4d6d;
        --un-accent-dark: #c9184a;
        --un-accent-light: #fff0f3;
        --un-text-main: #1a1a1a;
        --un-text-muted: #666;
        --un-border-light: #ffcad4;
        --un-bg-light: #fff5f7;
        --un-white: #ffffff;
    }

    .fw-800 {
        font-weight: 800;
    }

    .opacity-80 {
        opacity: 0.8;
    }

    .shadow-2xl {
        box-shadow: 0 25px 50px -12px rgba(255, 77, 109, 0.15);
    }

    .un-modal-content {
        max-width: 600px;
        border-radius: 20px !important;
        background-color: var(--un-bg-light) !important;
    }

    .modal-header-gradient {
        background: linear-gradient(135deg, var(--un-accent), var(--un-accent-dark));
        color: white;
    }

    /* Table Form Layout */
    .aesthetic-table-form .form-table {
        border: 1px solid var(--un-border-light);
        border-radius: 12px;
        overflow: hidden;
        background: white;
    }

    .table-row {
        display: flex;
        align-items: center;
        border-bottom: 1px solid var(--un-border-light);
    }

    .table-row.no-border {
        border-bottom: none;
    }

    .table-label {
        flex: 0 0 160px;
        padding: 20px;
        background-color: var(--un-accent-light);
        border-right: 1px solid var(--un-border-light);
        font-weight: 600;
        color: var(--un-text-main);
        font-size: 0.95rem;
    }

    .table-label label {
        margin-bottom: 0;
    }

    .table-input {
        flex: 1;
        padding: 0;
    }

    .table-input input,
    .table-input select,
    .table-input textarea {
        width: 100%;
        padding: 18px 25px;
        border: none;
        background: transparent;
        font-size: 1rem;
        outline: none;
        transition: background 0.2s ease;
    }

    .table-input input:focus,
    .table-input select:focus,
    .table-input textarea:focus {
        background-color: #fffafa;
    }

    .required {
        color: var(--un-accent);
    }

    /* Premium Button */
    .btn-premium-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        width: 100%;
        background: var(--un-text-main);
        color: white;
        padding: 18px;
        border: none;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
    }

    .btn-premium-submit:hover {
        background: var(--un-accent);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255, 77, 109, 0.3);
    }

    .btn-premium-submit:active {
        transform: translateY(-1px);
    }

    .un-icon-arrow {
        transition: transform 0.3s ease;
    }

    .btn-premium-submit:hover .un-icon-arrow {
        transform: translateX(5px);
    }

    .status-msg {
        font-size: 0.95rem;
        font-weight: 700;
    }

    @media (max-width: 576px) {
        .table-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .table-label {
            flex: none;
            width: 100%;
            border-right: none;
            border-bottom: 1px solid var(--un-border-light);
            padding: 12px 20px;
        }

        .table-input input,
        .table-input select,
        .table-input textarea {
            padding: 15px 20px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('return-request-form');
        const msg = document.getElementById('return-form-msg');
        const modal = document.getElementById('modal-return-request');

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                const originalText = btn.innerHTML;

                btn.innerHTML = '<span>Processing...</span>';
                btn.disabled = true;
                form.style.opacity = '0.7';

                const formData = new FormData(form);
                formData.append('action', 'underneat_return_request');

                fetch(underneat_ajax.ajax_url, {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            form.reset();
                            msg.innerText = data.data.message;
                            msg.style.color = '#28a745';
                            msg.style.display = 'block';
                            setTimeout(() => {
                                modal.classList.remove('active');
                                msg.style.display = 'none';
                            }, 3500);
                        } else {
                            msg.innerText = data.data.message || 'Error occurred.';
                            msg.style.color = '#dc3545';
                            msg.style.display = 'block';
                        }
                    })
                    .catch(err => {
                        msg.innerText = 'Network error. Please try again.';
                        msg.style.color = '#dc3545';
                        msg.style.display = 'block';
                    })
                    .finally(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        form.style.opacity = '1';
                    });
            });
        }
    });
</script>