<?php
$today = date('F d, Y');

$departments = [
    ['id' => 'all',         'name' => 'All Departments',   'count' => 24],
    ['id' => 'mayors',      'name' => "Mayor's Office",     'count' => 3],
    ['id' => 'accounting',  'name' => 'Accounting Office',  'count' => 2],
    ['id' => 'budget',      'name' => 'Budget Office',      'count' => 1],
    ['id' => 'engineering', 'name' => 'Engineering Office', 'count' => 5],
    ['id' => 'gso',         'name' => 'General Services',   'count' => 4],
    ['id' => 'health',      'name' => 'Health Office',      'count' => 3],
    ['id' => 'hrm',         'name' => 'HRM Office',         'count' => 1],
    ['id' => 'mpdo',        'name' => 'MPDO',               'count' => 2],
    ['id' => 'mswd',        'name' => 'MSWD',               'count' => 2],
    ['id' => 'treasury',    'name' => 'Treasury Office',    'count' => 1],
    ['id' => 'tourism',     'name' => 'Tourism Office',     'count' => 0],
    ['id' => 'rhu',         'name' => 'Rural Health Unit',  'count' => 3],
    ['id' => 'sb',          'name' => 'Sangguniang Bayan',  'count' => 2],
    ['id' => 'civil',       'name' => 'Civil Registry',     'count' => 1],
];

$requests = [
    ['id'=>'PR-2025-001','dept_id'=>'engineering','dept'=>'Engineering Office','requester'=>'Juan Dela Cruz','date'=>'2025-06-01','status'=>'pending','purpose'=>'Office supplies for Q2','items'=>[['unit'=>'Ream','qty'=>10,'name'=>'Bond Paper A4','desc'=>'Short white 80gsm'],['unit'=>'Piece','qty'=>5,'name'=>'Ballpen','desc'=>'Black ink, fine tip']]],
    ['id'=>'PR-2025-002','dept_id'=>'health','dept'=>'Health Office','requester'=>'Maria Santos','date'=>'2025-06-02','status'=>'approved','purpose'=>'Medical supplies replenishment','items'=>[['unit'=>'Bottle','qty'=>20,'name'=>'Alcohol 70%','desc'=>'500ml per bottle'],['unit'=>'Box','qty'=>3,'name'=>'Disposable Gloves','desc'=>'Medium size, latex-free']]],
    ['id'=>'PR-2025-003','dept_id'=>'gso','dept'=>'General Services','requester'=>'Pedro Reyes','date'=>'2025-06-02','status'=>'rejected','purpose'=>'Maintenance materials','items'=>[['unit'=>'Gallon','qty'=>4,'name'=>'Paint White','desc'=>'Semi-gloss, exterior']]],
    ['id'=>'PR-2025-004','dept_id'=>'mswd','dept'=>'MSWD','requester'=>'Ana Gomez','date'=>'2025-06-03','status'=>'pending','purpose'=>'Relief goods packaging','items'=>[['unit'=>'Pack','qty'=>50,'name'=>'Rice Sack','desc'=>'25kg capacity'],['unit'=>'Roll','qty'=>10,'name'=>'Packaging Tape','desc'=>'2 inch wide, heavy duty']]],
    ['id'=>'PR-2025-005','dept_id'=>'mayors','dept'=>"Mayor's Office",'requester'=>'Carlo Bautista','date'=>'2025-06-03','status'=>'approved','purpose'=>'Event preparation materials','items'=>[['unit'=>'Piece','qty'=>100,'name'=>'Tarpaulin Print','desc'=>'3x8 ft, full color']]],
    ['id'=>'PR-2025-006','dept_id'=>'accounting','dept'=>'Accounting Office','requester'=>'Liza Mendoza','date'=>'2025-06-04','status'=>'pending','purpose'=>'Monthly office supplies','items'=>[['unit'=>'Piece','qty'=>10,'name'=>'Folder Long','desc'=>'Brown, legal size'],['unit'=>'Ream','qty'=>5,'name'=>'Bond Paper Long','desc'=>'Legal size 80gsm']]],
    ['id'=>'PR-2025-007','dept_id'=>'rhu','dept'=>'Rural Health Unit','requester'=>'Dr. Jose Luna','date'=>'2025-06-04','status'=>'pending','purpose'=>'RHU monthly supply','items'=>[['unit'=>'Bottle','qty'=>30,'name'=>'Betadine','desc'=>'60ml antiseptic'],['unit'=>'Box','qty'=>10,'name'=>'Surgical Mask','desc'=>'50pcs per box, 3-ply']]],
    ['id'=>'PR-2025-008','dept_id'=>'engineering','dept'=>'Engineering Office','requester'=>'Mark Torres','date'=>'2025-06-05','status'=>'pending','purpose'=>'Road repair materials','items'=>[['unit'=>'Bag','qty'=>200,'name'=>'Portland Cement','desc'=>'40kg per bag'],['unit'=>'Cubic Meter','qty'=>5,'name'=>'Sand','desc'=>'Washed, fine aggregate']]],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Alaminos Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="assets/css/dashboard.css">

</head>
<body>

<!-- ── TOPBAR ── -->
<header class="topbar">
    <div class="topbar-left">
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
            <span></span><span></span><span></span>
        </button>
        <div class="topbar-brand">
            <div class="logo-placeholder">
                <img src="assets/img/logoalaminos.jpg" alt="Municipality of Alaminos Logo">
            </div>
            <div class="brand-text">
                <span class="brand-title">Municipality of Alaminos</span>
                <span class="brand-sub">Admin Management System</span>
            </div>
        </div>
    </div>
    <div class="topbar-right">
        <span class="topbar-date"><?= $today ?></span>
        <div class="admin-badge">
            <div class="admin-avatar">AD</div>
            <span>Administrator</span>
        </div>
    </div>
</header>

<div class="layout" id="layout">

    <!-- ── SIDEBAR ── -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-section-label">Main Menu</div>

        <nav class="sidebar-nav">

            <!-- Purchase Request (active page) -->
            <div class="sidebar-parent active expanded" data-parent="pr">
                <div class="sidebar-parent-left">
                    <div class="sidebar-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11H5a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2h-4"/><polyline points="9 14 12 17 15 14"/><line x1="12" y1="3" x2="12" y2="17"/></svg>
                    </div>
                    Purchase Request
                </div>
                <div class="sidebar-parent-right">
                    <span class="sidebar-count count-all">24</span>
                    <svg class="chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>

            <div class="sidebar-submenu open" data-submenu="pr">
                <div class="sidebar-section-label sub-label">By Department</div>
                <?php foreach ($departments as $dept): ?>
                    <div class="sidebar-item sidebar-child <?= $dept['id'] === 'all' ? 'active' : '' ?>"
                         data-dept="<?= $dept['id'] ?>">
                        <span><?= htmlspecialchars($dept['name']) ?></span>
                        <?php if ($dept['count'] > 0): ?>
                            <span class="sidebar-count <?= $dept['id'] === 'all' ? 'count-all' : 'count-dept' ?>"><?= $dept['count'] ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Inventory link → goes to inventory.php -->
            <a class="sidebar-nav-link" href="inventory.php">
                <div class="sidebar-parent-left">
                    <div class="sidebar-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    Inventory
                </div>
            </a>

        </nav>
    </aside>

    <!-- ── MAIN CONTENT ── -->
    <main class="main-content">

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="scard scard-total">
                <div class="scard-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Total Requests</span>
                    <span class="scard-value" id="prTotal">0</span>
                </div>
            </div>
            <div class="scard scard-pending">
                <div class="scard-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Pending</span>
                    <span class="scard-value" id="prPending">0</span>
                </div>
            </div>
            <div class="scard scard-approved">
                <div class="scard-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Approved</span>
                    <span class="scard-value" id="prApproved">0</span>
                </div>
            </div>
            <div class="scard scard-rejected">
                <div class="scard-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Rejected</span>
                    <span class="scard-value" id="prRejected">0</span>
                </div>
            </div>
        </div>

        <!-- Table Topbar -->
        <div class="table-topbar">
            <div class="table-topbar-left">
                <h2 class="table-heading" id="prHeading">All Departments</h2>
                <span class="table-subcount" id="prSubcount"></span>
            </div>
            <div class="table-topbar-right">
                <div class="search-wrap">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" class="search-input" id="prSearch" placeholder="Search PR No, requester...">
                </div>
                <select class="status-filter" id="prStatusFilter">
                    <option value="all">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-scroll">
                <table class="requests-table">
                    <thead>
                        <tr>
                            <th>PR No.</th>
                            <th>Department</th>
                            <th>Requested By</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="prTbody"></tbody>
                </table>
            </div>
            <div class="table-empty" id="prEmpty" style="display:none;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <p>No requests found.</p>
            </div>
        </div>

    </main>
</div>

<!-- ── PR EDIT MODAL ── -->
<div class="modal-overlay" id="prModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <h3 class="modal-title" id="modalPRID">PR-2025-001</h3>
                <span class="status-badge" id="modalStatusBadge">Pending</span>
            </div>
            <button class="modal-close" id="modalClose">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="modal-meta-grid">
                <div class="modal-meta-item"><span class="meta-label">Department</span><span class="meta-value" id="metaDept">—</span></div>
                <div class="modal-meta-item"><span class="meta-label">Requested By</span><span class="meta-value" id="metaRequester">—</span></div>
                <div class="modal-meta-item"><span class="meta-label">Date Filed</span><span class="meta-value" id="metaDate">—</span></div>
                <div class="modal-meta-item"><span class="meta-label">Purpose</span><span class="meta-value" id="metaPurpose">—</span></div>
            </div>
            <div class="modal-items-label">Requested Items</div>
            <div class="modal-table-wrap">
                <table class="modal-items-table">
                    <thead>
                        <tr><th>#</th><th>Unit</th><th>Qty</th><th>Item Name</th><th>Description</th></tr>
                    </thead>
                    <tbody id="modalItemsBody"></tbody>
                </table>
            </div>
            <div class="modal-status-change">
                <div class="modal-status-change-label">Change Status</div>
                <div class="modal-status-buttons" id="modalStatusButtons"></div>
            </div>
            <div class="modal-remarks-wrap">
                <label class="remarks-label" for="modalRemarks">Remarks / Notes</label>
                <textarea class="remarks-textarea" id="modalRemarks" placeholder="Add notes..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-secondary" id="modalCancel">Cancel</button>
            <button class="btn-modal-save" id="modalSave">Save Changes</button>
        </div>
    </div>
</div>

<!-- ── CONFIRM DIALOG ── -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-dialog">
        <div class="confirm-header">
            <div class="confirm-icon icon-reject">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
            </div>
            <div class="confirm-text">
                <h4 id="confirmTitle">Confirm Action</h4>
                <p id="confirmMessage">Are you sure?</p>
            </div>
        </div>
        <div class="confirm-footer">
            <button class="btn-confirm-cancel" id="confirmCancel">Cancel</button>
            <button class="btn-confirm-action action-reject" id="confirmOk">Confirm</button>
        </div>
    </div>
</div>

<div id="toast"></div>

<!-- Boot data -->
<script>
window.__BOOT__ = {
    requests:    <?= json_encode($requests) ?>,
    departments: <?= json_encode($departments) ?>
};
</script>
<script src="js/dashboard.js"></script>
</body>
</html>