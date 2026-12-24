@php
    $croisieres = $voyageorganisers->merge($packsetranger)->merge($offres)->merge($voyagealacarts)
        ->merge($aidelfitre ?? [])
        ->filter(fn ($sejour) => $sejour->Croisiere == 1 && $sejour->pays_id != 1
            && $sejour->statut === 'public' && $sejour->top == 1 && $sejour->is_delete == 0)
        ->sortByDesc('id');
@endphp
@if($croisieres->isNotEmpty())
<style>
#oc-croisieres{--oc-ink:#0f2554;--oc-text:#2a3552;--oc-accent:#f7810f;--oc-line:#e3e8f2;--oc-dot:#c9d1df;
  font-family:'Poppins',system-ui,sans-serif;background:#fff;color:var(--oc-text);padding:48px 0 40px;overflow:hidden}
#oc-croisieres *,#oc-croisieres *::before,#oc-croisieres *::after{box-sizing:border-box}
#oc-croisieres .oc-wrap{max-width:1140px;margin:0 auto;padding:0 20px}

/* En-tête */
#oc-croisieres .oc-hero{position:relative;padding:8px 0 28px}
#oc-croisieres .oc-hero-img{position:absolute;top:-48px;right:-20px;width:min(50%,480px);height:calc(100% + 48px);
  background:url('{{ asset('images/1784033976202671659Santorini_20210602155230.webp') }}') right top/cover no-repeat;
  -webkit-mask-image:linear-gradient(to left,#000 55%,transparent);mask-image:linear-gradient(to left,#000 55%,transparent);
  border-bottom-left-radius:60% 30%;pointer-events:none}
#oc-croisieres .oc-hero>*:not(.oc-hero-img){position:relative}
#oc-croisieres .oc-eyebrow{display:flex;align-items:center;gap:14px;margin:0;color:var(--oc-accent);font-weight:600;letter-spacing:.18em;font-size:.85rem;text-transform:uppercase}
#oc-croisieres .oc-eyebrow::after{content:"";width:100px;height:2px;background:var(--oc-accent)}
#oc-croisieres h2.oc-title{margin:18px 0 20px;font-family:inherit;font-size:clamp(2rem,5.5vw,3.3rem);line-height:1.1;font-weight:800;color:var(--oc-ink);letter-spacing:-.02em;text-align:left}
#oc-croisieres h2.oc-title em{font-style:normal;color:var(--oc-accent);display:block}
#oc-croisieres .oc-lead{max-width:62ch;margin:0;font-size:1.02rem;line-height:1.6;color:var(--oc-text)}

/* Carrousel */
#oc-croisieres .oc-carousel{position:relative;margin-top:28px; }
#oc-croisieres .oc-track{display:flex;gap:24px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:6px 4px 20px}
#oc-croisieres .oc-track::-webkit-scrollbar{display:none}
#oc-croisieres .oc-card{position:relative;flex:0 0 min(86%,350px);scroll-snap-align:start;background:#fff;border-radius:24px;
 overflow:hidden;display:flex;flex-direction:column}
#oc-croisieres .oc-photo{position:relative;height:220px;background:#dfe8f5}
#oc-croisieres .oc-photo img{width:100%;height:100%;object-fit:cover;display:block}
#oc-croisieres .oc-body{padding:20px 22px 24px;display:flex;flex-direction:column;gap:14px;flex:1}
#oc-croisieres .oc-body h3{margin:0;font-family:inherit;font-size:1.3rem;line-height:1.25;font-weight:700;color:var(--oc-ink)}
#oc-croisieres .oc-body h3 a{color:inherit;text-decoration:none}
#oc-croisieres .oc-meta{display:flex;align-items:center;flex-wrap:wrap;gap:8px 14px;font-size:.88rem;color:var(--oc-ink)}
#oc-croisieres .oc-meta i.oc-sep{width:1px;height:22px;background:var(--oc-line)}
#oc-croisieres .oc-price{margin-top:auto;font-size:.8rem}
#oc-croisieres .oc-price b{display:block;font-size:1.8rem;line-height:1.2;color:var(--oc-accent);font-weight:700;letter-spacing:-.02em}
#oc-croisieres .oc-btn{display:flex;align-items:center;justify-content:center;gap:10px;background:var(--oc-accent);color:#fff!important;
  text-decoration:none!important;font-weight:600;font-size:1.05rem;padding:16px;border-radius:999px;transition:filter .15s}
#oc-croisieres .oc-btn:hover{filter:brightness(1.07)}

/* Flèches + points */
#oc-croisieres .oc-nav{position:absolute;top:34%;width:44px;height:44px;border-radius:50%;border:0;background:#fff;color:var(--oc-ink);
  box-shadow:0 6px 18px rgba(15,37,84,.2);cursor:pointer;display:grid;place-items:center;z-index:2;padding:0}
#oc-croisieres .oc-prev{left:-12px}
#oc-croisieres .oc-next{right:-12px}
#oc-croisieres .oc-dots{display:flex;justify-content:center;gap:12px;margin-top:6px}
#oc-croisieres .oc-dot{width:14px;height:14px;border-radius:50%;border:0;background:var(--oc-dot);padding:0;cursor:pointer}
#oc-croisieres .oc-dot[aria-current="true"]{background:var(--oc-accent)}
#oc-croisieres .oc-nav:focus-visible,#oc-croisieres .oc-dot:focus-visible,#oc-croisieres .oc-btn:focus-visible{outline:3px solid var(--oc-ink);outline-offset:3px}

@media(max-width:600px){
  #oc-croisieres .oc-nav{display:none}
  #oc-croisieres .oc-hero-img{opacity:.5}
}
#oc-croisieres .oc-card{border:1px solid var(--oc-line);box-shadow:0 6px 16px #0f255410}
#oc-croisieres .oc-nav:disabled{opacity:.45;cursor:default}
#oc-croisieres .oc-carousel [hidden]{display:none}
#oc-croisieres .oc-hero-img{width:42%}
#oc-croisieres .oc-title,#oc-croisieres .oc-lead{max-width:59%}
#oc-croisieres .oc-dot{padding:0}
@media(max-width:760px){
  #oc-croisieres .oc-hero-img{position:relative;inset:auto;width:100%;height:185px;opacity:1;mask-image:none;-webkit-mask-image:none;border-radius:20px;margin-bottom:24px;background-position:center}
  #oc-croisieres .oc-title,#oc-croisieres .oc-lead{max-width:none}
  #oc-croisieres{padding-top:2rem!important}
}
</style>
<section id="oc-croisieres" style="padding-top:8rem !important">
  <div class="oc-wrap">

    <div class="oc-hero">
      <div class="oc-hero-img" role="img" aria-label="Village blanc aux dômes bleus au bord de la mer"></div>
      <p class="oc-eyebrow">Nos croisières</p>
      <h2 class="oc-title">Découvrez les plus belles <em>croisières</em> à travers le monde</h2>
      <p class="oc-lead">Avec Olé Voyages, réservez votre croisière MSC, Costa ou Royal Caribbean depuis le Maroc, avec des itinéraires en Méditerranée, en Europe, en Asie et aux Amériques, et des forfaits incluant les vols selon les offres.</p>
    </div>

    <div class="oc-carousel" aria-label="Croisières">
      <button type="button" aria-controls="oc-track" class="oc-nav oc-prev" aria-label="Précédent">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg>
      </button>

      <div class="oc-track" id="oc-track" tabindex="0" aria-label="Programmes de croisière">
        @foreach ($croisieres as $value)
      <article class="oc-card">
          <div class="oc-photo">
            <img loading="lazy" width="350" height="220" src="{{ $value->photo() }}" alt="{{ $value->photoAlt() }}">
          </div>

          <div class="oc-body">
            <div><span class="badge badge-primary">{{ $value->a_la_carte || $value->categorie_id == 2 ? 'À LA CARTE' : 'EN GROUPE' }}</span></div>
            <h3><a href="{{ $value->chemin() }}">{{ $value->titre }}</a></h3>

            <div class="oc-meta">
              <span><i class="fa fa-calendar" aria-hidden="true"></i> {{ $value->jour }} jours / {{ $value->nuit }} nuits</span>
              <i class="oc-sep"></i>
              <span><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $value->ville?->nom }}</span>
            </div>

            @if($depart = $value->dates->first(fn ($date) => $date->dateDebut >= now('Africa/Casablanca')->toDateString() && $date->dateFin >= $date->dateDebut))
              <span>Prochain départ : {{ \Carbon\Carbon::parse($depart->dateDebut)->format('d/m/Y') }}</span>
            @else
              <span>Prochaines dates bientôt</span>
            @endif
            <div class="oc-price">À partir de <b>{{ number_format($value->prix, 0, ',', ' ') }} DH / personne</b></div>

            <a href="{{ $value->chemin() }}" class="oc-btn">Voir le programme ›</a>
          </div>
        </article>
        @endforeach
      </div>
      <button type="button" aria-controls="oc-track" class="oc-nav oc-next" aria-label="Suivant">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
      </button>

      <div class="oc-dots" id="oc-dots"></div>
    </div>

  </div>
</section>
<script>
(() => {
    const root = document.getElementById('oc-croisieres');
    const track = root.querySelector('.oc-track');
    const dots = root.querySelector('.oc-dots');
    const prev = root.querySelector('.oc-prev');
    const next = root.querySelector('.oc-next');
    let stops = [];
    let current = 0;

    function update() {
        current = stops.reduce((best, x, i) =>
            Math.abs(track.scrollLeft - x) < Math.abs(track.scrollLeft - stops[best]) ? i : best, 0);
        prev.disabled = current === 0;
        next.disabled = current === stops.length - 1;
        Array.from(dots.children).forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
    }
    function go(index) {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        track.scrollTo({left: stops[index], behavior: reduced ? 'instant' : 'smooth'});
    }
    function layout() {
        const end = Math.max(0, track.scrollWidth - track.clientWidth);
        stops = [0];
        for (const card of track.children) {
            const left = card.offsetLeft - track.firstElementChild.offsetLeft;
            if (left > 0 && left < end - 1) stops.push(left);
        }
        if (end > 1) stops.push(end);
        prev.hidden = next.hidden = dots.hidden = stops.length < 2;
        dots.replaceChildren();
        stops.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'oc-dot';
            dot.setAttribute('aria-label', 'Afficher le groupe de croisières ' + (i + 1));
            dot.onclick = () => go(i);
            dots.appendChild(dot);
        });
        update();
    }
    prev.onclick = () => go(current - 1);
    next.onclick = () => go(current + 1);
    track.addEventListener('scroll', update, {passive:true});
    window.addEventListener('resize', layout);
    layout();
})();
</script>
@endif
