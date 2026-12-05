document.addEventListener('DOMContentLoaded', async () => {
    if (localStorage.getItem('hs_admin_theme') === 'dark') document.body.classList.add('admin-dark');
    const nav=document.querySelector('.sidebar nav');
    if(nav){
        if(!nav.querySelector('a[href*="earnings.php"]')){
            const label=document.createElement('span');label.className='nav-label admin-added-label';label.textContent='Account & reports';nav.appendChild(label);
            const earnings=document.createElement('a');earnings.href='earnings.php';earnings.textContent='Earnings & Reports';nav.appendChild(earnings);
            const profile=document.createElement('a');profile.href='admin-profile.php';profile.textContent='Admin Details';nav.appendChild(profile);
        }
    }
    try{
        const response=await fetch('/control-center/admin-summary.php',{headers:{Accept:'application/json'}});
        const data=await response.json();
        if(!data.ok)return;
        const user=document.querySelector('.sidebar-user');
        if(user&&!user.querySelector('.admin-sidebar-photo')){
            const image=document.createElement('img');image.className='admin-sidebar-photo';image.src=data.admin.photo;image.alt=data.admin.name;user.prepend(image);
            const earning=document.createElement('a');earning.className='sidebar-earning';earning.href='earnings.php';earning.innerHTML=`<small>Total earnings</small><strong>₹${Number(data.admin.earnings).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2})}</strong>`;user.insertBefore(earning,user.querySelector('a[href*="logout"]'));
        }
        const stats=document.querySelector('.unified-stats');
        if(stats&&!stats.querySelector('.earnings-dashboard-card')){
            const card=document.createElement('article');card.className='stat-card earnings-dashboard-card';card.innerHTML=`<div class="stat-icon">₹</div><div><small>Total earnings</small><strong>₹${Number(data.admin.earnings).toLocaleString('en-IN',{maximumFractionDigits:0})}</strong><a href="earnings.php">View reports →</a></div>`;stats.appendChild(card);
        }
    }catch{}
});
