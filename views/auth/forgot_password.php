<div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-950 px-4 py-12 font-sans">

    <!-- Card Container -->
    <div class="w-full max-w-sm">

        <!-- App Logo -->
        <div class="flex items-center justify-center gap-3 mb-8">
            <img src="<?= asset('images/farnorth.png') ?>" class="w-12 h-12 rounded object-contain" alt="HR Pro Logo">
            <h1 class="text-5xl font-extrabold text-primary-600 dark:text-primary-500 tracking-tight">HR Pro</h1>
        </div>

        <!-- Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 px-8 py-8">

            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Account Recovery</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Enter your email and we'll send a reset link.</p>

            <?php if (isset($error)): ?>
                <div class="flex items-start gap-3 p-3 mb-5 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 text-sm">
                    <i class="fa-solid fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                    <span><?= escape($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="flex items-start gap-3 p-3 mb-5 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 text-sm">
                    <i class="fa-solid fa-circle-check mt-0.5 flex-shrink-0"></i>
                    <span><?= escape($success) ?></span>
                </div>
                <div class="pt-4 text-center">
                    <a href="<?= url('login') ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                        Return to Sign In
                    </a>
                </div>
            <?php else: ?>

                <form action="<?= url('forgot-password') ?>" method="POST" class="space-y-5">

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fa-regular fa-envelope text-gray-400 text-sm"></i>
                            </div>
                            <input type="email" name="email" id="email"
                                class="block w-full pl-9 pr-4 py-2.5 text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors placeholder-gray-400"
                                placeholder="name@hospital.gov.ph" required autofocus>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-4 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded-lg transition-colors shadow-sm">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        Send Recovery Link
                    </button>

                    <!-- Back to Login -->
                    <div class="pt-4 text-center border-t border-gray-100 dark:border-gray-700">
                        <a href="<?= url('login') ?>" class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                             <i class="fa-solid fa-arrow-left mr-1 text-xs"></i> Remember your password? Sign in
                        </a>
                    </div>

                </form>

            <?php endif; ?>
        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-gray-400 dark:text-gray-600 mt-8 uppercase tracking-wider">
            Secured System &copy; <?= date('Y') ?>
        </p>
    </div>
</div>
