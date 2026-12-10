const previewAssetBase = new URL('assets/icons/', document.currentScript.src).href;
const reasons=[['Native Specialists, Zero Middlemen','High-quality services with the best value for your money—direct from Sicily with no third-party markups.'],['Our Personal Touch','We personally design your journey to share the most authentic side of our beloved island—you’ll absorb the true Sicilian atmosphere and feel like family!'],['Sicily Highlights & Off-the-Beaten-Path Gems','Thoughtful itineraries blending famous landmarks with hidden spots and memorable, hands-on experiences alongside local Sicilians.'],['Eat Like a Local','Savor an endless variety of high-quality Sicilian dishes across traditional restaurants, family tables, and local food producers—cooked with passion by the people who know these flavors best.'],['Finest Hotels with Exceptional Value','Relax in vetted boutique hotels, historic residences, and 4- & 5-star properties—always located right in the heart of historic towns or steps from the sea.'],['Fluent English-Speaking Guides, Drivers & Tour Leaders','Enjoy deep cultural storytelling and zero language gaps—with deeply knowledgeable local guides and dedicated daily support helping you connect effortlessly with Sicilians.'],['True Flexibility & Dedicated Care','We listen closely to your needs—from the moment you reach out to your time on the road—adapting effortlessly to your style, pace, and preferences so you feel completely at ease.'],['Complimentary Sicilian Ancestry Research','Have Sicilian roots? Every tour includes free family history research to help you trace your heritage, visit your ancestral towns, and—whenever possible—meet living relatives in Sicily.']];
const icons=["native-specialists.jpeg", "personal-touch.png", "sicily-highlights.jpeg", "eat-like-a-local.png", "finest-hotels.jpeg", "english-speaking-guides.png", "dedicated-care.jpeg", "ancestry-research.png"];
document.getElementById('reasons').innerHTML=reasons.map((r,i)=>`<article class="reason"><img class="reason-icon" src="${previewAssetBase}${icons[i]}" alt="" width="56" height="56" loading="lazy" decoding="async"><h3>${r[0]}</h3><p>${r[1]}</p></article>`).join('');
const menu=document.querySelector('.menu-toggle'),nav=document.querySelector('nav');menu.addEventListener('click',()=>{const open=menu.getAttribute('aria-expanded')!=='true';menu.setAttribute('aria-expanded',String(open));nav.classList.toggle('open',open)});nav.addEventListener('click',e=>{if(e.target.closest('a')){nav.classList.remove('open');menu.setAttribute('aria-expanded','false')}});

// Reflect the selected in-page navigation without changing link widths.
function updateNavigationState() {
  nav.querySelectorAll('a:not(.button)').forEach(link => {
    const active = link.getAttribute('href').startsWith('#') && link.hash === location.hash;
    if (active) link.setAttribute('aria-current', 'location');
    else link.removeAttribute('aria-current');
  });
}
window.addEventListener('hashchange', updateNavigationState);
updateNavigationState();
