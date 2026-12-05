(function(){
  var path = window.location.pathname || '';
  if (path.indexOf('/control-center') !== 0) return;

  function ensureSidebarLink(){
    var navs = document.querySelectorAll('.sidebar nav');
    navs.forEach(function(nav){
      if (nav.querySelector('a[href*="conversations.php"]')) return;
      var link = document.createElement('a');
      link.href = '/control-center/conversations.php';
      link.textContent = 'Conversations';
      if (path.indexOf('/control-center/conversations.php') === 0) link.className = 'active';
      var integrations = nav.querySelector('a[href*="integrations"]');
      if (integrations && integrations.parentNode === nav) nav.insertBefore(link, integrations);
      else nav.appendChild(link);
    });
  }

  function toast(item){
    var stack = document.querySelector('.hs-admin-toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.className = 'hs-admin-toast-stack';
      document.body.appendChild(stack);
    }
    var node = document.createElement('div');
    node.className = 'hs-admin-toast';
    var title = item && item.title ? item.title : 'New activity received';
    var url = item && item.url ? item.url : '/control-center/index.php?page=leads';
    node.innerHTML = '<span class="hs-admin-toast-icon">✓</span><span>' + escapeHtml(title) + '</span><a href="' + escapeAttr(url) + '">Open</a><button type="button" aria-label="Close">×</button>';
    stack.appendChild(node);
    node.querySelector('button').addEventListener('click', function(){ node.remove(); });
    setTimeout(function(){ if (node.parentNode) node.remove(); }, 9000);
  }

  function escapeHtml(value){return String(value).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c];});}
  function escapeAttr(value){return escapeHtml(value).replace(/`/g,'&#096;');}

  var storageKey = 'hsBrevoLastNotificationUid';
  var firstRun = true;
  async function pollNotifications(){
    try{
      var response = await fetch('/control-center/notifications.php', {headers:{'Accept':'application/json'}, credentials:'same-origin'});
      var data = await response.json();
      if (!data || !data.ok || !Array.isArray(data.items) || !data.items.length) return;
      var latest = data.items[0];
      var previous = localStorage.getItem(storageKey);
      if (!previous) {
        localStorage.setItem(storageKey, latest.uid || latest.created_at || 'seen');
        return;
      }
      if (!firstRun && latest.uid && latest.uid !== previous) {
        toast(latest);
      }
      localStorage.setItem(storageKey, latest.uid || latest.created_at || previous);
    }catch(error){}
    finally{ firstRun = false; }
  }

  ensureSidebarLink();
  pollNotifications();
  setInterval(pollNotifications, 25000);
})();
