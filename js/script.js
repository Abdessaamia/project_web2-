// 1. Validation du formulaire de contact : une erreur sous chaque champ
function verifier(champ, minimum, message) {
    let valeur = document.getElementById(champ).value.trim();
    let valide = valeur.length >= minimum;
    if (champ === "email") { valide = valeur.includes("@") && valeur.includes("."); }
    document.getElementById("err-" + champ).textContent = valide ? "" : message;
    return valide;
}

let formContact = document.getElementById("form-contact");
if (formContact) {
    formContact.addEventListener("submit", function (evenement) {
        let nom = verifier("nom", 2, "Nom : 2 caractères minimum.");
        let email = verifier("email", 5, "Adresse e-mail non valide.");
        let sujet = verifier("sujet", 3, "Sujet : 3 caractères minimum.");
        let contenu = verifier("contenu", 10, "Message : 10 caractères minimum.");
        if (!nom || !email || !sujet || !contenu) {
            evenement.preventDefault(); // bloque l'envoi
        }
    });

    let message = document.getElementById("contenu");
    function compter() {
        document.getElementById("compteur").textContent = message.value.length + " caractère(s), 10 minimum";
    }
    message.addEventListener("input", compter);
    compter();
}

// 2. Liste des villes selon le pays choisi
let choixPays = document.getElementById("filtre-pays");
let choixVille = document.getElementById("filtre-ville");

function majVilles() {
    let options = choixVille.querySelectorAll("option");
    for (let i = 1; i < options.length; i++) {
        if (choixPays.value === "0" || options[i].className === "pays-" + choixPays.value) {
            options[i].style.display = "";
        } else {
            options[i].style.display = "none";
            if (options[i].value === choixVille.value) { choixVille.value = "0"; }
        }
    }
}
if (choixPays && choixVille) {
    choixPays.addEventListener("change", majVilles);
    majVilles();
}

// 3. Confirmation avant suppression
let formulaires = document.querySelectorAll("form.confirmer");
for (let i = 0; i < formulaires.length; i++) {
    formulaires[i].addEventListener("submit", function (evenement) {
        if (!confirm("Confirmer la suppression ?")) {
            evenement.preventDefault();
        }
    });
}

// 4. Lightbox : clic pour agrandir, Échap pour fermer, flèches pour naviguer
let images = document.querySelectorAll(".zoom");
let boite = document.getElementById("lightbox");
let courant = 0;

function afficher(n) {
    if (n < 0) { n = images.length - 1; }
    if (n >= images.length) { n = 0; }
    courant = n;
    document.getElementById("lb-image").src = images[n].src;
    document.getElementById("lb-legende").textContent = images[n].alt;
    boite.style.display = "flex";
}

for (let i = 0; i < images.length; i++) {
    images[i].addEventListener("click", function () { afficher(i); });
}

document.getElementById("lb-prec").addEventListener("click", function () { afficher(courant - 1); });
document.getElementById("lb-suiv").addEventListener("click", function () { afficher(courant + 1); });
document.getElementById("lb-fermer").addEventListener("click", function () { boite.style.display = "none"; });

document.addEventListener("keydown", function (evenement) {
    if (boite.style.display !== "flex") { return; }
    if (evenement.key === "Escape") { boite.style.display = "none"; }
    if (evenement.key === "ArrowLeft") { afficher(courant - 1); }
    if (evenement.key === "ArrowRight") { afficher(courant + 1); }
});
