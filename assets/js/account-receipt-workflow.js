document.addEventListener('DOMContentLoaded', () => {
    const logoUrl = 'https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png';

    document.querySelectorAll('.admin-logo > span, .auth-brand > span, .receipt-brand > span').forEach((placeholder) => {
        const image = document.createElement('img');
        image.src = logoUrl;
        image.alt = 'Himachal Stay';
        placeholder.replaceWith(image);
    });

    document.querySelectorAll('.sidebar-user a').forEach((link) => {
        if (link.textContent.trim().toLowerCase().includes('sign out') || link.href.includes('action=logout')) {
            link.href = '/control-center/logout.php';
        }
    });

    document.querySelectorAll('.sidebar-user').forEach((block) => {
        if (block.querySelector('.change-password-link')) return;
        const signout = [...block.querySelectorAll('a')].find(link => link.textContent.toLowerCase().includes('sign out'));
        const link = document.createElement('a');
        link.href = '/control-center/change-password.php';
        link.className = 'change-password-link';
        link.textContent = 'Change password';
        if (signout) block.insertBefore(link, signout);
        else block.append(link);
    });

    const receipt = document.getElementById('receiptPaper');
    if (!receipt) return;

    const customer = receipt.querySelector('.receipt-grid section:first-child');
    if (customer && !customer.querySelector('.receipt-customer-avatar')) {
        const lines = customer.querySelector('p')?.innerText.split(/\s+/) || [];
        const email = lines.find(value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value));
        if (email) {
            const image = document.createElement('img');
            image.className = 'receipt-customer-avatar';
            image.src = `/api/customer-avatar.php?email=${encodeURIComponent(email)}`;
            image.alt = '';
            customer.classList.add('receipt-customer-with-avatar');
            customer.querySelector('strong')?.before(image);
        }
    }

    const orderStatus = document.querySelector('select[name="status"]');
    if (orderStatus && ![...orderStatus.options].some(option => option.value === 'wait_for_arrival')) {
        const option = new Option('Wait For Arrival', 'wait_for_arrival');
        const approved = [...orderStatus.options].find(optionItem => optionItem.value === 'approved');
        orderStatus.insertBefore(option, approved || null);
    }

    const params = new URLSearchParams(location.search);
    const kind = location.pathname.includes('rental-orders') ? 'rental' : (params.get('kind') === 'rental' ? 'rental' : 'booking');
    const id = params.get('view') || params.get('id');
    if (!id) return;

    fetch(`/control-center/receipt-share-link.php?kind=${encodeURIComponent(kind)}&id=${encodeURIComponent(id)}`, { credentials: 'same-origin' })
        .then(response => response.json())
        .then(data => {
            if (!data.ok) return;
            const actions = document.querySelector('.receipt-actions');
            const download = [...actions?.querySelectorAll('a') || []].find(link => link.textContent.toLowerCase().includes('download'));
            if (download) download.href = data.download_url;

            const whatsapp = actions?.querySelector('.whatsapp');
            if (whatsapp) {
                const url = new URL(whatsapp.href);
                const current = url.searchParams.get('text') || '';
                url.searchParams.set('text', `${current}\n\nView receipt: ${data.receipt_url}\nSubmit payment: ${data.payment_url}`);
                whatsapp.href = url.toString();
            }

            if (actions && !actions.querySelector('.receipt-pay-button')) {
                const pay = document.createElement('a');
                pay.className = 'receipt-pay-button';
                pay.href = data.payment_url;
                pay.target = '_blank';
                pay.rel = 'noopener';
                pay.textContent = 'Payment link';
                actions.append(pay);
            }
        })
        .catch(() => {});

    fetch(`/control-center/payment-submissions.php?kind=${encodeURIComponent(kind)}&id=${encodeURIComponent(id)}`, { credentials: 'same-origin' })
        .then(response => response.json())
        .then(data => {
            const item = data.items?.[0];
            if (!item) return;
            const form = document.querySelector('.receipt-controls form [name="action"][value="update_payment"]')?.form;
            if (!form) return;
            const card = document.createElement('div');
            card.className = 'payment-submission-card';
            card.innerHTML = `<strong>Latest customer payment submission</strong><span>₹${Number(item.amount).toLocaleString('en-IN', {minimumFractionDigits: 2})} · ${item.payment_method}</span><span>Reference: ${item.payment_reference} · ${item.status}</span>`;
            const use = document.createElement('button');
            use.type = 'button';
            use.textContent = 'Use submitted payment';
            use.addEventListener('click', () => {
                const total = Number(form.querySelector('[name="amount"]')?.value || 0);
                const paid = Number(item.amount);
                form.querySelector('[name="advance_amount"]').value = paid.toFixed(2);
                form.querySelector('[name="payment_method"]').value = item.payment_method;
                form.querySelector('[name="payment_reference"]').value = item.payment_reference;
                form.querySelector('[name="payment_status"]').value = paid >= total && total > 0 ? 'paid' : 'partial';
            });
            card.append(use);
            form.querySelector('.balance-box')?.after(card);
        })
        .catch(() => {});
});
