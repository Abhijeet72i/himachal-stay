(function(){
async function init(){
    const stories=[...document.querySelectorAll('.tc-story')];
    if(!stories.length)return;
    document.querySelector('.tc-promo h2')?.replaceChildren(document.createTextNode('Flash up to 40% off selected tour packages'));
    stories.forEach(story=>{const label=story.querySelector('small');if(label)label.textContent='Himachal Stay trip highlight'});
    const slug=new URLSearchParams(location.search).get('tour');
    if(!slug)return;
    try{
        const response=await fetch(`/api/tour-review.php?tour=${encodeURIComponent(slug)}`,{headers:{Accept:'application/json'}});
        const result=await response.json();
        if(!response.ok||!result.ok||!result.reviews?.length)return;
        result.reviews.slice(0,stories.length).forEach((review,index)=>{
            stories[index].querySelector('p').textContent=`“${review.review_text}”`;
            stories[index].querySelector('strong').textContent=review.customer_name;
            stories[index].querySelector('small').textContent=`Approved customer review · ${review.overall_rating}/5`;
        });
    }catch(error){}
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',()=>setTimeout(init,0));else setTimeout(init,0);
})();
