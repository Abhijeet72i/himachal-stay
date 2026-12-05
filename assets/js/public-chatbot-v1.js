(function(){
  if (document.querySelector('.hs-chat-launcher')) return;
  if ((window.location.pathname || '').indexOf('/control-center') === 0) return;

  var storageKey = 'hs_chat_active_v1';
  var active = null;
  try { active = JSON.parse(localStorage.getItem(storageKey) || 'null'); } catch(e) { active = null; }
  var rendered = {};
  var pollTimer = null;

  var launcher = document.createElement('button');
  launcher.className = 'hs-chat-launcher';
  launcher.type = 'button';
  launcher.setAttribute('aria-label','Open Himachal Stay chat');
  launcher.textContent = 'Ã¢ËœÅ½';

  var win = document.createElement('section');
  win.className = 'hs-chat-window';
  win.innerHTML = '<div class="hs-chat-head"><span class="hs-chat-bot-icon">HS</span><div><strong>Himachal Stay Bot</strong><small>Powered by AI</small></div><button class="hs-chat-end" type="button">End chat</button><button class="hs-chat-close" type="button" aria-label="Close">x</button></div><div class="hs-chat-body"><div class="hs-chat-msg"><div class="hs-chat-bubble">Hi! Want help with Himachal tour, taxi, hotel, or rental booking?</div></div><div class="hs-chat-msg"><div class="hs-chat-bubble">Ask me or select an option below.</div></div><div class="hs-chat-options"><button type="button" data-chat-option="Tour booking">Book a tour</button><button type="button" data-chat-option="Taxi booking">Taxi booking</button><button type="button" data-chat-option="Hotel booking">Hotel stay</button><button type="button" data-chat-option="Rental accessories">Rent accessories</button></div></div><form class="hs-chat-form"><div class="hs-chat-row"><input name="name" placeholder="Your name" autocomplete="name" required><input name="phone" placeholder="Phone / WhatsApp" autocomplete="tel"></div><input name="email" type="email" placeholder="Email address" autocomplete="email"><textarea name="message" placeholder="Ask me anything..." required></textarea><button class="hs-chat-submit" type="submit">Send</button><div class="hs-chat-status" aria-live="polite"></div></form>';

  document.body.appendChild(win);
  document.body.appendChild(launcher);

  var bodyNode = win.querySelector('.hs-chat-body');
  var initialBodyHtml = bodyNode.innerHTML;
  var formNode = win.querySelector('form');
  var statusNode = win.querySelector('.hs-chat-status');

  function openChat(){ win.classList.add('open'); launcher.classList.add('open'); }
  function closeChat(){ win.classList.remove('open'); launcher.classList.remove('open'); }
  launcher.addEventListener('click', function(){ win.classList.contains('open') ? closeChat() : openChat(); });
  win.querySelector('.hs-chat-close').addEventListener('click', closeChat);

  function addMessage(text, who, key){
    if (!text) return;
    key = key || (who + ':' + text);
    if (rendered[key]) return;
    rendered[key] = true;
    var row = document.createElement('div');
    row.className = 'hs-chat-msg ' + (who || 'bot');
    var bubble = document.createElement('div');
    bubble.className = 'hs-chat-bubble';
    bubble.textContent = text;
    row.appendChild(bubble);
    bodyNode.appendChild(row);
    bodyNode.scrollTop = bodyNode.scrollHeight;
  }

  function remember(data){
    active = data;
    localStorage.setItem(storageKey, JSON.stringify(active));
    formNode.elements.name.value = data.name || formNode.elements.name.value || '';
    formNode.elements.email.value = data.email || formNode.elements.email.value || '';
    formNode.elements.phone.value = data.phone || formNode.elements.phone.value || '';
  }

  async function fetchThread(){
    if (!active || !active.lead_id || !active.contact) return;
    try{
      var url = '/api/chat-thread-v1.php?lead_id=' + encodeURIComponent(active.lead_id) + '&contact=' + encodeURIComponent(active.contact);
      var response = await fetch(url, {headers:{'Accept':'application/json'}});
      var data = await response.json();
      if (!data.ok || !Array.isArray(data.messages)) return;
      data.messages.forEach(function(message, index){
        addMessage(message.text, message.sender === 'admin' ? 'bot' : 'visitor', message.sender + ':' + index + ':' + message.time + ':' + message.text);
      });
      if (data.status === 'closed') {
        localStorage.removeItem(storageKey);
        if (pollTimer) clearInterval(pollTimer);
        pollTimer = null;
        active = null;
        statusNode.className = 'hs-chat-status';
        statusNode.textContent = 'This chat is closed. Start a new message anytime.';
      }
    }catch(error){}
  }

  function startPolling(){
    if (pollTimer) clearInterval(pollTimer);
    fetchThread();
    pollTimer = setInterval(fetchThread, 8000);
  }

  win.querySelector('.hs-chat-end').addEventListener('click', async function(){
    if (active && active.lead_id && active.contact) {
      try{
        await fetch('/api/chat-thread-v1.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'close',lead_id:active.lead_id,contact:active.contact})});
      }catch(error){}
    }
    localStorage.removeItem(storageKey);
    if (pollTimer) clearInterval(pollTimer);
    pollTimer = null;
    active = null;
    rendered = {};
    bodyNode.innerHTML = initialBodyHtml;
    formNode.reset();
    statusNode.className = 'hs-chat-status success';
    statusNode.textContent = 'Chat ended. Start a new chat anytime.';
    closeChat();
  });

  win.querySelectorAll('[data-chat-option]').forEach(function(btn){
    btn.addEventListener('click', function(){
      var val = btn.getAttribute('data-chat-option') || '';
      formNode.elements.message.value = 'I need help with ' + val + '.';
      openChat();
    });
  });

  formNode.addEventListener('submit', async function(event){
    event.preventDefault();
    var data = Object.fromEntries(new FormData(formNode).entries());
    if (!data.email && !data.phone) { statusNode.className = 'hs-chat-status error'; statusNode.textContent = 'Please add email or phone so we can reply.'; return; }
    var message = data.message || '';
    addMessage(message, 'visitor', 'local:' + Date.now());
    statusNode.className = 'hs-chat-status';
    statusNode.textContent = 'Sending...';
    formNode.querySelector('button[type="submit"]').disabled = true;
    try{
      var payload = {name:data.name,email:data.email,phone:data.phone,message:message,source:'website-chatbot',service:'Website chat conversation',destination:'Himachal Pradesh',page:window.location.href,details:{channel:'chatbot',page_title:document.title,quick_reply:message}};
      var response = await fetch('/api/lead.php',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(payload)});
      var result = await response.json();
      if (!response.ok || !result.ok) throw new Error(result.message || 'Unable to send message.');
      var contact = (data.email || data.phone || '').toLowerCase();
      remember({lead_id:result.lead_id,contact:contact,name:data.name,email:data.email,phone:data.phone});
      statusNode.className = 'hs-chat-status success';
      statusNode.textContent = 'Sent. We will reply here shortly. Ref #' + result.lead_id;
      addMessage('Thanks! Keep this chat open or come back later Ã¢â‚¬â€ your conversation will stay here until you end it.', 'bot', 'thanks:' + result.lead_id);
      formNode.elements.message.value = '';
      startPolling();
    }catch(error){
      statusNode.className = 'hs-chat-status error';
      statusNode.textContent = error.message || 'Please try again.';
    }finally{
      formNode.querySelector('button[type="submit"]').disabled = false;
    }
  });

  if (active && active.lead_id) {
    remember(active);
    addMessage('Welcome back. Your previous chat is still active.', 'bot', 'welcome-back');
    startPolling();
  }
})();
