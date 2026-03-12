<?php
/**
 * CS Form No. 212 (Revised 2017)
 * Personal Data Sheet
 * 
 * This view is a high-fidelity HTML/CSS replica of the official CSC form.
 * Designed for Legal/Long Bond paper (8.5" x 13").
 */

$trueSections = $true_sections ?? [];
$trueCitizenship = $trueSections['citizenship'] ?? null;
$trueAddresses = $trueSections['addresses'] ?? ['Residential' => null, 'Permanent' => null];
$resAddress = $trueAddresses['Residential'] ?? null;
$permAddress = $trueAddresses['Permanent'] ?? null;
$trueSpouse = $trueSections['spouse'] ?? null;
$trueFather = $trueSections['father'] ?? null;
$trueMother = $trueSections['mother'] ?? null;
$trueChildren = $trueSections['children'] ?? [];
$trueEducationRows = $trueSections['education'] ?? [];
$trueCivilRows = $trueSections['civil_service'] ?? [];
$trueWorkRows = $trueSections['work_experience'] ?? [];
$trueVolRows = $trueSections['voluntary_work'] ?? [];
$trueLearningRows = $trueSections['learning_development'] ?? [];
$trueSkills = $trueSections['skills'] ?? [];
$trueDistinctions = $trueSections['distinctions'] ?? [];
$trueMemberships = $trueSections['memberships'] ?? [];
$trueReferences = $trueSections['references'] ?? [];
$trueQuestionnaire = $trueSections['questionnaire'] ?? null;
$trueGovId = $trueSections['government_id'] ?? null;

$toUpper = static function ($value): string {
    $text = trim((string)($value ?? ''));
    return $text === '' ? '' : strtoupper($text);
};

$toDmy = static function ($value): string {
    $text = trim((string)($value ?? ''));
    if ($text === '') {
        return '';
    }

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $text)) {
        $ts = strtotime($text);
        return $ts ? date('d/m/Y', $ts) : $text;
    }

    if (preg_match('/^\d{1,2}[-\/]\d{1,2}[-\/]\d{4}$/', $text)) {
        $normalized = str_replace('-', '/', $text);
        $dt = DateTime::createFromFormat('d/m/Y', $normalized);
        if ($dt instanceof DateTime) {
            return $dt->format('d/m/Y');
        }

        $dt = DateTime::createFromFormat('m/d/Y', $normalized);
        if ($dt instanceof DateTime) {
            return $dt->format('d/m/Y');
        }
    }

    return $text;
};

$dateOrText = static function ($dateValue, $textValue) use ($toDmy): string {
    $text = trim((string)($textValue ?? ''));
    if ($text !== '') {
        return $text;
    }
    return $toDmy($dateValue);
};

$trueOrLegacy = static function (...$values): string {
    foreach ($values as $value) {
        $text = trim((string)($value ?? ''));
        if ($text !== '') {
            return $text;
        }
    }
    return '';
};

$civilRows = !empty($trueCivilRows) ? $trueCivilRows : ($civil_services ?? []);
$workRows = !empty($trueWorkRows) ? $trueWorkRows : ($work_experiences ?? []);
$volRows = !empty($trueVolRows) ? $trueVolRows : ($voluntary_works ?? []);
$learningRows = !empty($trueLearningRows) ? $trueLearningRows : ($learning_developments ?? []);
$skillRows = $trueSkills;
$distinctionRows = $trueDistinctions;
$membershipRows = $trueMemberships;
$referenceRows = $trueReferences;

$childRowsForPrint = array_slice($trueChildren, 0, 4);
while (count($childRowsForPrint) < 4) {
    $childRowsForPrint[] = null;
}

$referenceRowsForPrint = array_slice($referenceRows, 0, 3);
while (count($referenceRowsForPrint) < 3) {
    $referenceRowsForPrint[] = null;
}

$skillRowsForPrint = array_slice($skillRows, 0, 7);
while (count($skillRowsForPrint) < 7) {
    $skillRowsForPrint[] = null;
}

$distinctionRowsForPrint = array_slice($distinctionRows, 0, 7);
while (count($distinctionRowsForPrint) < 7) {
    $distinctionRowsForPrint[] = null;
}

$membershipRowsForPrint = array_slice($membershipRows, 0, 7);
while (count($membershipRowsForPrint) < 7) {
    $membershipRowsForPrint[] = null;
}

$citizenshipType = $trueCitizenship->citizenship_type ?? '';
$dualAcquiredBy = $trueCitizenship->dual_citizenship_acquired_by ?? '';
$dualCountry = $trueCitizenship->dual_citizenship_country ?? '';

if ($citizenshipType === '') {
    $legacyCitizenship = trim((string)($pds->citizenship ?? ''));
    if (stripos($legacyCitizenship, 'dual') !== false) {
        $citizenshipType = 'Dual';
        if ($dualAcquiredBy === '') {
            if (stripos($legacyCitizenship, 'birth') !== false) {
                $dualAcquiredBy = 'ByBirth';
            } elseif (stripos($legacyCitizenship, 'natural') !== false) {
                $dualAcquiredBy = 'ByNaturalization';
            }
        }
    } else {
        $citizenshipType = 'Filipino';
    }
}

$educationByLevel = [
    'Elementary' => null,
    'Secondary' => null,
    'Vocational' => null,
    'College' => null,
    'Graduate' => null,
];

foreach ($trueEducationRows as $eduRow) {
    $level = trim((string)($eduRow->education_level ?? ''));
    if ($level === 'Graduate Studies') {
        $level = 'Graduate';
    }
    if (isset($educationByLevel[$level]) && $educationByLevel[$level] === null) {
        $educationByLevel[$level] = $eduRow;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'PDS Print' ?></title>
    <style>
        @page {
            size: 8.5in 13in; /* Exact long bond paper dimensions */
            margin: 0.15in;
        }
        body {
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            font-size: 8pt;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        .pds-page {
            width: 8.5in;
            height: 13in;
            background-color: white;
            margin: 0.2in auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            position: relative;
            box-sizing: border-box;
            padding: 10px;
            page-break-after: always;
            border: 1px solid #ddd;
            overflow: hidden; /* Prevent visual spilling out of page bounds on screen */
        }
        @media print {
            body { background: none; }
            .pds-page { 
                margin: 0; 
                padding: 0;
                box-shadow: none; 
                border: none;
                width: 100%;
                height: 100%;
                overflow: hidden;
            }
            .no-print { display: none; }
        }

        /* Generic Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto; /* Allow tables to organically stretch horizontally to 100% */
        }
        td {
            border: 1px solid black;
            padding: 2px 4px;
            vertical-align: top;
        }
        
        /* PDS Specific Classes */
        .header-main {
            font-size: 14pt;
            font-weight: bold;
            font-style: italic;
            text-align: center;
            border-bottom: 2px solid black;
            padding: 10px 0;
        }
        .section-header {
            background-color: #969696 !important;
            color: white;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            font-size: 9pt;
            -webkit-print-color-adjust: exact;
        }
        .label-cell {
            background-color: #eaeaea !important;
            font-size: 7.5pt;
            font-weight: normal;
            width: 16%; /* Switched to percentage to prevent strict sum locking */
            -webkit-print-color-adjust: exact;
        }
        .data-cell {
            background-color: white;
            font-weight: bold;
            font-size: 8.5pt;
        }
        .num-col { width: 4%; border-right: none; font-size: 7pt; font-weight: bold; text-align: center; }
        .label-col { width: 16%; border-left: none; }
        
        .sub-label {
            font-size: 6pt;
            font-style: normal;
            display: block;
        }
        
        /* Form Heading */
        .form-no { font-size: 7pt; font-style: italic; font-weight: bold; }
        .warning { font-size: 6.5pt; font-style: italic; font-weight: bold; border-bottom: 1px solid black; padding-bottom: 2px;}


        /* Helpers for checkboxes */
        .checkbox-container { display: flex; align-items: center; gap: 5px; margin-right: 10px; }
        .checkbox-box { width: 10px; height: 10px; border: 1px solid black; display: flex; align-items: center; justify-content: center; font-size: 8pt; font-weight: bold;}
    </style>
</head>
<body>


<!-- ========================================================================================= -->
<!-- PAGE 1: PERSONAL INFORMATION, FAMILY BACKGROUND, EDUCATIONAL BACKGROUND -->
<!-- ========================================================================================= -->
<div class="pds-page">
    <div class="form-no">CS Form No. 212</div>
    <div class="form-no">Revised 2017</div>
    <div class="header-main">PERSONAL DATA SHEET</div>
    <div class="warning">
        WARNING: Any misrepresentation made in the Personal Data Sheet and the Work Experience Sheet shall cause the filing of administrative/criminal case/s against the person concerned.<br>
        READ THE ATTACHED GUIDE TO FILLING OUT THE PERSONAL DATA SHEET (PDS) BEFORE ACCOMPLISHING THE PDS FORM.
    </div>
    
    <div style="font-size: 7pt; padding: 2px 0;">Print legibly. Tick appropriate boxes [ ] and use separate sheet if necessary. Indicate N/A if not applicable. DO NOT ABBREVIATE.</div>
    <?php
        $resSpecificParts = array_filter([
            trim((string)($resAddress->house_block_lot_no ?? '')),
            trim((string)($resAddress->street ?? '')),
            trim((string)($resAddress->subdivision_village ?? '')),
        ], static function ($part) {
            return $part !== '';
        });
        $resSpecific = !empty($resSpecificParts)
            ? implode(', ', $resSpecificParts)
            : $trueOrLegacy($pds->residential_address ?? null);

        $permSpecificParts = array_filter([
            trim((string)($permAddress->house_block_lot_no ?? '')),
            trim((string)($permAddress->street ?? '')),
            trim((string)($permAddress->subdivision_village ?? '')),
        ], static function ($part) {
            return $part !== '';
        });
        $permSpecific = !empty($permSpecificParts)
            ? implode(', ', $permSpecificParts)
            : $trueOrLegacy($pds->permanent_address ?? null);
        $resLocality = implode(', ', array_filter([
            $trueOrLegacy($resAddress->barangay ?? null, $pds->res_barangay ?? null),
            $trueOrLegacy($resAddress->city_municipality ?? null, $pds->res_municipality ?? null),
            $trueOrLegacy($resAddress->province ?? null, $pds->res_province ?? null)
        ]));
        $permLocality = implode(', ', array_filter([
            $trueOrLegacy($permAddress->barangay ?? null, $pds->perm_barangay ?? null),
            $trueOrLegacy($permAddress->city_municipality ?? null, $pds->perm_municipality ?? null),
            $trueOrLegacy($permAddress->province ?? null, $pds->perm_province ?? null)
        ]));
    ?>

    <!-- I. PERSONAL INFORMATION -->
    <table>
        <tr>
            <td colspan="12" class="section-header">I. PERSONAL INFORMATION</td>
        </tr>
        <tr>
            <td class="num-col">2.</td>
            <td class="label-col label-cell">SURNAME</td>
            <td colspan="10" class="data-cell"><?= $toUpper($pds->surname ?? '') ?></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">FIRST NAME</td>
            <td colspan="7" class="data-cell"><?= $toUpper($pds->first_name ?? '') ?></td>
            <td colspan="3" class="label-cell" style="font-size: 6pt;">NAME EXTENSION (JR., SR) <br> <span style="font-size: 8pt; font-weight: bold;"><?= $toUpper($pds->name_extension ?? 'N/A') ?></span></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">MIDDLE NAME</td>
            <td colspan="10" class="data-cell"><?= $toUpper($pds->middle_name ?? '') ?></td>
        </tr>
        <tr>
            <td class="num-col">3.</td>
            <td class="label-col label-cell">DATE OF BIRTH <br><span class="sub-label">(dd/mm/yyyy)</span></td>
            <td colspan="3" class="data-cell"><?= $toDmy($pds->date_of_birth ?? '') ?></td>
            <td colspan="2" class="label-cell">16. CITIZENSHIP</td>
            <td colspan="5" class="data-cell">
                <div style="display: flex; gap: 10px;">
                    <div class="checkbox-container">
                        <div class="checkbox-box"><?= ($citizenshipType === 'Filipino') ? '&#10003;' : '' ?></div> Filipino
                    </div>
                    <div class="checkbox-container">
                        <div class="checkbox-box"><?= ($citizenshipType === 'Dual') ? '&#10003;' : '' ?></div> Dual Citizenship
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td class="num-col">4.</td>
            <td class="label-col label-cell">PLACE OF BIRTH</td>
            <td colspan="3" class="data-cell"><?= $toUpper($pds->place_of_birth ?? '') ?></td>
            <td colspan="2" class="label-cell" rowspan="2" style="font-size: 6.5pt;">If holder of dual citizenship, please indicate the details.</td>
            <td colspan="5" class="data-cell" rowspan="2">
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <div class="checkbox-container">
                        <div class="checkbox-box"><?= ($dualAcquiredBy === 'ByBirth') ? '&#10003;' : '' ?></div> by birth
                        <div class="checkbox-box" style="margin-left: 10px;"><?= ($dualAcquiredBy === 'ByNaturalization') ? '&#10003;' : '' ?></div> by naturalization
                    </div>
                    <div style="font-size: 7pt;">Pls. indicate country: <?= $toUpper($dualCountry) ?></div>
                </div>
            </td>
        </tr>
        <tr>
            <td class="num-col">5.</td>
            <td class="label-col label-cell">SEX</td>
            <td colspan="3" class="data-cell">
                <div style="display: flex; gap: 20px;">
                    <div class="checkbox-container"><div class="checkbox-box"><?= (($pds->sex ?? '') === 'Male') ? '&#10003;' : '' ?></div> Male</div>
                    <div class="checkbox-container"><div class="checkbox-box"><?= (($pds->sex ?? '') === 'Female') ? '&#10003;' : '' ?></div> Female</div>
                </div>
            </td>
        </tr>
        <tr>
            <td class="num-col">6.</td>
            <td class="label-col label-cell">CIVIL STATUS</td>
            <td colspan="3" class="data-cell">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2px;">
                    <div class="checkbox-container"><div class="checkbox-box"><?= (($pds->civil_status ?? '') === 'Single') ? '&#10003;' : '' ?></div> Single</div>
                    <div class="checkbox-container"><div class="checkbox-box"><?= (($pds->civil_status ?? '') === 'Married') ? '&#10003;' : '' ?></div> Married</div>
                    <div class="checkbox-container"><div class="checkbox-box"><?= (($pds->civil_status ?? '') === 'Widowed') ? '&#10003;' : '' ?></div> Widowed</div>
                    <div class="checkbox-container"><div class="checkbox-box"><?= (($pds->civil_status ?? '') === 'Separated') ? '&#10003;' : '' ?></div> Separated</div>
                </div>
            </td>
            <td colspan="2" class="label-cell">17. RESIDENTIAL ADDRESS</td>
            <td colspan="5" class="data-cell" style="font-size: 7.5pt;">
                <?= $toUpper($resSpecific) ?><br>
                <?= $toUpper($resLocality) ?>
            </td>
        </tr>
        <tr>
            <td class="num-col">7.</td>
            <td class="label-col label-cell">HEIGHT (m)</td>
            <td colspan="3" class="data-cell"><?= $pds->height ?? '' ?></td>
            <td colspan="2" class="label-cell"></td>
            <td colspan="5" class="data-cell"></td>
        </tr>
        <tr>
            <td class="num-col">8.</td>
            <td class="label-col label-cell">WEIGHT (kg)</td>
            <td colspan="3" class="data-cell"><?= $pds->weight ?? '' ?></td>
            <td colspan="2" class="label-cell">ZIP CODE</td>
            <td colspan="5" class="data-cell"><?= $toUpper($resAddress->zip_code ?? '') ?></td>
        </tr>
        <tr>
            <td class="num-col">9.</td>
            <td class="label-col label-cell">BLOOD TYPE</td>
            <td colspan="3" class="data-cell"><?= $toUpper($pds->blood_type ?? '') ?></td>
            <td colspan="2" class="label-cell">18. PERMANENT ADDRESS</td>
            <td colspan="5" class="data-cell" style="font-size: 7.5pt;">
                <?= $toUpper($permSpecific) ?><br>
                <?= $toUpper($permLocality) ?>
            </td>
        </tr>
        <tr>
            <td class="num-col">10.</td>
            <td class="label-col label-cell">GSIS ID NO.</td>
            <td colspan="3" class="data-cell"><?= $pds->gsis ?? '' ?></td>
            <td colspan="2" class="label-cell"></td>
            <td colspan="5" class="data-cell"></td>
        </tr>
        <tr>
            <td class="num-col">11.</td>
            <td class="label-col label-cell">PAG-IBIG ID NO.</td>
            <td colspan="3" class="data-cell"><?= $pds->pagibig ?? '' ?></td>
            <td colspan="2" class="label-cell">ZIP CODE</td>
            <td colspan="5" class="data-cell"><?= $toUpper($permAddress->zip_code ?? '') ?></td>
        </tr>
        <tr>
            <td class="num-col">12.</td>
            <td class="label-col label-cell">PHILHEALTH NO.</td>
            <td colspan="3" class="data-cell"><?= $pds->philhealth ?? '' ?></td>
            <td colspan="2" class="label-cell">19. TELEPHONE NO.</td>
            <td colspan="5" class="data-cell"><?= $pds->telephone_no ?? '' ?></td>
        </tr>
        <tr>
            <td class="num-col">13.</td>
            <td class="label-col label-cell">PHILSYS NUMBER (PSN)</td>
            <td colspan="3" class="data-cell"><?= $pds->philsys ?? '' ?></td>
            <td colspan="2" class="label-cell">20. MOBILE NO.</td>
            <td colspan="5" class="data-cell"><?= $pds->mobile_no ?? '' ?></td>
        </tr>
        <tr>
            <td class="num-col">14.</td>
            <td class="label-col label-cell">TIN NO.</td>
            <td colspan="3" class="data-cell"><?= $pds->tin ?? '' ?></td>
            <td colspan="2" class="label-cell">21. E-MAIL ADDRESS (if any)</td>
            <td colspan="5" class="data-cell"><?= $pds->email_address ?? '' ?></td>
        </tr>
        <tr>
            <td class="num-col">15.</td>
            <td class="label-col label-cell">AGENCY EMPLOYEE NO.</td>
            <td colspan="3" class="data-cell"><?= $pds->agency_employee_no ?? '' ?></td>
            <td colspan="7" style="border:none;"></td>
        </tr>

        <!-- II. FAMILY BACKGROUND -->
        <tr>
            <td colspan="12" class="section-header">II. FAMILY BACKGROUND</td>
        </tr>
        <tr>
            <td class="num-col">22.</td>
            <td class="label-col label-cell">SPOUSE'S SURNAME</td>
            <td colspan="5" class="data-cell"><?= $toUpper($trueOrLegacy($trueSpouse->spouse_surname ?? null, $pds->spouse_surname ?? null, 'N/A')) ?></td>
            <td colspan="3" class="label-cell" style="font-size: 6pt;">23. NAME of CHILDREN (Write full name and list all)</td>
            <td colspan="2" class="label-cell" style="font-size: 6pt;">DATE OF BIRTH (dd/mm/yyyy)</td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">FIRST NAME</td>
            <td colspan="3" class="data-cell"><?= $toUpper($trueOrLegacy($trueSpouse->spouse_first_name ?? null, $pds->spouse_first_name ?? null)) ?></td>
            <td colspan="2" class="label-cell" style="font-size: 6pt;">NAME EXTENSION (JR., SR) <br> <span style="font-size: 7.5pt; font-weight: bold;"><?= $toUpper($trueOrLegacy($trueSpouse->spouse_name_extension ?? null, $pds->spouse_extension ?? null)) ?></span></td>
            <td colspan="3" class="data-cell" rowspan="4" style="padding:0;">
                <div style="height: 100px; overflow:hidden;">
                    <?php foreach ($childRowsForPrint as $child): ?>
                        <div style="min-height: 24px; border-bottom: 1px solid #ddd; padding: 2px 4px;"><?= $toUpper($child->child_full_name ?? '') ?></div>
                    <?php endforeach; ?>
                </div>
            </td>
            <td colspan="2" class="data-cell" rowspan="4" style="padding:0;">
                <div style="height: 100px; overflow:hidden;">
                    <?php foreach ($childRowsForPrint as $child): ?>
                        <div style="min-height: 24px; border-bottom: 1px solid #ddd; padding: 2px 4px;"><?= $toDmy($child->child_date_of_birth ?? '') ?></div>
                    <?php endforeach; ?>
                </div>
            </td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">MIDDLE NAME</td>
            <td colspan="5" class="data-cell"><?= $toUpper($trueOrLegacy($trueSpouse->spouse_middle_name ?? null, $pds->spouse_middle_name ?? null)) ?></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">OCCUPATION</td>
            <td colspan="5" class="data-cell"><?= $toUpper($trueSpouse->spouse_occupation ?? '') ?></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">EMPLOYER/BUSINESS NAME</td>
            <td colspan="5" class="data-cell"><?= $toUpper($trueSpouse->spouse_employer_business_name ?? '') ?></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">BUSINESS ADDRESS</td>
            <td colspan="5" class="data-cell"><?= $toUpper($trueSpouse->spouse_business_address ?? '') ?></td>
            <td colspan="5" style="border:none; text-align:right; font-size:6pt; color:red; font-style:italic;">(Continue on separate sheet if necessary)</td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">TELEPHONE NO.</td>
            <td colspan="5" class="data-cell"><?= $toUpper($trueSpouse->spouse_telephone_no ?? '') ?></td>
            <td colspan="5" style="border:none;"></td>
        </tr>
        <tr>
            <td class="num-col">24.</td>
            <td class="label-col label-cell">FATHER'S SURNAME</td>
            <td colspan="10" class="data-cell"><?= $toUpper($trueOrLegacy($trueFather->father_surname ?? null, $pds->father_surname ?? null)) ?></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">FIRST NAME</td>
            <td colspan="7" class="data-cell"><?= $toUpper($trueOrLegacy($trueFather->father_first_name ?? null, $pds->father_first_name ?? null)) ?></td>
            <td colspan="3" class="label-cell" style="font-size: 6pt;">NAME EXTENSION (JR., SR) <br> <span style="font-size: 7.5pt; font-weight: bold;"><?= $toUpper($trueFather->father_name_extension ?? '') ?></span></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">MIDDLE NAME</td>
            <td colspan="10" class="data-cell"><?= $toUpper($trueOrLegacy($trueFather->father_middle_name ?? null, $pds->father_middle_name ?? null)) ?></td>
        </tr>
        <tr>
            <td class="num-col">25.</td>
            <td class="label-col label-cell" style="font-size:6pt;">MOTHER'S MAIDEN NAME</td>
            <td colspan="10" class="data-cell"></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">SURNAME</td>
            <td colspan="10" class="data-cell"><?= $toUpper($trueOrLegacy($trueMother->mother_maiden_surname ?? null, $pds->mother_maiden_name ?? null)) ?></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">FIRST NAME</td>
            <td colspan="10" class="data-cell"><?= $toUpper($trueOrLegacy($trueMother->mother_maiden_first_name ?? null, $pds->mother_first_name ?? null)) ?></td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td class="label-col label-cell">MIDDLE NAME</td>
            <td colspan="10" class="data-cell"><?= $toUpper($trueOrLegacy($trueMother->mother_maiden_middle_name ?? null, $pds->mother_middle_name ?? null)) ?></td>
        </tr>

        <!-- III. EDUCATIONAL BACKGROUND -->
        <tr>
            <td colspan="12" class="section-header">III. EDUCATIONAL BACKGROUND</td>
        </tr>
        <tr style="font-size: 6.5pt; text-align:center;" class="label-cell">
            <td class="num-col" rowspan="2">26.</td>
            <td class="label-col" rowspan="2">LEVEL</td>
            <td colspan="3" rowspan="2">NAME OF SCHOOL <br>(Write in full)</td>
            <td colspan="2" rowspan="2">BASIC EDUCATION/DEGREE/COURSE <br>(Write in full)</td>
            <td colspan="2">PERIOD OF ATTENDANCE</td>
            <td rowspan="2">HIGHEST LEVEL/ UNITS EARNED <br>(if not graduated)</td>
            <td rowspan="2">YEAR GRADUATED</td>
            <td rowspan="2">SCHOLARSHIP/ ACADEMIC HONORS RECEIVED</td>
        </tr>
        <tr style="font-size: 6pt; text-align:center;" class="label-cell">
            <td>From</td>
            <td>To</td>
        </tr>
        <?php
            $eduElem = $educationByLevel['Elementary'] ?? null;
            $eduSecondary = $educationByLevel['Secondary'] ?? null;
            $eduCollege = $educationByLevel['College'] ?? null;
        ?>
        <!-- Elementary -->
        <tr>
            <td class="num-col"></td>
            <td class="label-cell" style="font-size: 7pt;">ELEMENTARY</td>
            <td colspan="3" class="data-cell"><?= $toUpper($trueOrLegacy($eduElem->school_name ?? null, $pds->elem_school_name ?? null)) ?></td>
            <td colspan="2" class="data-cell"><?= $toUpper($trueOrLegacy($eduElem->degree_course ?? null, $pds->elem_degree_course ?? null, 'PRIMARY EDUCATION')) ?></td>
            <td class="data-cell"><?= $toUpper($eduElem->attendance_from_year ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($eduElem->attendance_to_year ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($eduElem->highest_level_units_earned ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($trueOrLegacy($eduElem->year_graduated ?? null, $pds->elem_year_graduated ?? null)) ?></td>
            <td class="data-cell"><?= $toUpper($eduElem->scholarship_honors ?? '') ?></td>
        </tr>
        <!-- Secondary -->
        <tr>
            <td class="num-col"></td>
            <td class="label-cell" style="font-size: 7pt;">SECONDARY</td>
            <td colspan="3" class="data-cell"><?= $toUpper($trueOrLegacy($eduSecondary->school_name ?? null, $pds->sec_school_name ?? null)) ?></td>
            <td colspan="2" class="data-cell"><?= $toUpper($trueOrLegacy($eduSecondary->degree_course ?? null, $pds->sec_degree_course ?? null, 'SECONDARY EDUCATION')) ?></td>
            <td class="data-cell"><?= $toUpper($eduSecondary->attendance_from_year ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($eduSecondary->attendance_to_year ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($eduSecondary->highest_level_units_earned ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($trueOrLegacy($eduSecondary->year_graduated ?? null, $pds->sec_year_graduated ?? null)) ?></td>
            <td class="data-cell"><?= $toUpper($eduSecondary->scholarship_honors ?? '') ?></td>
        </tr>
        <!-- College -->
        <tr>
            <td class="num-col"></td>
            <td class="label-cell" style="font-size: 7pt;">COLLEGE</td>
            <td colspan="3" class="data-cell"><?= $toUpper($trueOrLegacy($eduCollege->school_name ?? null, $pds->coll_school_name ?? null)) ?></td>
            <td colspan="2" class="data-cell"><?= $toUpper($trueOrLegacy($eduCollege->degree_course ?? null, $pds->coll_degree_course ?? null)) ?></td>
            <td class="data-cell"><?= $toUpper($eduCollege->attendance_from_year ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($eduCollege->attendance_to_year ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($eduCollege->highest_level_units_earned ?? '') ?></td>
            <td class="data-cell"><?= $toUpper($trueOrLegacy($eduCollege->year_graduated ?? null, $pds->coll_year_graduated ?? null)) ?></td>
            <td class="data-cell"><?= $toUpper($eduCollege->scholarship_honors ?? '') ?></td>
        </tr>
    </table>
    
    <div style="border: 1px solid black; border-top:none; display:flex; height: 30px; align-items:center;">
        <div class="label-cell" style="width: 1.25in; height:100%; display:flex; align-items:center; justify-content:center; border-right:1px solid black;">SIGNATURE</div>
        <div style="flex:1; border-right:1px solid black;"></div>
        <div class="label-cell" style="width: 0.8in; height:100%; display:flex; align-items:center; justify-content:center; border-right:1px solid black;">DATE</div>
        <div style="width: 1.5in;"></div>
    </div>
    <div style="text-align:right; font-size:6pt; margin-top:2px;">CS FORM 212 (Revised 2017), Page 1 of 4</div>
</div>

<!-- ========================================================================================= -->
<!-- PAGE 2: CIVIL SERVICE ELIGIBILITY, WORK EXPERIENCE -->
<!-- ========================================================================================= -->
<div class="pds-page">
    <table>
        <tr>
            <td colspan="12" class="section-header">IV. CIVIL SERVICE ELIGIBILITY</td>
        </tr>
        <tr style="font-size: 6.5pt; text-align:center;" class="label-cell">
            <td class="num-col" rowspan="2">27.</td>
            <td colspan="3" rowspan="2">CAREER SERVICE/ RA 1080 (BOARD/ BAR) UNDER SPECIAL LAWS/ CES/ CSEE BARANGAY ELIGIBILITY / DRIVER'S LICENSE</td>
            <td rowspan="2">RATING <br>(If Applicable)</td>
            <td rowspan="2">DATE OF EXAMINATION / CONFERMENT</td>
            <td colspan="4" rowspan="2">PLACE OF EXAMINATION / CONFERMENT</td>
            <td colspan="2">LICENSE (if applicable)</td>
        </tr>
        <tr style="font-size: 6pt; text-align:center;" class="label-cell">
            <td>NUMBER</td>
            <td>Date of Validity</td>
        </tr>
        <?php for($i=0; $i<7; $i++): $cs = $civilRows[$i] ?? null; ?>
        <tr style="height: 25px;">
            <td class="num-col"></td>
            <td colspan="3" class="data-cell"><?= $toUpper($trueOrLegacy($cs->career_service ?? null, $cs->career_service_eligibility ?? null)) ?></td>
            <td class="data-cell" style="text-align:center;"><?= $cs->rating ?? '' ?></td>
            <td class="data-cell" style="text-align:center;"><?= $toDmy($trueOrLegacy($cs->date_exam ?? null, $cs->date_of_examination ?? null, $cs->date_of_examination_conferment ?? null)) ?></td>
            <td colspan="4" class="data-cell"><?= $toUpper($trueOrLegacy($cs->place_exam ?? null, $cs->place_of_examination ?? null, $cs->place_of_examination_conferment ?? null)) ?></td>
            <td class="data-cell"><?= $cs->license_number ?? '' ?></td>
            <td class="data-cell"><?= $toDmy($trueOrLegacy($cs->license_date_validity ?? null, $cs->license_date ?? null, $cs->license_valid_until ?? null)) ?></td>
        </tr>
        <?php endfor; ?>
        <tr>
            <td colspan="12" style="border:none; text-align:right; font-size:6pt; color:red; font-style:italic;">(Continue on separate sheet if necessary)</td>
        </tr>
        
        <tr>
            <td colspan="12" class="section-header">V. WORK EXPERIENCE</td>
        </tr>
        <tr style="font-size: 6.5pt; text-align:center;" class="label-cell">
            <td class="num-col" rowspan="2">28.</td>
            <td colspan="2">INCLUSIVE DATES (dd/mm/yyyy)</td>
            <td colspan="4" rowspan="2">POSITION TITLE <br>(Write in full/Do not abbreviate)</td>
            <td colspan="3" rowspan="2">DEPARTMENT / AGENCY / OFFICE / COMPANY <br>(Write in full/Do not abbreviate)</td>
            <td rowspan="2">MONTHLY SALARY</td>
            <td rowspan="2" style="font-size:5.5pt;">SALARY/ JOB/ PAY GRADE (if applicable)& STEP  (Format "00-0")/ INCREMENT</td>
            <td rowspan="2">STATUS OF APPOINTMENT</td>
            <td rowspan="2">GOV'T SERVICE <br>(Y/ N)</td>
        </tr>
        <tr style="font-size: 6pt; text-align:center;" class="label-cell">
            <td>From</td>
            <td>To</td>
        </tr>
        <?php for($i=0; $i<20; $i++): $we = $workRows[$i] ?? null; ?>
        <tr style="height: 20px;">
            <td class="num-col"></td>
            <td class="data-cell" style="font-size:7pt;"><?= $toDmy($trueOrLegacy($we->date_from ?? null, $we->inclusive_date_from ?? null)) ?></td>
            <td class="data-cell" style="font-size:7pt;"><?= $dateOrText($trueOrLegacy($we->date_to ?? null, $we->inclusive_date_to_date ?? null), $we->inclusive_date_to_text ?? null) ?></td>
            <td colspan="4" class="data-cell" style="font-size:7pt;"><?= $toUpper($we->position_title ?? '') ?></td>
            <td colspan="3" class="data-cell" style="font-size:7pt;"><?= $toUpper($trueOrLegacy($we->department_agency ?? null, $we->department_agency_office_company ?? null)) ?></td>
            <td class="data-cell" style="text-align:center;"><?= $we->monthly_salary ?? '' ?></td>
            <td class="data-cell" style="text-align:center;"><?= $we->salary_grade ?? '' ?></td>
            <td class="data-cell" style="text-align:center; font-size:6.5pt;"><?= $toUpper($we->appointment_status ?? '') ?></td>
            <td class="data-cell" style="text-align:center;"><?= $toUpper($trueOrLegacy($we->gov_service ?? null, $we->govt_service ?? null)) ?></td>
        </tr>
        <?php endfor; ?>
    </table>
    <div style="border: 1px solid black; border-top:none; display:flex; height: 30px; align-items:center;">
        <div class="label-cell" style="width: 1.25in; height:100%; display:flex; align-items:center; justify-content:center; border-right:1px solid black;">SIGNATURE</div>
        <div style="flex:1; border-right:1px solid black;"></div>
        <div class="label-cell" style="width: 0.8in; height:100%; display:flex; align-items:center; justify-content:center; border-right:1px solid black;">DATE</div>
        <div style="width: 1.5in;"></div>
    </div>
    <div style="text-align:right; font-size:6pt; margin-top:2px;">CS FORM 212 (Revised 2017), Page 2 of 4</div>
</div>

<!-- ========================================================================================= -->
<!-- PAGE 3: VOLUNTARY WORK, LEARNING & DEVELOPMENT, OTHER INFO -->
<!-- ========================================================================================= -->
<div class="pds-page">
    <table>
        <tr>
            <td colspan="12" class="section-header">VI. VOLUNTARY WORK OR INVOLVEMENT IN CIVIC / NON-GOVERNMENT / PEOPLE / VOLUNTARY ORGANIZATION/S</td>
        </tr>
        <tr style="font-size: 6.5pt; text-align:center;" class="label-cell">
            <td class="num-col" rowspan="2">29.</td>
            <td colspan="4" rowspan="2">NAME & ADDRESS OF ORGANIZATION <br>(Write in full)</td>
            <td colspan="2">INCLUSIVE DATES <br>(dd/mm/yyyy)</td>
            <td rowspan="2">NUMBER OF HOURS</td>
            <td colspan="4" rowspan="2">POSITION / NATURE OF WORK</td>
        </tr>
        <tr style="font-size: 6pt; text-align:center;" class="label-cell">
            <td>From</td>
            <td>To</td>
        </tr>
        <?php for($i=0; $i<7; $i++): $vw = $volRows[$i] ?? null; ?>
        <tr style="height: 25px;">
            <td class="num-col"></td>
            <td colspan="4" class="data-cell"><?= $toUpper($trueOrLegacy($vw->organization_name ?? null, $vw->org_name_address ?? null)) ?></td>
            <td class="data-cell"><?= $toDmy($trueOrLegacy($vw->date_from ?? null, $vw->inclusive_date_from ?? null)) ?></td>
            <td class="data-cell"><?= $dateOrText($trueOrLegacy($vw->date_to ?? null, $vw->inclusive_date_to_date ?? null), $vw->inclusive_date_to_text ?? null) ?></td>
            <td class="data-cell" style="text-align:center;"><?= $trueOrLegacy($vw->hours ?? null, $vw->number_of_hours ?? null) ?></td>
            <td colspan="4" class="data-cell"><?= $toUpper($trueOrLegacy($vw->position ?? null, $vw->position_nature_of_work ?? null)) ?></td>
        </tr>
        <?php endfor; ?>

        <tr>
            <td colspan="12" class="section-header">VII. LEARNING AND DEVELOPMENT (L&D) INTERVENTIONS/TRAINING PROGRAMS ATTENDED</td>
        </tr>
        <tr style="font-size: 6.5pt; text-align:center;" class="label-cell">
            <td class="num-col" rowspan="2">30.</td>
            <td colspan="4" rowspan="2">TITLE OF LEARNING AND DEVELOPMENT INTERVENTIONS/TRAINING PROGRAMS <br>(Write in full)</td>
            <td colspan="2">INCLUSIVE DATES OF ATTENDANCE (dd/mm/yyyy)</td>
            <td rowspan="2">NUMBER OF HOURS</td>
            <td rowspan="2">Type of LD <br>( Managerial/ Advisory/ Technical/ etc)</td>
            <td colspan="3" rowspan="2">CONDUCTED/ SPONSORED BY <br>(Write in full)</td>
        </tr>
        <tr style="font-size: 6pt; text-align:center;" class="label-cell">
            <td>From</td>
            <td>To</td>
        </tr>
        <?php for($i=0; $i<15; $i++): $ld = $learningRows[$i] ?? null; ?>
        <tr style="height: 20px;">
            <td class="num-col"></td>
            <td colspan="4" class="data-cell" style="font-size:7pt;"><?= $toUpper($trueOrLegacy($ld->title ?? null, $ld->training_title ?? null)) ?></td>
            <td class="data-cell"><?= $toDmy($trueOrLegacy($ld->date_from ?? null, $ld->inclusive_date_from ?? null)) ?></td>
            <td class="data-cell"><?= $dateOrText($trueOrLegacy($ld->date_to ?? null, $ld->inclusive_date_to_date ?? null), $ld->inclusive_date_to_text ?? null) ?></td>
            <td class="data-cell" style="text-align:center;"><?= $trueOrLegacy($ld->hours ?? null, $ld->number_of_hours ?? null) ?></td>
            <td class="data-cell" style="text-align:center; font-size:7pt;"><?= $toUpper($trueOrLegacy($ld->type ?? null, $ld->type_of_ld ?? null)) ?></td>
            <td colspan="3" class="data-cell" style="font-size:7pt;"><?= $toUpper($trueOrLegacy($ld->conducted_by ?? null, $ld->conducted_sponsored_by ?? null)) ?></td>
        </tr>
        <?php endfor; ?>

        <tr>
            <td colspan="12" class="section-header">VIII. OTHER INFORMATION</td>
        </tr>
        <tr style="font-size: 6.5pt; text-align:center;" class="label-cell">
            <td class="num-col">31.</td>
            <td colspan="3">SPECIAL SKILLS and HOBBIES</td>
            <td class="num-col">32.</td>
            <td colspan="4">NON-ACADEMIC DISTINCTIONS / RECOGNITION <br>(Write in full)</td>
            <td class="num-col">33.</td>
            <td colspan="2">MEMBERSHIP IN ASSOCIATION/ORGANIZATION <br>(Write in full)</td>
        </tr>
        <?php for($i=0; $i<7; $i++): $skill = $skillRowsForPrint[$i] ?? null; $dist = $distinctionRowsForPrint[$i] ?? null; $membership = $membershipRowsForPrint[$i] ?? null; ?>
        <tr style="height: 20px;">
            <td class="num-col"></td>
            <td colspan="3" class="data-cell"><?= $toUpper($skill->special_skill_hobby ?? '') ?></td>
            <td class="num-col"></td>
            <td colspan="4" class="data-cell"><?= $toUpper($dist->distinction_recognition ?? '') ?></td>
            <td class="num-col"></td>
            <td colspan="2" class="data-cell"><?= $toUpper($membership->association_organization ?? '') ?></td>
        </tr>
        <?php endfor; ?>
    </table>
    <div style="border: 1px solid black; border-top:none; display:flex; height: 30px; align-items:center;">
        <div class="label-cell" style="width: 1.25in; height:100%; display:flex; align-items:center; justify-content:center; border-right:1px solid black;">SIGNATURE</div>
        <div style="flex:1; border-right:1px solid black;"></div>
        <div class="label-cell" style="width: 0.8in; height:100%; display:flex; align-items:center; justify-content:center; border-right:1px solid black;">DATE</div>
        <div style="width: 1.5in;"></div>
    </div>
    <div style="text-align:right; font-size:6pt; margin-top:2px;">CS FORM 212 (Revised 2017), Page 3 of 4</div>
</div>

<!-- ========================================================================================= -->
<!-- PAGE 4: QUESTIONS, REFERENCES, OATH -->
<!-- ========================================================================================= -->
<div class="pds-page">
    <table style="font-size: 7.5pt;">
        <!-- Q34 -->
        <tr class="label-cell"><td class="num-col">34.</td><td colspan="11">Are you related by consanguinity or affinity to the appointing or recommending authority, or to the chief of bureau or office or to the person who has immediate supervision over you in the Office, Bureau or Department where you will be appointed,</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7">a. within the third degree?</td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q34_a ?? $pds->q34_a ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q34_a ?? $pds->q34_a ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
            </td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7">b. within the fourth degree (for Local Government Unit - Career Employees)?</td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q34_b ?? $pds->q34_b ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q34_b ?? $pds->q34_b ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q34_b_details ?? $pds->q34_b_details ?? '' ?></div>
            </td>
        </tr>

        <!-- Q35 -->
        <tr class="label-cell"><td class="num-col">35.</td><td colspan="11">a. Have you ever been found guilty of any administrative offense?</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7"></td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q35_a ?? $pds->q35_a ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q35_a ?? $pds->q35_a ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q35_a_details ?? $pds->q35_a_details ?? '' ?></div>
            </td>
        </tr>
        <tr class="label-cell"><td class="num-col"></td><td colspan="11">b. Have you ever been criminally charged before any court?</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7"></td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q35_b ?? $pds->q35_b ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q35_b ?? $pds->q35_b ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q35_b_details ?? $pds->q35_b_details ?? '' ?></div>
                <div style="font-size: 6.5pt;">Date Filed: <?= $toDmy($trueQuestionnaire?->q35_b_date_filed ?? $pds->q35_b_date_filed ?? '') ?></div>
                <div style="font-size: 6.5pt;">Status of Case: <?= $trueQuestionnaire?->q35_b_status_of_case ?? $pds->q35_b_status_of_case ?? '' ?></div>
            </td>
        </tr>

        <!-- Q36 -->
        <tr class="label-cell"><td class="num-col">36.</td><td colspan="11">Have you ever been convicted of any crime or violation of any law, decree, ordinance or regulation by any court or tribunal?</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7"></td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q36 ?? $pds->q36 ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q36 ?? $pds->q36 ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q36_details ?? $pds->q36_details ?? '' ?></div>
            </td>
        </tr>

        <!-- Q37 -->
        <tr class="label-cell"><td class="num-col">37.</td><td colspan="11">Have you ever been separated from the service in any of the following modes: resignation, retirement, dropped from the rolls, dismissal, termination, end of term, finished contract or phased out (abolition) in the public or private sector?</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7"></td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q37 ?? $pds->q37 ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q37 ?? $pds->q37 ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q37_details ?? $pds->q37_details ?? '' ?></div>
            </td>
        </tr>

        <!-- Q38 -->
        <tr class="label-cell"><td class="num-col">38.</td><td colspan="11">a. Have you ever been a candidate in a national or local election held within the last year (except Barangay election)?</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7"></td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q38_a ?? $pds->q38_a ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q38_a ?? $pds->q38_a ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q38_a_details ?? $pds->q38_a_details ?? '' ?></div>
            </td>
        </tr>
        <tr class="label-cell"><td class="num-col"></td><td colspan="11">b. Have you resigned from the government service during the three (3)-month period before any election to promote/actively campaign for a national or local candidate?</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7"></td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q38_b ?? $pds->q38_b ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q38_b ?? $pds->q38_b ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q38_b_details ?? $pds->q38_b_details ?? '' ?></div>
            </td>
        </tr>

        <!-- Q39 -->
        <tr class="label-cell"><td class="num-col">39.</td><td colspan="11">Have you acquired the status of an immigrant or permanent resident of another country?</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7"></td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q39 ?? $pds->q39 ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q39 ?? $pds->q39 ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q39_details ?? $pds->q39_details ?? '' ?></div>
            </td>
        </tr>

        <!-- Q40 -->
        <tr class="label-cell"><td class="num-col">40.</td><td colspan="11">Pursuant to: (a) Indigenous People's Act (RA 8371); (b) Magna Carta for Disabled Persons (RA 7277); and (c) Solo Parents Welfare Act of 2000 (RA 8972), please answer the following items:</td></tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7">a. Are you a member of any indigenous group?</td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q40_a ?? $pds->q40_a ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q40_a ?? $pds->q40_a ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q40_a_details ?? $pds->q40_a_details ?? '' ?></div>
            </td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7">b. Are you a person with disability?</td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q40_b ?? $pds->q40_b ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q40_b ?? $pds->q40_b ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q40_b_details ?? $pds->q40_b_details ?? '' ?></div>
            </td>
        </tr>
        <tr>
            <td class="num-col"></td>
            <td colspan="7">c. Are you a solo parent?</td>
            <td colspan="4" class="data-cell">
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q40_c ?? $pds->q40_c ?? '') === 'Yes') ? '&#10003;' : '' ?></div> YES</div>
                <div class="checkbox-container"><div class="checkbox-box"><?= (($trueQuestionnaire?->q40_c ?? $pds->q40_c ?? '') === 'No') ? '&#10003;' : '' ?></div> NO</div>
                <div style="font-size: 6.5pt;">If YES, give details: <?= $trueQuestionnaire?->q40_c_details ?? $pds->q40_c_details ?? '' ?></div>
            </td>
        </tr>

        <!-- 41. REFERENCES -->
        <tr><td colspan="12" class="section-header">41. REFERENCES <span style="font-size:6pt; font-style:normal; font-weight:normal;">(Person not related by consanguinity or affinity to applicant /appointee)</span></td></tr>
        <tr class="label-cell" style="text-align:center;">
            <td colspan="4">NAME</td>
            <td colspan="5">ADDRESS</td>
            <td colspan="3">TEL NO.</td>
        </tr>
        <?php foreach ($referenceRowsForPrint as $ref): ?>
        <tr style="height: 18px;">
            <td colspan="4" class="data-cell"><?= $toUpper($ref->reference_name ?? '') ?></td>
            <td colspan="5" class="data-cell"><?= $toUpper($ref->reference_address ?? '') ?></td>
            <td colspan="3" class="data-cell"><?= $toUpper($ref->reference_contact ?? '') ?></td>
        </tr>
        <?php endforeach; ?>

        <!-- Oath -->
        <tr>
            <td colspan="9" style="font-size: 6.5pt; border: 1px solid black; padding: 5px;">
                42. I declare under oath that I have personally accomplished this Personal Data Sheet which is a true, correct and complete statement pursuant to the provisions of pertinent laws, rules and regulations of the Republic of the Philippines. I authorize the agency head/authorized representative to verify/validate the contents stated herein. I agree that any misrepresentation made in this document and its attachments shall cause the filing of administrative/criminal case/s against me.
            </td>
            <td colspan="3" rowspan="2" style="border: 1px solid black; vertical-align:middle; text-align:center;">
                <div style="width: 1in; height: 1.25in; border: 1px solid black; margin: 0 auto; display:flex; align-items:center; justify-content:center; font-size:6pt; color:#ccc;">
                    ID picture taken within <br> last 6 months <br> 3.5 cm X 4.5 cm <br> (passport size) <br><br> With full and handwritten <br> name tag and signature <br> over printed name
                </div>
            </td>
        </tr>
    </table>

    <table style="border-top:none; table-layout: auto;">
        <tr>
            <td colspan="6" class="label-cell" style="padding: 10px 5px; border-top:none; width: 50%;">
                Government Issued ID (i.e.Passport, GSIS, SSS, PRC, Driver's License, etc.)<br>
                PLEASE INDICATE ID Number and Date of Issuance
            </td>
            <td colspan="3" rowspan="4" style="border: 1px solid black; text-align:center; vertical-align:bottom; padding-bottom:5px; width: 25%;">
                <div style="border-bottom: 1px solid black; width: 80%; margin: 0 auto;"></div>
                <div style="font-size: 6pt;">Signature (Sign inside the box)</div>
            </td>
            <td colspan="3" rowspan="4" style="border: 1px solid black; text-align:center; vertical-align:bottom; padding-bottom:5px; width: 25%;">
                <div style="border-bottom: 1px solid black; width: 80%; margin: 0 auto; height: 30px; border: 1px solid #ccc;"></div>
                <div style="font-size: 6pt;">Right Thumbmark</div>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="label-cell">Government Issued ID:</td>
            <td colspan="4" class="data-cell"><?= $toUpper($trueOrLegacy($trueGovId->issued_id_type ?? null, $pds->gov_id_type ?? null)) ?></td>
        </tr>
        <tr>
            <td colspan="2" class="label-cell">ID/License/Passport No.:</td>
            <td colspan="4" class="data-cell"><?= $toUpper($trueOrLegacy($trueGovId->issued_id_number ?? null, $pds->gov_id_no ?? null)) ?></td>
        </tr>
        <tr>
            <td colspan="2" class="label-cell">Date/Place of Issuance:</td>
            <td colspan="4" class="data-cell"><?= $toUpper(trim($toDmy($trueOrLegacy($trueGovId->issued_id_date ?? null, $pds->gov_id_issuance ?? null)) . ' ' . ($trueGovId->issued_id_place ?? ''))) ?></td>
        </tr>
    </table>

    <div style="border: 1px solid black; border-top:none; text-align:center; padding: 10px; font-size: 8pt;">
        SUBSCRIBED AND SWORN to before me this _______ day of ____________________, 20____, affiant exhibiting his/her validly issued government ID as indicated above.
        <br><br><br>
        <div style="border-bottom: 1px solid black; width: 50%; margin: 0 auto;"></div>
        Person Administering Oath
    </div>
    
    <div style="text-align:right; font-size:6pt; margin-top:2px;">CS FORM 212 (Revised 2017), Page 4 of 4</div>
</div>

</body>
</html>







<script>
/**
 * PDS Auto-Scale Script (Optimized)
 * Dynamically shrinks the font-size of overflowing `.data-cell` text
 * Handles horizontal layout bounds (scrollWidth > clientWidth) 
 * and Page-level vertical boundaries to perfectly fit 8.5x13.
 */
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Horizontal constraint scaling (cell level)
    const dataCells = document.querySelectorAll('.data-cell');
    dataCells.forEach(cell => {
        if (cell.textContent.trim().length === 0) return;
        
        let currentFontSize = parseFloat(window.getComputedStyle(cell, null).getPropertyValue('font-size'));
        let minFontSize = 4.5; // Readable minimum
        
        // Horizontal overflow check (table-layout: fixed makes this reliable)
        while (cell.scrollWidth > cell.clientWidth && currentFontSize > minFontSize) {
            currentFontSize -= 0.5;
            cell.style.fontSize = currentFontSize + 'px';
            cell.style.lineHeight = '1.0'; 
        }
    });

    // 2. Vertical constraint scaling (page level)
    // Tables expand vertically rather than overflowing their cells, 
    // so we must check if the whole .pds-page is overflowing its exact 12.7in height
    requestAnimationFrame(() => {
        const pages = document.querySelectorAll('.pds-page');
        pages.forEach(page => {
            // Find all text-heavy cells in this specific page
            const pageCells = page.querySelectorAll('.data-cell');
            
            // If the page itself is stretching beyond its set physical height
            let safetyLimit = 15; // Avoid infinite loops
            while (page.scrollHeight > page.clientHeight && safetyLimit > 0) {
                // Shrink all text cells slightly in this overflowing page
                pageCells.forEach(cell => {
                    let fSize = parseFloat(window.getComputedStyle(cell, null).getPropertyValue('font-size'));
                    if (fSize > 4.5) {
                        cell.style.fontSize = (fSize - 0.5) + 'px';
                        cell.style.lineHeight = '1.0';
                        cell.style.padding = '1px 2px'; // Compress padding slightly
                    }
                });
                safetyLimit--;
            }
        });
    });
});
</script>
