<div class="p-6 bg-white border border-gray-200 rounded-lg shadow flex items-center justify-between dark:bg-gray-800 dark:border-gray-700">
    <div>
        <p class="mb-2 text-sm font-medium text-gray-500 dark:text-gray-400"><?= isset($title) ? escape($title) : 'Stat Title' ?></p>
        <h5 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><?= isset($value) ? escape($value) : '0' ?></h5>
    </div>
    <?php if (isset($icon)): ?>
        <div class="p-3 bg-<?= isset($color) ? escape($color) : 'primary' ?>-100 dark:bg-<?= isset($color) ? escape($color) : 'primary' ?>-900 rounded-full">
            <i class="fa-solid <?= escape($icon) ?> text-xl text-<?= isset($color) ? escape($color) : 'primary' ?>-600 dark:text-<?= isset($color) ? escape($color) : 'primary' ?>-300"></i>
        </div>
    <?php endif; ?>
</div>
