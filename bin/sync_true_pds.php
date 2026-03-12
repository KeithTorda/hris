<?php
/**
 * Backfill existing personal_data_sheet rows into true PDS schema tables.
 *
 * Usage:
 *   C:\xampp\php\php.exe bin\sync_true_pds.php
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../app/models/PersonalDataSheet.php';

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    echo "CLI only.\n";
    exit(1);
}

try {
    $db = Database::getInstance();
    $model = new PersonalDataSheet();

    $db->query("SELECT * FROM personal_data_sheet ORDER BY employee_id ASC");
    $rows = $db->resultSet();

    if (empty($rows)) {
        echo "No rows found in personal_data_sheet.\n";
        exit(0);
    }

    $okCount = 0;
    $failCount = 0;

    foreach ($rows as $row) {
        $payload = (array)$row;
        $payload['employee_id'] = (int)$row->employee_id;

        $ok = $model->savePersonalInformation($payload);
        if ($ok) {
            $okCount++;
            echo "SYNC OK employee_id={$payload['employee_id']}\n";
        } else {
            $failCount++;
            echo "SYNC FAIL employee_id={$payload['employee_id']}\n";
        }
    }

    echo "\nDone. success={$okCount}, failed={$failCount}\n";
    exit($failCount > 0 ? 1 : 0);
} catch (Throwable $e) {
    echo "SYNC ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

