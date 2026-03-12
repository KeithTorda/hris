<div class="<?= isset($class) ? $class : '' ?> p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
    <?php if (isset($title)): ?>
        <h5 class="mb-4 text-xl font-bold tracking-tight text-gray-900 dark:text-white"><?= escape($title) ?></h5>
    <?php endif; ?>
    
    <div class="text-gray-700 dark:text-gray-400">
        <?= isset($body) ? $body : '' ?>
    </div>
</div>
