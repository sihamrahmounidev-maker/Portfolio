document.documentElement.classList.add("js");

const bouton = document.querySelector(".menu-btn");
const menu = document.querySelector("#menu");

// Menu mobile : ouvrir et fermer
function basculerMenu(ouvert) {
    menu.classList.toggle("open", ouvert);
    bouton.setAttribute("aria-expanded", ouvert);
    bouton.textContent = ouvert ? "Fermer" : "Menu";
}

bouton.addEventListener("click", () => basculerMenu(!menu.classList.contains("open")));
menu.addEventListener("click", (e) => {
    if (e.target.closest("a")) basculerMenu(false);
});
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") basculerMenu(false);
});

// Souligner dans le menu la section qu'on est en train de lire
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        menu.querySelectorAll("a").forEach((lien) => {
            const actif = lien.getAttribute("href") === "#" + entry.target.id;
            if (actif) lien.setAttribute("aria-current", "true");
            else lien.removeAttribute("aria-current");
        });
    });
}, { rootMargin: "-40% 0px -55% 0px" });

document.querySelectorAll("main section").forEach((section) => observer.observe(section));