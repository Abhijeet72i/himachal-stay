document.addEventListener('DOMContentLoaded',()=>{
    const form=document.querySelector('[data-blog-comment]'),status=document.querySelector('[data-blog-comment-status]');
    if(!form||!status)return;
    const saved=localStorage.getItem('hs_blog_commenter');
    if(saved){try{const data=JSON.parse(saved);form.elements.name.value=data.name||'';form.elements.email.value=data.email||'';form.elements.remember.checked=true}catch(error){}}
    form.addEventListener('submit',async event=>{
        event.preventDefault();const values=Object.fromEntries(new FormData(form));const submit=form.querySelector('button');submit.disabled=true;status.className='gb-comment-status';status.textContent='Submitting your comment…';
        try{const response=await fetch('/api/lead.php',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(values)});const result=await response.json();if(!response.ok||!result.ok)throw new Error(result.message||'Unable to submit comment.');if(form.elements.remember.checked)localStorage.setItem('hs_blog_commenter',JSON.stringify({name:values.name,email:values.email}));else localStorage.removeItem('hs_blog_commenter');status.className='gb-comment-status success';status.textContent='Thank you. Your comment was received for review.';form.elements.message.value='';submit.textContent='Comment submitted ✓';}
        catch(error){status.className='gb-comment-status error';status.textContent=error.message;submit.disabled=false;}
    });
});
