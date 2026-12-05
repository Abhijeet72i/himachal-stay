(function(){
  function applyGallery(map){
    if(!map || typeof map !== 'object') return;
    var selectorMap = {
      site_logo: '.site-logo:not(.footer-logo)',
      footer_logo: '.footer-logo',
      homepage_hero: '.hero-home .hero-bg',
      homepage_offer_1: '.offers-row img:nth-child(1)',
      homepage_offer_2: '.offers-row img:nth-child(2)',
      homepage_offer_3: '.offers-row img:nth-child(3)',
      quote_banner: '.quote-banner',
      blog_hero: '.blog-page-hero,.blog-detail-hero',
      hotel_hero: '.hotel-hero,.hotel-page-hero',
      taxi_hero: '.taxi-hero,.taxi-page-hero,.tour-list-hero'
    };
    Object.keys(map).forEach(function(slot){
      var item = map[slot] || {};
      if(!item.url) return;
      var nodes = [];
      document.querySelectorAll('[data-gallery-key="'+slot.replace(/"/g,'')+'"]').forEach(function(el){ nodes.push(el); });
      if(selectorMap[slot]) document.querySelectorAll(selectorMap[slot]).forEach(function(el){ nodes.push(el); });
      nodes.forEach(function(el){
        if(!el || el.dataset.galleryApplied === slot) return;
        if(el.tagName && el.tagName.toLowerCase() === 'img') {
          el.src = item.url;
          if(item.alt) el.alt = item.alt;
        } else {
          el.style.backgroundImage = 'linear-gradient(rgba(0,0,0,.42), rgba(0,0,0,.42)), url("'+String(item.url).replace(/"/g,'%22')+'")';
          el.style.backgroundSize = 'cover';
          el.style.backgroundPosition = 'center';
        }
        el.dataset.galleryApplied = slot;
      });
    });
  }
  document.addEventListener('DOMContentLoaded', function(){
    fetch('/api/gallery-map.php', {cache:'no-store', credentials:'same-origin'})
      .then(function(r){ return r.ok ? r.json() : null; })
      .then(function(data){ if(data && data.ok) applyGallery(data.map); })
      .catch(function(){});
  });
})();
