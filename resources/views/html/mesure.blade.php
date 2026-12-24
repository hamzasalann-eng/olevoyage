<aside hidden id="consentement" class="fixed-bottom p-3 bg-white shadow text-dark" style="z-index:10000">
Autorisez-vous les cookies de mesure d’audience Google et de publicité Meta ?
<button class="btn btn-primary" type="button" data-choice="oui">Accepter</button>
<button class="btn btn-light" type="button" data-choice="non">Refuser</button>
</aside>
<script>
(() => {
    const panel = document.querySelector('#consentement');
    const key = 'ole-mesure';
    let choice;
    try { choice = localStorage.getItem(key); } catch {}
    panel.hidden = !!choice;
    document.querySelector('#preferences')?.addEventListener('click', () => panel.hidden = false);
    panel.querySelectorAll('button').forEach(button => button.onclick = () => {
        try { localStorage.setItem(key, button.dataset.choice); } catch { panel.hidden = true; return; }
        location.reload();
    });
    if (choice !== 'oui') return;
    window.dataLayer = window.dataLayer || [];
    document.addEventListener('click', event => {
        const link = event.target.closest('a');
        if (!link) return;
        if (link.hostname === 'wa.me') dataLayer.push({event:'whatsapp_click'});
        if (link.protocol === 'tel:') dataLayer.push({event:'phone_click'});
    }, true);
    @if(session('lead_saved'))
        dataLayer.push({event:'generate_lead'});
    @endif
    !function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '654231552447857');
fbq('track', 'PageView');
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KNT3W9B');
})();
</script>
