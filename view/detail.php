<div class="w-[90%] max-w-[1400px] mx-auto bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

    <div class="flex items-center justify-between mb-8 border-b pb-4">

        <h1 class="text-3xl font-bold text-blue-600">
            Détail de la tâche
        </h1>

        <a href="<?= path('tache','liste') ?>"
            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-xl">
            Retour
        </a>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <div>
            <p class="text-gray-500 mb-1">Libellé</p>

            <div class="border rounded-xl p-4 bg-gray-50">
                <?= htmlspecialchars($tache['libelle']) ?>
            </div>
        </div>

        <div>
            <p class="text-gray-500 mb-1">Date d'échéance</p>

            <div class="border rounded-xl p-4 bg-gray-50">
                <?= htmlspecialchars($tache['date']) ?>
            </div>
        </div>

        <div class="md:col-span-2">

            <p class="text-gray-500 mb-1">Description</p>

            <div class="border rounded-xl p-4 bg-gray-50 min-h-[180px]">
                <?= nl2br(htmlspecialchars($tache['description'])) ?>
            </div>

        </div>

        <div>

            <p class="text-gray-500 mb-1">Etat</p>

            <?php if($tache['etat']): ?>

                <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-800">
                    En cours
                </span>

            <?php else: ?>

                <span class="px-4 py-2 rounded-full bg-green-100 text-green-800">
                    Terminée
                </span>

            <?php endif; ?>

        </div>

    </div>

    <div class="mt-10 flex gap-4">

        <a href="<?= path('tache','modifier',['id'=>$tache['id']]) ?>"
            class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-xl">

            Modifier

        </a>

        <a href="<?= path('tache','supprimer',['id'=>$tache['id']]) ?>"
            class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl">

            Supprimer

        </a>

    </div>

</div>