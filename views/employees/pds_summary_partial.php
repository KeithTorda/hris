<?php
/** @var object $employee */
/** @var object $pds */
/** @var array $civil_services */
/** @var array $work_experiences */
/** @var array $voluntary_works */
/** @var array $learning_developments */
/** @var array $true_sections */

$fullName = escape(($pds->first_name ?? $employee->first_name) . ' ' . ($pds->surname ?? $employee->surname));
$avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($fullName) . "&background=random&size=128";

$truePerson = $true_sections['person'] ?? null;
$trueCitizenship = $true_sections['citizenship'] ?? null;
$trueAddresses = $true_sections['addresses'] ?? [];
$trueSpouse = $true_sections['spouse'] ?? null;
$trueFather = $true_sections['father'] ?? null;
$trueMother = $true_sections['mother'] ?? null;
$trueChildren = $true_sections['children'] ?? [];
$trueEducation = $true_sections['education'] ?? [];
$trueGov = $true_sections['government_id'] ?? null;
?>

<div class="space-y-6">
    <!-- Header Info -->
    <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6 p-4 bg-gray-50 rounded-xl dark:bg-gray-700/50 border border-gray-100 dark:border-gray-600">
        <img class="w-24 h-24 rounded-2xl shadow-lg border-4 border-white dark:border-gray-800" src="<?= $avatarUrl ?>" alt="Avatar">
        <div class="text-center sm:text-left flex-grow">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white"><?= $fullName ?> <?= escape($pds->name_extension ?? '') ?></h3>
            <p class="text-primary-600 dark:text-primary-400 font-semibold"><?= escape($employee->position_title ?? 'No Position Assigned') ?></p>
            <div class="flex flex-wrap justify-center sm:justify-start gap-2 mt-2">
                <span class="px-3 py-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-full text-xs font-medium text-gray-600 dark:text-gray-300">
                    <i class="fa-solid fa-id-card mr-1"></i> <?= escape($employee->employee_no ?? 'ID Pending') ?>
                </span>
                <span class="px-3 py-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-full text-xs font-medium text-gray-600 dark:text-gray-300">
                    <i class="fa-solid fa-envelope mr-1"></i> <?= escape($employee->email ?? 'No Acct') ?>
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase <?= ($pds->status ?? '') === 'approved' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' ?>">
                    PDS: <?= escape(ucfirst($pds->status ?? 'Draft')) ?>
                </span>
            </div>
        </div>
        <div class="mt-4 sm:mt-0">
            <button type="button" onclick="startPdsEdit(<?= $employee->id ?>)" class="inline-flex items-center justify-center w-full sm:w-auto px-4 py-2 text-sm font-medium text-white rounded-lg bg-emerald-600 hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-300 dark:bg-emerald-600 dark:hover:bg-emerald-700 focus:outline-none dark:focus:ring-emerald-800 shadow-sm transition-colors">
                <i class="fa-solid fa-pen-to-square mr-2"></i> Edit Complete PDS
            </button>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-gray-200 dark:border-gray-700">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="pdsTabs" data-tabs-toggle="#pdsTabsContent" role="tablist">
            <li class="me-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="personal-tab" data-tabs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">Personal</button>
            </li>
            <li class="me-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg border-transparent hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="family-tab" data-tabs-target="#family" type="button" role="tab" aria-controls="family" aria-selected="false">Family</button>
            </li>
            <li class="me-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg border-transparent hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="education-tab" data-tabs-target="#education" type="button" role="tab" aria-controls="education" aria-selected="false">Education</button>
            </li>
            <li class="me-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg border-transparent hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="work-tab" data-tabs-target="#work" type="button" role="tab" aria-controls="work" aria-selected="false">Experience</button>
            </li>
            <li role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg border-transparent hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="others-tab" data-tabs-target="#others" type="button" role="tab" aria-controls="others" aria-selected="false">More</button>
            </li>
        </ul>
    </div>

    <!-- Tabs Content -->
    <div id="pdsTabsContent">
        <!-- Personal Tab -->
        <div class="hidden p-4 rounded-lg bg-white dark:bg-gray-800" id="personal" role="tabpanel" aria-labelledby="personal-tab">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-bold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider">Identity & Birth</h4>
                    <dl class="space-y-3">
                        <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-1">
                            <dt class="text-sm text-gray-500">Sex / Civil Status</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white"><?= escape($pds->sex ?? 'N/A') ?> / <?= escape($pds->civil_status ?? 'N/A') ?></dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-1">
                            <dt class="text-sm text-gray-500">Birth Date / Place</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white text-right"><?= escape($pds->date_of_birth ?? 'N/A') ?><br><span class="text-xs text-gray-500"><?= escape($pds->place_of_birth ?? '') ?></span></dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-1">
                            <dt class="text-sm text-gray-500">Citizenship</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white text-right">
                                <?= escape($pds->citizenship ?? 'N/A') ?>
                                <?php if(($trueCitizenship->citizenship_type ?? '') === 'Dual'): ?>
                                    <br><span class="text-xs text-gray-500"><?= escape($trueCitizenship->dual_citizenship_country ?? '') ?> (<?= escape($trueCitizenship->dual_citizenship_acquired_by ?? '') ?>)</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-1">
                            <dt class="text-sm text-gray-500">Height / Weight / Blood</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white"><?= escape($pds->height ?? 'N/A') ?>m / <?= escape($pds->weight ?? 'N/A') ?>kg / <?= escape($pds->blood_type ?? 'N/A') ?></dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider">Contact & Address</h4>
                    <dl class="space-y-3">
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-1">
                            <dt class="text-xs text-gray-500">Residential Address</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php 
                                    $resParts = array_filter([
                                        $trueAddresses['Residential']->house_block_lot_no ?? null,
                                        $trueAddresses['Residential']->street ?? null,
                                        $trueAddresses['Residential']->subdivision_village ?? null,
                                        $pds->residential_address ?? null
                                    ]);
                                    echo escape(implode(', ', array_unique($resParts)) ?: 'N/A');
                                ?>, 
                                <?= escape($pds->res_barangay ?? '') ?>, 
                                <?= escape($pds->res_municipality ?? '') ?>, 
                                <?= escape($pds->res_province ?? '') ?>
                                <?php if(!empty($trueAddresses['Residential']->zip_code)): ?>
                                    <span class="text-xs font-bold text-primary-600 dark:text-primary-400 ml-1">ZIP: <?= escape($trueAddresses['Residential']->zip_code) ?></span>
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-1">
                            <dt class="text-xs text-gray-500">Permanent Address</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php 
                                    $permParts = array_filter([
                                        $trueAddresses['Permanent']->house_block_lot_no ?? null,
                                        $trueAddresses['Permanent']->street ?? null,
                                        $trueAddresses['Permanent']->subdivision_village ?? null,
                                        $pds->permanent_address ?? null
                                    ]);
                                    echo escape(implode(', ', array_unique($permParts)) ?: 'N/A');
                                ?>, 
                                <?= escape($pds->perm_barangay ?? '') ?>, 
                                <?= escape($pds->perm_municipality ?? '') ?>, 
                                <?= escape($pds->perm_province ?? '') ?>
                                <?php if(!empty($trueAddresses['Permanent']->zip_code)): ?>
                                    <span class="text-xs font-bold text-primary-600 dark:text-primary-400 ml-1">ZIP: <?= escape($trueAddresses['Permanent']->zip_code) ?></span>
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-1">
                            <dt class="text-sm text-gray-500">Telephone / Mobile</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white"><?= escape($pds->telephone_no ?? 'N/A') ?> / <?= escape($pds->mobile_no ?? 'N/A') ?></dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 dark:border-gray-700 pb-1">
                            <dt class="text-sm text-gray-500">Email Address</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white"><?= escape($pds->email_address ?? 'N/A') ?></dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Family Tab -->
        <div class="hidden p-4 rounded-lg bg-white dark:bg-gray-800" id="family" role="tabpanel" aria-labelledby="family-tab">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <h4 class="text-sm font-bold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider">Parents</h4>
                        <div class="space-y-4">
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-xs text-gray-500 uppercase flex items-center mb-1"><i class="fa-solid fa-person-cane mr-2"></i> Father</p>
                                <p class="text-sm font-bold text-gray-900 dark:text-white"><?= escape(($pds->father_first_name ?? '') . ' ' . ($pds->father_surname ?? 'N/A') . ' ' . ($trueFather->father_name_extension ?? '')) ?></p>
                            </div>
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-xs text-gray-500 uppercase flex items-center mb-1"><i class="fa-solid fa-person-dress mr-2"></i> Mother (Maiden Name)</p>
                                <p class="text-sm font-bold text-gray-900 dark:text-white"><?= escape(($pds->mother_first_name ?? '') . ' ' . ($pds->mother_maiden_name ?? 'N/A')) ?></p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider">Spouse</h4>
                        <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg space-y-2">
                            <div>
                                <p class="text-xs text-gray-500 uppercase">Name</p>
                                <p class="text-sm font-bold text-gray-900 dark:text-white"><?= escape(($pds->spouse_first_name ?? '') . ' ' . ($pds->spouse_surname ?? 'N/A') . ' ' . ($trueSpouse->spouse_name_extension ?? '')) ?></p>
                            </div>
                            <?php if(!empty($trueSpouse->spouse_occupation)): ?>
                            <div class="grid grid-cols-2 gap-2 mt-2">
                                <div>
                                    <p class="text-xs text-gray-500">Occupation</p>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white"><?= escape($trueSpouse->spouse_occupation) ?></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Employer</p>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white"><?= escape($trueSpouse->spouse_employer_business_name ?? 'N/A') ?></p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-xs text-gray-500">Telephone</p>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white"><?= escape($trueSpouse->spouse_telephone_no ?? 'N/A') ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider">Children (<?= count($trueChildren) ?>)</h4>
                    <?php if (empty($trueChildren)): ?>
                        <p class="text-sm text-gray-500 italic">No children listed.</p>
                    <?php else: ?>
                        <div class="relative overflow-y-auto max-h-96 shadow-sm sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-gray-700">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 sticky top-0">
                                    <tr>
                                        <th scope="col" class="px-4 py-2 bg-gray-50 dark:bg-gray-700">Name of Child</th>
                                        <th scope="col" class="px-4 py-2 bg-gray-50 dark:bg-gray-700">Date of Birth</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($trueChildren as $child): ?>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-4 py-2 font-medium text-gray-900 dark:text-white"><?= escape($child->child_name) ?></td>
                                        <td class="px-4 py-2"><?= escape($child->child_date_of_birth) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Education Tab -->
        <div class="hidden p-4 rounded-lg bg-white dark:bg-gray-800" id="education" role="tabpanel" aria-labelledby="education-tab">
            <div class="relative overflow-x-auto sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Level</th>
                            <th class="px-4 py-3">School Name</th>
                            <th class="px-4 py-3">Degree/Course</th>
                            <th class="px-4 py-3">Period</th>
                            <th class="px-4 py-3">Year Grad</th>
                            <th class="px-4 py-3">Honors</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($trueEducation)): ?>
                            <tr><td colspan="6" class="px-4 py-4 text-center italic text-gray-500">No education records found.</td></tr>
                        <?php else: ?>
                            <?php foreach($trueEducation as $edu): ?>
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 bg-white dark:bg-gray-800">
                                <td class="px-4 py-3 font-bold text-gray-900 dark:text-white"><?= escape($edu->education_level) ?></td>
                                <td class="px-4 py-3"><?= escape($edu->name_of_school) ?></td>
                                <td class="px-4 py-3"><?= escape($edu->basic_education_degree_course) ?></td>
                                <td class="px-4 py-3 text-xs"><?= escape($edu->period_of_attendance_from) ?> - <?= escape($edu->period_of_attendance_to) ?></td>
                                <td class="px-4 py-3 text-center"><?= escape($edu->year_graduated) ?></td>
                                <td class="px-4 py-3 text-xs"><?= escape($edu->scholarship_academic_honors) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Work Experience Tab -->
        <div class="hidden p-4 rounded-lg bg-white dark:bg-gray-800" id="work" role="tabpanel" aria-labelledby="work-tab">
            <?php if(empty($work_experiences)): ?>
                <p class="text-sm text-gray-500 text-center py-8">No work experience records found.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach($work_experiences as $work): ?>
                        <div class="p-4 border-l-4 border-primary-500 bg-gray-50 dark:bg-gray-700 rounded-r-lg">
                            <h5 class="font-bold text-gray-900 dark:text-white"><?= escape($work->position_title) ?></h5>
                            <p class="text-sm text-gray-600 dark:text-gray-300"><?= escape($work->department_agency) ?></p>
                            <div class="flex justify-between mt-2 text-xs text-gray-500">
                                <span><?= escape($work->date_from) ?> to <?= escape($work->date_to) ?></span>
                                <span class="font-bold">SG <?= escape($work->salary_grade) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Others Tab -->
        <div class="hidden p-4 rounded-lg bg-white dark:bg-gray-800" id="others" role="tabpanel" aria-labelledby="others-tab">
            <div class="space-y-8">
                <div>
                    <h4 class="text-sm font-bold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider">Other Identifications</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="p-2 bg-gray-50 dark:bg-gray-700 rounded border border-gray-100 dark:border-gray-600">
                            <dt class="text-[10px] text-gray-500 uppercase">Agency Employee No</dt>
                            <dd class="text-xs font-bold text-gray-900 dark:text-white"><?= escape($pds->agency_employee_no ?? 'N/A') ?></dd>
                        </div>
                        <div class="p-2 bg-gray-50 dark:bg-gray-700 rounded border border-gray-100 dark:border-gray-600">
                            <dt class="text-[10px] text-gray-500 uppercase">GSIS</dt>
                            <dd class="text-xs font-bold text-gray-900 dark:text-white"><?= escape($pds->gsis ?? 'N/A') ?></dd>
                        </div>
                        <div class="p-2 bg-gray-50 dark:bg-gray-700 rounded border border-gray-100 dark:border-gray-600">
                            <dt class="text-[10px] text-gray-500 uppercase">PAG-IBIG</dt>
                            <dd class="text-xs font-bold text-gray-900 dark:text-white"><?= escape($pds->pagibig ?? 'N/A') ?></dd>
                        </div>
                        <div class="p-2 bg-gray-50 dark:bg-gray-700 rounded border border-gray-100 dark:border-gray-600">
                            <dt class="text-[10px] text-gray-500 uppercase">PHILHEALTH</dt>
                            <dd class="text-xs font-bold text-gray-900 dark:text-white"><?= escape($pds->philhealth ?? 'N/A') ?></dd>
                        </div>
                        <div class="p-2 bg-gray-50 dark:bg-gray-700 rounded border border-gray-100 dark:border-gray-600">
                            <dt class="text-[10px] text-gray-500 uppercase">SSS</dt>
                            <dd class="text-xs font-bold text-gray-900 dark:text-white"><?= escape($pds->sss ?? 'N/A') ?></dd>
                        </div>
                        <div class="p-2 bg-gray-50 dark:bg-gray-700 rounded border border-gray-100 dark:border-gray-600">
                            <dt class="text-[10px] text-gray-500 uppercase">TIN</dt>
                            <dd class="text-xs font-bold text-gray-900 dark:text-white"><?= escape($pds->tin ?? 'N/A') ?></dd>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-bold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider">Civil Service Eligibility</h4>
                        <?php if (empty($civil_services)): ?>
                            <p class="text-sm text-gray-500 italic">No eligibilities listed.</p>
                        <?php else: ?>
                            <ul class="space-y-3">
                                <?php foreach($civil_services as $cs): ?>
                                    <li class="p-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-100 dark:border-gray-600">
                                        <p class="font-bold text-sm text-gray-900 dark:text-white"><?= escape($cs->career_service) ?></p>
                                        <div class="text-xs text-gray-500 mt-1 flex justify-between">
                                            <span>Rating: <?= escape($cs->rating ?? 'N/A') ?></span>
                                            <span>Date: <?= escape($cs->date_of_examination ?? 'N/A') ?></span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-primary-600 dark:text-primary-400 mb-4 uppercase tracking-wider">Seminars/Training (L&D)</h4>
                        <?php if (empty($learning_developments)): ?>
                            <p class="text-sm text-gray-500 italic">No trainings listed.</p>
                        <?php else: ?>
                            <ul class="space-y-3 max-h-64 overflow-y-auto pr-2">
                                <?php foreach($learning_developments as $ld): ?>
                                    <li class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded border border-blue-100 dark:border-blue-800/50">
                                        <p class="font-bold text-sm text-blue-900 dark:text-blue-100"><?= escape($ld->title) ?></p>
                                        <div class="text-xs text-blue-700 dark:text-blue-300 mt-1 flex justify-between">
                                            <span><?= escape($ld->hours) ?> Hrs (<?= escape($ld->type_of_ld) ?>)</span>
                                            <span><?= escape($ld->date_from) ?></span>
                                        </div>
                                        <?php if(!empty($ld->conducted_by)): ?>
                                            <p class="text-[10px] text-blue-600 dark:text-blue-400 mt-1 truncate">By: <?= escape($ld->conducted_by) ?></p>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700 text-center">
                <a href="<?= url('employees/print-pds/'.$employee->id) ?>" target="_blank" class="inline-flex items-center text-sm font-bold text-primary-600 hover:underline">
                    <i class="fa-solid fa-file-pdf mr-2"></i> View Full CSC Form 212 (Printable)
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize Flowbite Tabs manually for dynamically loaded content
    if (window.Tabs) {
        const tabElements = [
            { id: 'personal', triggerEl: document.querySelector('#personal-tab'), targetEl: document.querySelector('#personal') },
            { id: 'family', triggerEl: document.querySelector('#family-tab'), targetEl: document.querySelector('#family') },
            { id: 'education', triggerEl: document.querySelector('#education-tab'), targetEl: document.querySelector('#education') },
            { id: 'work', triggerEl: document.querySelector('#work-tab'), targetEl: document.querySelector('#work') },
            { id: 'others', triggerEl: document.querySelector('#others-tab'), targetEl: document.querySelector('#others') }
        ];
        const options = {
            defaultTabId: 'personal',
            activeClasses: 'text-primary-600 hover:text-primary-600 dark:text-primary-500 dark:hover:text-primary-500 border-primary-600 dark:border-primary-500',
            inactiveClasses: 'text-gray-500 hover:text-gray-600 dark:text-gray-400 border-transparent hover:border-gray-300 dark:border-transparent dark:hover:text-gray-300',
        };
        new Tabs(document.getElementById('pdsTabs'), tabElements, options);
    }
</script>
