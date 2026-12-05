document.addEventListener('DOMContentLoaded', () => {
    const nav = document.querySelector('.sidebar nav');
    if (!nav || nav.querySelector('a[href*="reviews.php"]')) return;
    const link = document.createElement('a');
    link.href = '/control-center/reviews.php';
    link.textContent = 'Customer Reviews';
    const pending = [...nav.querySelectorAll('a')].find(item => item.href.includes('pending-approvals.php'));
    if (pending) pending.insertAdjacentElement('afterend', link);
    else nav.append(link);
});
