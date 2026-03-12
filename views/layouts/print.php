<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? escape($title) . ' - ' : '' ?>Print Report</title>
    
    <!-- Tailwind CSS (CDN for now) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {"50":"#ecfdf5","100":"#d1fae5","200":"#a7f3d0","300":"#6ee7b7","400":"#34d399","500":"#10b981","600":"#059669","700":"#047857","800":"#065f46","900":"#064e3b","950":"#022c22"}
                    }
                },
                fontFamily: {
                    'body': ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'Arial', 'sans-serif'],
                    'sans': ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'Arial', 'sans-serif']
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer utilities {
            .print-only { display: none; }
        }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white; color: black; font-size: 12pt; }
            @page { margin: 1cm; size: auto; }
            table { page-break-inside: auto; }
            tr    { page-break-inside: avoid; page-break-after: auto; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased text-sm">

    <!-- Print Controls (Hidden when printing via @media print) -->
    <div class="no-print bg-gray-800 text-white p-4 flex justify-between items-center shadow-md print:hidden w-full fixed top-0 left-0 z-50">
        <div>
            <h1 class="text-lg font-bold"><i class="fa-solid fa-file-invoice mr-2"></i> Report Viewer</h1>
            <p class="text-xs text-gray-400">Press Print or Download as PDF to save.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.close()" class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded shadow transition">Close</button>
            <button onclick="window.print()" class="bg-primary-600 hover:bg-primary-500 text-white px-4 py-2 rounded shadow font-bold transition">
                <i class="fa-solid fa-print mr-2"></i> Print / Save PDF
            </button>
        </div>
    </div>

    <!-- Main Printable Content Container -->
    <div class="bg-white mx-auto mt-24 mb-10 p-10 shadow-lg print:shadow-none print:mt-0 print:m-0 print:p-0 w-full max-w-5xl h-full border border-gray-200 min-h-[1056px]">
        <!-- Standard Government Header (Optional / Customizable per report) -->
        <div class="text-center mb-8 border-b-2 border-black pb-4 print-only uppercase tracking-wider">
            <h4 class="font-bold text-md">Republic of the Philippines</h4>
            <h2 class="font-bold text-xl">Department of XYZ Server</h2>
            <h5 class="text-sm">Metro Manila</h5>
        </div>
        
        <!-- Inject specific View Content -->
        <?= $content ?>
        
    </div>

    <!-- FontAwesome required for icons if used -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
