import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.start();

function showCartToast(message) {
    let toast = document.getElementById('cart-toast');

    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'cart-toast';
        toast.className = 'fixed bottom-5 right-5 z-[100] max-w-sm bg-[#121214] border border-[#FF6A00]/40 text-white px-4 py-3 rounded-2xl shadow-2xl shadow-black/40 text-sm font-semibold translate-y-4 opacity-0 transition-all duration-300';
        document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.classList.remove('opacity-0', 'translate-y-4');
    toast.classList.add('opacity-100', 'translate-y-0');

    clearTimeout(window.__cartToastTimer);
    window.__cartToastTimer = setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-4');
        toast.classList.remove('opacity-100', 'translate-y-0');
    }, 1800);
}

function updateCartBadge(count) {
    const badge = document.getElementById('cart-count-badge');
    if (!badge) return;

    badge.textContent = String(count);
    badge.classList.remove('hidden');
}

function formatRupiah(value) {
    return new Intl.NumberFormat('id-ID').format(Math.max(0, value || 0));
}

function updateCartSummary(subtotal, discount = 0) {
    const subtotalEl = document.querySelector('[data-summary-subtotal]');
    const discountRow = document.querySelector('[data-summary-discount-row]');
    const discountEl = document.querySelector('[data-summary-discount]');
    const totalEl = document.querySelector('[data-summary-total]');

    if (subtotalEl) subtotalEl.textContent = `Rp ${formatRupiah(subtotal)}`;
    if (discountRow && discountEl) {
        if (discount > 0) {
            discountRow.classList.remove('hidden');
            discountEl.textContent = `- Rp ${formatRupiah(discount)}`;
        } else {
            discountRow.classList.add('hidden');
        }
    }
    if (totalEl) totalEl.textContent = `Rp ${formatRupiah(subtotal - discount)}`;
}

function updateCartItemRow(row, quantity, subtotal) {
    const quantityEl = row.querySelector('[data-cart-quantity]');
    const subtotalEl = row.querySelector('[data-cart-subtotal]');
    if (quantityEl) quantityEl.textContent = String(quantity);
    if (subtotalEl) subtotalEl.textContent = `Rp ${formatRupiah(subtotal)}`;
}

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (form.action.indexOf('/cart/add') === -1) return;

    event.preventDefault();

    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton ? submitButton.innerHTML : '';

    if (submitButton) {
        submitButton.disabled = true;
        submitButton.classList.add('opacity-70');
    }

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]')?.value || '',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: new FormData(form),
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Gagal menambahkan produk ke keranjang.');
        }

        updateCartBadge(data.cartCount ?? 0);
        showCartToast(data.message || 'Produk berhasil ditambahkan ke keranjang.');
    } catch (error) {
        showCartToast(error.message || 'Gagal menambahkan produk ke keranjang.');
    } finally {
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.classList.remove('opacity-70');
            submitButton.innerHTML = originalText;
        }
    }
});

document.addEventListener('click', async (event) => {
    const increment = event.target.closest('[data-cart-increment]');
    const decrement = event.target.closest('[data-cart-decrement]');
    const remove = event.target.closest('[data-cart-remove]');
    const row = event.target.closest('[data-cart-item]');

    if (!row) return;

    const cartKey = row.getAttribute('data-cart-key');
    if (!cartKey) return;

    if (!increment && !decrement && !remove) return;

    event.preventDefault();

    const currentQuantity = parseInt(row.querySelector('[data-cart-quantity]')?.textContent || '1', 10);
    const nextQuantity = remove ? 0 : (increment ? currentQuantity + 1 : Math.max(1, currentQuantity - 1));

    try {
        if (remove) {
            const formData = new FormData();
            formData.append('cart_key', cartKey);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');

            const response = await fetch('/cart/remove', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: formData,
            });

            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message || 'Gagal menghapus item.');

            row.remove();
            updateCartBadge(data.cartCount ?? 0);
            updateCartSummary(data.cartSubtotal ?? 0, 0);

            if (!document.querySelector('[data-cart-item]')) {
                window.location.reload();
            }
            showCartToast(data.message || 'Produk dihapus dari keranjang.');
            return;
        }

        const formData = new FormData();
        formData.append('cart_key', cartKey);
        formData.append('quantity', String(nextQuantity));
        formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');

        const response = await fetch('/cart/update', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await response.json();
        if (!response.ok || !data.success) throw new Error(data.message || 'Gagal memperbarui keranjang.');

        updateCartItemRow(row, data.itemQuantity ?? nextQuantity, data.itemSubtotal ?? 0);
        updateCartBadge(data.cartCount ?? 0);
        updateCartSummary(data.cartSubtotal ?? 0, 0);
        showCartToast(data.message || 'Jumlah produk berhasil diperbarui.');
    } catch (error) {
        showCartToast(error.message || 'Terjadi kesalahan.');
    }
});
