// Animations au défilement. Rien n'est caché si l'utilisateur demande moins de mouvement.
if (window.matchMedia("(prefers-reduced-motion: no-preference)").matches) {

    const elements = document.querySelectorAll(
        "main .section h2, .project, .sous-titre, .rows > div, .section .lead, .section .actions, .contact-email"
    );

    const apparition = new IntersectionObserver((entries) => {
        // les éléments visibles en même temps arrivent l'un après l'autre
        entries.filter((e) => e.isIntersecting).forEach((entry, i) => {
            entry.target.style.setProperty("--delai", i * 0.12 + "s");
            entry.target.classList.add("vu");
            apparition.unobserve(entry.target);
        });
    }, { threshold: 0.15 });

    elements.forEach((el) => {
        el.classList.add("cache");
        apparition.observe(el);
    });

    // barre de progression
    const barre = document.createElement("div");
    barre.className = "progression";
    document.body.append(barre);

    const avancer = () => {
        const total = document.documentElement.scrollHeight - window.innerHeight;
        barre.style.transform = "scaleX(" + (total > 0 ? window.scrollY / total : 0) + ")";
    };
    window.addEventListener("scroll", avancer, { passive: true });
    avancer();
}