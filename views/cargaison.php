<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>MIKEY TOUR - Dashboard Gestionnaire</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'sage': {
                            50: '#f6f7f4',
                            100: '#e8eae4',
                            200: '#d1d6c9',
                            300: '#b4bca6',
                            400: '#9ca687',
                            500: '#7c8471',
                            600: '#6b7f5f',
                            700: '#556549',
                            800: '#45523c',
                            900: '#3a4432',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full">
    <div class="min-h-full">
        <!-- Sidebar -->
        <nav class="bg-gradient-to-b from-sage-600 to-sage-700 fixed inset-y-0 left-0 w-64 shadow-xl">
            <div class="flex h-full flex-col">
                <!-- Logo -->
                <div class="flex h-16 shrink-0 items-center px-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-sage-700" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                            </svg>
                        </div>
                        <span class="text-white font-bold text-lg">MIKEY TOUR</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex flex-1 flex-col px-6 pb-4">
                    <ul role="list" class="flex flex-1 flex-col gap-y-2 mt-6">
                        <li>
                            <a href="dashboard" class="group flex gap-x-3 rounded-lg p-3 text-sm font-semibold leading-6 text-white hover:bg-white/20 transition-all">
                                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                                </svg>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="cargaison" class="bg-white/10 group flex gap-x-3 rounded-lg p-3 text-sm font-semibold leading-6 text-white hover:bg-white/20 transition-all">
                                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m0-6.75a1.125 1.125 0 011.125-1.125m9.375 0h1.875a1.125 1.125 0 011.125 1.125M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm6 2.25a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                                </svg>
                                Cargaisons
                            </a>
                        </li>
                        <li>
                            <a href="#clients" class="group flex gap-x-3 rounded-lg p-3 text-sm font-semibold leading-6 text-white hover:bg-white/20 transition-all">
                                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                                </svg>
                                Clients
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- User Profile -->
                <form action="retour" method="get">
                    <button type="submit" class="bg-gradient-to-r from-gray-500 to-lime-600 text-white px-8 py-4 rounded-xl m-6 font-bold text-lg hover:from-gray-600 hover:to-lime-700 transition-all duration-300 shadow-lg transform hover:scale-105">
                        <span class="text-white text-sm font-medium">Déconnexion</span>
                    </button>
                </form>  
            </div>
        </nav>

        <!-- Main content -->
        <main class="pl-64">
            <!-- Header -->
            <div class="bg-gradient-to-r from-sage-600 to-sage-800 shadow-lg">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h1 class="text-3xl font-bold text-white">Gestion des Cargaisons</h1>
                        <div class="flex items-center space-x-4">
                            <button id="nouvelleCargaisonBtn" class="bg-white text-sage-800 px-6 py-3 rounded-lg hover:bg-gray-100 transition-colors font-semibold">
                                <i class="fas fa-plus mr-2"></i>Nouvelle Cargaison
                            </button>
                            <div class="flex items-center space-x-2">
                                <span class="text-sm text-sage-100">Dernière mise à jour: <span id="lastUpdate">--:--</span></span>
                                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="px-6 py-8">
                <!-- Filtres et Recherche -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filtres de recherche</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Code Cargaison</label>
                            <input type="text" id="searchCode" placeholder="CARG-001..." 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                            <select id="filterType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage-500 focus:border-transparent">
                                <option value="">Tous les types</option>
                                <option value="maritime">Maritime</option>
                                <option value="aerienne">Aérienne</option>
                                <option value="routiere">Routière</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">État</label>
                            <select id="filterEtat" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage-500 focus:border-transparent">
                                <option value="">Tous les états</option>
                                <option value="en_attente">En attente</option>
                                <option value="en_cours">En cours</option>
                                <option value="arrive">Arrivée</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button id="resetFilters" class="w-full bg-sage-600 text-white px-4 py-2 rounded-lg hover:bg-sage-700 transition-colors">
                                <i class="fas fa-search mr-2"></i>Rechercher
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Message de chargement -->
                <div id="loading" class="bg-white rounded-xl shadow-sm p-6 mb-6 text-center">
                    <i class="fas fa-spinner fa-spin text-sage-600 text-2xl mb-2"></i>
                    <p>Chargement des cargaisons...</p>
                </div>

                <!-- Message d'erreur -->
                <div id="error" class="bg-red-50 border border-red-200 rounded-xl p-6 mb-6 hidden">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                        <p class="text-red-700">Erreur lors du chargement des cargaisons.</p>
                    </div>
                </div>

                <!-- Liste des Cargaisons -->
                <div id="cargaisonsContainer" class="bg-white rounded-xl shadow-sm hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Liste des Cargaisons</h3>
                        <p class="text-sm text-gray-500 mt-1">Total: <span id="totalCount">0</span> cargaison(s)</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-sage-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trajet</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Poids Max</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix/Kg</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">État</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="cargaisonTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Les données seront chargées dynamiquement -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Message vide -->
                <div id="emptyState" class="bg-white rounded-xl shadow-sm p-12 text-center hidden">
                    <i class="fas fa-ship text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune cargaison trouvée</h3>
                    <p class="text-gray-500 mb-4">Il n'y a pas encore de cargaisons ou aucune ne correspond aux critères de recherche.</p>
                    <button id="creerCargaisonFromEmpty" class="bg-sage-600 text-white px-4 py-2 rounded-lg hover:bg-sage-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Créer une cargaison
                    </button>
                </div>
            </section>

            <!-- Modal Nouvelle Cargaison -->
            <div id="modalNouvelleCargaison" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Créer une nouvelle cargaison</h3>
                        <form id="formNouvelleCargaison" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Numéro</label>
                                    <input type="text" id="numero" required 
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Type de cargaison</label>
                                    <select id="typeCargaison" required 
                                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                        <option value="">Sélectionner...</option>
                                        <option value="maritime">Maritime</option>
                                        <option value="aerienne">Aérienne</option>
                                        <option value="routiere">Routière</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Poids maximum (kg)</label>
                                    <input type="number" id="poidsMax" min="1" required 
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Distance (km)</label>
                                    <input type="number" id="distance" min="1" required 
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Lieu de départ</label>
                                    <input type="text" id="lieuDepart" required 
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Lieu d'arrivée</label>
                                    <input type="text" id="lieuArrivee" required 
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Date de départ</label>
                                    <input type="datetime-local" id="dateDepart" required 
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Date d'arrivée</label>
                                    <input type="datetime-local" id="dateArrivee" required 
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Prix par kg (FCFA)</label>
                                    <input type="number" id="prixParKg" min="0" step="100" required 
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sage-500 focus:border-sage-500">
                                </div>
                            </div>
                            <!-- Formulaire d'ajout de colis -->
                            <div class="mt-6 p-4 bg-sage-50 rounded-xl border">
                                <h4 class="text-md font-semibold mb-2 text-sage-700">Ajouter un colis à la cargaison</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-2">
                                    <input type="text" id="colisTypeProduit" placeholder="Type produit (alimentaire, chimique, matériel...)" class="px-3 py-2 border rounded-md">
                                    <input type="number" id="colisPoids" placeholder="Poids (kg)" min="1" class="px-3 py-2 border rounded-md">
                                    <input type="text" id="colisNature" placeholder="Nature (fragile, incassable, toxicité...)" class="px-3 py-2 border rounded-md">
                                </div>
                                <button type="button" id="ajouterColisBtn" class="bg-sage-600 text-white px-4 py-2 rounded-lg hover:bg-sage-700">Ajouter le colis</button>
                                <div id="listeColisAjoutes" class="mt-4">
                                    <!-- Liste des colis ajoutés -->
                                </div>
                            </div>
                            <div class="flex justify-end space-x-4 pt-4">
                                <button type="button" id="annulerModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Annuler</button>
                                <button type="submit" class="px-4 py-2 bg-sage-600 text-white rounded-md hover:bg-sage-700 transition-colors">Créer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Détails Cargaison -->
            <div id="modalDetailsCargaison" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-4/5 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Détails de la cargaison</h3>
                            <button id="fermerDetailsModal" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                        
                        <div id="detailsCargaisonContent">
                            <!-- Le contenu sera rempli dynamiquement -->
                        </div>
                        
                        <div class="flex justify-end space-x-4 pt-4 border-t">
                            <button id="fermerCargaison" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                                Fermer Cargaison
                            </button>
                            <button id="rouvrirCargaison" class="hidden px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                                Rouvrir Cargaison
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal d'affichage des produits d'une cargaison -->
            <div id="modal-produits-cargaison" class="fixed inset-0 bg-black bg-opacity-40 z-[2000] hidden">
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-auto">
                        <div class="flex items-center justify-between p-4 border-b border-gray-200 bg-sage-600 text-white">
                            <h3 class="text-lg font-bold"><i class="fas fa-box mr-2"></i>Produits/Colis de la cargaison</h3>
                            <button onclick="closeModalProduitsCargaison()" class="text-white hover:text-gray-200">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                        <div class="p-4" id="contenu-produits-cargaison">
                            <!-- Liste des produits ici -->
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        let allCargaisons = [];
        let filteredCargaisons = [];

        // Fonction pour obtenir l'icône selon le type
        function getTypeIcon(type) {
            switch (type.toLowerCase()) {
                case 'maritime': return 'fas fa-ship';
                case 'aerienne': return 'fas fa-plane';
                case 'routiere': return 'fas fa-truck';
                default: return 'fas fa-box';
            }
        }

        // Fonction pour obtenir les classes CSS du statut
        function getStatutClasses(statut) {
            statut = (statut || '').toLowerCase();
            switch (statut) {
                case 'en_cours': case 'en cours': return 'bg-green-100 text-green-800';
                case 'en_attente': case 'en attente': return 'bg-yellow-100 text-yellow-800';
                case 'arrive': case 'arrivé': return 'bg-blue-100 text-blue-800';
                case 'ferme': case 'fermé': return 'bg-gray-100 text-gray-800';
                default: return 'bg-gray-100 text-gray-800';
            }
        }

        function getEtatButtonClass(etatCargaison, statut) {
            if (statut === 'arrive' || statut === 'Arrivé') {
                return 'text-gray-400 cursor-not-allowed';
            }
            return etatCargaison === 'ouvert' 
                ? 'text-orange-600 hover:text-orange-900' 
                : 'text-green-600 hover:text-green-900';
        }

        function getEtatButtonTitle(etatCargaison, statut) {
            if (statut === 'arrive' || statut === 'Arrivé') {
                return 'Cargaison terminée';
            }
            return etatCargaison === 'ouvert' ? 'Fermer la cargaison' : 'Rouvrir la cargaison';
        }

        // Fonction pour afficher les notifications
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' :
                type === 'error' ? 'bg-red-100 text-red-800 border border-red-200' :
                type === 'warning' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' :
                'bg-blue-100 text-blue-800 border border-blue-200'
            }`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} mr-2"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Auto-suppression après 5 secondes
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        // Fonction pour formater les prix
        function formatPrice(price) {
            if (!price || price === 0) return 'N/A';
            return new Intl.NumberFormat('fr-FR').format(price) + ' FCFA';
        }

        // Fonction pour calculer la distance (estimation basique)
        function calculateDistance(origine, destination) {
            // Distances approximatives pour l'exemple
            const distances = {
                'dakar-paris': '4,200 km',
                'abidjan-lyon': '4,850 km',
                'bamako-marseille': '3,200 km'
            };

            const key = `${origine?.toLowerCase()}-${destination?.toLowerCase()}`;
            return distances[key] || 'N/A';
        }

        // Fonction utilitaire pour extraire le pays (dernier mot après la dernière virgule)
        function extractCountry(str) {
            if (!str) return '';
            const parts = str.split(',');
            return parts[parts.length - 1].trim();
        }

        // Fonction pour créer une ligne de tableau
        function createTableRow(cargaison) {
            const distance = calculateDistance(cargaison.lieuDepart || cargaison.origine, cargaison.lieuArrivee || cargaison.destination);
            const poidsMax = cargaison.poidsMax ? `${cargaison.poidsMax} kg` : 'N/A';
            const prixParKg = formatPrice(cargaison.prixParKg);
            const departPays = extractCountry(cargaison.lieuDepart || cargaison.origine);
            const arriveePays = extractCountry(cargaison.lieuArrivee || cargaison.destination);

            return `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">${cargaison.numero || cargaison.id}</div>
                        <div class="text-sm text-gray-500">Créé le ${new Date(cargaison.dateCreation || Date.now()).toLocaleDateString('fr-FR')}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <i class="${getTypeIcon(cargaison.typeCargaison || cargaison.type)} text-sage-600 mr-2"></i>
                            <span class="text-sm text-gray-900 capitalize">${cargaison.typeCargaison || cargaison.type}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${departPays || cargaison.lieuDepart} → ${arriveePays || cargaison.lieuArrivee}</div>
                        <div class="text-sm text-gray-500">${distance}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${poidsMax}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${prixParKg}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex flex-col space-y-1">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatutClasses(cargaison.etat || cargaison.statut || 'en_attente')}">
                                ${(cargaison.etat || cargaison.statut || 'en_attente').replace('_', ' ')}
                            </span>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${(cargaison.etatCargaison === 'ouvert' || cargaison.etat === 'en_attente') ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${(cargaison.etatCargaison === 'ouvert' || cargaison.etat === 'en_attente') ? 'Ouvert' : 'Fermé'}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <button onclick="viewCargaison('${cargaison.numero || cargaison.id}')" class="text-sage-600 hover:text-sage-800" title="Voir">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="editCargaison('${cargaison.numero || cargaison.id}')" class="text-blue-600 hover:text-blue-900" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="toggleEtatCargaison('${cargaison.numero || cargaison.id}', '${cargaison.etatCargaison || 'ouvert'}', '${cargaison.etat || cargaison.statut}')" 
                                    class="${getEtatButtonClass(cargaison.etatCargaison || 'ouvert', cargaison.etat || cargaison.statut)}" 
                                    title="${getEtatButtonTitle(cargaison.etatCargaison || 'ouvert', cargaison.etat || cargaison.statut)}">
                                <i class="fas fa-${(cargaison.etatCargaison === 'ouvert' || cargaison.etat === 'en_attente') ? 'lock' : 'lock-open'}"></i>
                            </button>
                            <button onclick="toggleCargaisonStatus('${cargaison.numero || cargaison.id}', '${cargaison.etat || cargaison.statut}')" 
                                    class="${(cargaison.etat === 'arrive' || cargaison.statut === 'Arrivé') ? 'text-gray-400' : 'text-green-600 hover:text-green-900'}" 
                                    ${(cargaison.etat === 'arrive' || cargaison.statut === 'Arrivé') ? 'disabled' : ''} 
                                    title="${(cargaison.etat === 'arrive' || cargaison.statut === 'Arrivé') ? 'Terminé' : 'Marquer comme terminé'}">
                                <i class="fas fa-${(cargaison.etat === 'arrive' || cargaison.statut === 'Arrivé') ? 'check-circle' : 'check'}"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }

        // Fonction pour afficher les cargaisons
        function displayCargaisons(cargaisons) {
            const tbody = document.getElementById('cargaisonTableBody');
            const container = document.getElementById('cargaisonsContainer');
            const emptyState = document.getElementById('emptyState');
            const totalCount = document.getElementById('totalCount');

            if (cargaisons.length === 0) {
                container.classList.add('hidden');
                emptyState.classList.remove('hidden');
                return;
            }

            container.classList.remove('hidden');
            emptyState.classList.add('hidden');

            totalCount.textContent = cargaisons.length;
            tbody.innerHTML = cargaisons.map(createTableRow).join('');
        }

        // Fonction pour charger les cargaisons depuis l'API
        async function loadCargaisons() {
            const loading = document.getElementById('loading');
            const error = document.getElementById('error');
            const lastUpdate = document.getElementById('lastUpdate');

            try {
                loading.classList.remove('hidden');
                error.classList.add('hidden');

                const response = await fetch('http://localhost:3001/cargaisons');

                if (!response.ok) {
                    throw new Error('Erreur réseau');
                }

                allCargaisons = await response.json();
                filteredCargaisons = [...allCargaisons];

                loading.classList.add('hidden');
                displayCargaisons(filteredCargaisons);

                // Mettre à jour l'heure
                const now = new Date();
                lastUpdate.textContent = now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });

            } catch (err) {
                console.error('Erreur lors du chargement:', err);
                loading.classList.add('hidden');
                error.classList.remove('hidden');
            }
        }

        // Fonction pour appliquer les filtres
        function applyFilters() {
            const codeFilter = document.getElementById('searchCode').value.toLowerCase();
            const typeFilter = document.getElementById('filterType').value;
            const etatFilter = document.getElementById('filterEtat').value;

            filteredCargaisons = allCargaisons.filter(cargaison => {
                const matchCode = !codeFilter || (cargaison.numero || cargaison.id).toLowerCase().includes(codeFilter);
                const matchType = !typeFilter || (cargaison.typeCargaison || cargaison.type) === typeFilter;
                const matchEtat = !etatFilter || (cargaison.etat || cargaison.statut) === etatFilter;

                return matchCode && matchType && matchEtat;
            });

            displayCargaisons(filteredCargaisons);
        }

        // Fonctions pour les actions
        async function viewCargaison(id) {
            const cargaison = allCargaisons.find(c => (c.numero || c.id) === id);
            const modal = document.getElementById('modal-produits-cargaison');
            const contenu = document.getElementById('contenu-produits-cargaison');
            contenu.innerHTML = `<div class="text-center py-6"><i class="fas fa-spinner fa-spin text-sage-600 text-2xl"></i> Chargement...</div>`;
            modal.classList.remove('hidden');

            let produitsAssocies = [];
            try {
                const res = await fetch('http://localhost:3001/colis');
                const result = await res.json();
                const tousLesColis = result.success ? result.data : (Array.isArray(result) ? result : []);
                produitsAssocies = tousLesColis.filter(colis => colis.cargaison_id === id);
            } catch (error) {
                console.error('Erreur lors du chargement des colis:', error);
            }

            // Ajout de la localisation de la cargaison
            let localisationHtml = '';
            if (cargaison && cargaison.lieu_depart && cargaison.lieu_arriver && cargaison.lieu_depart.coordonnees && cargaison.lieu_arriver.coordonnees) {
                localisationHtml = `<div id='map-cargaison' style='height:300px;' class='my-4 rounded-xl border'></div>`;
                setTimeout(() => {
                    if (window.L) {
                        const mapCargaison = L.map('map-cargaison').setView([
                            cargaison.lieu_depart.coordonnees.latitude,
                            cargaison.lieu_depart.coordonnees.longitude
                        ], 6);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap contributors'
                        }).addTo(mapCargaison);
                        L.marker([
                            cargaison.lieu_depart.coordonnees.latitude,
                            cargaison.lieu_depart.coordonnees.longitude
                        ]).bindPopup('Départ').addTo(mapCargaison);
                        L.marker([
                            cargaison.lieu_arriver.coordonnees.latitude,
                            cargaison.lieu_arriver.coordonnees.longitude
                        ]).bindPopup('Arrivée').addTo(mapCargaison);
                        L.polyline([
                            [cargaison.lieu_depart.coordonnees.latitude, cargaison.lieu_depart.coordonnees.longitude],
                            [cargaison.lieu_arriver.coordonnees.latitude, cargaison.lieu_arriver.coordonnees.longitude]
                        ], { color: 'blue', weight: 3 }).addTo(mapCargaison);
                        mapCargaison.fitBounds([
                            [cargaison.lieu_depart.coordonnees.latitude, cargaison.lieu_depart.coordonnees.longitude],
                            [cargaison.lieu_arriver.coordonnees.latitude, cargaison.lieu_arriver.coordonnees.longitude]
                        ]);
                    }
                }, 300);
            }

            if (!produitsAssocies.length) {
                contenu.innerHTML = localisationHtml + `<div class="text-gray-500 text-center py-6">Aucun produit/colis associé à cette cargaison.</div>`;
            } else {
                contenu.innerHTML = localisationHtml + produitsAssocies.map(p => `
                    <div class="border-b py-3 last:border-b-0">
                        <div class="font-semibold text-sage-600">${p.id}</div>
                        <div class="text-gray-700">${p.type_cargaison} • ${p.poids} kg</div>
                        <div class="text-gray-500 text-sm">${p.expediteur?.nom || ''} → ${p.destinataire?.nom || ''}</div>
                        <div class="text-xs text-gray-400">${p.expediteur?.localisation || ''} → ${p.destinataire?.localisation || ''}</div>
                        <div class="text-xs text-green-600 font-medium mt-1">${p.prix ? (p.prix).toLocaleString() + ' FCFA' : ''}</div>
                        <div class="text-xs text-blue-600 font-medium mt-1">État : ${p.etatColis || ''}</div>
                    </div>
                `).join('');
            }
        }

        function closeModalProduitsCargaison() {
            document.getElementById('modal-produits-cargaison').classList.add('hidden');
        }

        function editCargaison(id) {
            document.getElementById('modalDetailsCargaison').classList.remove('hidden');
            const cargaison = allCargaisons.find(c => (c.numero || c.id) === id);
            if (cargaison) {
                const content = document.getElementById('detailsCargaisonContent');
                content.innerHTML = `
                    <form id="formEditCargaison" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Numéro</label>
                                <input type="text" id="editNumero" value="${cargaison.numero || cargaison.id}" readonly class="mt-1 block w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Type</label>
                                <select id="editTypeCargaison" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-sage-500 focus:border-sage-500">
                                    <option value="maritime" ${cargaison.typeCargaison === 'maritime' ? 'selected' : ''}>Maritime</option>
                                    <option value="aerienne" ${cargaison.typeCargaison === 'aerienne' ? 'selected' : ''}>Aérienne</option>
                                    <option value="routiere" ${cargaison.typeCargaison === 'routiere' ? 'selected' : ''}>Routière</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Poids Max</label>
                                <input type="number" id="editPoidsMax" value="${cargaison.poidsMax}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-sage-500 focus:border-sage-500">
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Lieu de départ</label>
                                <input type="text" id="editLieuDepart" value="${cargaison.lieuDepart || cargaison.origine || ''}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-sage-500 focus:border-sage-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Lieu d'arrivée</label>
                                <input type="text" id="editLieuArrivee" value="${cargaison.lieuArrivee || cargaison.destination || ''}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-sage-500 focus:border-sage-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Prix par kg</label>
                                <input type="number" id="editPrixParKg" value="${cargaison.prixParKg || ''}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-sage-500 focus:border-sage-500">
                            </div>
                        </div>
                        <div class="col-span-2 flex justify-end space-x-4 pt-4">
                            <button type="button" id="annulerEditModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Annuler</button>
                            <button type="submit" class="px-4 py-2 bg-sage-600 text-white rounded-md hover:bg-sage-700 transition-colors">Enregistrer</button>
                        </div>
                    </form>
                `;
                document.getElementById('annulerEditModal').onclick = function() {
                    closeModal('modalDetailsCargaison');
                };
                document.getElementById('formEditCargaison').onsubmit = async function(e) {
                    e.preventDefault();
                    const data = {
                        typeCargaison: document.getElementById('editTypeCargaison').value,
                        poidsMax: parseInt(document.getElementById('editPoidsMax').value),
                        lieuDepart: document.getElementById('editLieuDepart').value,
                        lieuArrivee: document.getElementById('editLieuArrivee').value,
                        prixParKg: parseInt(document.getElementById('editPrixParKg').value)
                    };
                    try {
                        const response = await fetch(`http://localhost:3001/cargaisons/${id}`, {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(data)
                        });
                        const result = await response.json();
                        if (result.success) {
                            showNotification('Cargaison modifiée avec succès', 'success');
                            closeModal('modalDetailsCargaison');
                            loadCargaisons();
                        } else {
                            showNotification(result.message || 'Erreur lors de la modification', 'error');
                        }
                    } catch (error) {
                        console.error('Erreur:', error);
                        showNotification('Erreur lors de la modification de la cargaison', 'error');
                    }
                };
            }
        }

        async function toggleEtatCargaison(id, currentEtat, statut) {
            if (statut === 'arrive' || statut === 'Arrivé') {
                showNotification('Cette cargaison est terminée et ne peut plus être modifiée', 'error');
                return;
            }

            const nouvelEtat = currentEtat === 'ouvert' ? 'ferme' : 'ouvert';
            
            // Si on essaie de rouvrir, vérifier que le statut est "En attente"
            if (nouvelEtat === 'ouvert' && statut !== 'en_attente' && statut !== 'En attente') {
                showNotification('Une cargaison ne peut être rouverte que si son statut est "EN ATTENTE"', 'error');
                return;
            }

            const action = nouvelEtat === 'ferme' ? 'fermer' : 'rouvrir';
            const actionMessage = nouvelEtat === 'ferme' ? 'Fermeture' : 'Réouverture';
            
            showNotification(`${actionMessage} de la cargaison en cours...`, 'info');

            try {
                const response = await fetch(`http://localhost:3001/cargaisons/${id}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        etatCargaison: nouvelEtat
                    })
                });

                const result = await response.json();

                if (result.success) {
                    showNotification(`Cargaison ${action === 'fermer' ? 'fermée' : 'rouverte'} avec succès`, 'success');
                    loadCargaisons(); // Recharger la liste
                } else {
                    showNotification(result.message || `Erreur lors de l'${action}ture de la cargaison`, 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showNotification(`Erreur lors de l'${action}ture de la cargaison`, 'error');
            }
        }

        function toggleCargaisonStatus(id, currentStatus) {
            if (currentStatus === 'arrive' || currentStatus === 'Arrivé') {
                showNotification('Cette cargaison est terminée et ne peut plus être modifiée', 'warning');
                return;
            }

            // Ouvrir l'éditeur de statut
            editCargaison(id);
        }

        // Gestion des modals
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        // Fonction pour réinitialiser les filtres
        function resetFilters() {
            document.getElementById('searchCode').value = '';
            document.getElementById('filterType').value = '';
            document.getElementById('filterEtat').value = '';
            filteredCargaisons = [...allCargaisons];
            displayCargaisons(filteredCargaisons);
        }

        // Écouteurs d'événements
        document.addEventListener('DOMContentLoaded', function () {
            // Charger les données
            loadCargaisons();

            // Filtres en temps réel
            document.getElementById('searchCode').addEventListener('input', applyFilters);
            document.getElementById('filterType').addEventListener('change', applyFilters);
            document.getElementById('filterEtat').addEventListener('change', applyFilters);
            document.getElementById('resetFilters').addEventListener('click', resetFilters);

            // Gestion des modals
            document.getElementById('nouvelleCargaisonBtn').addEventListener('click', () => openModal('modalNouvelleCargaison'));
            document.getElementById('creerCargaisonFromEmpty').addEventListener('click', () => openModal('modalNouvelleCargaison'));
            document.getElementById('annulerModal').addEventListener('click', () => closeModal('modalNouvelleCargaison'));
            document.getElementById('fermerDetailsModal').addEventListener('click', () => closeModal('modalDetailsCargaison'));

            // Formulaire de création
            document.getElementById('formNouvelleCargaison').addEventListener('submit', async function(e) {
                e.preventDefault();
                // Récupérer les colis associés à la cargaison (exemple: depuis un formulaire ou une variable globale)
                // Ici, on suppose un tableau window.colisToAdd (à adapter selon votre logique)
                const colisToAdd = window.colisToAdd || [];
                const formData = {
                    numero: document.getElementById('numero').value,
                    typeCargaison: document.getElementById('typeCargaison').value,
                    poidsMax: parseInt(document.getElementById('poidsMax').value),
                    distance: parseInt(document.getElementById('distance').value),
                    lieuDepart: document.getElementById('lieuDepart').value,
                    lieuArrivee: document.getElementById('lieuArrivee').value,
                    dateDepart: document.getElementById('dateDepart').value,
                    dateArrivee: document.getElementById('dateArrivee').value,
                    prixParKg: parseInt(document.getElementById('prixParKg').value),
                    etat: 'en_attente',
                    dateCreation: new Date().toISOString(),
                    // Ajout des colis à la cargaison
                    colis: colisToAdd.map(colis => ({
                        ...colis,
                        // Calcul du prix côté front (pour affichage immédiat, le back recalculera pour cohérence)
                        prix: calculerPrixColisFront({
                            typeProduit: colis.typeProduit || colis.type_cargaison || '',
                            typeCargaison: document.getElementById('typeCargaison').value,
                            poids: colis.poids,
                            distance: parseInt(document.getElementById('distance').value),
                            degreToxicite: colis.degreToxicite,
                            natureMateriel: colis.natureMateriel
                        })
                    }))
                };
                try {
                    const response = await fetch('http://localhost:3001/cargaisons', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });
                    const result = await response.json();
                    if (result.success) {
                        showNotification('Cargaison créée avec succès', 'success');
                        closeModal('modalNouvelleCargaison');
                        document.getElementById('formNouvelleCargaison').reset();
                        loadCargaisons();
                    } else {
                        showNotification(result.message || 'Erreur lors de la création', 'error');
                    }
                } catch (error) {
                    console.error('Erreur:', error);
                    showNotification('Erreur lors de la création de la cargaison', 'error');
                }
            });

            // Fonction JS pour calculer le prix d'un colis côté front (même logique que le back)
            function calculerPrixColisFront({ typeProduit, typeCargaison, poids, distance, degreToxicite, natureMateriel }) {
                let prix = 0;
                typeProduit = (typeProduit || '').toLowerCase();
                typeCargaison = (typeCargaison || '').toLowerCase();
                if (typeProduit.includes('chimique') && typeCargaison === 'aerienne') {
                    prix = poids * distance * 1000;
                } else if (typeProduit.includes('alimentaire') && typeCargaison === 'maritime') {
                    prix = poids * distance * 900;
                } else {
                    prix = poids * distance * 300 + 5000;
                }
                if (prix < 10000) prix = 10000;
                return Math.round(prix);
            }

            // Mettre à jour l'heure toutes les minutes
            setInterval(() => {
                const now = new Date();
                document.getElementById('lastUpdate').textContent = now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            }, 60000);
        });

        window.colisToAdd = [];
        function afficherColisAjoutes() {
            const container = document.getElementById('listeColisAjoutes');
            if (!window.colisToAdd.length) {
                container.innerHTML = '<div class="text-gray-400 text-sm">Aucun colis ajouté.</div>';
                return;
            }
            container.innerHTML = window.colisToAdd.map((colis, idx) => `
                <div class="flex items-center justify-between py-2 border-b">
                    <span class="font-medium text-sage-700">${colis.typeProduit || colis.type_cargaison} • ${colis.poids} kg • ${colis.natureMateriel || colis.degreToxicite || colis.nature || ''}</span>
                    <button type="button" onclick="supprimerColis(${idx})" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                </div>
            `).join('');
        }
        function supprimerColis(idx) {
            window.colisToAdd.splice(idx, 1);
            afficherColisAjoutes();
        }
        document.getElementById('ajouterColisBtn').addEventListener('click', function() {
            const typeProduit = document.getElementById('colisTypeProduit').value.trim();
            const poids = parseFloat(document.getElementById('colisPoids').value);
            const nature = document.getElementById('colisNature').value.trim();
            if (!typeProduit || !poids || poids <= 0) {
                showNotification('Veuillez renseigner le type et le poids du colis', 'warning');
                return;
            }
            // Construction de l'objet colis
            const colis = {
                typeProduit,
                poids,
                natureMateriel: nature.includes('fragile') || nature.includes('incassable') ? nature : undefined,
                degreToxicite: nature.match(/\d+/) ? parseInt(nature.match(/\d+/)[0]) : undefined,
                nature
            };
            window.colisToAdd.push(colis);
            afficherColisAjoutes();
            // Reset champs
            document.getElementById('colisTypeProduit').value = '';
            document.getElementById('colisPoids').value = '';
            document.getElementById('colisNature').value = '';
        });
    </script>
</body>
</html>