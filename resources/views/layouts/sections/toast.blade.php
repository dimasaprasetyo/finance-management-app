@php
    $message = session('success') ?: session('error');
    $isSuccess = session('success');
@endphp

@if ($message)
<style>
    /* CSS untuk toast custom */
    .custom-toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }
    .custom-toast {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        border-radius: 8px;
        color: white;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        opacity: 0;
        transform: translateX(100%);
        transition: all 0.4s ease-in-out;
    }
    .custom-toast.show {
        opacity: 1;
        transform: translateX(0);
    }
    .custom-toast.success { background-color: #28a745; } /* Hijau */
    .custom-toast.error { background-color: #dc3545; } /* Merah */
    .custom-toast-icon {
        margin-right: 12px;
        font-size: 20px;
        line-height: 1;
    }
    .custom-toast-close {
        margin-left: 16px;
        background: none;
        border: none;
        color: white;
        opacity: 0.7;
        font-size: 20px;
        cursor: pointer;
    }
    .custom-toast-close:hover { opacity: 1; }
</style>

<div class="custom-toast-container">
    <div id="customToast" class="custom-toast {{ $isSuccess ? 'success' : 'error' }}">
        {{-- Ikon dinamis (dari BoxIcons yang sudah ada di template) --}}
        <div class="custom-toast-icon">
            <i class="bx {{ $isSuccess ? 'bx-check-circle' : 'bx-x-circle' }}"></i>
        </div>
        <span>{{ $message }}</span>
        <button id="customToastClose" class="custom-toast-close">&times;</button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toast = document.getElementById('customToast');
        const closeBtn = document.getElementById('customToastClose');

        if (toast) {
            // Tampilkan toast
            setTimeout(() => {
                toast.classList.add('show');
            }, 100); // Delay kecil untuk animasi

            // Sembunyikan setelah 5 detik
            const hideTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 5000);

            // Fungsi untuk menutup toast
            const closeToast = () => {
                clearTimeout(hideTimeout); // Batalkan auto-hide jika ditutup manual
                toast.classList.remove('show');
            };

            // Event listener untuk tombol close
            closeBtn.addEventListener('click', closeToast);
        }
    });
</script>
@endif