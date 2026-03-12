<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionnaire de tâches</title>
    <!-- Tailwind via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 p-6 font-sans">

    <!-- Div principale -->
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

        <!-- En-tête avec titre à droite, nom + cercle image à gauche -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">
            <!-- Partie gauche : nom + cercle image -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-bold shadow-md">
                    <!-- Initiale ou icône utilisateur (pas d'emoji) -->
                    <i class="fas fa-user text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Bienvenue,</p>
                    <p class="font-semibold text-gray-800">Jean Dupont</p>
                </div>
            </div>
            <!-- Partie droite : titre -->
            <h1 class="text-2xl font-bold text-gray-800 bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                Gestionnaire de tâches
            </h1>
        </div>

        <!-- Barre de filtres : bouton ajouter à gauche, select à droite -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <!-- Bouton ajouter une tâche (gauche) -->
            <button class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-2.5 px-5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                <i class="fas fa-plus-circle text-lg"></i>
                <span>Ajouter une tâche</span>
            </button>

            <!-- Filtre par état (select) avec effet hover -->
            <div class="flex items-center gap-3">
                <label for="etatFiltre" class="text-sm font-medium text-gray-600">Filtrer par état :</label>
                <select id="etatFiltre" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-2.5 pr-8 cursor-pointer hover:bg-gray-100 hover:border-gray-400 transition-colors shadow-sm">
                    <option value="all">Tous les états</option>
                    <option value="en-cours">En cours</option>
                    <option value="termine">Terminé</option>
                </select>
            </div>
        </div>

        <!-- Tableau des tâches -->
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <!-- En-têtes de colonnes -->
                <thead class="bg-gradient-to-r from-gray-100 to-gray-50 text-gray-700 text-xs uppercase tracking-wider font-semibold">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left">Libellé</th>
                        <th scope="col" class="px-6 py-4 text-left">Description</th>
                        <th scope="col" class="px-6 py-4 text-left">Date</th>
                        <th scope="col" class="px-6 py-4 text-left">État</th>
                        <th scope="col" class="px-6 py-4 text-left">Action</th>
                    </tr>
                </thead>
                <!-- Corps du tableau -->
                <tbody class="bg-white divide-y divide-gray-100">
                    <!-- Ligne 1 : tâche en cours -->
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-800">Réunion projet</td>
                        <td class="px-6 py-4 text-gray-600">Préparer la présentation pour la réunion</td>
                        <td class="px-6 py-4 text-gray-700">15/05/2025</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 mr-1.5"></span>
                                En cours
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <button class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-all" title="Supprimer">
                                <i class="fas fa-trash-alt text-lg"></i>
                            </button>
                        </td>
                    </tr>
                    <!-- Ligne 2 : tâche terminée -->
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-800">Mise à jour site</td>
                        <td class="px-6 py-4 text-gray-600">Mettre à jour la page d'accueil</td>
                        <td class="px-6 py-4 text-gray-700">10/05/2025</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span>
                                Terminé
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <button class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-all" title="Supprimer">
                                <i class="fas fa-trash-alt text-lg"></i>
                            </button>
                        </td>
                    </tr>
                    <!-- Ligne 3 : tâche en cours -->
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-800">Rédaction rapport</td>
                        <td class="px-6 py-4 text-gray-600">Rapport trimestriel à finaliser</td>
                        <td class="px-6 py-4 text-gray-700">20/05/2025</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 mr-1.5"></span>
                                En cours
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <button class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-all" title="Supprimer">
                                <i class="fas fa-trash-alt text-lg"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Ligne d'information supplémentaire (optionnel) -->
        <div class="mt-4 text-right text-sm text-gray-400 italic">
            3 tâches affichées
        </div>
    </div>

    <!-- Petit script pour rendre le select fonctionnel (visuel uniquement, pas de logique) -->
    <script>
        // Ce script est optionnel, il montre simplement que le select peut interagir
        // (mais ici pas de logique de filtrage réelle pour garder statique)
        document.getElementById('etatFiltre').addEventListener('change', function(e) {
            console.log('Filtre changé vers :', e.target.value);
            // Dans une vraie app, on filtrerait les lignes ici
        });
    </script>
</body>
</html>