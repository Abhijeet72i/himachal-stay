<?php
declare(strict_types=1);
$pageTitle = 'Search Himachal Stay';
$currentPage = 'search';
include __DIR__ . '/includes/header.php';
$query = trim((string)($_GET['q'] ?? ''));
?>
<main>
    <section class="inner-hero"><div class="container"><h1>Search Himachal Stay</h1><p>Find tours, taxis, destinations, guides and glossary terms.</p></div></section>
    <section style="padding:70px 0 100px;background:#f7faf8">
        <div class="container" style="max-width:980px">
            <form id="fullSiteSearch" style="display:flex;gap:10px;padding:14px;border:1px solid #d9e4dd;border-radius:14px;background:#fff">
                <input type="search" name="q" value="<?=htmlspecialchars($query)?>" placeholder="Search Shimla, Manali, taxi, hotel…" required style="flex:1;padding:13px;border:0;outline:0;font:inherit">
                <button type="submit" style="padding:12px 22px;border:0;border-radius:9px;color:#fff;background:#1d704b;font-weight:800">Search</button>
            </form>
            <div id="fullSiteSearchResults" aria-live="polite" style="display:grid;gap:12px;margin-top:24px"></div>
        </div>
    </section>
</main>
<script>
(() => {
    const form=document.getElementById('fullSiteSearch');
    const box=document.getElementById('fullSiteSearchResults');
    const escape=value=>{const node=document.createElement('span');node.textContent=String(value||'');return node.innerHTML;};
    async function search(query){
        if(!query){box.innerHTML='';return;}
        box.innerHTML='<p>Searching…</p>';
        try{
            const data=await fetch('/api/site-search-v3.php?q='+encodeURIComponent(query)).then(response=>response.json());
            const items=data.results||[];
            box.innerHTML=items.length?items.map(item=>`<a href="${escape(item.url)}" style="display:grid;gap:4px;padding:18px;border:1px solid #d9e4dd;border-radius:12px;color:#173428;background:#fff;text-decoration:none"><small style="color:#1f73c9">${escape(item.type)}</small><strong>${escape(item.title)}</strong><span style="color:#65766d">${escape(item.description)}</span></a>`).join(''):'<p>No matching result found.</p>';
        }catch{box.innerHTML='<p>Search is temporarily unavailable. Please contact our travel team.</p>';}
    }
    form.addEventListener('submit',event=>{event.preventDefault();const q=new FormData(form).get('q');history.replaceState(null,'','?q='+encodeURIComponent(q));search(q);});
    search(<?=json_encode($query, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)?>);
})();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
