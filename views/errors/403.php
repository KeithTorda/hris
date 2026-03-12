<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden - <?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen dark:bg-gray-900">
    <div class="text-center">
        <h1 class="text-9xl font-black text-gray-200 dark:text-gray-700">403</h1>
        <p class="text-2xl font-bold tracking-tight text-gray-900 sm:text-4xl dark:text-white mb-2">Access Denied</p>
        <p class="mt-4 text-gray-500 mb-6 dark:text-gray-400">You do not have the necessary permissions to view this page.</p>
        <a href="<?= URL_ROOT ?>/dashboard" class="px-5 py-2.5 text-sm font-medium text-white bg-primary-600 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 rounded-lg text-center dark:focus:ring-primary-900">Return Home</a>
    </div>
</body>
</html>
