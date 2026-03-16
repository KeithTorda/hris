<div class="mb-4">
    <?php if(!isset($is_client_view)): ?>
        <a href="<?= url('employees') ?>" class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-500 mb-2 inline-block"><i class="fa-solid fa-arrow-left mr-1"></i> Back to Roster</a>
    <?php endif; ?>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Register Personal Data Sheet</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">CS Form No. 212 (Revised 2025). WARNING: Any misrepresentation made in this document shall cause the filing of administrative/criminal case(s) against the person concerned.</p>
        </div>

    </div>
</div>

<?php 
$pds_step_base = 'employees/create';
$pds_form_action = url('employees/store');
$queryStringArgs = [];

if (isset($is_iframe) && $is_iframe) {
    $queryStringArgs[] = 'iframe=true';
}
if (isset($is_ajax) && $is_ajax) {
    $queryStringArgs[] = 'ajax=true';
}
$queryString = !empty($queryStringArgs) ? implode('&', $queryStringArgs) : '';

if (isset($is_client_view) && $is_client_view) {
    $pds_step_base = 'my-pds';
    $pds_form_action = url('my-pds');
} elseif (isset($edit_admin_view) && $edit_admin_view && isset($employee)) {
    $pds_step_base = 'employees/edit/' . $employee->id;
    $pds_form_action = url('employees/update-pds/' . $employee->id);
}

if (!empty($queryString)) {
    // Append query strings but ensure we handle question marks carefully.
    $pds_step_base .= '?' . $queryString;
    $pds_form_action .= '?' . $queryString;
}

// Helper block for links
$getStepLink = function($step) use ($pds_step_base) {
    return url($pds_step_base . (strpos($pds_step_base, '?') !== false ? '&' : '?') . 'step=' . $step);
};
?>

<style>
    .pds-form-shell .pds-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid rgb(229 231 235 / 1);
        border-radius: 0.75rem;
        background: rgb(255 255 255 / 1);
    }

    .dark .pds-form-shell .pds-table-wrap {
        border-color: rgb(75 85 99 / 1);
        background: rgb(31 41 55 / 0.25);
    }

    .pds-form-shell .pds-data-table {
        width: max-content;
        min-width: 100%;
    }

    .pds-form-shell .pds-data-table th {
        white-space: nowrap;
    }

    .pds-form-shell .pds-data-table td {
        vertical-align: top;
    }

    .pds-form-shell .pds-table-wrap input:not([type="radio"]):not([type="checkbox"]):not([type="hidden"]),
    .pds-form-shell .pds-table-wrap select,
    .pds-form-shell .pds-table-wrap textarea {
        min-width: 9rem;
    }

    .pds-form-shell input:not([type="radio"]):not([type="checkbox"]):not([type="hidden"]),
    .pds-form-shell select,
    .pds-form-shell textarea {
        min-height: 2.75rem;
    }

    .pds-form-shell textarea {
        min-height: 5rem;
    }

    .pds-form-shell .dynamic-add-row {
        width: 100%;
    }

    .pds-form-shell .pds-step-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .pds-form-shell .pds-step-actions-main {
        display: flex;
        flex-direction: column-reverse;
        gap: 0.5rem;
        width: 100%;
    }

    .pds-form-shell .pds-step-actions a,
    .pds-form-shell .pds-step-actions button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 2.75rem;
        width: 100%;
        text-align: center;
    }

    @media (min-width: 640px) {
        .pds-form-shell .dynamic-add-row {
            width: auto;
        }

        .pds-form-shell .pds-step-actions {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }

        .pds-form-shell .pds-step-actions-main {
            flex-direction: row;
            width: auto;
        }

        .pds-form-shell .pds-step-actions a,
        .pds-form-shell .pds-step-actions button {
            width: auto;
        }
    }
</style>

<!-- Stepper/Progress Bar -->
<div class="mb-6">
    <div class="overflow-x-auto pb-1">
        <ol class="flex items-center w-max min-w-full text-xs font-medium text-center text-gray-500 dark:text-gray-400 sm:text-sm whitespace-nowrap">
            <!-- Step 1 -->
            <li class="flex items-center <?= (isset($step) && $step >= 1) ? 'text-primary-600 dark:text-primary-500' : '' ?> after:content-[''] after:w-8 sm:after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:inline-block after:mx-2 sm:after:mx-4 xl:after:mx-6 dark:after:border-gray-700">
                <a href="<?= $getStepLink(1) ?>" class="ajax-nav-link flex items-center hover:text-primary-800 transition">
                    <?php if(isset($step) && $step > 1): ?>
                        <i class="fa-solid fa-circle-check w-4 h-4 mr-1.5"></i>
                    <?php else: ?>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full border-2 border-current mr-1.5 text-xs font-bold">1</span>
                    <?php endif; ?>
                    <span class="hidden sm:inline">Personal</span><span class="sm:hidden">Info</span>
                </a>
            </li>
            <!-- Step 2 -->
            <li class="flex items-center <?= (isset($step) && $step >= 2) ? 'text-primary-600 dark:text-primary-500' : '' ?> after:content-[''] after:w-8 sm:after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:inline-block after:mx-2 sm:after:mx-4 xl:after:mx-6 dark:after:border-gray-700">
                <a href="<?= $getStepLink(2) ?>" class="ajax-nav-link flex items-center hover:text-primary-800 transition">
                    <?php if(isset($step) && $step > 2): ?>
                        <i class="fa-solid fa-circle-check w-4 h-4 mr-1.5"></i>
                    <?php else: ?>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full border-2 border-current mr-1.5 text-xs font-bold">2</span>
                    <?php endif; ?>
                    <span class="hidden sm:inline">Background</span><span class="sm:hidden">Fam</span>
                </a>
            </li>
            <!-- Step 3 -->
            <li class="flex items-center <?= (isset($step) && $step >= 3) ? 'text-primary-600 dark:text-primary-500' : '' ?> after:content-[''] after:w-8 sm:after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:inline-block after:mx-2 sm:after:mx-4 xl:after:mx-6 dark:after:border-gray-700">
                <a href="<?= $getStepLink(3) ?>" class="ajax-nav-link flex items-center hover:text-primary-800 transition">
                    <?php if(isset($step) && $step > 3): ?>
                        <i class="fa-solid fa-circle-check w-4 h-4 mr-1.5"></i>
                    <?php else: ?>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full border-2 border-current mr-1.5 text-xs font-bold">3</span>
                    <?php endif; ?>
                    Edu<span class="hidden sm:inline">cation</span>
                </a>
            </li>
            <!-- Step 4 -->
            <li class="flex items-center <?= (isset($step) && $step >= 4) ? 'text-primary-600 dark:text-primary-500' : '' ?> after:content-[''] after:w-8 sm:after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:inline-block after:mx-2 sm:after:mx-4 xl:after:mx-6 dark:after:border-gray-700">
                <a href="<?= $getStepLink(4) ?>" class="ajax-nav-link flex items-center hover:text-primary-800 transition">
                    <?php if(isset($step) && $step > 4): ?>
                        <i class="fa-solid fa-circle-check w-4 h-4 mr-1.5"></i>
                    <?php else: ?>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full border-2 border-current mr-1.5 text-xs font-bold">4</span>
                    <?php endif; ?>
                    Exp<span class="hidden sm:inline">erience</span>
                </a>
            </li>
            <!-- Step 5 -->
            <li class="flex items-center <?= (isset($step) && $step >= 5) ? 'text-primary-600 dark:text-primary-500' : '' ?> after:content-[''] after:w-8 sm:after:w-full after:h-1 after:border-b after:border-gray-200 after:border-1 after:inline-block after:mx-2 sm:after:mx-4 xl:after:mx-6 dark:after:border-gray-700">
                <a href="<?= $getStepLink(5) ?>" class="ajax-nav-link flex items-center hover:text-primary-800 transition">
                    <?php if(isset($step) && $step > 5): ?>
                        <i class="fa-solid fa-circle-check w-4 h-4 mr-1.5"></i>
                    <?php else: ?>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full border-2 border-current mr-1.5 text-xs font-bold">5</span>
                    <?php endif; ?>
                    Sem<span class="hidden sm:inline">inars</span>
                </a>
            </li>
            <!-- Step 6 -->
            <li class="flex items-center <?= (isset($step) && $step >= 6) ? 'text-primary-600 dark:text-primary-500' : '' ?>">
                <a href="<?= $getStepLink(6) ?>" class="ajax-nav-link flex items-center hover:text-primary-800 transition">
                    <?php if(isset($step) && $step > 6): ?>
                        <i class="fa-solid fa-circle-check w-4 h-4 mr-1.5"></i>
                    <?php else: ?>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full border-2 border-current mr-1.5 text-xs font-bold">6</span>
                    <?php endif; ?>
                    Others
                </a>
            </li>
        </ol>
    </div>


</div>

<!-- Complex PDS Form Layout -->
<div class="pds-form-shell p-4 sm:p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 overflow-x-hidden">
    <form action="<?= $pds_form_action ?>" method="POST" class="space-y-6">
        
    <?php $current_step = isset($step) ? $step : 1; ?>
    <?php $trueSections = $true_sections ?? []; ?>
    <?php $trueQuestionnaire = $trueSections['questionnaire'] ?? null; ?>
    <?php $trueGovId = $trueSections['government_id'] ?? null; ?>
    <?php $trueAddresses = $trueSections['addresses'] ?? ['Residential' => null, 'Permanent' => null]; ?>
    <?php $truePerson = $trueSections['person'] ?? null; ?>
    <?php $trueCitizenship = $trueSections['citizenship'] ?? null; ?>
    <?php $trueSpouse = $trueSections['spouse'] ?? null; ?>
    <?php $trueFather = $trueSections['father'] ?? null; ?>
    <?php $trueMother = $trueSections['mother'] ?? null; ?>
    <?php $trueChildren = $trueSections['children'] ?? []; ?>
    <?php $trueEducationRows = $trueSections['education'] ?? []; ?>
    <?php $trueCivilRows = $trueSections['civil_service'] ?? []; ?>
    <?php $trueWorkRows = $trueSections['work_experience'] ?? []; ?>
    <?php $trueVolRows = $trueSections['voluntary_work'] ?? []; ?>
    <?php $trueLearningRows = $trueSections['learning_development'] ?? []; ?>
    <?php $trueSkills = $trueSections['skills'] ?? []; ?>
    <?php $trueDistinctions = $trueSections['distinctions'] ?? []; ?>
    <?php $trueMemberships = $trueSections['memberships'] ?? []; ?>
    <?php $trueReferences = $trueSections['references'] ?? []; ?>
    <?php $resAddress = $trueAddresses['Residential'] ?? null; ?>
    <?php $permAddress = $trueAddresses['Permanent'] ?? null; ?>
    <?php
        $stripLocalityTokens = static function ($value, array $localityTokens = []): string {
            $clean = trim((string)($value ?? ''));
            if ($clean === '') {
                return '';
            }

            $tokens = array_values(array_filter(array_map(static function ($token) {
                return trim((string)$token);
            }, $localityTokens), static function ($token) {
                return $token !== '';
            }));

            $expandedTokens = [];
            foreach ($tokens as $token) {
                $expandedTokens[] = $token;
                $simplified = trim((string)preg_replace('/\s*\([^)]*\)/', '', $token));
                if ($simplified !== '' && strcasecmp($simplified, $token) !== 0) {
                    $expandedTokens[] = $simplified;
                }
            }
            $tokens = array_values(array_unique($expandedTokens));

            usort($tokens, static function ($a, $b) {
                return strlen($b) <=> strlen($a);
            });

            foreach ($tokens as $token) {
                $pattern = '/(^|[\s,])' . preg_quote($token, '/') . '(?=$|[\s,])/iu';
                $clean = preg_replace($pattern, '$1', $clean);
            }

            $clean = preg_replace('/\s*,\s*/', ', ', (string)$clean);
            $clean = preg_replace('/\s{2,}/', ' ', (string)$clean);
            return trim((string)$clean, " ,");
        };

        $splitLegacyAddress = static function ($value, array $localityTokens = []) use ($stripLocalityTokens): array {
            $text = trim((string)($value ?? ''));
            if ($text === '') {
                return ['', '', ''];
            }

            $text = $stripLocalityTokens($text, $localityTokens);
            if ($text === '') {
                return ['', '', ''];
            }

            $parts = array_values(array_filter(array_map('trim', preg_split('/,/', $text)), static function ($part) {
                return $part !== '';
            }));

            if (count($parts) === 1) {
                return ['', $parts[0], ''];
            }

            return [
                $parts[0] ?? '',
                $parts[1] ?? '',
                implode(', ', array_slice($parts, 2)),
            ];
        };

        [$legacyResHouseBlock, $legacyResStreet, $legacyResSubdivision] = $splitLegacyAddress(
            $pds->residential_address ?? null,
            [
                $resAddress->barangay ?? null,
                $pds->res_barangay ?? null,
                $resAddress->city_municipality ?? null,
                $pds->res_municipality ?? null,
                $resAddress->province ?? null,
                $pds->res_province ?? null,
            ]
        );
        [$legacyPermHouseBlock, $legacyPermStreet, $legacyPermSubdivision] = $splitLegacyAddress(
            $pds->permanent_address ?? null,
            [
                $permAddress->barangay ?? null,
                $pds->perm_barangay ?? null,
                $permAddress->city_municipality ?? null,
                $pds->perm_municipality ?? null,
                $permAddress->province ?? null,
                $pds->perm_province ?? null,
            ]
        );

        $resHouseBlockValue = $resAddress->house_block_lot_no ?? $legacyResHouseBlock;
        $resStreetValue = $resAddress->street ?? $legacyResStreet;
        $resSubdivisionValue = $resAddress->subdivision_village ?? $legacyResSubdivision;
        $permHouseBlockValue = $permAddress->house_block_lot_no ?? $legacyPermHouseBlock;
        $permStreetValue = $permAddress->street ?? $legacyPermStreet;
        $permSubdivisionValue = $permAddress->subdivision_village ?? $legacyPermSubdivision;
        $resSpecificTextareaValue = trim(implode(', ', array_filter([$legacyResHouseBlock, $legacyResStreet, $legacyResSubdivision], static function ($part) {
            return trim((string)$part) !== '';
        })));
        $permSpecificTextareaValue = trim(implode(', ', array_filter([$legacyPermHouseBlock, $legacyPermStreet, $legacyPermSubdivision], static function ($part) {
            return trim((string)$part) !== '';
        })));

        $splitOrgNameAddress = static function ($row): array {
            if (!$row) {
                return ['', ''];
            }
            $org = $row->organization_name ?? null;
            $addr = $row->organization_address ?? null;
            if (($org === null || $org === '') && isset($row->org_name_address)) {
                $combined = trim((string)$row->org_name_address);
                if ($combined !== '') {
                    $parts = preg_split('/\s-\s/', $combined, 2);
                    $org = $parts[0] ?? '';
                    $addr = $parts[1] ?? '';
                }
            }
            return [trim((string)($org ?? '')), trim((string)($addr ?? ''))];
        };

        $personSurname = $pds->surname ?? $truePerson->surname ?? '';
        $personFirstName = $pds->first_name ?? $truePerson->first_name ?? '';
        $personMiddleName = $pds->middle_name ?? $truePerson->middle_name ?? '';
        $personNameExtension = $pds->name_extension ?? $truePerson->name_extension ?? '';
        $personDateOfBirth = $pds->date_of_birth ?? $truePerson->date_of_birth ?? '';
        $personPlaceOfBirth = $pds->place_of_birth ?? $truePerson->place_of_birth ?? '';
        $personSex = $pds->sex ?? $truePerson->sex_at_birth ?? '';
        $personCivilStatus = $pds->civil_status ?? $truePerson->civil_status ?? '';
        $personCivilStatusOthers = $truePerson->civil_status_others ?? '';
        $personHeight = $pds->height ?? $truePerson->height_m ?? '';
        $personWeight = $pds->weight ?? $truePerson->weight_kg ?? '';
        $personBloodType = $pds->blood_type ?? $truePerson->blood_type ?? '';
        $personTelephone = $pds->telephone_no ?? $truePerson->telephone_no ?? '';
        $personMobile = $pds->mobile_no ?? $truePerson->mobile_no ?? '';
        $personEmail = $pds->email_address ?? $truePerson->email_address ?? '';
        $citizenshipLegacyValue = $pds->citizenship ?? '';
        $resRegionId = $pds->res_region_id ?? '';
        $resProvinceId = $pds->res_province_id ?? '';
        $resMunicipalityId = $pds->res_municipality_id ?? '';
        $resBarangayId = $pds->res_barangay_id ?? '';
        $permRegionId = $pds->perm_region_id ?? '';
        $permProvinceId = $pds->perm_province_id ?? '';
        $permMunicipalityId = $pds->perm_municipality_id ?? '';
        $permBarangayId = $pds->perm_barangay_id ?? '';
    ?>

    <?php if ($current_step == 1): ?>
        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">I. Personal Information</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Surname -->
            <div class="md:col-span-4">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">1. Surname</label>
                <input type="text" name="surname" value="<?= escape($personSurname) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 uppercase" required>
            </div>

            <!-- First Name -->
            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">First Name</label>
                <input type="text" name="first_name" value="<?= escape($personFirstName) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 uppercase" required>
            </div>

            <!-- Middle Name -->
            <div class="md:col-span-1">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Middle Name</label>
                <input type="text" name="middle_name" value="<?= escape($personMiddleName) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 uppercase">
            </div>

            <!-- Name Extension -->
            <div class="md:col-span-1">
                <label class="block mb-2 text-sm text-gray-900 dark:text-white">Name Extension (JR., SR)</label>
                <input type="text" name="name_extension" value="<?= escape($personNameExtension) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 uppercase">
            </div>

            <!-- Birth & Place -->
            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">2. Date of Birth</label>
                <input type="text" data-date-dmy="1" name="date_of_birth" value="<?= escape($personDateOfBirth) ?>" placeholder="DD/MM/YYYY" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
            </div>
            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">3. Place of Birth</label>
                <input type="text" name="place_of_birth" value="<?= escape($personPlaceOfBirth) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
            </div>

            <!-- Sex & Civil Status -->
            <div class="md:col-span-1">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">4. Sex at Birth</label>
                <div class="flex flex-wrap items-center gap-3 mt-3">
                    <div class="flex items-center">
                        <input type="radio" value="Male" name="sex" <?= ($personSex === 'Male') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Male</label>
                    </div>
                    <div class="flex items-center">
                        <input type="radio" value="Female" name="sex" <?= ($personSex === 'Female') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Female</label>
                    </div>
                </div>
            </div>

            <div class="md:col-span-1">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">5. Civil Status</label>
                <select name="civil_status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                    <?php $civilStatusValue = $personCivilStatus; ?>
                    <option value="">Select...</option>
                    <option value="Single" <?= ($civilStatusValue === 'Single') ? 'selected' : '' ?>>Single</option>
                    <option value="Married" <?= ($civilStatusValue === 'Married') ? 'selected' : '' ?>>Married</option>
                    <option value="Widowed" <?= ($civilStatusValue === 'Widowed') ? 'selected' : '' ?>>Widowed</option>
                    <option value="Separated" <?= ($civilStatusValue === 'Separated') ? 'selected' : '' ?>>Separated</option>
                    <option value="Others" <?= ($civilStatusValue === 'Others') ? 'selected' : '' ?>>Others</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Civil Status (Others - specify)</label>
                <input type="text" name="civil_status_others" value="<?= escape($personCivilStatusOthers) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
            </div>

            <!-- Citizenship & Vitals -->
            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Citizenship Type</label>
                    <select name="citizenship_type" id="citizenship_type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <?php $citType = $trueCitizenship->citizenship_type ?? null; ?>
                        <option value="Filipino" <?= ($citType === 'Filipino' || !$citType) ? 'selected' : '' ?>>Filipino</option>
                        <option value="Dual" <?= ($citType === 'Dual') ? 'selected' : '' ?>>Dual Citizenship</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Dual Acquired By</label>
                    <select name="dual_citizenship_acquired_by" id="dual_citizenship_acquired_by" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="">Select...</option>
                        <option value="ByBirth" <?= (($trueCitizenship->dual_citizenship_acquired_by ?? '') === 'ByBirth') ? 'selected' : '' ?>>By Birth</option>
                        <option value="ByNaturalization" <?= (($trueCitizenship->dual_citizenship_acquired_by ?? '') === 'ByNaturalization') ? 'selected' : '' ?>>By Naturalization</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Country (if Dual)</label>
                    <input type="text" name="dual_citizenship_country" id="dual_citizenship_country" value="<?= escape($trueCitizenship->dual_citizenship_country ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                </div>
                <input type="hidden" name="citizenship" id="citizenship_legacy" value="<?= escape($citizenshipLegacyValue) ?>">
            </div>
            <div class="md:col-span-1">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Height (m)</label>
                <input type="text" name="height" value="<?= escape($personHeight) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="1.70">
            </div>
            <div class="md:col-span-1">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Weight (kg)</label>
                <input type="text" name="weight" value="<?= escape($personWeight) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="70">
            </div>
            <div class="md:col-span-1">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Blood Type</label>
                <input type="text" name="blood_type" value="<?= escape($personBloodType) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 uppercase" placeholder="O+">
            </div>

            <!-- Identifiers Grid -->
            <div class="md:col-span-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">GSIS ID No.</label>
                    <input type="text" name="gsis" value="<?= isset($pds) ? escape($pds->gsis) : '' ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">PAG-IBIG ID No.</label>
                    <input type="text" name="pagibig" value="<?= isset($pds) ? escape($pds->pagibig) : '' ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">PhilHealth No.</label>
                    <input type="text" name="philhealth" value="<?= isset($pds) ? escape($pds->philhealth) : '' ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">PHILSYS Number (PSN)</label>
                    <input type="text" name="philsys" value="<?= isset($pds) ? escape($pds->philsys) : '' ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">TIN No.</label>
                    <input type="text" name="tin" value="<?= isset($pds) ? escape($pds->tin) : '' ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div class="md:col-span-2">
                    <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Agency Employee No.</label>
                    <input type="text" name="agency_employee_no" value="<?= isset($pds) ? escape($pds->agency_employee_no) : '' ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>
            
            <!-- Residential Address -->
            <div class="md:col-span-4 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                <label class="block mb-4 text-sm font-bold text-gray-900 dark:text-white border-b pb-2">Residential Address</label>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Region</label>
                        <select name="res_region_id" id="res_region" class="location-select bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" data-type="provinces" data-target="#res_province">
                            <option value="">Select Region</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Province</label>
                        <select name="res_province_id" id="res_province" class="location-select bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" data-type="municipalities" data-target="#res_municipality">
                            <option value="">Select Province</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">City/Municipality</label>
                        <select name="res_municipality_id" id="res_municipality" class="location-select bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" data-type="barangays" data-target="#res_barangay">
                            <option value="">Select City/Mun</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Barangay</label>
                        <select name="res_barangay_id" id="res_barangay" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Select Barangay</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">House / Block / Lot No.</label>
                        <input type="text" id="res_house_block_lot_no" name="res_house_block_lot_no" value="<?= escape($resHouseBlockValue ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Street</label>
                        <input type="text" id="res_street" name="res_street" value="<?= escape($resStreetValue ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Subdivision / Village</label>
                        <input type="text" id="res_subdivision_village" name="res_subdivision_village" value="<?= escape($resSubdivisionValue ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">ZIP Code</label>
                        <input type="text" id="res_zip_code" name="res_zip_code" value="<?= escape($resAddress->zip_code ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
                <div class="md:col-span-4">
                    <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Specific Address Notes (Optional)</label>
                    <textarea id="residential_address" name="residential_address" rows="2" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Optional notes only; not used for Barangay/City/Province..."><?= escape($resSpecificTextareaValue ?? '') ?></textarea>
                </div>
            </div>

            <!-- Permanent Address -->
            <div class="md:col-span-4 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                <div class="flex justify-between items-center mb-4 border-b pb-2">
                    <label class="block text-sm font-bold text-gray-900 dark:text-white">Permanent Address</label>
                    <label class="inline-flex items-center text-xs font-bold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 px-2 py-1 rounded border border-gray-300 dark:border-gray-600 cursor-pointer">
                        <input id="same_as_residential" type="checkbox" class="w-3 h-3 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 mr-2">
                        Same as Residential
                    </label>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Region</label>
                        <select name="perm_region_id" id="perm_region" class="location-select bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" data-type="provinces" data-target="#perm_province">
                            <option value="">Select Region</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Province</label>
                        <select name="perm_province_id" id="perm_province" class="location-select bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" data-type="municipalities" data-target="#perm_municipality">
                            <option value="">Select Province</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">City/Municipality</label>
                        <select name="perm_municipality_id" id="perm_municipality" class="location-select bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" data-type="barangays" data-target="#perm_barangay">
                            <option value="">Select City/Mun</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Barangay</label>
                        <select name="perm_barangay_id" id="perm_barangay" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Select Barangay</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">House / Block / Lot No.</label>
                        <input type="text" id="perm_house_block_lot_no" name="perm_house_block_lot_no" value="<?= escape($permHouseBlockValue ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Street</label>
                        <input type="text" id="perm_street" name="perm_street" value="<?= escape($permStreetValue ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Subdivision / Village</label>
                        <input type="text" id="perm_subdivision_village" name="perm_subdivision_village" value="<?= escape($permSubdivisionValue ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">ZIP Code</label>
                        <input type="text" id="perm_zip_code" name="perm_zip_code" value="<?= escape($permAddress->zip_code ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
                <div class="md:col-span-4">
                    <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Specific Address Notes (Optional)</label>
                    <textarea id="permanent_address" name="permanent_address" rows="2" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Optional notes only; not used for Barangay/City/Province..."><?= escape($permSpecificTextareaValue ?? '') ?></textarea>
                </div>
            </div>

            <!-- Contact Info Blocks -->
            <div class="md:col-span-1">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Telephone No.</label>
                <input type="text" name="telephone_no" value="<?= escape($personTelephone) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
            </div>
            <div class="md:col-span-1">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Mobile No.</label>
                <input type="text" name="mobile_no" value="<?= escape($personMobile) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
            </div>
            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">E-mail Address (if any)</label>
                <input type="email" name="email_address" value="<?= escape($personEmail) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="name@example.com">
            </div>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 pt-5 mt-5 pds-step-actions sm:justify-end">
            <input type="hidden" name="next_step" value="2">
            <button type="submit" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Save as Draft</button>
            <button type="submit" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Next Step: Background</button>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const residential = document.getElementById('residential_address');
                const permanent   = document.getElementById('permanent_address');
                const sameAs      = document.getElementById('same_as_residential');
                const citizenshipType = document.getElementById('citizenship_type');
                const dualAcquiredBy = document.getElementById('dual_citizenship_acquired_by');
                const dualCountry = document.getElementById('dual_citizenship_country');
                const citizenshipLegacy = document.getElementById('citizenship_legacy');

                const resRegion  = document.getElementById('res_region');
                const permRegion = document.getElementById('perm_region');

                // Origin-agnostic base URL for AJAX
                const BASE_URL = '<?= URL_ROOT ?>'.replace(/^https?:\/\/[^\/]+/, '');

                // Map type -> singular key prefix for DB columns
                const keyMap = {
                    'provinces':      'province',
                    'municipalities': 'municipality',
                    'barangays':      'barangay'
                };

                // Ordered list for clearing downstream selects
                const sequence     = ['province', 'municipality', 'barangay'];
                const sequenceType = ['provinces', 'municipalities', 'barangays'];

                // ── Helpers ───────────────────────────────────────────────
                function populateSelect(select, items, idKey, nameKey, selectedId) {
                    const firstOpt = select.options[0];
                    select.innerHTML = '';
                    select.appendChild(firstOpt);
                    items.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value       = item[idKey];
                        opt.textContent = item[nameKey];
                        if (String(item[idKey]) === String(selectedId)) opt.selected = true;
                        select.appendChild(opt);
                    });
                }

                function clearSelectsFrom(prefix, fromType) {
                    const startIndex = sequenceType.indexOf(fromType);
                    if (startIndex === -1) return;
                    for (let i = startIndex; i < sequence.length; i++) {
                        const el = document.getElementById(`${prefix}_${sequence[i]}`);
                        if (el) {
                            const label = sequence[i] === 'municipality' ? 'City/Mun' : sequence[i].charAt(0).toUpperCase() + sequence[i].slice(1);
                            el.innerHTML = `<option value="">Select ${label}</option>`;
                        }
                    }
                }

                function cloneSelectOptions(from, to) {
                    to.innerHTML = from.innerHTML;
                    to.value     = from.value;
                }

                async function fetchJson(url) {
                    const res = await fetch(url, {
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json' }
                    });
                    const contentType = (res.headers.get('content-type') || '').toLowerCase();

                    if (!res.ok) {
                        throw new Error(`Request failed (${res.status}) for ${url}`);
                    }

                    if (!contentType.includes('application/json')) {
                        const preview = (await res.text()).slice(0, 120);
                        throw new Error(`Expected JSON from ${url}, got ${contentType || 'unknown'}: ${preview}`);
                    }

                    return res.json();
                }

                // ── Fetch & cascade ───────────────────────────────────────
                document.querySelectorAll('.location-select').forEach(select => {
                    select.addEventListener('change', async function () {
                        const type     = this.getAttribute('data-type');
                        const targetId = this.getAttribute('data-target');
                        const target   = document.querySelector(targetId);
                        const id       = this.value;
                        const pfx      = targetId.includes('res') ? 'res' : 'perm';

                        clearSelectsFrom(pfx, type);
                        if (!id) return;

                        try {
                            const items = await fetchJson(`${BASE_URL}/locations/${type}/${id}`);

                            let preselected = '';
                            if (type === 'provinces')     preselected = pfx === 'res' ? '<?= $resProvinceId ?>' : '<?= $permProvinceId ?>';
                            if (type === 'municipalities') preselected = pfx === 'res' ? '<?= $resMunicipalityId ?>' : '<?= $permMunicipalityId ?>';
                            if (type === 'barangays')     preselected = pfx === 'res' ? '<?= $resBarangayId ?>' : '<?= $permBarangayId ?>';

                            const kp = keyMap[type];
                            populateSelect(target, items, kp + '_id', kp + '_name', preselected);

                            if (preselected) target.dispatchEvent(new Event('change'));
                        } catch (e) { console.error('Location fetch error:', e); }
                    });
                });

                // ── Initial load of regions (then trigger saved selections) ──
                async function fetchRegions() {
                    try {
                        const regions = await fetchJson(`${BASE_URL}/locations/regions`);

                        const resPreset  = '<?= $resRegionId ?>';
                        const permPreset = '<?= $permRegionId ?>';

                        populateSelect(resRegion,  regions, 'region_id', 'region_name', resPreset);
                        populateSelect(permRegion, regions, 'region_id', 'region_name', permPreset);

                        if (resPreset)  resRegion.dispatchEvent(new Event('change'));
                        if (permPreset) permRegion.dispatchEvent(new Event('change'));
                    } catch (e) {
                        console.error('Region fetch error:', e);
                        resRegion.innerHTML = '<option value="">Unable to load regions</option>';
                        permRegion.innerHTML = '<option value="">Unable to load regions</option>';
                    }
                }
                fetchRegions();

                // ── Same-as-Residential ───────────────────────────────────
                function syncPermanentFromResidential() {
                    // Text field
                    permanent.value = residential.value;
                    permanent.setAttribute('readonly', 'readonly');
                    ['house_block_lot_no', 'street', 'subdivision_village', 'zip_code'].forEach((suffix) => {
                        const src = document.getElementById(`res_${suffix}`);
                        const dst = document.getElementById(`perm_${suffix}`);
                        if (src && dst) {
                            dst.value = src.value;
                            dst.setAttribute('readonly', 'readonly');
                        }
                    });

                    // Clone dropdown options and values directly (no AJAX re-fetch)
                    cloneSelectOptions(document.getElementById('res_region'),       document.getElementById('perm_region'));
                    cloneSelectOptions(document.getElementById('res_province'),      document.getElementById('perm_province'));
                    cloneSelectOptions(document.getElementById('res_municipality'),  document.getElementById('perm_municipality'));
                    cloneSelectOptions(document.getElementById('res_barangay'),      document.getElementById('perm_barangay'));

                    // Disable all permanent dropdowns
                    ['perm_region','perm_province','perm_municipality','perm_barangay'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.disabled = true;
                    });
                }

                function unsyncPermanent() {
                    permanent.removeAttribute('readonly');
                    ['house_block_lot_no', 'street', 'subdivision_village', 'zip_code'].forEach((suffix) => {
                        const dst = document.getElementById(`perm_${suffix}`);
                        if (dst) dst.removeAttribute('readonly');
                    });
                    ['perm_region','perm_province','perm_municipality','perm_barangay'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.disabled = false;
                    });
                }

                sameAs.addEventListener('change', function () {
                    if (this.checked) syncPermanentFromResidential();
                    else unsyncPermanent();
                });

                // Keep text field in sync while typing
                residential.addEventListener('input', function () {
                    if (sameAs.checked) permanent.value = this.value;
                });
                ['house_block_lot_no', 'street', 'subdivision_village', 'zip_code'].forEach((suffix) => {
                    const src = document.getElementById(`res_${suffix}`);
                    const dst = document.getElementById(`perm_${suffix}`);
                    if (src && dst) {
                        src.addEventListener('input', function () {
                            if (sameAs.checked) dst.value = this.value;
                        });
                    }
                });

                // Re-sync when any residential dropdown changes (while checkbox is on)
                ['res_region','res_province','res_municipality','res_barangay'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.addEventListener('change', function () {
                        // wait a tick so the downstream cascade has populated first
                        if (sameAs.checked) setTimeout(syncPermanentFromResidential, 300);
                    });
                });



                function syncLegacyCitizenship() {
                    if (!citizenshipLegacy || !citizenshipType) return;
                    if (citizenshipType.value === 'Dual') {
                        const by = dualAcquiredBy && dualAcquiredBy.value ? dualAcquiredBy.value : '';
                        const country = dualCountry && dualCountry.value ? dualCountry.value : '';
                        citizenshipLegacy.value = ['Dual', by, country].filter(Boolean).join(' - ');
                    } else {
                        citizenshipLegacy.value = 'Filipino';
                    }
                }

                [citizenshipType, dualAcquiredBy, dualCountry].forEach((el) => {
                    if (el) el.addEventListener('change', syncLegacyCitizenship);
                    if (el) el.addEventListener('input', syncLegacyCitizenship);
                });
                syncLegacyCitizenship();


            });
        </script>

    <?php elseif ($current_step == 2): ?>
        <!-- STEP 2: FAMILY BACKGROUND -->
        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">II. Family Background</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Information entered here saves to the family background module. Please list all children if applicable.</p>
        </div>

        <div class="space-y-8 pt-4 border-b border-gray-200 dark:border-gray-700 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h3 class="font-bold text-gray-900 dark:text-white">22. Spouse's Data</h3>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Spouse Surname</label>
                        <input type="text" name="spouse_surname" value="<?= escape($pds?->spouse_surname ?? $trueSpouse?->spouse_surname ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Spouse First Name</label>
                        <input type="text" name="spouse_first_name" value="<?= escape($pds?->spouse_first_name ?? $trueSpouse?->spouse_first_name ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Spouse Middle Name</label>
                        <input type="text" name="spouse_middle_name" value="<?= escape($pds?->spouse_middle_name ?? $trueSpouse?->spouse_middle_name ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Spouse Name Extension</label>
                        <input type="text" name="spouse_name_extension" value="<?= escape($trueSpouse->spouse_name_extension ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Occupation</label>
                        <input type="text" name="spouse_occupation" value="<?= escape($trueSpouse->spouse_occupation ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Employer / Business Name</label>
                        <input type="text" name="spouse_employer_business_name" value="<?= escape($trueSpouse->spouse_employer_business_name ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Business Address</label>
                        <input type="text" name="spouse_business_address" value="<?= escape($trueSpouse->spouse_business_address ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Telephone No.</label>
                        <input type="text" name="spouse_telephone_no" value="<?= escape($trueSpouse->spouse_telephone_no ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="space-y-4">
                        <h3 class="font-bold text-gray-900 dark:text-white">24. Father's Name</h3>
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Father Surname</label>
                            <input type="text" name="father_surname" value="<?= escape($pds?->father_surname ?? $trueFather?->father_surname ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Father First Name</label>
                            <input type="text" name="father_first_name" value="<?= escape($pds?->father_first_name ?? $trueFather?->father_first_name ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Father Middle Name</label>
                            <input type="text" name="father_middle_name" value="<?= escape($pds?->father_middle_name ?? $trueFather?->father_middle_name ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Father Name Extension</label>
                            <input type="text" name="father_name_extension" value="<?= escape($trueFather->father_name_extension ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="font-bold text-gray-900 dark:text-white">25. Mother's Maiden Name</h3>
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Mother Maiden Surname</label>
                            <input type="text" name="mother_maiden_name" value="<?= escape($pds?->mother_maiden_name ?? $trueMother?->mother_maiden_surname ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Mother Maiden First Name</label>
                            <input type="text" name="mother_first_name" value="<?= escape($pds?->mother_first_name ?? $trueMother?->mother_maiden_first_name ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-900 dark:text-white">Mother Maiden Middle Name</label>
                            <input type="text" name="mother_middle_name" value="<?= escape($pds?->mother_middle_name ?? $trueMother?->mother_maiden_middle_name ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-3">23. Children</h3>
                <div class="pds-table-wrap mb-3">
                    <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3">Child Full Name</th>
                                <th class="px-4 py-3">Date of Birth</th>
                                <th class="px-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody id="children-body">
                            <?php $childRows = !empty($trueChildren) ? $trueChildren : [null]; ?>
                            <?php foreach ($childRows as $child): ?>
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-3"><input type="text" name="child_full_name[]" value="<?= isset($child) ? escape($child->child_full_name ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                                <td class="px-4 py-3"><input type="text" data-date-dmy="1" name="child_date_of_birth[]" value="<?= isset($child) ? escape($child->child_date_of_birth ?? '') : '' ?>" placeholder="DD/MM/YYYY" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                                <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="dynamic-add-row min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="children-body" data-template="children-template">+ Add Child</button>
                <template id="children-template">
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-3"><input type="text" name="child_full_name[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" data-date-dmy="1" name="child_date_of_birth[]" placeholder="DD/MM/YYYY" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                    </tr>
                </template>
            </div>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 pt-5 mt-5 pds-step-actions">
            <a href="<?= url($pds_step_base . '?step=1') ?>" class="ajax-nav-link text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Back</a>
            <div class="pds-step-actions-main">
                <input type="hidden" name="next_step" value="3">
                <button type="submit" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Save as Draft</button>
                <button type="submit" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Next Step: Education</button>
            </div>
        </div>

    <?php elseif ($current_step == 3): ?>
        <!-- STEP 3: EDUCATIONAL BACKGROUND -->
        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">III. Educational Background</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Add all levels attended. Use + Add only when needed.</p>
        </div>

        <div class="space-y-6 pt-4 border-b border-gray-200 dark:border-gray-700 pb-8">
            <h3 class="font-bold text-gray-900 dark:text-white">26. Educational Background</h3>
            <div class="pds-table-wrap">
                <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Education Level</th>
                            <th class="px-4 py-3">Name of School</th>
                            <th class="px-4 py-3">Degree / Course</th>
                            <th class="px-4 py-3">Attendance From</th>
                            <th class="px-4 py-3">Attendance To</th>
                            <th class="px-4 py-3">Highest Level / Units</th>
                            <th class="px-4 py-3">Year Graduated</th>
                            <th class="px-4 py-3">Scholarship / Honors</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody id="education-body">
                        <?php $educationRows = !empty($trueEducationRows) ? $trueEducationRows : [null]; ?>
                        <?php foreach ($educationRows as $edu): ?>
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-4 py-3">
                                <?php $eduLevel = isset($edu) ? ($edu->education_level ?? '') : ''; ?>
                                <select name="edu_level[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <option value="">Select...</option>
                                    <option value="Elementary" <?= ($eduLevel === 'Elementary') ? 'selected' : '' ?>>Elementary</option>
                                    <option value="Secondary" <?= ($eduLevel === 'Secondary') ? 'selected' : '' ?>>Secondary</option>
                                    <option value="Vocational" <?= ($eduLevel === 'Vocational') ? 'selected' : '' ?>>Vocational</option>
                                    <option value="College" <?= ($eduLevel === 'College') ? 'selected' : '' ?>>College</option>
                                    <option value="Graduate" <?= ($eduLevel === 'Graduate') ? 'selected' : '' ?>>Graduate Studies</option>
                                </select>
                            </td>
                            <td class="px-4 py-3"><input type="text" name="edu_school_name[]" value="<?= isset($edu) ? escape($edu->school_name ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                            <td class="px-4 py-3"><input type="text" name="edu_degree_course[]" value="<?= isset($edu) ? escape($edu->degree_course ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                            <td class="px-4 py-3"><input type="number" min="1900" max="2100" name="edu_attendance_from[]" value="<?= isset($edu) ? escape($edu->attendance_from_year ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                            <td class="px-4 py-3"><input type="number" min="1900" max="2100" name="edu_attendance_to[]" value="<?= isset($edu) ? escape($edu->attendance_to_year ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                            <td class="px-4 py-3"><input type="text" name="edu_units_earned[]" value="<?= isset($edu) ? escape($edu->highest_level_units_earned ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                            <td class="px-4 py-3"><input type="number" min="1900" max="2100" name="edu_year_graduated[]" value="<?= isset($edu) ? escape($edu->year_graduated ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                            <td class="px-4 py-3"><input type="text" name="edu_honors[]" value="<?= isset($edu) ? escape($edu->scholarship_honors ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                            <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="button" class="dynamic-add-row min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="education-body" data-template="education-template">+ Add Education</button>
            <template id="education-template">
                <tr class="border-b dark:border-gray-700">
                    <td class="px-4 py-3">
                        <select name="edu_level[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                            <option value="">Select...</option>
                            <option value="Elementary">Elementary</option>
                            <option value="Secondary">Secondary</option>
                            <option value="Vocational">Vocational</option>
                            <option value="College">College</option>
                            <option value="Graduate">Graduate Studies</option>
                        </select>
                    </td>
                    <td class="px-4 py-3"><input type="text" name="edu_school_name[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                    <td class="px-4 py-3"><input type="text" name="edu_degree_course[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                    <td class="px-4 py-3"><input type="number" min="1900" max="2100" name="edu_attendance_from[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                    <td class="px-4 py-3"><input type="number" min="1900" max="2100" name="edu_attendance_to[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                    <td class="px-4 py-3"><input type="text" name="edu_units_earned[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                    <td class="px-4 py-3"><input type="number" min="1900" max="2100" name="edu_year_graduated[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                    <td class="px-4 py-3"><input type="text" name="edu_honors[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                    <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                </tr>
            </template>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 pt-5 mt-5 pds-step-actions">
            <a href="<?= $getStepLink(2) ?>" class="ajax-nav-link text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Back</a>
            <div class="pds-step-actions-main">
                <input type="hidden" name="next_step" value="4">
                <button type="submit" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Save as Draft</button>
                <button type="submit" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Next Step: Experience</button>
            </div>
        </div>

    <?php elseif ($current_step == 4): ?>
        <!-- STEP 4: CIVIL SERVICE & WORK EXPERIENCE -->
        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">IV. Civil Service Eligibility</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Specify your current civil service eligibility status.</p>
        </div>

        <div class="pds-table-wrap mb-8">
            <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Eligibility/License</th>
                        <th class="px-4 py-3">Rating</th>
                        <th class="px-4 py-3">Date of Exam / Conferment</th>
                        <th class="px-4 py-3">Place of Exam / Conferment</th>
                        <th class="px-4 py-3">License No.</th>
                        <th class="px-4 py-3">Valid Until</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="civil-service-body">
                    <?php $civilRows = !empty($trueCivilRows) ? $trueCivilRows : (!empty($civil_services) ? $civil_services : [null]); ?>
                    <?php foreach ($civilRows as $cs): ?>
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-3"><input type="text" name="career_service[]" value="<?= isset($cs) ? escape($cs->career_service ?? $cs->career_service_eligibility ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="number" step="0.01" name="civil_rating[]" value="<?= isset($cs) ? escape($cs->rating ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3"><input type="text" name="civil_date[]" value="<?= isset($cs) ? escape($cs->date_of_examination ?? $cs->date_of_examination_conferment ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="DD/MM/YYYY or text"></td>
                        <td class="px-4 py-3"><input type="text" name="civil_place[]" value="<?= isset($cs) ? escape($cs->place_of_examination ?? $cs->place_of_examination_conferment ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" name="civil_license_no[]" value="<?= isset($cs) ? escape($cs->license_number ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3"><input type="text" name="civil_license_date[]" value="<?= isset($cs) ? escape($cs->license_date ?? $cs->license_valid_until ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="DD/MM/YYYY or text"></td>
                        <td class="px-4 py-3">
                            <button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button type="button" class="dynamic-add-row mb-8 min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="civil-service-body" data-template="civil-service-template">+ Add Civil Service</button>
        <template id="civil-service-template">
            <tr class="border-b dark:border-gray-700">
                <td class="px-4 py-3"><input type="text" name="career_service[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><input type="number" step="0.01" name="civil_rating[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                <td class="px-4 py-3"><input type="text" name="civil_date[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="DD/MM/YYYY or text"></td>
                <td class="px-4 py-3"><input type="text" name="civil_place[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><input type="text" name="civil_license_no[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                <td class="px-4 py-3"><input type="text" name="civil_license_date[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="DD/MM/YYYY or text"></td>
                <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
            </tr>
        </template>

        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">V. Work Experience</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Start from your recent work forwards. Include private employment. Date format: DD/MM/YYYY.</p>
        </div>

        <div class="pds-table-wrap mb-8">
            <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Inclusive Date From</th>
                        <th class="px-4 py-3">Inclusive Date To</th>
                        <th class="px-4 py-3">Position Title</th>
                        <th class="px-4 py-3">Department/Agency/Company</th>
                        <th class="px-4 py-3">Status of Appointment</th>
                        <th class="px-4 py-3">Gov't Service (Y/N)</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="work-experience-body">
                    <?php $workRows = !empty($trueWorkRows) ? $trueWorkRows : (!empty($work_experiences) ? $work_experiences : [null]); ?>
                    <?php foreach ($workRows as $wx): ?>
                    <tr class="border-b dark:border-gray-700">
                        <?php $workToDate = isset($wx) ? ($wx->date_to ?? $wx->inclusive_date_to_date ?? '') : ''; ?>
                        <?php $workToText = isset($wx) ? ($wx->inclusive_date_to_text ?? '') : ''; ?>
                        <?php $workMode = (!empty($workToText)) ? 'text' : 'date'; ?>
                        <td class="px-4 py-3"><input type="text" data-date-dmy="1" name="work_from[]" value="<?= isset($wx) ? escape($wx->date_from ?? $wx->inclusive_date_from ?? '') : '' ?>" placeholder="DD/MM/YYYY" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3">
                            <div class="inclusive-to-switch space-y-2">
                                <input type="hidden" name="work_to_mode[]" value="<?= $workMode ?>" class="inclusive-to-mode-value">
                                <div class="flex items-center gap-4 text-xs">
                                    <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="date" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" <?= $workMode === 'date' ? 'checked' : '' ?>> Date</label>
                                    <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="text" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" <?= $workMode === 'text' ? 'checked' : '' ?>> Text</label>
                                </div>
                                <input type="text" data-date-dmy="1" name="work_to[]" value="<?= escape($workToDate) ?>" placeholder="DD/MM/YYYY" class="inclusive-to-date bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                <input type="text" name="work_to_text[]" value="<?= escape($workToText) ?>" class="inclusive-to-text bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="Present / Ongoing">
                            </div>
                        </td>
                        <td class="px-4 py-3"><input type="text" name="work_position[]" value="<?= isset($wx) ? escape($wx->position_title ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" name="work_agency[]" value="<?= isset($wx) ? escape($wx->department_agency ?? $wx->department_agency_office_company ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" name="work_status[]" value="<?= isset($wx) ? escape($wx->appointment_status ?? $wx->status_of_appointment ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3 w-20">
                            <?php $govValue = isset($wx) ? ($wx->gov_service ?? (($wx->govt_service ?? '') === 'Y' ? 'Yes' : ((($wx->govt_service ?? '') === 'N') ? 'No' : ''))) : ''; ?>
                            <select name="work_gov[]" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                                <option value="" <?= ($govValue === '') ? 'selected' : '' ?>>-</option>
                                <option value="Yes" <?= ($govValue === 'Yes') ? 'selected' : '' ?>>Yes</option>
                                <option value="No" <?= ($govValue === 'No') ? 'selected' : '' ?>>No</option>
                            </select>
                        </td>
                        <td class="px-4 py-3">
                            <button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button type="button" class="dynamic-add-row mb-8 min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="work-experience-body" data-template="work-experience-template">+ Add Work Experience</button>
        <template id="work-experience-template">
            <tr class="border-b dark:border-gray-700">
                <td class="px-4 py-3"><input type="text" data-date-dmy="1" name="work_from[]" placeholder="DD/MM/YYYY" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                <td class="px-4 py-3">
                    <div class="inclusive-to-switch space-y-2">
                        <input type="hidden" name="work_to_mode[]" value="date" class="inclusive-to-mode-value">
                        <div class="flex items-center gap-4 text-xs">
                            <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="date" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" checked> Date</label>
                            <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="text" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300"> Text</label>
                        </div>
                        <input type="text" data-date-dmy="1" name="work_to[]" placeholder="DD/MM/YYYY" class="inclusive-to-date bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                        <input type="text" name="work_to_text[]" class="inclusive-to-text bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="Present / Ongoing">
                    </div>
                </td>
                <td class="px-4 py-3"><input type="text" name="work_position[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><input type="text" name="work_agency[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><input type="text" name="work_status[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                <td class="px-4 py-3 w-20">
                    <select name="work_gov[]" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        <option value="" selected>-</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </td>
                <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
            </tr>
        </template>

        <div class="border-t border-gray-200 dark:border-gray-700 pt-5 pds-step-actions">
            <a href="<?= $getStepLink(3) ?>" class="ajax-nav-link text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Back</a>
            <div class="pds-step-actions-main">
                <input type="hidden" name="next_step" value="5">
                <button type="submit" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Save as Draft</button>
                <button type="submit" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Next Step: Seminars</button>
            </div>
        </div>

    <?php elseif ($current_step == 5): ?>
        <!-- STEP 5: VOLUNTARY & SEMINARS -->
        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">VI. Voluntary Work or Involvement</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Involvement in civic, non-government, people or voluntary organization. Date format: DD/MM/YYYY.</p>
        </div>

        <div class="pds-table-wrap mb-8">
            <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Organization</th>
                        <th class="px-4 py-3">Address</th>
                        <th class="px-4 py-3 w-32">From</th>
                        <th class="px-4 py-3">Inclusive Date To</th>
                        <th class="px-4 py-3 w-24">Hours</th>
                        <th class="px-4 py-3">Position / Nature of Work</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="voluntary-work-body">
                    <?php $volRows = !empty($trueVolRows) ? $trueVolRows : (!empty($voluntary_works) ? $voluntary_works : [null]); ?>
                    <?php foreach ($volRows as $vw): ?>
                    <?php [$vwOrg, $vwAddress] = $splitOrgNameAddress($vw); ?>
                    <tr class="border-b dark:border-gray-700">
                        <?php $volToDate = isset($vw) ? ($vw->date_to ?? $vw->inclusive_date_to_date ?? '') : ''; ?>
                        <?php $volToText = isset($vw) ? ($vw->inclusive_date_to_text ?? '') : ''; ?>
                        <?php $volMode = (!empty($volToText)) ? 'text' : 'date'; ?>
                        <td class="px-4 py-3"><input type="text" name="vol_org[]" value="<?= escape($vwOrg) ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" name="vol_address[]" value="<?= escape($vwAddress) ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" data-date-dmy="1" name="vol_from[]" value="<?= isset($vw) ? escape($vw->date_from ?? $vw->inclusive_date_from ?? '') : '' ?>" placeholder="DD/MM/YYYY" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3">
                            <div class="inclusive-to-switch space-y-2">
                                <input type="hidden" name="vol_to_mode[]" value="<?= $volMode ?>" class="inclusive-to-mode-value">
                                <div class="flex items-center gap-4 text-xs">
                                    <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="date" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" <?= $volMode === 'date' ? 'checked' : '' ?>> Date</label>
                                    <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="text" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" <?= $volMode === 'text' ? 'checked' : '' ?>> Text</label>
                                </div>
                                <input type="text" data-date-dmy="1" name="vol_to[]" value="<?= escape($volToDate) ?>" placeholder="DD/MM/YYYY" class="inclusive-to-date bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                <input type="text" name="vol_to_text[]" value="<?= escape($volToText) ?>" class="inclusive-to-text bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="Present / Ongoing">
                            </div>
                        </td>
                        <td class="px-4 py-3"><input type="number" name="vol_hours[]" value="<?= isset($vw) ? escape($vw->hours ?? $vw->number_of_hours ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3"><input type="text" name="vol_position[]" value="<?= isset($vw) ? escape($vw->position ?? $vw->position_nature_of_work ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button type="button" class="dynamic-add-row mb-8 min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="voluntary-work-body" data-template="voluntary-work-template">+ Add Voluntary Work</button>
        <template id="voluntary-work-template">
            <tr class="border-b dark:border-gray-700">
                <td class="px-4 py-3"><input type="text" name="vol_org[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><input type="text" name="vol_address[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><input type="text" data-date-dmy="1" name="vol_from[]" placeholder="DD/MM/YYYY" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                <td class="px-4 py-3">
                    <div class="inclusive-to-switch space-y-2">
                        <input type="hidden" name="vol_to_mode[]" value="date" class="inclusive-to-mode-value">
                        <div class="flex items-center gap-4 text-xs">
                            <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="date" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" checked> Date</label>
                            <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="text" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300"> Text</label>
                        </div>
                        <input type="text" data-date-dmy="1" name="vol_to[]" placeholder="DD/MM/YYYY" class="inclusive-to-date bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                        <input type="text" name="vol_to_text[]" class="inclusive-to-text bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="Present / Ongoing">
                    </div>
                </td>
                <td class="px-4 py-3"><input type="number" name="vol_hours[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                <td class="px-4 py-3"><input type="text" name="vol_position[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
            </tr>
        </template>

        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">VII. Learning and Development</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Training programs attended natively inside/outside the government. Date format: DD/MM/YYYY.</p>
        </div>

        <div class="pds-table-wrap mb-8">
            <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Title of L&D Interventions</th>
                        <th class="px-4 py-3 w-32">From</th>
                        <th class="px-4 py-3">Inclusive Date To</th>
                        <th class="px-4 py-3">Hours</th>
                        <th class="px-4 py-3">Type of L&D</th>
                        <th class="px-4 py-3">Conducted/Sponsored By</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="learning-development-body">
                    <?php $learningRows = !empty($trueLearningRows) ? $trueLearningRows : (!empty($learning_developments) ? $learning_developments : [null]); ?>
                    <?php foreach ($learningRows as $ld): ?>
                    <tr class="border-b dark:border-gray-700">
                        <?php $ldToDate = isset($ld) ? ($ld->date_to ?? $ld->inclusive_date_to_date ?? '') : ''; ?>
                        <?php $ldToText = isset($ld) ? ($ld->inclusive_date_to_text ?? '') : ''; ?>
                        <?php $ldMode = (!empty($ldToText)) ? 'text' : 'date'; ?>
                        <td class="px-4 py-3"><input type="text" name="ld_title[]" value="<?= isset($ld) ? escape($ld->title ?? $ld->training_title ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" data-date-dmy="1" name="ld_from[]" value="<?= isset($ld) ? escape($ld->date_from ?? $ld->inclusive_date_from ?? '') : '' ?>" placeholder="DD/MM/YYYY" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3">
                            <div class="inclusive-to-switch space-y-2">
                                <input type="hidden" name="ld_to_mode[]" value="<?= $ldMode ?>" class="inclusive-to-mode-value">
                                <div class="flex items-center gap-4 text-xs">
                                    <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="date" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" <?= $ldMode === 'date' ? 'checked' : '' ?>> Date</label>
                                    <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="text" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" <?= $ldMode === 'text' ? 'checked' : '' ?>> Text</label>
                                </div>
                                <input type="text" data-date-dmy="1" name="ld_to[]" value="<?= escape($ldToDate) ?>" placeholder="DD/MM/YYYY" class="inclusive-to-date bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                <input type="text" name="ld_to_text[]" value="<?= escape($ldToText) ?>" class="inclusive-to-text bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="Present / Ongoing">
                            </div>
                        </td>
                        <td class="px-4 py-3"><input type="number" name="ld_hours[]" value="<?= isset($ld) ? escape($ld->hours ?? $ld->number_of_hours ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3">
                            <?php $ldTypeValue = isset($ld) ? ($ld->type_of_ld ?? '') : ''; ?>
                            <select name="ld_type[]" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="" <?= ($ldTypeValue === '') ? 'selected' : '' ?>>Select...</option>
                                <option value="Managerial" <?= ($ldTypeValue === 'Managerial') ? 'selected' : '' ?>>Managerial</option>
                                <option value="Supervisory" <?= ($ldTypeValue === 'Supervisory') ? 'selected' : '' ?>>Supervisory</option>
                                <option value="Technical" <?= ($ldTypeValue === 'Technical') ? 'selected' : '' ?>>Technical</option>
                            </select>
                        </td>
                        <td class="px-4 py-3"><input type="text" name="ld_sponsor[]" value="<?= isset($ld) ? escape($ld->conducted_by ?? $ld->conducted_sponsored_by ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button type="button" class="dynamic-add-row mb-8 min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="learning-development-body" data-template="learning-development-template">+ Add Learning &amp; Development</button>
        <template id="learning-development-template">
            <tr class="border-b dark:border-gray-700">
                <td class="px-4 py-3"><input type="text" name="ld_title[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><input type="text" data-date-dmy="1" name="ld_from[]" placeholder="DD/MM/YYYY" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                <td class="px-4 py-3">
                    <div class="inclusive-to-switch space-y-2">
                        <input type="hidden" name="ld_to_mode[]" value="date" class="inclusive-to-mode-value">
                        <div class="flex items-center gap-4 text-xs">
                            <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="date" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300" checked> Date</label>
                            <label class="inline-flex items-center gap-1 text-gray-700 dark:text-gray-300"><input type="radio" value="text" class="inclusive-to-mode w-4 h-4 text-primary-600 bg-white border-gray-300"> Text</label>
                        </div>
                        <input type="text" data-date-dmy="1" name="ld_to[]" placeholder="DD/MM/YYYY" class="inclusive-to-date bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                        <input type="text" name="ld_to_text[]" class="inclusive-to-text bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="Present / Ongoing">
                    </div>
                </td>
                <td class="px-4 py-3"><input type="number" name="ld_hours[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                <td class="px-4 py-3">
                    <select name="ld_type[]" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="" selected>Select...</option>
                        <option value="Managerial">Managerial</option>
                        <option value="Supervisory">Supervisory</option>
                        <option value="Technical">Technical</option>
                    </select>
                </td>
                <td class="px-4 py-3"><input type="text" name="ld_sponsor[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
            </tr>
        </template>

        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">VIII. Other Information (Page 3)</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Add only applicable entries using + Add.</p>
        </div>

        <div class="mb-8">
            <h3 class="font-bold text-gray-900 dark:text-white mb-3">31. Special Skills and Hobbies</h3>
            <div class="pds-table-wrap mb-3">
                <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Special Skill / Hobby</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody id="skills-body">
                        <?php $skillRows = !empty($trueSkills) ? $trueSkills : [null]; ?>
                        <?php foreach ($skillRows as $skill): ?>
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-4 py-3"><input type="text" name="skill_hobby[]" value="<?= isset($skill) ? escape($skill->special_skill_hobby ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                            <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="button" class="dynamic-add-row min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="skills-body" data-template="skills-template">+ Add Skill/Hobby</button>
            <template id="skills-template">
                <tr class="border-b dark:border-gray-700">
                    <td class="px-4 py-3"><input type="text" name="skill_hobby[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                    <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                </tr>
            </template>
        </div>

        <div class="mb-8">
            <h3 class="font-bold text-gray-900 dark:text-white mb-3">32. Non-academic Distinctions / Recognition</h3>
            <div class="pds-table-wrap mb-3">
                <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Distinction / Recognition</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody id="distinctions-body">
                        <?php $distRows = !empty($trueDistinctions) ? $trueDistinctions : [null]; ?>
                        <?php foreach ($distRows as $dist): ?>
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-4 py-3"><input type="text" name="distinction_recognition[]" value="<?= isset($dist) ? escape($dist->distinction_recognition ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                            <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="button" class="dynamic-add-row min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="distinctions-body" data-template="distinctions-template">+ Add Distinction</button>
            <template id="distinctions-template">
                <tr class="border-b dark:border-gray-700">
                    <td class="px-4 py-3"><input type="text" name="distinction_recognition[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                    <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                </tr>
            </template>
        </div>

        <div class="mb-8">
            <h3 class="font-bold text-gray-900 dark:text-white mb-3">33. Membership in Association / Organization</h3>
            <div class="pds-table-wrap mb-3">
                <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Association / Organization</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody id="memberships-body">
                        <?php $membershipRows = !empty($trueMemberships) ? $trueMemberships : [null]; ?>
                        <?php foreach ($membershipRows as $membership): ?>
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-4 py-3"><input type="text" name="membership_association[]" value="<?= isset($membership) ? escape($membership->association_organization ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                            <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="button" class="dynamic-add-row min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="memberships-body" data-template="memberships-template">+ Add Membership</button>
            <template id="memberships-template">
                <tr class="border-b dark:border-gray-700">
                    <td class="px-4 py-3"><input type="text" name="membership_association[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                    <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                </tr>
            </template>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 pt-5 pds-step-actions">
            <a href="<?= $getStepLink(4) ?>" class="ajax-nav-link text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Back</a>
            <div class="pds-step-actions-main">
                <input type="hidden" name="next_step" value="6">
                <button type="submit" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Save as Draft</button>
                <button type="submit" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Next Step: Questionnaire</button>
            </div>
        </div>

    <?php elseif ($current_step == 6): ?>
        <!-- STEP 6: QUESTIONNAIRE & OTHERS -->
        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase">IX. Page 4 - Other Information</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Please answer the following questions truthfully. Select Yes or No.</p>
        </div>

        <div class="space-y-6 pt-4 border-b border-gray-200 dark:border-gray-700 pb-8">
            <!-- Q34 -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <p class="text-sm font-medium text-gray-900 dark:text-white mb-3">34. Are you related by consanguinity or affinity to the appointing or recommending authority, or to the chief of bureau or office or to the person who has immediate supervision over you in the Office, Bureau or Department where you will be apppointed,</p>
                
                <div class="ml-4 mb-4">
                    <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">a. within the third degree?</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q34_a" value="Yes" <?= (($trueQuestionnaire?->q34_a ?? $pds?->q34_a ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q34_a" value="No" <?= (($trueQuestionnaire?->q34_a ?? $pds?->q34_a ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                    </div>
                    <input type="text" name="q34_a_details" value="<?= escape($trueQuestionnaire?->q34_a_details ?? '') ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 mt-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="If YES, give details:">
                </div>

                <div class="ml-4">
                    <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">b. within the fourth degree (for Local Government Unit - Career Employees)?</p>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q34_b" value="Yes" <?= (($trueQuestionnaire?->q34_b ?? $pds?->q34_b ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q34_b" value="No" <?= (($trueQuestionnaire?->q34_b ?? $pds?->q34_b ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                    </div>
                    <input type="text" name="q34_b_details" value="<?= escape($trueQuestionnaire?->q34_b_details ?? $pds?->q34_b_details ?? '') ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="If YES, give details:">
                </div>
            </div>

            <!-- Q35 -->
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4">
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">35. a. Have you ever been found guilty of any administrative offense?</p>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q35_a" value="Yes" <?= (($trueQuestionnaire?->q35_a ?? $pds?->q35_a ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-50 border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q35_a" value="No" <?= (($trueQuestionnaire?->q35_a ?? $pds?->q35_a ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-50 border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                    </div>
                    <input type="text" name="q35_a_details" value="<?= escape($trueQuestionnaire?->q35_a_details ?? $pds?->q35_a_details ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="If YES, give details:">
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">b. Have you been criminally charged before any court?</p>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q35_b" value="Yes" <?= (($trueQuestionnaire?->q35_b ?? $pds?->q35_b ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-50 border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q35_b" value="No" <?= (($trueQuestionnaire?->q35_b ?? $pds?->q35_b ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-50 border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                    </div>
                    <input type="text" name="q35_b_details" value="<?= escape($trueQuestionnaire?->q35_b_details ?? $pds?->q35_b_details ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 mb-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="If YES, give details:">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" name="q35_b_date_filed" value="<?= escape($trueQuestionnaire?->q35_b_date_filed ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Date Filed">
                        <input type="text" name="q35_b_status_of_case" value="<?= escape($trueQuestionnaire?->q35_b_status_of_case ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Status of Case">
                    </div>
                </div>
            </div>

            <!-- Q36 -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">36. Have you ever been convicted of any crime or violation of any law, decree, ordinance or regulation by any court or tribunal?</p>
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q36" value="Yes" <?= (($trueQuestionnaire?->q36 ?? $pds?->q36 ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                    <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q36" value="No" <?= (($trueQuestionnaire?->q36 ?? $pds?->q36 ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                </div>
                <input type="text" name="q36_details" value="<?= escape($trueQuestionnaire?->q36_details ?? $pds?->q36_details ?? '') ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="If YES, give details:">
            </div>

            <!-- Q37 -->
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4">
                <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">37. Have you ever been separated from the service in any of the following modes: resignation, retirement, dropped from the rolls, dismissal, termination, end of term, finished contract?</p>
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q37" value="Yes" <?= (($trueQuestionnaire?->q37 ?? $pds?->q37 ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-50 border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                    <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q37" value="No" <?= (($trueQuestionnaire?->q37 ?? $pds?->q37 ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-50 border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                </div>
                <input type="text" name="q37_details" value="<?= escape($trueQuestionnaire?->q37_details ?? $pds?->q37_details ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="If YES, give details:">
            </div>

            <!-- Q38 -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">38. a. Have you ever been a candidate in a national or local election held within the last year (except Barangay election)?</p>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q38_a" value="Yes" <?= (($trueQuestionnaire?->q38_a ?? $pds?->q38_a ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q38_a" value="No" <?= (($trueQuestionnaire?->q38_a ?? $pds?->q38_a ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                    </div>
                    <input type="text" name="q38_a_details" value="<?= escape($trueQuestionnaire?->q38_a_details ?? $pds?->q38_a_details ?? '') ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="If YES, give details:">
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">b. Have you resigned from the government service during the three (3)-month period before the last election to promote/actively campaign for a national or local candidate?</p>
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q38_b" value="Yes" <?= (($trueQuestionnaire?->q38_b ?? $pds?->q38_b ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                        <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q38_b" value="No" <?= (($trueQuestionnaire?->q38_b ?? $pds?->q38_b ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                    </div>
                    <input type="text" name="q38_b_details" value="<?= escape($trueQuestionnaire?->q38_b_details ?? $pds?->q38_b_details ?? '') ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="If YES, give details:">
                </div>
            </div>

            <!-- Q39 -->
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4">
                <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">39. Have you acquired the status of an immigrant or permanent resident of another country?</p>
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q39" value="Yes" <?= (($trueQuestionnaire?->q39 ?? $pds?->q39 ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-50 border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                    <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q39" value="No" <?= (($trueQuestionnaire?->q39 ?? $pds?->q39 ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-gray-50 border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                </div>
                <input type="text" name="q39_details" value="<?= escape($trueQuestionnaire?->q39_details ?? $pds?->q39_details ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="If YES, give details (country):">
            </div>

            <!-- Q40 -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">40. Pursuant to: (a) Indigenous People's Act (RA 8371); (b) Magna Carta for Disabled Persons (RA 7277); and (c) Solo Parents Welfare Act of 2000 (RA 8972), please answer the following items:</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                    <div>
                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">a. Are you a member of any indigenous group?</p>
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q40_a" value="Yes" <?= (($trueQuestionnaire?->q40_a ?? $pds?->q40_a ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                            <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q40_a" value="No" <?= (($trueQuestionnaire?->q40_a ?? $pds?->q40_a ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                        </div>
                        <input type="text" name="q40_a_details" value="<?= escape($trueQuestionnaire?->q40_a_details ?? $pds?->q40_a_details ?? '') ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="If YES, please specify:">
                    </div>
                    <div>
                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">b. Are you a person with disability?</p>
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q40_b" value="Yes" <?= (($trueQuestionnaire?->q40_b ?? $pds?->q40_b ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                            <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q40_b" value="No" <?= (($trueQuestionnaire?->q40_b ?? $pds?->q40_b ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                        </div>
                        <input type="text" name="q40_b_details" value="<?= escape($trueQuestionnaire?->q40_b_details ?? $pds?->q40_b_details ?? '') ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="If YES, please specify ID No:">
                    </div>
                    <div class="md:col-span-2 mt-2">
                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">c. Are you a solo parent?</p>
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q40_c" value="Yes" <?= (($trueQuestionnaire?->q40_c ?? $pds?->q40_c ?? '') === 'Yes') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> Yes</label>
                            <label class="flex items-center text-sm text-gray-900 dark:text-gray-300"><input type="radio" name="q40_c" value="No" <?= (($trueQuestionnaire?->q40_c ?? $pds?->q40_c ?? '') === 'No') ? 'checked' : '' ?> class="w-4 h-4 text-primary-600 bg-white border-gray-300 focus:ring-primary-500 mr-2"> No</label>
                        </div>
                        <input type="text" name="q40_c_details" value="<?= escape($trueQuestionnaire?->q40_c_details ?? $pds?->q40_c_details ?? '') ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="If YES, please specify ID No:">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-3">41. References</h3>
                <div class="pds-table-wrap mb-3">
                    <table class="pds-data-table w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3">Reference Name</th>
                                <th class="px-4 py-3">Address</th>
                                <th class="px-4 py-3">Contact No. / Email</th>
                                <th class="px-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody id="references-body">
                            <?php $referenceRows = !empty($trueReferences) ? $trueReferences : [null]; ?>
                            <?php foreach ($referenceRows as $ref): ?>
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-3"><input type="text" name="reference_name[]" value="<?= isset($ref) ? escape($ref->reference_name ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                                <td class="px-4 py-3"><input type="text" name="reference_address[]" value="<?= isset($ref) ? escape($ref->reference_address ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                                <td class="px-4 py-3"><input type="text" name="reference_contact[]" value="<?= isset($ref) ? escape($ref->reference_contact ?? '') : '' ?>" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                                <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="dynamic-add-row min-h-[44px] px-4 py-2 text-sm font-medium text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" data-target="references-body" data-template="references-template">+ Add Reference</button>
                <template id="references-template">
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-3"><input type="text" name="reference_name[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" name="reference_address[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white uppercase"></td>
                        <td class="px-4 py-3"><input type="text" name="reference_contact[]" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2 dark:bg-gray-800 dark:border-gray-600 dark:text-white"></td>
                        <td class="px-4 py-3"><button type="button" class="remove-row-btn min-h-[44px] px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800">Remove</button></td>
                    </tr>
                </template>
            </div>

            <div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-3">Government Issued ID (Bottom Part)</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Government Issued ID Type</label>
                        <input type="text" name="gov_id_type" value="<?= escape($pds?->gov_id_type ?? $trueGovId?->issued_id_type ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Passport/PRC/Driver's License">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ID Number</label>
                        <input type="text" name="gov_id_no" value="<?= escape($pds?->gov_id_no ?? $trueGovId?->issued_id_number ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date of Issuance</label>
                        <input type="text" data-date-dmy="1" name="gov_id_issuance" value="<?= escape($pds?->gov_id_issuance ?? $trueGovId?->issued_id_date ?? '') ?>" placeholder="DD/MM/YYYY" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Place of Issuance</label>
                        <input type="text" name="gov_id_issuance_place" value="<?= escape($trueGovId?->issued_id_place ?? '') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase">
                    </div>
                </div>
            </div>

            <!-- Warning Checklist -->
            <div class="bg-orange-50 border-l-4 border-orange-500 p-4 mt-6 dark:bg-gray-800 dark:border-orange-600">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-orange-500 dark:text-orange-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-orange-700 dark:text-orange-400 font-bold">Oath and Declaration</p>
                        <p class="text-sm text-orange-700 dark:text-orange-400 mt-1">I declare under oath that I have personally accomplished this Personal Data Sheet which is a true, correct and complete statement pursuant to the provisions of pertinent laws, rules and regulations of the Republic of the Philippines.</p>
                        <div class="mt-4">
                            <label class="flex items-center text-sm font-bold text-gray-900 dark:text-white">
                                <input type="checkbox" required class="w-4 h-4 text-orange-600 bg-gray-100 border-gray-300 rounded focus:ring-orange-500 dark:focus:ring-orange-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 mr-2">
                                I confirm accuracy of my submitted data.
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 pt-5 mt-5 pds-step-actions">
            <a href="<?= $getStepLink(5) ?>" class="ajax-nav-link text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Back</a>
            <div class="pds-step-actions-main">
                <input type="hidden" name="status" value="submitted">
                <input type="hidden" name="next_step" value="1"> <!-- Loops back to 1 behind the scenes on complete -->
                <button type="submit" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Save as Draft</button>
                <button type="submit" class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-green-500 dark:hover:bg-green-600 dark:focus:ring-green-700">Submit Final PDS</button>
            </div>
        </div>
    <?php endif; ?>

    <script>
        // PDS Autosave & Persistence Logic
        (function() {
            const currentStep = <?= (int)($current_step ?? 1) ?>;
            const form = document.querySelector('form');
            if (!form) return;

            const STORAGE_KEY = `pds_step_${currentStep}_data`;
            let inclusiveModeCounter = 0;

            const isoToDmy = (value) => {
                const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec((value || '').trim());
                if (!match) return value;
                return `${match[3]}/${match[2]}/${match[1]}`;
            };

            const dmyToIso = (value) => {
                const clean = (value || '').trim();
                if (!clean) return '';
                if (/^\d{4}-\d{2}-\d{2}$/.test(clean)) return clean;
                const match = /^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/.exec(clean);
                if (!match) return '';
                const day = String(match[1]).padStart(2, '0');
                const month = String(match[2]).padStart(2, '0');
                const year = match[3];
                const candidate = `${year}-${month}-${day}`;
                const date = new Date(`${candidate}T00:00:00Z`);
                if (
                    Number.isNaN(date.getTime()) ||
                    date.getUTCFullYear() !== Number(year) ||
                    date.getUTCMonth() + 1 !== Number(month) ||
                    date.getUTCDate() !== Number(day)
                ) {
                    return '';
                }
                return candidate;
            };

            const formatDateInputsForDisplay = (scope) => {
                const root = scope || form;
                root.querySelectorAll('[data-date-dmy=\"1\"]').forEach((input) => {
                    input.value = isoToDmy(input.value);
                });
            };

            const normalizeDateInputsForSubmit = (scope) => {
                const root = scope || form;
                root.querySelectorAll('[data-date-dmy=\"1\"]').forEach((input) => {
                    input.value = dmyToIso(input.value);
                });
            };

            formatDateInputsForDisplay(form);

            const initializeInclusiveSwitches = (scope) => {
                const root = scope || form;
                root.querySelectorAll('.inclusive-to-switch').forEach((wrapper) => {
                    if (wrapper.dataset.initialized === '1') {
                        return;
                    }

                    const radios = wrapper.querySelectorAll('.inclusive-to-mode');
                    const dateInput = wrapper.querySelector('.inclusive-to-date');
                    const textInput = wrapper.querySelector('.inclusive-to-text');
                    const modeValue = wrapper.querySelector('.inclusive-to-mode-value');
                    if (!radios.length || !dateInput || !textInput || !modeValue) {
                        return;
                    }

                    const groupName = `inclusive_to_mode_${currentStep}_${inclusiveModeCounter++}`;
                    radios.forEach((radio) => {
                        radio.name = groupName;
                    });

                    const initialMode = modeValue.value === 'text' || (textInput.value && !dateInput.value) ? 'text' : 'date';
                    radios.forEach((radio) => {
                        radio.checked = radio.value === initialMode;
                    });

                    const applyMode = (clearOpposite) => {
                        const active = wrapper.querySelector('.inclusive-to-mode:checked');
                        const mode = active ? active.value : 'date';
                        modeValue.value = mode;

                        if (mode === 'text') {
                            dateInput.classList.add('hidden');
                            textInput.classList.remove('hidden');
                            if (clearOpposite) {
                                dateInput.value = '';
                            }
                        } else {
                            textInput.classList.add('hidden');
                            dateInput.classList.remove('hidden');
                            if (clearOpposite) {
                                textInput.value = '';
                            }
                        }
                    };

                    radios.forEach((radio) => {
                        radio.addEventListener('change', () => {
                            applyMode(true);
                            form.dispatchEvent(new Event('input', { bubbles: true }));
                        });
                    });

                    applyMode(false);
                    wrapper.dataset.initialized = '1';
                });
            };

            // Dynamic row controls for multi-entry sections
            form.querySelectorAll('.dynamic-add-row').forEach((button) => {
                button.addEventListener('click', () => {
                    const targetId = button.getAttribute('data-target');
                    const templateId = button.getAttribute('data-template');
                    const target = document.getElementById(targetId);
                    const template = document.getElementById(templateId);
                    if (!target || !template) return;

                    target.appendChild(template.content.cloneNode(true));
                    formatDateInputsForDisplay(target);
                    initializeInclusiveSwitches(target);
                    form.dispatchEvent(new Event('input', { bubbles: true }));
                });
            });
            initializeInclusiveSwitches(form);

            form.addEventListener('click', (event) => {
                const removeButton = event.target.closest('.remove-row-btn');
                if (!removeButton) return;

                const row = removeButton.closest('tr');
                const tbody = row ? row.closest('tbody') : null;
                if (!row || !tbody) return;

                const rows = tbody.querySelectorAll('tr');
                if (rows.length === 1) {
                    row.querySelectorAll('input, select, textarea').forEach((field) => {
                        if (field.tagName === 'SELECT') {
                            field.selectedIndex = 0;
                        } else if (field.type === 'radio' || field.type === 'checkbox') {
                            field.checked = false;
                        } else if (field.classList.contains('inclusive-to-mode-value')) {
                            field.value = 'date';
                        } else {
                            field.value = '';
                        }
                    });

                    row.querySelectorAll('.inclusive-to-switch').forEach((wrapper) => {
                        const dateRadio = wrapper.querySelector('.inclusive-to-mode[value="date"]');
                        const textRadio = wrapper.querySelector('.inclusive-to-mode[value="text"]');
                        const dateInput = wrapper.querySelector('.inclusive-to-date');
                        const textInput = wrapper.querySelector('.inclusive-to-text');
                        const modeValue = wrapper.querySelector('.inclusive-to-mode-value');

                        if (dateRadio) dateRadio.checked = true;
                        if (textRadio) textRadio.checked = false;
                        if (modeValue) modeValue.value = 'date';
                        if (dateInput) {
                            dateInput.classList.remove('hidden');
                            dateInput.value = '';
                        }
                        if (textInput) {
                            textInput.classList.add('hidden');
                            textInput.value = '';
                        }
                    });
                } else {
                    row.remove();
                }

                form.dispatchEvent(new Event('input', { bubbles: true }));
            });

            // Restore data on load
            const savedData = localStorage.getItem(STORAGE_KEY);
            if (savedData) {
                try {
                    const data = JSON.parse(savedData);
                    Object.keys(data).forEach(name => {
                        const field = form.querySelector(`[name="${name}"]`);
                        if (field) {
                            if (field.type === 'radio') {
                                const radio = form.querySelector(`[name="${name}"][value="${data[name]}"]`);
                                if (radio) radio.checked = true;
                            } else if (field.type === 'checkbox') {
                                field.checked = data[name];
                            } else {
                                // For text/date inputs, only restore if they are empty
                                if (!field.value) {
                                    field.value = data[name];
                                }
                            }
                        }
                    });
                    formatDateInputsForDisplay(form);
                } catch (e) { console.error('Error restoring PDS data:', e); }
            }

            // Save data on input (Debounced)
            let timeout;
            form.addEventListener('input', (e) => {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    const formData = new FormData(form);
                    const data = {};
                    formData.forEach((value, key) => {
                        // Skip sensitive/system fields and arrays
                        if (!key.includes('[]') && key !== 'next_step' && key !== 'status' && key !== 'csrf_token') {
                            data[key] = value;
                        }
                    });
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
                }, 500);
            });

            // Handle Final Submission Confirmation
            form.addEventListener('submit', function(e) {
                if (typeof sameAs !== 'undefined' && sameAs && sameAs.checked) {
                    syncPermanentFromResidential();
                }

                form.querySelectorAll('.inclusive-to-switch').forEach((wrapper) => {
                    const active = wrapper.querySelector('.inclusive-to-mode:checked');
                    const mode = active ? active.value : 'date';
                    const dateInput = wrapper.querySelector('.inclusive-to-date');
                    const textInput = wrapper.querySelector('.inclusive-to-text');
                    const modeValue = wrapper.querySelector('.inclusive-to-mode-value');
                    if (modeValue) {
                        modeValue.value = mode;
                    }
                    if (mode === 'text') {
                        if (dateInput) dateInput.value = '';
                    } else {
                        if (textInput) textInput.value = '';
                    }
                });

                const submitType = e.submitter ? e.submitter.innerText.toLowerCase() : '';
                const submitBtn = e.submitter;
                
                // If final step and submitting final
                if (currentStep === 6 && submitType.includes('submit') && !this.dataset.confirmed) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Ready to submit?',
                        text: 'Sigurado na po ba kayo sa lahat ng impormasyon? Pag na-submit na, kailangan na ng Admin approval para mabago ulit.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#059669',
                        confirmButtonText: 'Opo, i-submit na!',
                        cancelButtonText: 'Tignan ko muna ulit',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.dataset.confirmed = "true";
                            normalizeDateInputsForSubmit(form);
                            localStorage.removeItem(STORAGE_KEY);
                            <?php if (isset($is_ajax) && $is_ajax): ?>
                                handleAjaxSubmit(this, submitBtn);
                            <?php else: ?>
                                this.submit();
                            <?php endif; ?>

                        }
                    });
                } else {
                    normalizeDateInputsForSubmit(form);
                    // For intermediate steps, clear the storage for this step upon successful submission
                    localStorage.removeItem(STORAGE_KEY);
                    <?php if (isset($is_ajax) && $is_ajax): ?>
                        e.preventDefault();
                        handleAjaxSubmit(this, submitBtn);
                    <?php endif; ?>
                }
            });

            <?php if (isset($is_ajax) && $is_ajax): ?>
            // Bind ajax-nav-link clicks specifically to prevent page reload
            document.querySelectorAll('.ajax-nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    if(window.loadPdsToModal) {
                        window.loadPdsToModal(this.href);
                    }
                });
            });

            async function handleAjaxSubmit(formElement, btn) {
                const originalText = btn ? btn.innerHTML : 'Saving...';
                if (btn) {
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Saving...';
                    btn.disabled = true;
                }

                const formData = new FormData(formElement);
                if (btn && btn.name === 'next_step') {
                    formData.append('next_step', btn.value);
                }
                if (btn && btn.name === 'status') {
                    formData.append('status', btn.value);
                }

                try {
                    const res = await fetch(formElement.action, { method: 'POST', body: formData });
                    const data = await res.json();
                    
                    if (data.success) {
                        if (data.next_url) {
                            await loadPdsToModal(data.next_url); 
                        } else {
                            // Close modal and refresh index table
                            window.location.reload(); 
                        }
                    } else {
                        alert(data.error || 'Failed to save step.');
                        if (btn) { btn.innerHTML = originalText; btn.disabled = false; }
                    }
                } catch (err) {
                    console.error(err);
                    alert('Something went wrong during submission.');
                    if (btn) { btn.innerHTML = originalText; btn.disabled = false; }
                }
            }

            // Expose globally to be called from the next returned steps recursively
            window.loadPdsToModal = async function(url) {
                const pdsContent = document.getElementById('pdsSummaryContent');
                if (!pdsContent) return;
                
                pdsContent.innerHTML = `
                    <div class="flex justify-center py-20">
                        <div class="flex flex-col items-center space-y-4">
                            <i class="fa-solid fa-spinner fa-spin text-4xl text-primary-600"></i>
                            <span class="text-gray-500 dark:text-gray-400 font-medium tracking-wide">Loading Step...</span>
                        </div>
                    </div>
                `;
                
                try {
                    const res = await fetch(url);
                    const html = await res.text();
                    pdsContent.innerHTML = html;
                    
                    const scripts = pdsContent.querySelectorAll('script');
                    scripts.forEach(oldScript => {
                        const newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                        newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                        if (oldScript.parentNode) oldScript.parentNode.replaceChild(newScript, oldScript);
                    });
                } catch(e) {
                    console.error(e);
                    pdsContent.innerHTML = '<div class="text-red-500 text-center p-4">Error loading the next step.</div>';
                }
            };
            <?php endif; ?>
        })();
    </script>
