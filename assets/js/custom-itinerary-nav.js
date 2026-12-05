document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('a').forEach(link => {
        const text = link.textContent.replace(/\s+/g, ' ').trim().toLowerCase();
        if (text.includes('custom himachal itinerary')) {
            link.href = '/custom-himachal-itinerary';
        }
    });
});
