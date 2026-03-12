<div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-950 px-4 py-12 font-sans">

    <!-- Register Card -->
    <div class="w-full max-w-sm">

        <!-- App Logo -->
        <div class="flex items-center justify-center gap-3 mb-8">
            <img src="<?= asset('images/farnorth.png') ?>" class="w-12 h-12 rounded object-contain" alt="HR Pro Logo">
            <h1 class="text-5xl font-extrabold text-primary-600 dark:text-primary-500 tracking-tight">HR Pro</h1>
        </div>

        <!-- Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 px-8 py-8">

            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Create Account</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Your request will be reviewed by an administrator.</p>

            <?php if (isset($error)): ?>
                <div class="flex items-start gap-3 p-3 mb-5 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 text-sm">
                    <i class="fa-solid fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                    <span><?= escape($error) ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= url('register') ?>" method="POST" class="space-y-5">

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="fa-regular fa-envelope text-gray-400 text-sm"></i>
                        </div>
                        <input type="email" name="email" id="email"
                            class="block w-full pl-9 pr-4 py-2.5 text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors placeholder-gray-400"
                            placeholder="name@hospital.gov.ph" required autofocus
                            value="<?= isset($_POST['email']) ? escape($_POST['email']) : '' ?>">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400 text-sm"></i>
                        </div>
                        <input type="password" name="password" id="password"
                            class="block w-full pl-9 pr-10 py-2.5 text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors placeholder-gray-400"
                            placeholder="Min. 8 characters" required minlength="8">
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <i class="fa-regular fa-eye text-sm" id="toggleIcon"></i>
                        </button>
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
                            placeholder="Re-enter password" required minlength="8">
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-start gap-2.5 pt-1">
                    <input id="terms" type="checkbox"
                        class="mt-0.5 w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 bg-gray-50 dark:bg-gray-700 cursor-pointer flex-shrink-0" required>
                    <label for="terms" class="text-sm text-gray-600 dark:text-gray-400 cursor-pointer leading-snug">
                        I agree to the
                        <a href="#" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Data Privacy Notice</a>
                        and
                        <a href="#" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Terms of Service</a>.
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 py-2.5 px-4 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded-lg transition-colors shadow-sm mt-2">
                    <i class="fa-solid fa-user-plus"></i>
                    Submit Enrollment Request
                </button>

            </form>
        </div>

        <!-- Login Link -->
        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
            Already have an account?
            <a href="<?= url('login') ?>" class="font-semibold text-blue-600 dark:text-blue-400 hover:underline">Sign in here</a>
        </p>

        <!-- Footer -->
        <p class="text-center text-xs text-gray-400 dark:text-gray-600 mt-4 uppercase tracking-wider">
            Secured System &copy; <?= date('Y') ?>
        </p>
    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});
</script>
