'use strict'
const $=s=>document.getElementById(s)
const show=(s,v)=>$(s).hidden=!v
const photo=b=>'data:image/webp;base64,'+b
const m=location.hash.match(/^#([a-f0-9]{24})\.([a-f0-9]{64})$/)
let key,products=[],visible=[],selected,files=[],frames=[],at=0,x=0,y=0,scroll=0,seq=0
async function read(id){
 const route=m[1]+'/'+id
 const response=await fetch(route+'.bin?v=complete',{credentials:'omit',referrerPolicy:'no-referrer'})
 if(!response.ok)throw Error()
 const buf=new Uint8Array(await response.arrayBuffer())
 const plain=await crypto.subtle.decrypt({name:'AES-GCM',iv:buf.subarray(0,12),additionalData:new TextEncoder().encode(route)},key,buf.subarray(12))
 return JSON.parse(new TextDecoder().decode(plain))
}
function pic(src,id,n,label,click){
 const button=document.createElement('button')
 button.className='pic'
 const img=document.createElement('img');img.src=photo(src);img.alt=id;img.loading='lazy'
 button.append(img)
 for(const [tag,txt] of [['strong',id],['span',label],['em',n]]){
  if(!txt)continue
  const el=document.createElement(tag);el.textContent=txt;button.append(el)
 }
 button.onclick=click
 return button
}
function list(){
 const terms=$('search').value.toLowerCase().trim().split(/\s+/)
 visible=products.filter(p=>(!$('filter').value||p.group===$('filter').value)&&terms.every(t=>(p.sku+' '+p.name).toLowerCase().includes(t)))
 $('count').textContent=visible.length+'商品 ・ '+visible.reduce((n,p)=>n+p.n,0)+'枚'
 $('cards').replaceChildren(...visible.map(p=>pic(p.thumb,p.sku,p.n+'枚',p.name,()=>{scroll=scrollY;history.pushState({sku:p.sku},'');openSku(p)})))
 if(!visible.length)$('cards').textContent='該当する商品がありません。'
}
function gallery(extra){
 frames=files.filter(f=>extra?f[4]:f[2]!=='content')
 $('extra').classList.toggle('active',extra);$('all').classList.toggle('active',!extra)
 $('state').textContent=frames.length+'枚　タップで拡大、左右にスワイプで移動'
 $('frames').replaceChildren(...frames.map((f,i)=>pic(f[3],f[0],extra?'写真':f[2]==='rakuten'?'楽天':String(i+1).padStart(2,'0'),f[1],()=>{zoom(i);$('zoom').showModal()})))
}
async function openSku(p){
 if(!p)return back()
 const current=++seq
 selected=p;files=[];frames=[]
 show('home',false);show('item',true);scrollTo(0,0)
 $('sku').textContent=p.sku;$('name').textContent=p.name
 $('prev').disabled=visible.indexOf(p)<=0;$('next').disabled=visible.indexOf(p)>=visible.length-1
 $('frames').replaceChildren();$('state').textContent='画像を読み込んでいます…';show('extra',false);$('all').disabled=true
 try{
  const data=await read(p.id)
  if(current!==seq)return
  files=data;$('all').disabled=false;show('extra',files.some(f=>f[4]))
  gallery(false)
 }catch{if(current===seq)$('state').textContent='画像を取得できません。一覧に戻り、もう一度お試しください。'}
}
function back(){seq++;$('zoom').close();show('home',true);show('item',false);$('frames').replaceChildren();files=[];frames=[];scrollTo(0,scroll)}
function zoom(i){at=(i+frames.length)%frames.length;$('view').src=photo(frames[at][3]);$('caption').textContent=frames[at][0]+'　'+(at+1)+' / '+frames.length}
$('close').onclick=()=>$('zoom').close()
$('zoom').onclose=()=>$('view').removeAttribute('src')
$('left').onclick=()=>zoom(at-1);$('right').onclick=()=>zoom(at+1)
$('zoom').onkeydown=e=>{if(e.key==='ArrowRight')zoom(at+1);if(e.key==='ArrowLeft')zoom(at-1)}
$('view').ontouchstart=e=>{x=e.touches[0].clientX;y=e.touches[0].clientY}
$('view').ontouchend=e=>{const dx=e.changedTouches[0].clientX-x;if(!e.touches.length&&Math.abs(dx)>55&&Math.abs(dx)>Math.abs(e.changedTouches[0].clientY-y)&&(window.visualViewport?.scale||1)<=1.1)zoom(at+(dx<0?1:-1))}
$('all').onclick=()=>gallery(false);$('extra').onclick=()=>gallery(true)
$('back').onclick=()=>history.back()
onpopstate=e=>{if(e.state?.sku)openSku(products.find(p=>p.sku===e.state.sku));else back()}
function step(n){const p=visible[visible.indexOf(selected)+n];if(p){history.replaceState({sku:p.sku},'');openSku(p)}}
$('prev').onclick=()=>step(-1);$('next').onclick=()=>step(1)
$('search').oninput=list;$('filter').onchange=list
async function start(){
 if(!m)return
 $('loading').textContent='商品一覧を読み込んでいます…'
 try{
  key=await crypto.subtle.importKey('raw',new Uint8Array(m[2].match(/../g).map(x=>parseInt(x,16))),'AES-GCM',false,['decrypt'])
  const data=await read('catalog');products=data.products
  $('stamp').textContent=data.stamp
  $('note').textContent=data.test?'動作確認用です。すべて承認済みのため、再承認は不要です。':'修正はSlackの元のスレッドにSKUと画像番号を添えてご返信ください。'
  for(const p of products)p.group=p.sku.match(/^\d+([a-z]+)/i)?.[1]||'その他'
  for(const g of new Set(products.map(p=>p.group)))$('filter').add(new Option(({mini:'家具',rh:'ベッド',dh:'ドールハウス',sl:'シール',me:'カード'})[g]||g,g))
  list();show('loading',false);show('home',true)
  if(history.state?.sku)await openSku(products.find(p=>p.sku===history.state.sku))
 }catch{$('loading').textContent='このリンクでは画像を開けません。Slackの最新の通知から開き直してください。'}
}
start()

