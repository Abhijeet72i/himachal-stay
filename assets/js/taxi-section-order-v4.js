document.addEventListener('DOMContentLoaded', () => {
    const url = new URL(location.href);
    if (!location.pathname.endsWith('/tour-category.php') || !(url.searchParams.get('cat') || '').startsWith('taxi')) return;
    const hero = document.querySelector('.inner-hero');
    const directory = document.querySelector('.tour-directory-section');
    const booking = document.querySelector('.hs-taxi-section');
    const cards = document.querySelector('.tour-list-section');
    if (!hero || !directory || !booking || !cards) return;
    hero.after(directory);
    directory.after(booking);
    booking.after(cards);
});
