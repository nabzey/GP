import { EtatColis } from "./EtatColis";
export class Colis {
    constructor(id, poids, type_cargaison, cargaison) {
        this.id = id;
        this.poids = poids;
        this.type_cargaison = type_cargaison;
        this.cargaison = cargaison;
        this.etat = EtatColis.EN_ATTENTE;
        this.code = this.generateCode();
        this.prix = 10000; // prix minimum par défaut
    }
    getCargaison() {
        return this.cargaison;
    }
    setCargaison(cargaison) {
        this.cargaison = cargaison;
    }
    getEtat() {
        return this.etat;
    }
    setEtat(etat) {
        this.etat = etat;
    }
    getCode() {
        return this.code;
    }
    getId() {
        return this.id;
    }
    getPrix() {
        return this.prix;
    }
    setPrix(prix) {
        this.prix = prix < 10000 ? 10000 : prix;
    }
    getPoids() {
        return this.poids;
    }
    getTypeCargaison() {
        return this.type_cargaison;
    }
    generateCode() {
        return 'C' + Math.random().toString(36).substr(2, 9).toUpperCase();
    }
    // Ajout validation métier
    static validerColis(params) {
        const erreurs = [];
        const typesValides = ['alimentaire', 'chimique', 'materiel'];
        // Vérification type produit/matière
        if (!typesValides.includes(params.typeProduit)) {
            erreurs.push("Type de produit invalide (alimentaire, chimique ou materiel uniquement).");
        }
        if (!typesValides.includes(params.typeMatiere)) {
            erreurs.push("Type de matière invalide (alimentaire, chimique ou materiel uniquement).");
        }
        // Vérification cargaison obligatoire
        if (!params.cargaison) {
            erreurs.push("Chaque colis doit être associé à une cargaison.");
            return erreurs;
        }
        // Compatibilité produit/cargaison
        if (!params.cargaison.accepteTypeProduit(params.typeProduit)) {
            erreurs.push("Ce type de produit n'est pas autorisé dans cette cargaison.");
        }
        // Toxicité
        const toxiciteMax = params.cargaison.getToxiciteMax ? params.cargaison.getToxiciteMax() : undefined;
        if (typeof params.toxicite === 'number' &&
            toxiciteMax !== undefined &&
            params.toxicite > toxiciteMax) {
            erreurs.push("Le niveau de toxicité du colis dépasse la limite autorisée pour cette cargaison.");
        }
        // Fragilité et mode de transport
        if (params.fragile && params.cargaison.getTypeCargaison() === 'Routiere') {
            erreurs.push("Les produits fragiles ne sont pas autorisés en transport routier.");
        }
        if (params.incassable && params.cargaison.getTypeCargaison() === 'Aerienne') {
            erreurs.push("Les produits incassables ne sont pas autorisés en transport aérien.");
        }
        // Capacité
        const poidsActuel = params.cargaison.getColis().reduce((acc, c) => acc + c.getPoids(), 0);
        if (params.poids + poidsActuel > params.cargaison.getPoidsMax()) {
            erreurs.push("La cargaison ne peut pas contenir ce colis (dépassement de capacité).");
        }
        return erreurs;
    }
}
