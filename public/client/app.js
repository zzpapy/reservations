// Client JavaScript de l'API de réservations.
// Même origine que le site : pas de CORS, on appelle directement /api.

const API = '/api';
const CLE_TOKEN = 'reservations_token';

const blocConnexion = document.getElementById('connexion');
const blocAppli = document.getElementById('appli');
const formulaire = document.getElementById('formulaire-connexion');
const champEmail = document.getElementById('email');
const champMotDePasse = document.getElementById('password');
const boutonDeconnexion = document.getElementById('deconnexion');
const zoneMessage = document.getElementById('message');
const listeCreneaux = document.getElementById('creneaux');
const listeReservations = document.getElementById('reservations');

function token() {
    return sessionStorage.getItem(CLE_TOKEN);
}

function afficherMessage(texte, erreur = false) {
    zoneMessage.textContent = texte;
    zoneMessage.className = erreur ? 'message message--erreur' : 'message';
}

function effacerMessage() {
    zoneMessage.textContent = '';
    zoneMessage.className = 'message cache';
}

function creerElement(balise, classe, texte) {
    const element = document.createElement(balise);
    if (classe) {
        element.className = classe;
    }
    if (texte !== undefined) {
        element.textContent = texte;
    }
    return element;
}

async function appel(chemin, options = {}) {
    const entetes = { Accept: 'application/json' };
    if (options.body) {
        entetes['Content-Type'] = 'application/json';
    }
    if (token()) {
        entetes.Authorization = 'Bearer ' + token();
    }

    const reponse = await fetch(API + chemin, { ...options, headers: entetes });

    let donnees = null;
    if (reponse.status !== 204) {
        try {
            donnees = await reponse.json();
        } catch (erreur) {
            donnees = null;
        }
    }

    return { statut: reponse.status, donnees };
}

function formaterJour(jour) {
    const [annee, mois, numero] = jour.split('-').map(Number);
    const date = new Date(annee, mois - 1, numero);
    return date.toLocaleDateString('fr-FR', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
}

function libelleCreneau(creneau) {
    return formaterJour(creneau.jour) + ' - ' + creneau.debut + ' - ' + creneau.fin;
}

function afficherConnexion() {
    blocConnexion.classList.remove('cache');
    blocAppli.classList.add('cache');
    boutonDeconnexion.classList.add('cache');
}

function afficherAppli() {
    blocConnexion.classList.add('cache');
    blocAppli.classList.remove('cache');
    boutonDeconnexion.classList.remove('cache');
}

function deconnecter(texte) {
    sessionStorage.removeItem(CLE_TOKEN);
    afficherConnexion();
    if (texte) {
        afficherMessage(texte, true);
    } else {
        effacerMessage();
    }
}

function dessinerCreneaux(creneaux, reservationParCreneau) {
    listeCreneaux.replaceChildren();

    if (creneaux.length === 0) {
        listeCreneaux.appendChild(creerElement('li', 'liste__element', 'Aucun créneau pour le moment.'));
        return;
    }

    creneaux.forEach((creneau) => {
        const ligne = creerElement('li', 'liste__element');
        ligne.appendChild(creerElement('span', '', libelleCreneau(creneau)));

        const actions = creerElement('div', 'actions');

        if (creneau.disponible) {
            const bouton = creerElement('button', 'bouton', 'Réserver');
            bouton.type = 'button';
            bouton.addEventListener('click', () => reserver(creneau.id));
            actions.appendChild(bouton);
        } else if (reservationParCreneau.has(creneau.id)) {
            actions.appendChild(creerElement('span', 'etat etat--moi', 'Réservé par vous'));
            const bouton = creerElement('button', 'bouton bouton--danger', 'Annuler');
            bouton.type = 'button';
            bouton.addEventListener('click', () => annuler(reservationParCreneau.get(creneau.id)));
            actions.appendChild(bouton);
        } else {
            actions.appendChild(creerElement('span', 'etat', 'Réservé'));
        }

        ligne.appendChild(actions);
        listeCreneaux.appendChild(ligne);
    });
}

function dessinerReservations(reservations) {
    listeReservations.replaceChildren();

    if (reservations.length === 0) {
        listeReservations.appendChild(creerElement('li', 'liste__element', "Tu n'as aucune réservation."));
        return;
    }

    reservations.forEach((reservation) => {
        const ligne = creerElement('li', 'liste__element');
        ligne.appendChild(creerElement('span', '', libelleCreneau(reservation.creneau)));

        const bouton = creerElement('button', 'bouton bouton--danger', 'Annuler');
        bouton.type = 'button';
        bouton.addEventListener('click', () => annuler(reservation.id));
        ligne.appendChild(bouton);

        listeReservations.appendChild(ligne);
    });
}

async function charger() {
    const [creneaux, reservations] = await Promise.all([
        appel('/creneaux'),
        appel('/reservations'),
    ]);

    if (reservations.statut === 401) {
        deconnecter('Session expirée, reconnecte-toi.');
        return;
    }

    const reservationParCreneau = new Map();
    reservations.donnees.data.forEach((reservation) => {
        reservationParCreneau.set(reservation.creneau.id, reservation.id);
    });

    dessinerCreneaux(creneaux.donnees.data, reservationParCreneau);
    dessinerReservations(reservations.donnees.data);
}

async function reserver(idCreneau) {
    const reponse = await appel('/creneaux/' + idCreneau + '/reserver', { method: 'POST' });

    if (reponse.statut === 201) {
        afficherMessage('Créneau réservé.');
    } else if (reponse.statut === 401) {
        deconnecter('Session expirée, reconnecte-toi.');
        return;
    } else {
        afficherMessage((reponse.donnees && reponse.donnees.message) || 'Réservation impossible.', true);
    }

    await charger();
}

async function annuler(idReservation) {
    const reponse = await appel('/reservations/' + idReservation, { method: 'DELETE' });

    if (reponse.statut === 204) {
        afficherMessage('Réservation annulée.');
    } else if (reponse.statut === 401) {
        deconnecter('Session expirée, reconnecte-toi.');
        return;
    } else {
        afficherMessage((reponse.donnees && reponse.donnees.message) || 'Annulation impossible.', true);
    }

    await charger();
}

formulaire.addEventListener('submit', async (evenement) => {
    evenement.preventDefault();
    effacerMessage();

    const reponse = await appel('/login', {
        method: 'POST',
        body: JSON.stringify({
            email: champEmail.value,
            password: champMotDePasse.value,
        }),
    });

    if (reponse.statut === 200) {
        sessionStorage.setItem(CLE_TOKEN, reponse.donnees.token);
        champMotDePasse.value = '';
        afficherAppli();
        await charger();
    } else if (reponse.statut === 422) {
        afficherMessage('Renseigne ton e-mail et ton mot de passe.', true);
    } else {
        afficherMessage((reponse.donnees && reponse.donnees.message) || 'Connexion impossible.', true);
    }
});

boutonDeconnexion.addEventListener('click', () => deconnecter());

if (token()) {
    afficherAppli();
    charger();
} else {
    afficherConnexion();
}
