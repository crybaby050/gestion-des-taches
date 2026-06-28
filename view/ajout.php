<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une tâche</title>
    <!-- Tailwind via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 p-6 font-sans">

    <!-- Div principale -->
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

        <!-- En-tête avec titre à droite, nom + cercle image à gauche -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">
            <!-- Partie gauche : nom + cercle image -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-bold shadow-md">
                    <i class="fas fa-user text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Bienvenue,</p>
                    <p class="font-semibold text-gray-800">Jean Dupont</p>
                </div>
            </div>
            <!-- Partie droite : titre -->
            <h1 class="text-2xl font-bold text-gray-800 bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                Ajouter une tâche
            </h1>
        </div>

        <!-- Formulaire d'ajout de tâche -->
        <form method="POST">
        
            <div class="mb-6">
        
                <label class="block mb-2 font-semibold">
                    Libellé
                </label>
        
                <input
                    type="text"
                    name="libelle"
                    class="w-full border rounded-xl p-3"
        
                    value="<?= htmlspecialchars($tache['libelle'] ?? $old['libelle'] ?? '') ?>">
        
            </div>
        
            <div class="mb-6">
        
                <label class="block mb-2 font-semibold">
        
                    Description
        
                </label>
        
                <textarea
                    name="description"
                    rows="6"
                    class="w-full border rounded-xl p-3"><?= htmlspecialchars($tache['description'] ?? $old['description'] ?? '') ?></textarea>
        
            </div>
        
            <div class="mb-8">
        
                <label class="block mb-2 font-semibold">
        
                    Date d'échéance
        
                </label>
        
                <input
                    type="date"
                    name="date"
                    class="w-full border rounded-xl p-3"
        
                    value="<?= htmlspecialchars($tache['date'] ?? $old['date'] ?? '') ?>">
        
            </div>
        
            <div class="flex gap-4">
        
                <button
                    type="submit"
                    name="<?= $tache ? 'modifier' : 'enregistrer' ?>"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl">
        
                    <?= $tache ? 'Mettre à jour' : 'Ajouter' ?>
        
                </button>
        
                <a href="<?= path('tache','liste') ?>"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-xl">
        
                    Annuler
        
                </a>
        
            </div>
        
        </form>
        
    </div>

</body>
</html>