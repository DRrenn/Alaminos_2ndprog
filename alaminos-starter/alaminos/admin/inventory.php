<?php
$today = date('F d, Y');

$inventory_classes = [
    ['id' => 'office',       'name' => 'Office Supplies',       'icon' => '📎'],
    ['id' => 'medical',      'name' => 'Medical Supplies',      'icon' => '⚕'],
    ['id' => 'construction', 'name' => 'Construction Materials','icon' => '🔨'],
    ['id' => 'cleaning',     'name' => 'Cleaning Supplies',     'icon' => '🧴'],
];

$inventory_items = [
    ['id'=>'INV-001','class_id'=>'office',       'name'=>'Bond Paper A4',    'unit'=>'Ream',  'stock'=>120,'price'=>180.00],
    ['id'=>'INV-002','class_id'=>'office',       'name'=>'Ballpen Black',    'unit'=>'Piece', 'stock'=>500,'price'=>8.50],
    ['id'=>'INV-003','class_id'=>'office',       'name'=>'Folder Long',      'unit'=>'Piece', 'stock'=>200,'price'=>12.00],
    ['id'=>'INV-004','class_id'=>'medical',      'name'=>'Alcohol 70%',      'unit'=>'Bottle','stock'=>80, 'price'=>65.00],
    ['id'=>'INV-005','class_id'=>'medical',      'name'=>'Disposable Gloves','unit'=>'Box',   'stock'=>40, 'price'=>250.00],
    ['id'=>'INV-006','class_id'=>'construction', 'name'=>'Portland Cement',  'unit'=>'Bag',   'stock'=>300,'price'=>275.00],
    ['id'=>'INV-007','class_id'=>'construction', 'name'=>'Paint White',      'unit'=>'Gallon','stock'=>25, 'price'=>620.00],
    ['id'=>'INV-008','class_id'=>'cleaning',     'name'=>'Packaging Tape',   'unit'=>'Roll',  'stock'=>60, 'price'=>45.00],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory – Alaminos Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/inventory.css">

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

            <!-- Purchase Request link → goes to dashboard.php -->
            <a class="sidebar-nav-link" href="index.php">
                <div class="sidebar-parent-left">
                    <div class="sidebar-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11H5a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2h-4"/><polyline points="9 14 12 17 15 14"/><line x1="12" y1="3" x2="12" y2="17"/></svg>
                    </div>
                    Purchase Request
                </div>
            </a>

            <!-- Inventory (active page) -->
            <div class="sidebar-parent active expanded" data-parent="inv">
                <div class="sidebar-parent-left">
                    <div class="sidebar-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    Inventory
                </div>
                <div class="sidebar-parent-right">
                    <span class="sidebar-count count-all" id="invClassCount"><?= count($inventory_classes) ?></span>
                    <svg class="chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>

            <div class="sidebar-submenu open" data-submenu="inv">
                <div class="sidebar-section-label sub-label">By Class / Type</div>
                <div class="sidebar-item sidebar-child active" data-class="all">
                    <span>All Classes</span>
                    <span class="sidebar-count count-all"><?= count($inventory_classes) ?></span>
                </div>
                <div id="invSidebarList">
                    <?php foreach ($inventory_classes as $cls):
                        $cnt = count(array_filter($inventory_items, fn($i) => $i['class_id'] === $cls['id']));
                    ?>
                        <div class="sidebar-item sidebar-child" data-class="<?= $cls['id'] ?>">
                            <span><?= htmlspecialchars($cls['name']) ?></span>
                            <span class="sidebar-count count-dept"><?= $cnt ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </nav>
    </aside>

    <!-- ── MAIN CONTENT ── -->
    <main class="main-content">

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="scard scard-total">
                <div class="scard-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Total Classes</span>
                    <span class="scard-value" id="invTotalClasses">0</span>
                </div>
            </div>
            <div class="scard scard-approved">
                <div class="scard-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Total Items</span>
                    <span class="scard-value" id="invTotalItems">0</span>
                </div>
            </div>
            <div class="scard scard-pending">
                <div class="scard-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Low Stock (&lt;30)</span>
                    <span class="scard-value" id="invLowStock">0</span>
                </div>
            </div>
            <div class="scard scard-rejected">
                <div class="scard-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="scard-info">
                    <span class="scard-label">Inventory Value</span>
                    <span class="scard-value" id="invTotalValue">₱0</span>
                </div>
            </div>
        </div>

        <!-- Table Topbar -->
        <div class="table-topbar">
            <div class="table-topbar-left">
                <h2 class="table-heading" id="invHeading">All Classes</h2>
                <span class="table-subcount" id="invSubcount"></span>
            </div>
            <div class="table-topbar-right">
                <div class="search-wrap">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" class="search-input" id="invSearch" placeholder="Search items...">
                </div>
                <button class="btn-add-class" id="btnAddClass">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Class
                </button>
                <button class="btn-add-item" id="btnAddItem">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Item
                </button>
            </div>
        </div>

        <!-- Class Chips -->
        <div class="class-chips" id="classChips"></div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-scroll">
                <table class="requests-table inv-table">
                    <thead>
                        <tr>
                            <th>Item ID</th>
                            <th>Item Name</th>
                            <th>Class</th>
                            <th>Unit Size</th>
                            <th>Stock</th>
                            <th>Unit Price</th>
                            <th>Total Value</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="invTbody"></tbody>
                </table>
            </div>
            <div class="table-empty" id="invEmpty" style="display:none;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                <p>No items in this class. Click "Add Item" to create one.</p>
            </div>
        </div>

    </main>
</div>

<!-- ── INVENTORY CLASS MODAL ── -->
<div class="modal-overlay" id="classModal">
    <div class="modal modal-sm">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <h3 class="modal-title" id="classModalTitle">Add Class</h3>
            </div>
            <button class="modal-close" data-close-modal="classModal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="form-field">
                <label class="remarks-label">Class / Type Name</label>
                <input type="text" class="modal-cell-input" id="classNameInput" placeholder="e.g. Electrical Supplies">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-secondary" data-close-modal="classModal">Cancel</button>
            <button class="btn-modal-save" id="classSave">Save Class</button>
        </div>
    </div>
</div>

<!-- ── INVENTORY ITEM MODAL ── -->
<div class="modal-overlay" id="itemModal">
    <div class="modal modal-md">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <h3 class="modal-title" id="itemModalTitle">Add Item</h3>
            </div>
            <button class="modal-close" data-close-modal="itemModal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="form-grid">
                <div class="form-field">
                    <label class="remarks-label">Item Name</label>
                    <input type="text" class="modal-cell-input" id="itemName" placeholder="e.g. Bond Paper A4">
                </div>
                <div class="form-field">
                    <label class="remarks-label">Class / Type</label>
                    <select class="status-filter form-select" id="itemClass"></select>
                </div>
                <div class="form-field">
                    <label class="remarks-label">Unit Size</label>
                    <select class="status-filter form-select" id="itemUnit">
                        <option value="Piece">Piece</option>
                        <option value="Ream">Ream</option>
                        <option value="Box">Box</option>
                        <option value="Pack">Pack</option>
                        <option value="Bottle">Bottle</option>
                        <option value="Gallon">Gallon</option>
                        <option value="Roll">Roll</option>
                        <option value="Bag">Bag</option>
                        <option value="Sack">Sack</option>
                        <option value="Cubic Meter">Cubic Meter</option>
                        <option value="Meter">Meter</option>
                        <option value="Set">Set</option>
                    </select>
                </div>
                <div class="form-field">
                    <label class="remarks-label">Stock Quantity</label>
                    <input type="number" min="0" class="modal-cell-input" id="itemStock" placeholder="0">
                </div>
                <div class="form-field form-field-full">
                    <label class="remarks-label">Unit Price (₱)</label>
                    <input type="number" min="0" step="0.01" class="modal-cell-input" id="itemPrice" placeholder="0.00">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-secondary" data-close-modal="itemModal">Cancel</button>
            <button class="btn-modal-save" id="itemSave">Save Item</button>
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
    invClasses: <?= json_encode($inventory_classes) ?>,
    invItems:   <?= json_encode($inventory_items) ?>
};
</script>
<script src="js/inventory.js"></script>
</body>
</html>