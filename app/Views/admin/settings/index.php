<?php 
$hide_nav = true;
include VIEWS_PATH . '/partials/header.php'; 
?>

<div class="flex min-h-screen bg-[#f8fafc]">
    <!-- Admin Sidebar -->
    <?php include VIEWS_PATH . '/partials/admin_sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-slate-50/50">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-1">System Settings</h1>
                    <p class="text-slate-500 font-medium text-sm">Configure platform-wide variables, contact information, and security defaults.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button form="settingsForm" type="submit" class="bg-blue-600 px-6 py-2.5 rounded-xl font-bold text-white shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all flex items-center space-x-2 text-sm whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Save Changes</span>
                    </button>
                </div>
            </div>

            <!-- Settings Form -->
            <form id="settingsForm" action="<?php echo url('admin/settings'); ?>" method="POST" class="space-y-8">
                <input type="hidden" name="_method" value="PUT">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-1">
                        <h3 class="text-lg font-bold text-slate-900 mb-1">General Configuration</h3>
                        <p class="text-sm text-slate-500">Core settings that affect the entire platform visibility and branding.</p>
                    </div>
                    <div class="lg:col-span-2 space-y-6 bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Platform Name</label>
                            <input type="text" name="site_name" value="Crystal Care Support Initiative" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Support Email</label>
                            <input type="email" name="contact_email" value="support@ccsi.org" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-1">
                        <h3 class="text-lg font-bold text-slate-900 mb-1">Payment Defaults</h3>
                        <p class="text-sm text-slate-500">Default currency and transaction handling settings.</p>
                    </div>
                    <div class="lg:col-span-2 space-y-6 bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700">Primary Currency</label>
                                <select name="currency" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                                    <option value="NGN" selected>Nigerian Naira (₦)</option>
                                    <option value="USD">US Dollar ($)</option>
                                    <option value="GBP">British Pound (£)</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700">Maintenance Mode</label>
                                <select name="maintenance_mode" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                                    <option value="0" selected>Disabled (Live)</option>
                                    <option value="1">Enabled (Down for Maintenance)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
