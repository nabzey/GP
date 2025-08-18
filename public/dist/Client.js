import { Personne } from "./Personne";
import { Cargaison } from "./Cargaison";
export class Client extends Personne {
    constructor(id, nom, prenom, email, adresse, telephone) {
        super(id, nom, prenom, email, adresse, telephone);
    }
    async rechercherCargaisons(filtre) {
        const response = await fetch("/db.json");
        const data = await response.json();
        let cargaisons = data.cargaisons || [];
        if (filtre.type) {
            cargaisons = cargaisons.filter((c) => (c.type || c.typeCargaison || '').toLowerCase() === (filtre.type ? filtre.type.toLowerCase() : ''));
        }
        if (filtre.etape) {
            cargaisons = cargaisons.filter((c) => (c.etatAvancement || '').toLowerCase() === (filtre.etape ? filtre.etape.toLowerCase() : ''));
        }
        return cargaisons;
    }
    async creerCargaison(cargaisonData) {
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
    static colisCompatibleAvecCargaison(colis, cargaison) {
        const typeProduit = (colis.typeProduit || '').toLowerCase();
        const typeCargaison = (cargaison.type || cargaison.typeCargaison || '').toLowerCase();
        // Produit chimique uniquement dans aérienne
        if (typeProduit.includes('chimique') && typeCargaison !== 'aerienne')
            return false;
        // Alimentaire uniquement dans maritime
        if (typeProduit.includes('alimentaire') && typeCargaison !== 'maritime')
            return false;
        // Matériel accepté partout
        // Autres produits acceptés partout
        return true;
    }
    async enregistrerColis(colis, typeCargaison) {
        const response = await fetch("/db.json");
        const data = await response.json();
        colis.code = "COLIS-" + Math.random().toString(36).substr(2, 9).toUpperCase();
        colis.typeCargaison = typeCargaison;
        const cargaison = data.cargaisons.find((c) => c.typeCargaison === typeCargaison && c.etatGlobal === "OUVERT");
        if (cargaison) {
            if (!Client.colisCompatibleAvecCargaison(colis, cargaison)) {
                return "Erreur: Ce type de colis n'est pas compatible avec la cargaison sélectionnée.";
            }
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
    genererRecu(colis) {
        return `Reçu:\nExpéditeur: ${this.nom} ${this.prenom}\nTéléphone: ${this.telephone}\nAdresse: ${this.adresse}\nColis: ${colis.code}, Poids: ${colis.poids}, Type: ${colis.typeProduit}`;
    }
    // Suivi d'un colis par code
    async suiviColis(code) {
        const response = await fetch("/db.json");
        const data = await response.json();
        for (const cargaison of data.cargaisons) {
            const colis = cargaison.colis.find((colis) => colis.code === code);
            if (colis)
                return colis.etat;
        }
        return "Code inexistant ou colis annulé";
    }
    static async creerEtAfficherCargaison(client, cargaisonData, showNotification, updateAffichage) {
        const res = await client.creerCargaison(cargaisonData);
        if (res === true) {
            showNotification('Cargaison créée avec succès', 'success');
            const liste = await client.rechercherCargaisons({});
            updateAffichage(liste);
        }
        else {
            showNotification(String(res), 'error');
        }
    }
}
