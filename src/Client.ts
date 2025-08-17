import { Personne } from "./Personne";
import { Cargaison } from "./Cargaison";

export class Client extends Personne {


    constructor(id: number, nom: string, prenom: string, email: string, adresse: string, telephone: string) {
        super(id, nom, prenom, email, adresse, telephone);
    }

    /**
     * Recherche les cargaisons selon le type ou l'étape
     * @param filtre { type?: string, etape?: string }
     * @returns Liste des cargaisons filtrées
     */
    public async rechercherCargaisons(filtre: { type?: string, etape?: string }) {
        const response = await fetch("/db.json");
        const data = await response.json();
        let cargaisons = data.cargaisons || [];
        if (filtre.type) {
            cargaisons = cargaisons.filter((c: any) => (c.type || c.typeCargaison || '').toLowerCase() === (filtre.type ? filtre.type.toLowerCase() : ''));
        }
        if (filtre.etape) {
            cargaisons = cargaisons.filter((c: any) => (c.etatAvancement || '').toLowerCase() === (filtre.etape ? filtre.etape.toLowerCase() : ''));
        }
        return cargaisons;
    }

    /**
     * Crée une nouvelle cargaison et l'ajoute à la liste
     * @param cargaisonData Données de la cargaison à créer
     * @returns true si succès, message d'erreur sinon
     */
    public async creerCargaison(cargaisonData: any) {
        const response = await fetch("/db.json");
        const data = await response.json();
        // Générer un numéro unique si besoin
        cargaisonData.id = cargaisonData.numero = cargaisonData.numero || ("CAR-" + Date.now());
        cargaisonData.colis = cargaisonData.colis || [];
        data.cargaisons.push(cargaisonData);
        await fetch("/db.json", {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });
        return true;
    }

    // Validation métier avant ajout du colis
    private static colisCompatibleAvecCargaison(colis: any, cargaison: any): boolean {
        const typeProduit = (colis.typeProduit || '').toLowerCase();
        const typeCargaison = (cargaison.type || cargaison.typeCargaison || '').toLowerCase();
        // Produit chimique uniquement dans aérienne
        if (typeProduit.includes('chimique') && typeCargaison !== 'aerienne') return false;
        // Alimentaire uniquement dans maritime
        if (typeProduit.includes('alimentaire') && typeCargaison !== 'maritime') return false;
        // Matériel accepté partout
        // Autres produits acceptés partout
        return true;
    }

    // Enregistrer un colis
    public async enregistrerColis(colis: any, typeCargaison: string) {
        const response = await fetch("/db.json");
        const data = await response.json();
        // Générer un code unique pour le colis
        colis.code = "COLIS-" + Math.random().toString(36).substr(2, 9).toUpperCase();
        colis.typeCargaison = typeCargaison;
        const cargaison = data.cargaisons.find((c: any) => c.typeCargaison === typeCargaison && c.etatGlobal === "OUVERT");
        if (cargaison) {
            // Validation métier
            if (!Client.colisCompatibleAvecCargaison(colis, cargaison)) {
                return "Erreur: Ce type de colis n'est pas compatible avec la cargaison sélectionnée.";
            }
            // Calcul du prix selon le type de produit et de cargaison
            colis.prix = Cargaison.calculerPrixColis({
                typeProduit: colis.typeProduit || colis.type_cargaison || "",
                typeCargaison: typeCargaison,
                poids: colis.poids,
                distance: cargaison.distance,
                degreToxicite: colis.degreToxicite,
                natureMateriel: colis.natureMateriel
            });
            cargaison.colis.push(colis);
            await fetch("/db.json", {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(data)
            });
            return colis.code;
        }
        return "Erreur: Cargaison introuvable ou fermée.";
    }

    // Générer un reçu pour le client
    public genererRecu(colis: any) {
        return `Reçu:\nExpéditeur: ${this.nom} ${this.prenom}\nTéléphone: ${this.telephone}\nAdresse: ${this.adresse}\nColis: ${colis.code}, Poids: ${colis.poids}, Type: ${colis.typeProduit}`;
    }

    // Suivi d'un colis par code
    public async suiviColis(code: string) {
        const response = await fetch("/db.json");
        const data = await response.json();
        for (const cargaison of data.cargaisons) {
            const colis = cargaison.colis.find((colis: any) => colis.code === code);
            if (colis) return colis.etat;
        }
        return "Code inexistant ou colis annulé";
    }

    /**
     * Utilitaire TypeScript pour créer une cargaison et rafraîchir la liste (à utiliser côté front)
     */
    public static async creerEtAfficherCargaison(client: Client, cargaisonData: any, showNotification: (msg: string, type: string) => void, updateAffichage: (liste: any[]) => void) {
        const res = await client.creerCargaison(cargaisonData);
        if (res === true) {
            showNotification('Cargaison créée avec succès', 'success');
            const liste = await client.rechercherCargaisons({});
            updateAffichage(liste);
        } else {
            showNotification(String(res), 'error');
        }
    }

    /**
     * Exemple d'utilisation côté front
     *
     * // Création d'une cargaison
     * const client = new Client(...);
     * const nouvelleCargaison = {
     *   type: 'Maritime',
     *   poidsMax: 1000,
     *   lieu_depart: { nom: 'Dakar' },
     *   lieu_arriver: { nom: 'Marseille' },
     *   distance: 4000,
     *   date_depart: '2025-09-01T09:00:00Z',
     *   date_arrivee: '2025-09-03T18:00:00Z',
     *   etatAvancement: 'en_attente',
     *   etatGlobal: 'ouvert',
     *   prix: 0,
     *   colis: []
     * };
     * const res = await client.creerCargaison(nouvelleCargaison);
     * if (res === true) {
     *   showNotification('Cargaison créée avec succès', 'success');
     *   const liste = await client.rechercherCargaisons({});
     *   // Mettre à jour l'affichage avec la nouvelle liste
     * } else {
     *   showNotification(res, 'error');
     * }
     */

}