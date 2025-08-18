import { EtatGlobal } from "./EtatGlobal";
export class Cargaison {
    constructor(id, numero, poidsMax, typeCargaison, lieu_depart, lieu_arriver, distance, date_depart, date_arrivee, statut, etatCargaison, transporteur, prixParKg, description, dateCreation) {
        this.colis = [];
        this.id = id;
        this.numero = numero;
        this.poidsMax = poidsMax;
        this.typeCargaison = typeCargaison;
        this.lieu_depart = lieu_depart;
        this.lieu_arriver = lieu_arriver;
        this.distance = distance;
        this.date_depart = date_depart;
        this.date_arrivee = date_arrivee;
        this.etatGlobal = EtatGlobal.OUVERT;
        this.prix = 0;
        this.etatAvancement = "en_attente";
        this.statut = statut;
        this.etatCargaison = etatCargaison;
        this.transporteur = transporteur;
        this.prixParKg = prixParKg;
        this.description = description;
        this.dateCreation = dateCreation;
    }
    addColis(colis) {
        if (this.etatGlobal === EtatGlobal.OUVERT) {
            this.colis.push(colis);
            this.updatePrix();
        }
    }
    getColis() {
        return this.colis;
    }
    fermer() {
        this.etatGlobal = EtatGlobal.FERMER;
    }
    // Méthode pour vérifier l'état d'avancement
    getEtatAvancement() {
        return this.etatAvancement;
    }
    // Méthode pour changer l'état d'avancement
    setEtatAvancement(etat) {
        this.etatAvancement = etat;
    }
    // Méthode pour rouvrir la cargaison si en attente
    ouvrir() {
        if (this.etatAvancement === "en_attente") {
            this.etatGlobal = EtatGlobal.OUVERT;
        }
    }
    // Méthode statique pour lister les cargaisons depuis db.json
    static async listerCargaisons() {
        const response = await fetch("/db.json");
        const data = await response.json();
        return data.cargaisons.map((c) => new Cargaison(c.id, c.numero, c.poidsMax, c.typeCargaison, c.lieu_depart, c.lieu_arriver, c.distance, new Date(c.date_depart), new Date(c.date_arrivee)));
    }
    // Méthode statique pour créer une nouvelle cargaison
    static async creerCargaison(cargaison) {
        const response = await fetch("/db.json");
        const data = await response.json();
        data.cargaisons.push(cargaison);
        await fetch("/db.json", {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });
    }
    // Récupérer la liste des cargaisons via l'API PHP
    static async listerCargaisonsAPI() {
        const response = await fetch('/api/cargaisons');
        const result = await response.json();
        if (!result.success)
            throw new Error(result.message);
        return result.data.map((c) => new Cargaison(c.id, c.numero || c.id, c.poidsMax, c.type || c.typeCargaison, c.origine || c.lieu_depart, c.destination || c.lieu_arriver, c.distance || 0, new Date(c.dateDepart || c.date_depart), new Date(c.dateArrivee || c.date_arrivee)));
    }
    // Créer une nouvelle cargaison via l'API PHP
    static async creerCargaisonAPI(data) {
        const response = await fetch('/api/cargaisons', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const result = await response.json();
        if (!result.success)
            throw new Error(result.message);
        const c = result.data;
        return new Cargaison(c.id, c.numero || c.id, c.poidsMax, c.type || c.typeCargaison, c.origine || c.lieu_depart, c.destination || c.lieu_arriver, c.distance || 0, new Date(c.dateDepart || c.date_depart), new Date(c.dateArrivee || c.date_arrivee));
    }
    // Mettre à jour une cargaison via l'API PHP
    static async updateCargaisonAPI(data) {
        const response = await fetch('/api/cargaisons', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const result = await response.json();
        if (!result.success)
            throw new Error(result.message);
        const c = result.data;
        return new Cargaison(c.id, c.numero || c.id, c.poidsMax, c.type || c.typeCargaison, c.origine || c.lieu_depart, c.destination || c.lieu_arriver, c.distance || 0, new Date(c.dateDepart || c.date_depart), new Date(c.dateArrivee || c.date_arrivee));
    }
    // Méthode pour filtrer les cargaisons
    static filtrerCargaisons(cargaisons, code, type, etat) {
        code = code.toLowerCase();
        return cargaisons.filter(cargaison => {
            const matchCode = cargaison.numero.toLowerCase().includes(code);
            const matchType = !type || cargaison.typeCargaison === type;
            const matchEtat = !etat || cargaison.etatAvancement === etat;
            return matchCode && matchType && matchEtat;
        });
    }
    // Méthode pour créer une nouvelle cargaison
    static creerNouvelleCargaison(data, cargaisons) {
        const nouvelleCargaison = new Cargaison(data.id, data.numero, data.poidsMax, data.typeCargaison, data.lieu_depart, data.lieu_arriver, data.distance, new Date(data.date_depart), new Date(data.date_arrivee));
        nouvelleCargaison.etatGlobal = EtatGlobal.OUVERT;
        nouvelleCargaison.etatAvancement = "en_attente";
        nouvelleCargaison.prix = 0;
        cargaisons.push(nouvelleCargaison);
        return nouvelleCargaison;
    }
    // Méthode pour voir les détails d'une cargaison
    static getDetails(cargaison) {
        return {
            numero: cargaison.numero,
            typeCargaison: cargaison.typeCargaison,
            poidsMax: cargaison.poidsMax,
            distance: cargaison.distance,
            prix: cargaison.prix,
            etatAvancement: cargaison.etatAvancement,
            etatGlobal: cargaison.etatGlobal,
            lieu_depart: cargaison.lieu_depart,
            date_depart: cargaison.date_depart,
            date_arrivee: cargaison.date_arrivee,
            colis: cargaison.colis
        };
    }
    /**
     * Calcule le prix d'un colis selon les règles métier
     * @param typeProduit Type du produit ("Produit Alimentaire", "Produit Chimique", "Produit Matériel", etc.)
     * @param typeCargaison Type de la cargaison ("maritime", "aerienne", "routiere")
     * @param poids Poids du colis (kg)
     * @param distance Distance du trajet (km)
     * @param degreToxicite (optionnel) Degré de toxicité pour les produits chimiques
     * @param natureMateriel (optionnel) "fragile" ou "incassable" pour les matériels
     * @returns Prix calculé (FCFA)
     */
    static calculerPrixColis({ typeProduit, typeCargaison, poids, distance, degreToxicite, natureMateriel }) {
        let prix = 0;
        typeProduit = typeProduit.toLowerCase();
        typeCargaison = typeCargaison.toLowerCase();
        // Produit chimique aérien
        if (typeProduit.includes("chimique") && typeCargaison === "aerienne") {
            prix = poids * distance * 1000;
        }
        // Produit alimentaire maritime
        else if (typeProduit.includes("alimentaire") && typeCargaison === "maritime") {
            prix = poids * distance * 900;
        }
        // Autres
        else {
            prix = poids * distance * 300 + 5000;
        }
        // Prix minimum
        if (prix < 10000)
            prix = 10000;
        return Math.round(prix);
    }
    updatePrix() {
        this.prix = this.colis.reduce((total, c) => total + c.getPrix(), 0);
    }
    getPrix() {
        return this.prix;
    }
    // Ajout d'un getter pour la compatibilité produit/cargaison
    accepteTypeProduit(typeProduit) {
        // Exemple de logique : chaque type de cargaison accepte certains types
        const type = this.getTypeCargaison().toLowerCase();
        typeProduit = typeProduit.toLowerCase();
        if (type === 'routiere')
            return ['materiel', 'alimentaire'].includes(typeProduit);
        if (type === 'maritime')
            return ['alimentaire', 'chimique'].includes(typeProduit);
        if (type === 'aerienne')
            return ['materiel', 'chimique'].includes(typeProduit);
        return false;
    }
    getTypeCargaison() {
        return typeof this.typeCargaison === 'string' ? this.typeCargaison : this.typeCargaison.toString();
    }
    getPoidsMax() {
        return this.poidsMax;
    }
    getToxiciteMax() {
        // Si la propriété existe
        // @ts-ignore
        return this['toxiciteMax'];
    }
    getLieuArriver() {
        return this.lieu_arriver;
    }
}
