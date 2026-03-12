<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <?php if (isset($headers) && is_array($headers)): ?>
                    <?php foreach ($headers as $header): ?>
                        <th scope="col" class="px-6 py-3">
                            <?= escape($header) ?>
                        </th>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($rows) && is_array($rows) && count($rows) > 0): ?>
                <?php foreach ($rows as $row): ?>
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <?php foreach ($row as $key => $cell): ?>
                            <?php if ($key === array_key_first($row)): ?>
                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <?= $cell ?>
                                </th>
                            <?php else: ?>
                                <td class="px-6 py-4">
                                    <?= $cell ?>
                                </td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= count($headers ?? []) ?>" class="px-6 py-4 text-center">
                        No data available.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
