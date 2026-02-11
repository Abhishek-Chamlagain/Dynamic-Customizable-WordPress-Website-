<?php
/**
 * Auth Required Modal
 */
?>
<div class="un-modal" id="modal-auth-required">
    <div class="un-modal-overlay"></div>
    <div class="un-modal-content rounded-4 p-5 text-center shadow-lg bg-white">
        <button class="un-modal-close">×</button>
        <div class="mb-4">
            <span class="display-3" style="color: #ff73a6;">❤️</span>
        </div>
        <h2 class="h3 fw-bold mb-3">Login to save your favorites</h2>
        <p class="text-muted mb-5">Join the UnderClub to save items to your wishlist and access them from any device.
        </p>

        <div class="d-grid gap-3">
            <a href="<?php echo home_url('/login?redirect_to=' . urlencode(get_permalink())); ?>"
                class="btn btn-save-changes py-3 fw-bold">Login</a>
            <a href="<?php echo home_url('/register'); ?>" class="btn btn-cancel-changes py-3 fw-bold">Sign Up</a>
        </div>
    </div>
</div>

<style>
    .un-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 11000;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .un-modal.active {
        display: flex;
    }

    .un-modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .un-modal-content {
        position: relative;
        max-width: 400px;
        width: 90%;
        z-index: 10;
        transform: translateY(20px);
        transition: transform 0.3s ease;
    }

    .un-modal.active .un-modal-content {
        transform: translateY(0);
    }

    .un-modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        background: none;
        border: none;
        font-size: 24px;
        color: #999;
        cursor: pointer;
    }
</style>