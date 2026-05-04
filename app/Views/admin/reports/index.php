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
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-1">Donations & Reports</h1>
                    <p class="text-slate-500 font-medium text-sm">Review transaction histories, issue refunds, and generate financial reports.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="<?php echo url('admin/reports/export'); ?>" class="bg-slate-900 px-5 py-2.5 rounded-xl font-bold text-white shadow-lg hover:bg-slate-800 transition-all flex items-center space-x-2 text-sm whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>

            <!-- Donations Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Transaction ID</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Amount</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Type</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Date</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Receipt</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (empty($donations)): ?>
                            <tr>
                                <td colspan="6" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-12 h-12 mb-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <p class="font-bold text-lg text-slate-500 mb-1">No donations found</p>
                                        <p class="text-sm">There are no financial transactions recorded yet.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($donations as $donation): ?>
                                <?php 
                                    $statusClass = 'bg-slate-100 text-slate-700';
                                    if ($donation->status === 'completed') {
                                        $statusClass = 'bg-emerald-100 text-emerald-700';
                                    } elseif ($donation->status === 'pending') {
                                        $statusClass = 'bg-amber-100 text-amber-700';
                                    } elseif ($donation->status === 'failed') {
                                        $statusClass = 'bg-rose-100 text-rose-700';
                                    } elseif ($donation->status === 'refunded') {
                                        $statusClass = 'bg-slate-100 text-slate-700';
                                    }
                                ?>
                                <tr class="hover:bg-slate-50/50 transition-colors cursor-pointer donation-row" data-id="<?php echo $donation->id; ?>">
                                    <td class="py-4 px-6">
                                        <span class="font-bold text-slate-900 text-sm font-mono">
                                            <?php echo htmlspecialchars($donation->transaction_id ?? 'TXN-' . str_pad($donation->id, 5, '0', STR_PAD_LEFT)); ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="font-black text-slate-900">
                                            <?php echo htmlspecialchars($donation->currency ?? 'NGN'); ?> <?php echo number_format($donation->amount, 2); ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-500 font-medium capitalize"><?php echo htmlspecialchars($donation->donation_type ?? 'one-time'); ?></span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold capitalize <?php echo $statusClass; ?>">
                                            <?php echo htmlspecialchars($donation->status ?? 'pending'); ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-500 font-medium whitespace-nowrap"><?php echo date('M d, Y', strtotime($donation->created_at)); ?></span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <?php if ($donation->status === 'completed'): ?>
                                        <button class="text-slate-400 hover:text-blue-600 transition-colors p-2" title="Download Receipt">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>

<!-- Transaction Details Modal -->
<div id="detailsModal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl">
                <!-- Modal Header -->
                <div class="bg-slate-50 px-8 py-6 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Transaction Details</h3>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1" id="modalTxnId">TXN-00000</p>
                    </div>
                    <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="px-8 py-8 space-y-8">
                    <!-- Status & Amount -->
                    <div class="flex justify-between items-center">
                        <div class="text-3xl font-black text-slate-900" id="modalAmount">₦0.00</div>
                        <div id="modalStatusBadge" class="px-3 py-1 rounded-lg text-xs font-black uppercase tracking-widest">Completed</div>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-2 gap-8">
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Donor Name</p>
                            <p class="font-bold text-slate-900" id="modalDonorName">-</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Payment Method</p>
                            <p class="font-bold text-slate-900" id="modalPaymentMethod">-</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Email Address</p>
                            <p class="font-bold text-slate-900" id="modalDonorEmail">-</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Phone Number</p>
                            <p class="font-bold text-slate-900" id="modalDonorPhone">-</p>
                        </div>
                    </div>

                    <!-- Date info -->
                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-500 font-bold">Transaction Date</span>
                            <span class="text-slate-900 font-black" id="modalDate">-</span>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="bg-slate-50 px-8 py-6 border-t border-slate-100 flex justify-end">
                    <button onclick="closeModal()" class="bg-slate-900 px-8 py-3 rounded-2xl font-black text-white shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all transform hover:-translate-y-1 text-sm">Close Window</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    console.log('Transaction details script initialized');

    function openModal() {
        const modal = document.getElementById('detailsModal');
        if (modal) {
            modal.classList.remove('hidden');
            console.log('Modal opened');
        } else {
            console.error('Modal element not found');
        }
    }

    function closeModal() {
        const modal = document.getElementById('detailsModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    // Close modal when clicking on the backdrop
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('detailsModal');
        if (e.target.classList.contains('bg-slate-900/60')) {
            closeModal();
        }
    });

    document.querySelectorAll('.donation-row').forEach(row => {
        row.addEventListener('click', async function(e) {
            console.log('Row clicked:', this.getAttribute('data-id'));
            
            // Don't trigger if clicking the receipt button specifically
            if (e.target.closest('button')) {
                console.log('Click ignored (button inside row clicked)');
                return;
            }

            const id = this.getAttribute('data-id');
            if (!id) {
                console.error('No ID found on clicked row');
                return;
            }

            openModal();

            // Reset modal state
            document.getElementById('modalAmount').textContent = 'Loading...';
            document.getElementById('modalTxnId').textContent = 'Fetching details...';

            try {
                const apiUrl = `<?php echo url('api/admin/donations'); ?>/${id}`;
                console.log('Fetching from:', apiUrl);
                
                const response = await fetch(apiUrl);
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                console.log('Data received:', data);

                document.getElementById('modalTxnId').textContent = data.transaction_id || `TXN-${data.id.toString().padStart(5, '0')}`;
                document.getElementById('modalAmount').textContent = data.formatted_amount;
                document.getElementById('modalDonorName').textContent = data.donor_name;
                document.getElementById('modalDonorEmail').textContent = data.donor_email;
                document.getElementById('modalDonorPhone').textContent = data.donor_phone;
                document.getElementById('modalPaymentMethod').textContent = (data.payment_method || 'Direct Transfer').toUpperCase();
                document.getElementById('modalDate').textContent = data.formatted_date;

                const statusBadge = document.getElementById('modalStatusBadge');
                statusBadge.textContent = data.status;
                statusBadge.className = 'px-3 py-1 rounded-lg text-xs font-black uppercase tracking-widest ';
                
                if (data.status === 'completed') statusBadge.classList.add('bg-emerald-100', 'text-emerald-700');
                else if (data.status === 'pending') statusBadge.classList.add('bg-amber-100', 'text-amber-700');
                else statusBadge.classList.add('bg-rose-100', 'text-rose-700');

            } catch (error) {
                console.error('Error fetching details:', error);
                document.getElementById('modalAmount').textContent = 'Error loading data';
            }
        });
    });
</script>
