(function(){
  function slugify(value){
    return String(value || '').toLowerCase().trim()
      .replace(/&/g,' and ')
      .replace(/[^a-z0-9]+/g,'-')
      .replace(/^-+|-+$/g,'') || 'new-content';
  }
  document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('[data-cms-editor]').forEach(function(form){
      var title = form.querySelector('[data-cms-title]');
      var slug = form.querySelector('[data-cms-slug]');
      if(title && slug){
        var touched = !!slug.value;
        slug.addEventListener('input', function(){ touched = true; slug.value = slugify(slug.value); });
        title.addEventListener('input', function(){ if(!touched){ slug.value = slugify(title.value); } });
      }
      form.querySelectorAll('[data-cms-delete]').forEach(function(btn){
        btn.addEventListener('click', function(event){
          if(!confirm('Delete this content from the website library?')){ event.preventDefault(); }
        });
      });
    });
    if(!document.querySelector('a[href*="content-cms.php"].active')){
      document.querySelectorAll('.sidebar nav').forEach(function(nav){
        if(!nav.querySelector('a[href*="content-cms.php"]')){
          var a=document.createElement('a');
          a.href='content-cms.php';
          a.textContent='Content CMS';
          nav.appendChild(a);
        }
      });
    }
  });
})();
