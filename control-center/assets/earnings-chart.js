document.addEventListener('DOMContentLoaded', () => {
    const canvas=document.getElementById('earningsChart');
    const data=window.HS_EARNINGS_DATA||[];
    if(!canvas)return;
    const empty=canvas.parentElement.querySelector('.chart-empty');
    if(!data.length){canvas.hidden=true;empty.hidden=false;return;}
    const ctx=canvas.getContext('2d');
    const draw=()=>{
        const ratio=window.devicePixelRatio||1;
        const width=canvas.parentElement.clientWidth;
        const height=320;
        canvas.width=width*ratio;canvas.height=height*ratio;canvas.style.width=`${width}px`;canvas.style.height=`${height}px`;ctx.scale(ratio,ratio);
        const dark=document.body.classList.contains('admin-dark');
        const color=dark?'#dfe8e2':'#33443a',grid=dark?'#34443a':'#e3e9e4';
        const pad={left:62,right:18,top:20,bottom:48},chartW=width-pad.left-pad.right,chartH=height-pad.top-pad.bottom;
        const max=Math.max(...data.map(d=>Number(d.total)),1)*1.15;
        ctx.clearRect(0,0,width,height);ctx.font='11px Arial';ctx.fillStyle=color;ctx.strokeStyle=grid;ctx.lineWidth=1;
        for(let i=0;i<=4;i++){const y=pad.top+chartH*(i/4);ctx.beginPath();ctx.moveTo(pad.left,y);ctx.lineTo(width-pad.right,y);ctx.stroke();const value=max*(1-i/4);ctx.fillText(`₹${Math.round(value).toLocaleString('en-IN')}`,4,y+4);}
        const slot=chartW/data.length,bar=Math.min(42,slot*.58);
        data.forEach((point,index)=>{const value=Number(point.total),h=chartH*(value/max),x=pad.left+slot*index+(slot-bar)/2,y=pad.top+chartH-h;const gradient=ctx.createLinearGradient(0,y,0,pad.top+chartH);gradient.addColorStop(0,'#397b55');gradient.addColorStop(1,'#cdec57');ctx.fillStyle=gradient;ctx.beginPath();ctx.roundRect(x,y,bar,h,6);ctx.fill();ctx.save();ctx.translate(x+bar/2,height-29);ctx.rotate(data.length>12?-.55:0);ctx.fillStyle=color;ctx.textAlign='center';ctx.fillText(point.label,0,0);ctx.restore();});
    };
    draw();window.addEventListener('resize',draw);new MutationObserver(draw).observe(document.body,{attributes:true,attributeFilter:['class']});
});
