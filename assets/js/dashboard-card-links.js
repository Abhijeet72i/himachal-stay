document.addEventListener('DOMContentLoaded', () => {
    const cards=[...document.querySelectorAll('.pulse-row article')];
    const destinations=['pending-approvals.php','earnings.php?period=month','index.php?page=integrations'];
    cards.forEach((card,index)=>{
        const href=destinations[index]||card.querySelector('a')?.getAttribute('href');
        if(!href)return;
        card.classList.add('dashboard-clickable-card');
        card.tabIndex=0;card.setAttribute('role','link');
        if(!card.querySelector('.card-link-arrow')){
            const arrow=document.createElement('span');arrow.className='card-link-arrow';arrow.textContent='→';card.appendChild(arrow);
        }
        const open=()=>{location.href=href;};
        card.addEventListener('click',(event)=>{if(event.target.closest('a'))return;open();});
        card.addEventListener('keydown',(event)=>{if(event.key==='Enter'||event.key===' '){event.preventDefault();open();}});
    });
});
