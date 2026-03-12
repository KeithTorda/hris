<!-- Report Header -->
<div class="mb-8">
    <h3 class="text-2xl font-bold uppercase text-center mb-2"><?= escape($title) ?></h3>
    <div class="flex justify-between items-end border-b-2 border-primary-800 pb-2">
        <div>
            <p class="text-xs"><strong>As of Date:</strong> <?= date('F d, Y') ?></p>
            <?php if ($dateFrom || $dateTo): ?>
                <p class="text-xs"><strong>Period Covered:</strong> <?= $dateFrom ? date('M d, Y', strtotime($dateFrom)) : 'Beginning' ?> to <?= $dateTo ? date('M d, Y', strtotime($dateTo)) : 'Present' ?></p>
            <?php endif; ?>
        </div>
        <div class="text-right">
            <p class="text-xs"><strong>Office Scope:</strong> <?= escape($officeId === 'all' ? 'All Offices' : 'Office ID: ' . $officeId) ?></p>
            <p class="text-xs text-gray-500">System Generated Report</p>
        </div>
    </div>
</div>

<!-- Report Data Table -->
<?php if (isset($reportData) && count($reportData) > 0): ?>
    <table class="w-full text-sm text-left text-gray-700 bg-white border border-gray-300">
        <thead class="text-xs text-gray-800 uppercase bg-gray-100 border-b-2 border-gray-400">
            <tr>
                <?php
                // Generate Dynamic Headers based on first row keys
                foreach (array_keys($reportData[0]) as $key) {
                    echo '<th scope="col" class="px-4 py-3 border-x border-gray-300">' . escape(ucwords(str_replace('_', ' ', $key))) . '</th>';
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reportData as $row): ?>
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <?php foreach ($row as $value): ?>
                        <td class="px-4 py-2 border-x border-gray-200">
                            <?= escape($value) ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="mt-4 text-xs text-right italic text-gray-500">
        Total Records Found: <?= count($reportData) ?>
    </div>
<?php else: ?>
    <div class="text-center py-10 border-2 border-dashed border-gray-300 bg-gray-50 text-gray-500 mt-4">
        <i class="fa-solid fa-folder-open text-4xl mb-3"></i>
        <p>No records found matching the specified parameters.</p>
    </div>
<?php endif; ?>

<!-- Official Signatories Section (Standard for PH Gov reports) -->
<div class="mt-20 grid grid-cols-2 gap-10 print-only">
    <div>
        <p class="text-xs mb-8">Prepared By:</p>
        <div class="border-b border-black w-48 mb-1"></div>
        <p class="font-bold text-sm uppercase"><?= escape($_SESSION['user_name'] ?? 'System User') ?></p>
        <p class="text-xs">HR Management Office</p>
    </div>
    <div>
        <p class="text-xs mb-8">Noted By:</p>
        <div class="border-b border-black w-48 mb-1"></div>
        <p class="font-bold text-sm uppercase">Agency Head</p>
        <p class="text-xs">Head of Human Resources</p>
    </div>
</div>
