<div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

    <!-- En-tête -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">

        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-bold shadow-md">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Bienvenue,</p>
                <p class="font-semibold text-gray-800">Jean Dupont</p>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">
            Liste des tâches
        </h1>
    </div>

    <!-- Actions -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">

        <a href="<?= path('tache','ajout') ?>"
           class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-2.5 px-5 rounded-xl shadow-md transition">
            <i class="fas fa-plus-circle"></i>
            Ajouter une tâche
        </a>

        <form method="GET" action="<?= path('tache','liste') ?>" class="flex items-center gap-3">

            <label class="text-sm font-medium text-gray-600">
                Filtrer :
            </label>

            <!-- ✅ CORRECTION IMPORTANTE ICI -->
            <select name="etat"
                    class="bg-gray-50 border border-gray-300 rounded-xl p-2.5">

                <option value="">Toutes</option>

                <option value="1"
                    <?= (($_GET['etat'] ?? '') === '1') ? 'selected' : '' ?>>
                    En cours
                </option>

                <option value="0"
                    <?= (($_GET['etat'] ?? '') === '0') ? 'selected' : '' ?>>
                    Terminée
                </option>

            </select>

            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl">
                Filtrer
            </button>

            <a href="<?= path('tache','liste') ?>"
               class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2.5 rounded-xl">
                Réinitialiser
            </a>

        </form>

    </div>

    <!-- Tableau -->
    <div class="overflow-x-auto rounded-xl border border-gray-200">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left">Libellé</th>
                    <th class="px-6 py-4 text-left">Description</th>
                    <th class="px-6 py-4 text-left">Date</th>
                    <th class="px-6 py-4 text-left">État</th>
                    <th class="px-6 py-4 text-left">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

            <?php if(empty($taches)): ?>

                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        Aucune tâche trouvée.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach($taches as $tache): ?>

                <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 font-medium">
                        <?= htmlspecialchars($tache['libelle']) ?>
                    </td>

                    <td class="px-6 py-4">
                        <?= htmlspecialchars($tache['description']) ?>
                    </td>

                    <td class="px-6 py-4">
                        <?= htmlspecialchars($tache['date']) ?>
                    </td>

                    <td class="px-6 py-4">

                        <?php if($tache['etat']): ?>

                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs">
                                En cours
                            </span>

                        <?php else: ?>

                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs">
                                Terminée
                            </span>

                        <?php endif; ?>

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex gap-2">

                            <?php if($tache['etat']): ?>

                            <a href="<?= path('tache','terminer',['id'=>$tache['id']]) ?>"
                               class="bg-green-200 text-green-700 px-3 py-2 rounded-lg hover:bg-green-300">
                                <i class="fas fa-check-circle"></i>
                                Terminer
                            </a>
                                                        
                            <?php else: ?>
                            
                            <button
                                disabled
                                class="bg-gray-300 text-gray-500 px-3 py-2 rounded-lg cursor-not-allowed">
                                <i class="fas fa-check-circle"></i>
                                Terminée
                            </button>
                            
                            <?php endif; ?>

                            <a href="<?= path('tache','supprimer',['id'=>$tache['id']]) ?>"
                               class="bg-red-200 text-red-700 px-3 py-2 rounded-lg hover:bg-red-300">
                                <i class="fas fa-trash"></i>
                                Supprimer
                            </a>

                            <a href="<?= path('tache','detail',['id'=>$tache['id']]) ?>"
                               class="bg-blue-200 text-blue-700 px-3 py-2 rounded-lg hover:bg-blue-300">
                                <i class="fas fa-eye"></i>
                                Détail
                            </a>
                                                    
                            <a href="<?= path('tache','modifier',['id'=>$tache['id']]) ?>"
                               class="bg-yellow-200 text-yellow-700 px-3 py-2 rounded-lg hover:bg-yellow-300">
                                <i class="fas fa-edit"></i>
                                Modifier
                            </a>

                        </div>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>