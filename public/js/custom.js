/* ===== Kasirin - Custom JavaScript ===== */

document.addEventListener('DOMContentLoaded', function () {

    // 1. Toggle show/hide password
    const toggleBtns = document.querySelectorAll('.toggle-password');
    toggleBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = this.getAttribute('data-target');
            var input = document.getElementById(targetId);
            if (input) {
                var icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    input.type = 'password';
                    if (icon) icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            }
        });
    });

    // 2. Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // 3. Confirm before delete (data-confirm attribute)
    const deleteForms = document.querySelectorAll('form[data-confirm]');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    // 4. Transaction page: calculate return
    const payInput = document.getElementById('pay');
    const totalInput = document.getElementById('total');
    const returnInput = document.getElementById('return');

    if (payInput && totalInput && returnInput) {
        function hitungKembalian() {
            var pay = parseFloat(payInput.value) || 0;
            var total = parseFloat(totalInput.value) || 0;
            var returnTotal = pay - total;

            if (returnTotal < 0) {
                returnInput.value = 'Uang Anda Tidak Cukup';
                returnInput.classList.add('text-danger');
            } else {
                returnInput.value = 'Rp ' + returnTotal.toLocaleString('id-ID');
                returnInput.classList.remove('text-danger');
            }
        }

        payInput.addEventListener('input', hitungKembalian);
        totalInput.addEventListener('input', hitungKembalian);
    }

    // 5. Transaction validation before submit
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (e) {
            var metode = document.getElementById('metodeSelect');
            var pay = document.getElementById('pay');
            var total = document.getElementById('total');

            if (!metode || metode.value === '') {
                alert('Silakan pilih metode pembayaran terlebih dahulu.');
                e.preventDefault();
                return;
            }

            if (!pay || pay.value === '' || parseFloat(pay.value) <= 0) {
                alert('Silakan isi nominal pembayaran.');
                e.preventDefault();
                return;
            }

            if (parseFloat(pay.value) < parseFloat(total.value)) {
                alert('Uang pembayaran tidak mencukupi. Silakan isi nominal yang lebih besar.');
                e.preventDefault();
                return;
            }
        });
    }

    // 6. Confirm checkout
    const confirmCheckoutBtn = document.getElementById('confirmCheckout');
    if (confirmCheckoutBtn) {
        confirmCheckoutBtn.addEventListener('click', function (e) {
            if (!confirm('Apakah Anda yakin ingin memproses checkout?')) {
                e.preventDefault();
            }
        });
    }

    // 7. Auto-update subtotal in cart (inline editing)
    const qtyInputs = document.querySelectorAll('[id^="qty-"]');
    qtyInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            var id = this.id.split('-')[1];
            var price = parseFloat(document.querySelector('.price-' + id)?.value) || 0;
            var qty = parseFloat(this.value) || 0;
            var subtotalEl = document.querySelector('.subtotalItem-' + id);
            if (subtotalEl) {
                subtotalEl.textContent = (price * qty).toLocaleString('id-ID');
            }
            var updateBtn = document.querySelector('.btn-update-' + id);
            var deleteBtn = document.querySelector('.btn-delete-' + id);
            if (updateBtn) updateBtn.classList.remove('d-none');
            if (deleteBtn) deleteBtn.classList.add('d-none');
        });
    });

});
