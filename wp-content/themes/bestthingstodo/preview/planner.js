const experiences = [
 {id:'palermo',name:'Palermo',description:'Street food and millenary heritage.',image:'palermo-tour-4-1024x576.jpg'},
 {id:'taormina',name:'Taormina',description:'The jewel of Sicily.',image:'taormina-tour-1024x577.jpg'},
 {id:'etna',name:'Mount Etna',description:'Wineries and gorgeous landscapes.',image:'mt.-etna-tour-1024x575.jpg'},
 {id:'agrigento',name:'Agrigento',description:'The stunning Valley of the Temples.',image:'valley-of-the-temples-tour-1024x577.jpg'}
];
const $ = id => document.getElementById(id);
const type = $('trip-type'), form = $('travel-form');
const allowedTypes = [...type.options].map(o=>o.value);
const initialType = new URLSearchParams(location.search).get('type');
if(allowedTypes.includes(initialType)) type.value=initialType;
let selected = new Set(), step=1, detailId=null;
// Store preferences only; never persist name, email or family information.
try { const stored=JSON.parse(sessionStorage.getItem('sicily-preview-selection')||'[]');if(Array.isArray(stored)) selected=new Set(stored.filter(id=>experiences.some(e=>e.id===id))); } catch {}
function saveSelection(){try{sessionStorage.setItem('sicily-preview-selection',JSON.stringify([...selected]));}catch{}}
function group(){return type.value==='group';}
function toggleSelection(id){selected.has(id)?selected.delete(id):selected.add(id);saveSelection();renderSelection();}
function renderSelection(){
 const hasSelection=experiences.some(e=>selected.has(e.id));
 $('to-plans').disabled=!hasSelection;
 $('selection-required').hidden=hasSelection;
 if(!hasSelection && step>1)showStep(1);
 $('selected-list').replaceChildren();
 const active=group()?[]:experiences.filter(e=>selected.has(e.id));
 active.forEach(e=>{const li=document.createElement('li'),text=document.createElement('span'),remove=document.createElement('button');text.textContent=e.name;remove.type='button';remove.className='remove';remove.textContent='Remove';remove.setAttribute('aria-label','Remove '+e.name);remove.addEventListener('click',()=>toggleSelection(e.id));li.append(text,remove);$('selected-list').append(li)});
 $('empty-selection').hidden=active.length>0;
 $('empty-selection').textContent=group()?'Sicily Lovers’ Tour · scheduled itinerary':'Select at least one experience to continue.';
 $('selection-count').textContent=group()?'Departure dates to be supplied by the agency':`${active.length} experience${active.length===1?'':'s'} selected`;
 document.querySelectorAll('[data-select]').forEach(b=>{const on=selected.has(b.dataset.select);b.textContent=on?'Added · remove':'Add to my trip request';b.setAttribute('aria-pressed',String(on));b.closest('.experience-card').classList.toggle('selected',on)});
 if(detailId){$('detail-add').textContent=selected.has(detailId)?'Added · remove':'Add to my trip request';$('detail-add').setAttribute('aria-pressed',String(selected.has(detailId)));}
}
experiences.forEach(e=>{
 const card=document.createElement('article');card.className='experience-card';
 const details=document.createElement('button');details.type='button';details.className='detail-button';details.setAttribute('aria-label','Explore '+e.name);
 const img=document.createElement('img');img.src='https://bestthingstodoinsicily.com/wp-content/uploads/2020/04/'+e.image;img.alt='';img.width=650;img.height=420;img.loading='lazy';const title=document.createElement('span');title.textContent=e.name;details.append(img,title);
 details.addEventListener('click',()=>{detailId=e.id;$('detail-title').textContent=e.name;$('detail-description').textContent=e.description;$('detail-image').src=img.src;renderSelection();$('experience-dialog').showModal()});
 const content=document.createElement('div');content.className='experience-content';const description=document.createElement('p');description.textContent=e.description;const add=document.createElement('button');add.type='button';add.className='button';add.dataset.select=e.id;add.addEventListener('click',()=>toggleSelection(e.id));content.append(description,add);card.append(details,content);$('experience-cards').append(card);
});
$('close-detail').addEventListener('click',()=>$('experience-dialog').close());
$('detail-add').addEventListener('click',()=>toggleSelection(detailId));
function showStep(n){if(n>1 && !experiences.some(e=>selected.has(e.id)))n=1;step=n;for(let i=1;i<=4;i++)$('step-'+i).hidden=i!==n;document.querySelectorAll('.steps li').forEach((li,i)=>{if(i===Math.min(n,3)-1)li.setAttribute('aria-current','step');else li.removeAttribute('aria-current')});const heading=$('step-'+n).querySelector('h2');heading.focus();heading.scrollIntoView({block:'start',behavior:'smooth'});}
function datesChanged(){
 const mode=form.elements['date-mode'].value;
 $('custom-dates').hidden=group();$('custom-dates').disabled=group();$('group-dates').hidden=!group();$('group-dates').disabled=!group();
 ['exact','flexible'].forEach(m=>{const box=$(m+'-fields');box.hidden=mode!==m;box.querySelectorAll('input,select').forEach(f=>f.disabled=group()||mode!==m)});
 $('unknown-message').hidden=mode!=='unknown';
 form.elements.departure.setCustomValidity('');
}
function typeChanged(){
 $('summary-type').textContent=type.selectedOptions[0].textContent;
 $('experience-cards').hidden=group();$('group-intro').hidden=!group();$('package-intro').hidden=type.value!=='package';
 $('experience-heading').textContent=group()?'Discover the Sicily Lovers’ Tour.':'A little inspiration for your trip.';
 $('step-1').querySelector('.intro').textContent=group()?'Choose an operator-scheduled departure in the next step. Dates and availability are supplied by the agency.':'Choose the places that interest you. These are preferences, not a confirmed itinerary.';
 $('ancestry-fields').hidden=type.value!=='ancestry';$('ancestry-fields').disabled=type.value!=='ancestry';datesChanged();renderSelection();if(step!==1)showStep(1);
}
type.addEventListener('change',typeChanged);
form.querySelectorAll('[name="date-mode"]').forEach(r=>r.addEventListener('change',datesChanged));
const today=new Date(),dateMin=[today.getFullYear(),String(today.getMonth()+1).padStart(2,'0'),String(today.getDate()).padStart(2,'0')].join('-');
form.elements.arrival.min=dateMin;form.elements.departure.min=dateMin;form.elements.month.min=dateMin.slice(0,7);
function validateDates(){const a=form.elements.arrival,d=form.elements.departure;d.min=a.value||dateMin;d.setCustomValidity(!group()&&form.elements['date-mode'].value==='exact'&&a.value&&d.value&&d.value<=a.value?'Departure must be after arrival.':'');}
form.elements.arrival.addEventListener('input',validateDates);form.elements.departure.addEventListener('input',validateDates);
$('to-plans').addEventListener('click',()=>showStep(2));document.querySelectorAll('[data-back]').forEach(b=>b.addEventListener('click',()=>showStep(Number(b.dataset.back))));
function dateLabel(value){if(!value)return '';return new Intl.DateTimeFormat('en-US',{month:'long',day:'numeric',year:'numeric'}).format(new Date(value+'T12:00:00'));}
form.addEventListener('submit',event=>{
 event.preventDefault();if(!experiences.some(e=>selected.has(e.id))){showStep(1);return;}validateDates();if(!form.reportValidity())return;
 const data=new FormData(form),mode=data.get('date-mode');
 const when=group()?'Please contact me about upcoming departures':mode==='exact'?dateLabel(data.get('arrival'))+' – '+dateLabel(data.get('departure')):mode==='flexible'?new Intl.DateTimeFormat('en-US',{month:'long',year:'numeric'}).format(new Date(data.get('month')+'-01T12:00:00'))+' · '+data.get('duration'):'Dates not decided — please help me plan';
 const rows=[['Travel style',type.selectedOptions[0].textContent],['Experiences',group()?'Scheduled group itinerary':experiences.filter(e=>selected.has(e.id)).map(e=>e.name).join(', ')||'Please help me choose'],['Travel dates',when],['Travelers',data.get('adults')+' adults · '+data.get('children')+' children'],['Name',data.get('name')],['Email',data.get('email')]];
 if(type.value==='ancestry'){rows.push(['Family hometown',data.get('hometown')||'Not known yet'],['Family surname',data.get('surname')||'Not provided']);}if(data.get('notes'))rows.push(['Your notes',data.get('notes')]);
 const dl=document.createElement('dl');rows.forEach(([label,value])=>{const dt=document.createElement('dt'),dd=document.createElement('dd');dt.textContent=label;dd.textContent=value;dl.append(dt,dd)});$('review-details').replaceChildren(dl);showStep(3);
});
$('simulate').addEventListener('click',()=>showStep(4));$('restart').addEventListener('click',()=>showStep(1));typeChanged();
