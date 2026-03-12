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

            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Set New Password</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Create a strong, unique password.</p>

            <?php if (isset($error)): ?>
                <div class="flex items-start gap-3 p-3 mb-5 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 text-sm">
                    <i class="fa-solid fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                    <div>
                        <span><?= escape($error) ?></span>
                        <?php if (str_contains(strtolower($error), 'invalid') || str_contains(strtolower($error), 'expired')): ?>
                            <div class="mt-2">
                                <a href="<?= url('forgot-password') ?>" class="font-bold underline">Request new link</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>

                <form action="<?= url('reset-password') ?>" method="POST" class="space-y-5">
                    <input type="hidden" name="token" value="<?= escape($_GET['token'] ?? '') ?>">
                    <input type="hidden" name="email" value="<?= escape($_GET['email'] ?? '') ?>">

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">New Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400 text-sm"></i>
                            </div>
                            <input type="password" name="password" id="password"
                                class="block w-full pl-9 pr-10 py-2.5 text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors placeholder-gray-400"
                                placeholder="Min. 8 characters" required minlength="8" autofocus>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirm" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400 text-sm"></i>
                            </div>
                            <input type="password" name="password_confirm" id="password_confirm"
                                class="block w-full pl-9 pr-4 py-2.5 text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors placeholder-gray-400"
                                placeholder="Re-enter new password" required minlength="8">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-4 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded-lg transition-colors shadow-sm">
                        <i class="fa-solid fa-shield-halved text-xs"></i>
                        Update Password
                    </button>

                    <!-- Back link -->
                    <div class="pt-4 text-center border-t border-gray-100 dark:border-gray-700">
                        <a href="<?= url('login') ?>" class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                             <i class="fa-solid fa-arrow-left mr-1 text-xs"></i> Back to Sign In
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
