import { EtatColis } from "./EtatColis";
import { Cargaison } from "./Cargaison";

export class Colis {
    protected id: number;
    protected poids: number;
    protected type_cargaison: string;
    protected cargaison: Cargaison | null;
    protected etat: EtatColis;
    protected code: string;
    protected prix: number;

    constructor(id: number, poids: number, type_cargaison: string, cargaison: Cargaison | null) {
        this.id = id;
        this.poids = poids;
        this.type_cargaison = type_cargaison;
        this.cargaison = cargaison;
        this.etat = EtatColis.EN_ATTENTE;
        this.code = this.generateCode();
        this.prix = 10000; // prix minimum par défaut
    }

    public getCargaison(): Cargaison | null {
        return this.cargaison;
    }
    public setCargaison(cargaison: Cargaison) {
        this.cargaison = cargaison;
    }
    public getEtat(): EtatColis {
        return this.etat;
    }
    public setEtat(etat: EtatColis) {
        this.etat = etat;
    }
    public getCode(): string {
        return this.code;
    }
    public getId(): number {
        return this.id;
    }
    public getPrix(): number {
        return this.prix;
    }
    public setPrix(prix: number) {
        this.prix = prix < 10000 ? 10000 : prix;
    }
    public getPoids(): number {
        return this.poids;
    }
    public getTypeCargaison(): string {
        return this.type_cargaison;
    }
    private generateCode(): string {
        return 'C' + Math.random().toString(36).substr(2, 9).toUpperCase();
    }

    // Ajout validation métier
    static validerColis(
        params: {
            typeProduit: string;
            typeMatiere: string;
            poids: number;
            cargaison: Cargaison | null;
            fragile?: boolean;
            incassable?: boolean;
            toxicite?: number;
        }
    ): string[] {
        const erreurs: string[] = [];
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
        if (
            typeof params.toxicite === 'number' &&
            toxiciteMax !== undefined &&
            params.toxicite > toxiciteMax
        ) {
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
