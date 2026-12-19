// MAAM INGÉNIERIE — interactions légères, sans dépendance (pages rapides en 4G)
document.documentElement.classList.remove('no-js');

// Menu mobile
const boutonMenu = document.querySelector('[data-menu-bouton]');
const menu = document.querySelector('[data-menu]');
if (boutonMenu && menu) {
    const basculer = (ouvert) => {
        boutonMenu.setAttribute('aria-expanded', String(ouvert));
        menu.classList.toggle('hidden', !ouvert);
        document.body.classList.toggle('overflow-hidden', ouvert);
        const libelle = boutonMenu.querySelector('.sr-only');
        if (libelle) libelle.textContent = ouvert ? 'Fermer le menu' : 'Ouvrir le menu';
    };
    // Fermer après un choix, et si l'écran repasse en format ordinateur
    menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => basculer(false)));
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (e) => e.matches && basculer(false));
    boutonMenu.addEventListener('click', () => basculer(boutonMenu.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && basculer(false));
}

// Sous-menu « Nos services » (ordinateur) : clavier + clic
document.querySelectorAll('[data-sousmenu]').forEach((bloc) => {
    const bouton = bloc.querySelector('button');
    const liste = bloc.querySelector('[data-sousmenu-liste]');
    const fermer = () => { bouton.setAttribute('aria-expanded', 'false'); liste.classList.add('hidden'); };
    bouton.addEventListener('click', () => {
        const ouvert = bouton.getAttribute('aria-expanded') === 'true';
        bouton.setAttribute('aria-expanded', String(!ouvert));
        liste.classList.toggle('hidden', ouvert);
    });
    bloc.addEventListener('mouseenter', () => { bouton.setAttribute('aria-expanded', 'true'); liste.classList.remove('hidden'); });
    bloc.addEventListener('mouseleave', fermer);
    bloc.addEventListener('focusout', (e) => { if (!bloc.contains(e.relatedTarget)) fermer(); });
    document.addEventListener('keydown', (e) => e.key === 'Escape' && fermer());
});

// En-tête : ombre légère au défilement
const entete = document.querySelector('[data-entete]');
if (entete) {
    const maj = () => entete.classList.toggle('shadow-[0_1px_0_#E3DED5]', window.scrollY > 8);
    maj();
    window.addEventListener('scroll', maj, { passive: true });
}

// Apparition douce au défilement
const elements = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entrees) => {
        entrees.forEach((e) => {
            if (e.isIntersecting) { e.target.classList.add('est-visible'); obs.unobserve(e.target); }
        });
    }, { rootMargin: '0px 0px -8% 0px' });
    elements.forEach((el) => obs.observe(el));
} else {
    elements.forEach((el) => el.classList.add('est-visible'));
}

// Comparateur avant / après
document.querySelectorAll('[data-comparateur]').forEach((bloc) => {
    const curseur = bloc.querySelector('input[type="range"]');
    const maj = () => bloc.style.setProperty('--pos', `${curseur.value}%`);
    curseur.addEventListener('input', maj);
    maj();
});

// Carte : chargée seulement à la demande du visiteur (pas de cookie tiers sans action)
document.querySelectorAll('[data-carte]').forEach((bloc) => {
    bloc.querySelector('button')?.addEventListener('click', () => {
        const iframe = document.createElement('iframe');
        iframe.src = bloc.dataset.carte;
        iframe.title = 'Carte de localisation de MAAM INGÉNIERIE';
        iframe.loading = 'lazy';
        iframe.referrerPolicy = 'no-referrer-when-downgrade';
        iframe.className = 'absolute inset-0 h-full w-full border-0';
        bloc.replaceChildren(iframe);
    });
});

// Formulaire : aperçu et contrôle des photos (1 à 5), état d'envoi
const formulaire = document.querySelector('[data-formulaire-avis]');
if (formulaire) {
    const champ = formulaire.querySelector('input[type="file"]');
    const apercu = formulaire.querySelector('[data-apercu]');
    const message = formulaire.querySelector('[data-photos-message]');
    const max = Number(champ.dataset.max || 5);
    const maxOctets = Number(champ.dataset.maxKo || 10240) * 1024;

    champ.addEventListener('change', () => {
        apercu.replaceChildren();
        let erreur = '';
        const fichiers = [...champ.files];
        if (fichiers.length > max) erreur = `Vous pouvez joindre ${max} photos au maximum.`;
        fichiers.forEach((f) => {
            if (f.size > maxOctets) erreur = `« ${f.name} » dépasse ${Math.round(maxOctets / 1048576)} Mo.`;
            if (!f.type.startsWith('image/')) return;
            const li = document.createElement('li');
            li.className = 'relative aspect-square overflow-hidden bg-sable';
            const img = document.createElement('img');
            img.src = URL.createObjectURL(f);
            img.alt = '';
            img.className = 'h-full w-full object-cover';
            img.onload = () => URL.revokeObjectURL(img.src);
            li.append(img);
            apercu.append(li);
        });
        champ.setCustomValidity(erreur);
        message.textContent = erreur || (fichiers.length ? `${fichiers.length} photo${fichiers.length > 1 ? 's' : ''} sélectionnée${fichiers.length > 1 ? 's' : ''}.` : '');
        message.classList.toggle('text-terre', !!erreur);
    });

    formulaire.addEventListener('submit', () => {
        const bouton = formulaire.querySelector('[type="submit"]');
        bouton.disabled = true;
        bouton.querySelector('[data-libelle]').textContent = 'Envoi en cours…';
    });
}

// Consentement à la mesure d'audience (affiché seulement si un outil est configuré)
const bandeau = document.querySelector('[data-consentement]');
if (bandeau) {
    const charger = () => {
        const s = document.createElement('script');
        s.defer = true;
        s.src = bandeau.dataset.script;
        if (bandeau.dataset.domaine) s.dataset.domain = bandeau.dataset.domaine;
        if (bandeau.dataset.websiteId) s.dataset.websiteId = bandeau.dataset.websiteId;
        document.head.append(s);
    };
    const choix = localStorage.getItem('maam-consentement');
    if (choix === 'oui') charger();
    else if (!choix) bandeau.classList.remove('hidden');
    bandeau.querySelectorAll('[data-choix]').forEach((b) => b.addEventListener('click', () => {
        localStorage.setItem('maam-consentement', b.dataset.choix);
        bandeau.classList.add('hidden');
        if (b.dataset.choix === 'oui') charger();
    }));
    document.querySelectorAll('[data-gerer-cookies]').forEach((l) => l.addEventListener('click', (e) => {
        e.preventDefault();
        bandeau.classList.remove('hidden');
    }));
}
