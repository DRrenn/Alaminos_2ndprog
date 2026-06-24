<?php
$today = date('F d, Y');

$departments = [
    ['id' => 'all',         'name' => 'All Departments',      'count' => 24],
    ['id' => 'mayors',      'name' => "Mayor's Office",        'count' => 3],
    ['id' => 'accounting',  'name' => 'Accounting Office',     'count' => 2],
    ['id' => 'budget',      'name' => 'Budget Office',         'count' => 1],
    ['id' => 'engineering', 'name' => 'Engineering Office',    'count' => 5],
    ['id' => 'gso',         'name' => 'General Services',      'count' => 4],
    ['id' => 'health',       'name' => 'Health Office',         'count' => 3],
    ['id' => 'hrm',         'name' => 'HRM Office',            'count' => 1],
    ['id' => 'mpdo',        'name' => 'MPDO',                  'count' => 2],
    ['id' => 'mswd',        'name' => 'MSWD',                  'count' => 2],
    ['id' => 'treasury',    'name' => 'Treasury Office',       'count' => 1],
    ['id' => 'tourism',     'name' => 'Tourism Office',        'count' => 0],
    ['id' => 'rhu',         'name' => 'Rural Health Unit',     'count' => 3],
    ['id' => 'sb',          'name' => 'Sangguniang Bayan',     'count' => 2],
    ['id' => 'civil',       'name' => 'Civil Registry',        'count' => 1],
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

$inventory_classes = [
    ['id'=>'office',  'name'=>'Office Supplies',     'icon'=>'📎'],
    ['id'=>'medical', 'name'=>'Medical Supplies',    'icon'=>'⚕'],
    ['id'=>'construction','name'=>'Construction Materials','icon'=>'🔨'],
    ['id'=>'cleaning','name'=>'Cleaning Supplies',   'icon'=>'🧴'],
];

$inventory_items = [
    ['id'=>'INV-001','class_id'=>'office','name'=>'Bond Paper A4','unit'=>'Ream','stock'=>120,'price'=>180.00],
    ['id'=>'INV-002','class_id'=>'office','name'=>'Ballpen Black','unit'=>'Piece','stock'=>500,'price'=>8.50],
    ['id'=>'INV-003','class_id'=>'office','name'=>'Folder Long','unit'=>'Piece','stock'=>200,'price'=>12.00],
    ['id'=>'INV-004','class_id'=>'medical','name'=>'Alcohol 70%','unit'=>'Bottle','stock'=>80,'price'=>65.00],
    ['id'=>'INV-005','class_id'=>'medical','name'=>'Disposable Gloves','unit'=>'Box','stock'=>40,'price'=>250.00],
    ['id'=>'INV-006','class_id'=>'construction','name'=>'Portland Cement','unit'=>'Bag','stock'=>300,'price'=>275.00],
    ['id'=>'INV-007','class_id'=>'construction','name'=>'Paint White','unit'=>'Gallon','stock'=>25,'price'=>620.00],
    ['id'=>'INV-008','class_id'=>'cleaning','name'=>'Packaging Tape','unit'=>'Roll','stock'=>60,'price'=>45.00],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – Alaminos Management System</title>
<style>
/* ============================================================
   ALAMINOS – ADMIN DASHBOARD
   Theme: Municipal Red  #C0001E
   ============================================================ */

:root {
    --red-900: #7A0012; --red-800: #9B0017; --red-700: #C0001E;
    --red-600: #D1122E; --red-100: #FDEAED; --red-50:  #FFF5F6;
    --gray-900:#1A1A1A; --gray-800:#2D2D2D; --gray-700:#444;
    --gray-600:#5C5C5C; --gray-500:#717171; --gray-400:#9A9A9A;
    --gray-300:#BEBEBE; --gray-200:#DEDEDE; --gray-100:#F2F2F2;
    --gray-50:#FAFAFA;  --white:#FFFFFF;
    --pending-bg:#FFF8E6;  --pending-txt:#92610A;  --pending-bdr:#F5D48A;
    --approved-bg:#E8F5EE; --approved-txt:#1A6B3A; --approved-bdr:#A3D9B8;
    --rejected-bg:#FDEAED; --rejected-txt:#9B0017; --rejected-bdr:#F7C1C1;
    --topbar-h:64px; --sidebar-w:248px;
    --radius-sm:4px; --radius-md:8px; --radius-lg:12px; --radius-xl:16px;
    --shadow-card:0 2px 12px rgba(0,0,0,.07),0 1px 3px rgba(0,0,0,.04);
    --shadow-focus:0 0 0 3px rgba(192,0,30,.18);
    --transition:all .18s ease;
    --font:'Plus Jakarta Sans',sans-serif;
    --font-display:'Merriweather',serif;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{font-size:16px;-webkit-font-smoothing:antialiased}
body{font-family:var(--font);background:#EFEFEF;color:var(--gray-900);min-height:100vh;overflow-x:hidden}
a{text-decoration:none;color:inherit}
button{font-family:var(--font);cursor:pointer}
.topbar{
    position:fixed;
    top:0;left:0;
    right:0;
    background:var(--red-700);
    border-bottom:3px solid var(--red-900);
    display:flex;align-items:center;
    justify-content:space-between;
    padding:10px 20px 10px 16px;z-index:200;
    box-shadow:0 2px 8px rgba(0,0,0,.2)
}
.topbar-left{display:flex;align-items:center;gap:14px}
.sidebar-toggle{width:36px;height:36px;border:none;background:rgba(255,255,255,.12);border-radius:var(--radius-md);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;flex-shrink:0;transition:background .2s,transform .2s}
.sidebar-toggle:hover{background:rgba(255,255,255,.22)}
.sidebar-toggle:active{transform:scale(.92)}
.sidebar-toggle span{display:block;width:18px;height:2px;background:var(--white);border-radius:2px;transition:transform .28s cubic-bezier(.4,0,.2,1),opacity .2s,width .22s;transform-origin:center}
.layout.sidebar-collapsed .sidebar-toggle span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.layout.sidebar-collapsed .sidebar-toggle span:nth-child(2){opacity:0;width:0}
.layout.sidebar-collapsed .sidebar-toggle span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.topbar-brand{display:flex;align-items:center;gap:12px}
.logo-placeholder{width:60px;height:60px;border-radius:50%;overflow:hidden;border:2px solid rgba(255,255,255,.35);flex-shrink:0}
.logo-placeholder img{width:100%;height:100%;object-fit:cover;display:block}
.brand-text{display:flex;flex-direction:column}
.brand-title{font-family:var(--font-display);font-size:14px;font-weight:700;color:var(--white);line-height:1.2}
.brand-sub{font-size:11px;font-weight:500;color:rgba(255,255,255,.65);letter-spacing:.3px;margin-top:1px}
.topbar-right{display:flex;align-items:center;gap:16px}
.topbar-date{font-size:12px;color:rgba(255,255,255,.7);font-weight:500}
.admin-badge{display:flex;align-items:center;gap:8px;background:rgba(0,0,0,.18);border:1px solid rgba(255,255,255,.18);border-radius:20px;padding:5px 12px 5px 6px}
.admin-avatar{width:28px;height:28px;border-radius:50%;background:var(--white);color:var(--red-700);font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center}
.admin-badge span{font-size:12px;font-weight:600;color:var(--white)}
.layout{display:flex;margin-top:var(--topbar-h);min-height:calc(100vh - var(--topbar-h))}
.sidebar{width:var(--sidebar-w);background:var(--white);border-right:1px solid var(--gray-200);position:fixed;top:var(--topbar-h);left:0;bottom:0;overflow-y:auto;z-index:100;transition:transform .32s cubic-bezier(.4,0,.2,1),box-shadow .32s cubic-bezier(.4,0,.2,1);padding-bottom:24px}
.layout.sidebar-collapsed .sidebar{transform:translateX(calc(-1 * var(--sidebar-w)));box-shadow:none}
.layout.sidebar-collapsed .main-content{margin-left:0}
.sidebar::-webkit-scrollbar{width:4px}
.sidebar::-webkit-scrollbar-track{background:transparent}
.sidebar::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:4px}
.sidebar-section-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--gray-400);padding:20px 16px 8px}
.sidebar-section-label.sub-label{padding:10px 16px 6px 28px;font-size:9.5px;color:var(--gray-300)}
.sidebar-nav{display:flex;flex-direction:column;gap:2px;padding:0 8px}
.sidebar-parent{display:flex;align-items:center;justify-content:space-between;padding:10px;border-radius:var(--radius-md);font-size:13.5px;font-weight:600;color:var(--gray-800);transition:background .2s,color .2s,transform .15s;cursor:pointer}
.sidebar-parent-left{display:flex;align-items:center;gap:9px}
.sidebar-parent-right{display:flex;align-items:center;gap:6px}
.sidebar-icon{width:30px;height:30px;border-radius:var(--radius-sm);background:var(--red-100);color:var(--red-700);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background .22s,color .22s,transform .22s}
.sidebar-parent:hover{background:var(--gray-100)}
.sidebar-parent:active{transform:scale(.98)}
.sidebar-parent.active{background:var(--red-50);color:var(--red-700)}
.sidebar-parent.active .sidebar-icon{background:var(--red-700);color:var(--white);transform:scale(1.08)}
.chevron{color:var(--gray-400);transition:transform .32s cubic-bezier(.4,0,.2,1),color .2s;flex-shrink:0}
.sidebar-parent:hover .chevron{color:var(--gray-600)}
.sidebar-parent.expanded .chevron{transform:rotate(180deg)}
.sidebar-submenu{display:flex;flex-direction:column;gap:1px;padding:0;border-left:2px solid var(--red-100);margin-left:20px;margin-top:2px;overflow:hidden;max-height:0;opacity:0;transition:max-height .38s cubic-bezier(.4,0,.2,1),opacity .28s cubic-bezier(.4,0,.2,1),padding .28s}
.sidebar-submenu.open{max-height:800px;opacity:1;padding-bottom:6px}
.sidebar-item.sidebar-child{display:flex;align-items:center;justify-content:space-between;padding:8px 10px 8px 14px;border-radius:var(--radius-md);font-size:13px;font-weight:500;color:var(--gray-600);transition:background .18s,color .18s,transform .15s,padding-left .22s;cursor:pointer}
.sidebar-item.sidebar-child:hover{background:var(--gray-100);color:var(--gray-900);padding-left:18px}
.sidebar-item.sidebar-child:active{transform:scale(.97)}
.sidebar-item.sidebar-child.active,
.sidebar-item.sidebar-child.active-inv{background:var(--red-50);color:var(--red-700);font-weight:600;padding-left:18px}
.sidebar-count{font-size:11px;font-weight:700;padding:2px 7px;border-radius:10px;flex-shrink:0;transition:background .2s,color .2s,transform .18s}
.sidebar-item.active .sidebar-count,
.sidebar-item.active-inv .sidebar-count,
.sidebar-item:hover .sidebar-count{transform:scale(1.1)}
.count-all{background:var(--red-100);color:var(--red-700)}
.count-dept{background:var(--gray-100);color:var(--gray-500)}
.sidebar-item.active .count-dept,
.sidebar-item.active-inv .count-dept{background:var(--red-100);color:var(--red-700)}
.main-content{margin-left:var(--sidebar-w);flex:1;padding:28px 28px 40px;min-width:0;transition:margin-left .32s cubic-bezier(.4,0,.2,1)}
.view{display:none}
.view.active{display:block;animation:viewFade .25s ease}
@keyframes viewFade{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:translateY(0)}}
.summary-cards{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.scard{background:var(--white);border-radius:var(--radius-lg);border:1px solid var(--gray-200);padding:18px 20px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow-card)}
.scard-icon{width:44px;height:44px;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.scard-total .scard-icon{background:#EEF2FF;color:#4F46E5}
.scard-pending .scard-icon{background:var(--pending-bg);color:var(--pending-txt)}
.scard-approved .scard-icon{background:var(--approved-bg);color:var(--approved-txt)}
.scard-rejected .scard-icon{background:var(--rejected-bg);color:var(--rejected-txt)}
.scard-info{display:flex;flex-direction:column;gap:3px}
.scard-label{font-size:12px;font-weight:500;color:var(--gray-500)}
.scard-value{font-size:26px;font-weight:700;color:var(--gray-900);line-height:1}
.table-topbar{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:14px;flex-wrap:wrap}
.table-topbar-left{display:flex;align-items:baseline;gap:10px}
.table-heading{font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--gray-900)}
.table-subcount{font-size:12px;font-weight:500;color:var(--gray-400)}
.table-topbar-right{display:flex;align-items:center;gap:10px}
.search-wrap{position:relative;display:flex;align-items:center}
.search-wrap svg{position:absolute;left:10px;color:var(--gray-400);pointer-events:none}
.search-input{font-family:var(--font);font-size:13px;color:var(--gray-900);background:var(--white);border:1.5px solid var(--gray-200);border-radius:var(--radius-md);padding:8px 12px 8px 32px;width:220px;outline:none;transition:var(--transition)}
.search-input:focus{border-color:var(--red-600);box-shadow:var(--shadow-focus)}
.search-input::placeholder{color:var(--gray-400)}
.status-filter{font-family:var(--font);font-size:13px;color:var(--gray-900);background:var(--white);border:1.5px solid var(--gray-200);border-radius:var(--radius-md);padding:8px 32px 8px 12px;outline:none;cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23717171' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;transition:var(--transition)}
.status-filter:focus{border-color:var(--red-600);box-shadow:var(--shadow-focus)}
.btn-add-class,.btn-add-item{display:flex;align-items:center;gap:6px;font-family:var(--font);font-size:13px;font-weight:600;padding:8px 14px;border-radius:var(--radius-md);border:1.5px solid transparent;transition:var(--transition);white-space:nowrap}
.btn-add-class{background:var(--red-50);color:var(--red-700);border-color:var(--red-100)}
.btn-add-class:hover{background:var(--red-100);border-color:var(--red-600)}
.btn-add-item{background:var(--red-700);color:var(--white)}
.btn-add-item:hover{background:var(--red-800)}
.class-chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}
.class-chip{display:inline-flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--gray-200);color:var(--gray-700);font-size:12.5px;font-weight:600;padding:6px 12px;border-radius:999px;cursor:pointer;transition:var(--transition)}
.class-chip:hover{border-color:var(--red-600);color:var(--red-700)}
.class-chip.active{background:var(--red-50);border-color:var(--red-600);color:var(--red-700)}
.chip-count{font-size:11px;font-weight:700;background:var(--gray-100);color:var(--gray-500);padding:2px 7px;border-radius:10px}
.class-chip.active .chip-count{background:var(--red-100);color:var(--red-700)}
.chip-delete{display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border:none;background:transparent;color:var(--gray-400);border-radius:50%;transition:var(--transition);padding:0}
.chip-delete:hover{background:var(--rejected-bg);color:var(--rejected-txt)}
.table-card{background:var(--white);border-radius:var(--radius-xl);border:1px solid var(--gray-200);box-shadow:var(--shadow-card);overflow:hidden}
.table-scroll{overflow-x:auto}
.requests-table{width:100%;border-collapse:collapse;font-size:13.5px;min-width:740px}
.requests-table thead tr{background:var(--gray-50);border-bottom:1.5px solid var(--gray-200)}
.requests-table th{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--gray-500);padding:12px 16px;text-align:left;white-space:nowrap}
.requests-table tbody tr{border-bottom:1px solid var(--gray-100);transition:background .1s}
.requests-table tbody tr:last-child{border-bottom:none}
.requests-table tbody tr:hover{background:var(--gray-50)}
.requests-table td{padding:13px 16px;vertical-align:middle}
.pr-id{font-weight:700;font-size:13px;color:var(--red-700);font-family:'Courier New',monospace}
.dept-label{font-size:12.5px;font-weight:500;color:var(--gray-700)}
.date-col{color:var(--gray-500);font-size:13px}
.items-count{font-size:12px;font-weight:600;background:var(--gray-100);color:var(--gray-600);padding:3px 8px;border-radius:10px}
.badge{display:inline-block;font-size:11.5px;font-weight:700;padding:4px 10px;border-radius:20px;border:1px solid transparent;white-space:nowrap}
.badge-pending{background:var(--pending-bg);color:var(--pending-txt);border-color:var(--pending-bdr)}
.badge-approved{background:var(--approved-bg);color:var(--approved-txt);border-color:var(--approved-bdr)}
.badge-rejected{background:var(--rejected-bg);color:var(--rejected-txt);border-color:var(--rejected-bdr)}
.action-btns{display:flex;gap:6px;align-items:center;flex-wrap:wrap}
.btn-view,.btn-edit{display:flex;align-items:center;gap:5px;font-family:var(--font);font-size:12px;font-weight:600;padding:6px 11px;border-radius:var(--radius-sm);border:1.5px solid transparent;transition:var(--transition);white-space:nowrap}
.btn-view{background:#EEF2FF;color:#4F46E5;border-color:#C7D0F8}
.btn-view:hover{background:#E0E7FF}
.btn-edit{background:var(--red-50);color:var(--red-700);border-color:var(--red-100)}
.btn-edit:hover{background:var(--red-100);border-color:var(--red-600)}
.btn-delete{background:var(--rejected-bg);color:var(--rejected-txt);border-color:var(--rejected-bdr)}
.btn-delete:hover{background:#fad4d9}
.table-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;padding:60px 20px;color:var(--gray-400)}
.table-empty p{font-size:14px}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:500;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:opacity .2s}
.modal-overlay.open{opacity:1;pointer-events:all}
.modal{background:var(--white);border-radius:var(--radius-xl);width:100%;max-width:680px;max-height:88vh;display:flex;flex-direction:column;box-shadow:0 24px 60px rgba(0,0,0,.2);transform:translateY(12px);transition:transform .2s}
.modal.modal-sm{max-width:440px}
.modal.modal-md{max-width:520px}
.modal-overlay.open .modal{transform:translateY(0)}
.modal-header{display:flex;align-items:center;justify-content:space-between;padding:20px 24px 16px;border-bottom:1px solid var(--gray-100);flex-shrink:0}
.modal-title-wrap{display:flex;align-items:center;gap:12px}
.modal-title{font-family:var(--font-display);font-size:18px;font-weight:700;color:var(--gray-900)}
.status-badge{font-size:11.5px;font-weight:700;padding:4px 10px;border-radius:20px;border:1px solid transparent}
.modal-close{width:34px;height:34px;border:1.5px solid var(--gray-200);background:var(--white);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;color:var(--gray-500);transition:var(--transition)}
.modal-close:hover{background:var(--gray-100);color:var(--gray-900)}
.modal-body{padding:20px 24px;overflow-y:auto;flex:1}
.modal-body::-webkit-scrollbar{width:4px}
.modal-body::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:4px}
.modal-meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 24px;margin-bottom:24px;background:var(--gray-50);border:1px solid var(--gray-100);border-radius:var(--radius-lg);padding:16px 18px}
.modal-meta-item{display:flex;flex-direction:column;gap:4px}
.meta-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--gray-400)}
.meta-value{font-size:13.5px;font-weight:500;color:var(--gray-800)}
.modal-items-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--gray-400);margin-bottom:10px}
.modal-table-wrap{border:1px solid var(--gray-200);border-radius:var(--radius-md);overflow:hidden;margin-bottom:20px}
.modal-items-table{width:100%;border-collapse:collapse;font-size:13px}
.modal-items-table thead tr{background:var(--gray-100);border-bottom:1px solid var(--gray-200)}
.modal-items-table th{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--gray-500);padding:9px 12px;text-align:left}
.modal-items-table tbody tr{border-bottom:1px solid var(--gray-100)}
.modal-items-table tbody tr:last-child{border-bottom:none}
.modal-items-table td{padding:9px 12px;vertical-align:middle;color:var(--gray-800)}
.modal-cell-input{font-family:var(--font);font-size:13px;color:var(--gray-900);background:var(--white);border:1.5px solid var(--gray-200);border-radius:var(--radius-sm);padding:8px 10px;width:100%;outline:none;transition:var(--transition)}
.modal-cell-input:focus{border-color:var(--red-600);box-shadow:var(--shadow-focus)}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 16px}
.form-field{display:flex;flex-direction:column;gap:6px}
.form-field-full{grid-column:1 / -1}
.form-select{width:100%}
.modal-status-change{background:var(--gray-50);border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:14px 16px;margin-bottom:16px}
.modal-status-change-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--gray-400);margin-bottom:10px}
.modal-status-buttons{display:flex;gap:8px;flex-wrap:wrap}
.btn-status-pending,.btn-status-approve,.btn-status-reject{display:flex;align-items:center;gap:6px;font-family:var(--font);font-size:13px;font-weight:600;padding:8px 16px;border-radius:var(--radius-md);border:1.5px solid transparent;cursor:pointer;transition:var(--transition)}
.btn-status-pending{background:var(--pending-bg);color:var(--pending-txt);border-color:var(--pending-bdr)}
.btn-status-pending:hover{background:#fdf0c6}
.btn-status-pending.active-status{background:#92610A;color:var(--white);border-color:#92610A}
.btn-status-approve{background:var(--approved-bg);color:var(--approved-txt);border-color:var(--approved-bdr)}
.btn-status-approve:hover{background:#d1eddd}
.btn-status-approve.active-status{background:#1A6B3A;color:var(--white);border-color:#1A6B3A}
.btn-status-reject{background:var(--rejected-bg);color:var(--rejected-txt);border-color:var(--rejected-bdr)}
.btn-status-reject:hover{background:#fad4d9}
.btn-status-reject.active-status{background:var(--red-700);color:var(--white);border-color:var(--red-700)}
.modal-remarks-wrap{margin-top:4px}
.remarks-label{display:block;font-size:12px;font-weight:600;color:var(--gray-700);margin-bottom:6px}
.remarks-textarea{font-family:var(--font);font-size:13.5px;color:var(--gray-900);background:var(--white);border:1.5px solid var(--gray-200);border-radius:var(--radius-md);padding:10px 12px;width:100%;resize:vertical;outline:none;transition:var(--transition);min-height:72px}
.remarks-textarea:focus{border-color:var(--red-600);box-shadow:var(--shadow-focus)}
.modal-footer{display:flex;justify-content:flex-end;gap:10px;padding:16px 24px;border-top:1px solid var(--gray-100);background:var(--gray-50);border-radius:0 0 var(--radius-xl) var(--radius-xl);flex-shrink:0}
.btn-modal-secondary{font-size:13.5px;font-weight:500;color:var(--gray-600);background:var(--white);border:1.5px solid var(--gray-200);border-radius:var(--radius-md);padding:9px 18px;transition:var(--transition)}
.btn-modal-secondary:hover{background:var(--gray-100)}
.btn-modal-save{display:flex;align-items:center;gap:7px;font-size:13.5px;font-weight:600;color:var(--white);background:var(--red-700);border:none;border-radius:var(--radius-md);padding:9px 20px;transition:var(--transition)}
.btn-modal-save:hover{background:var(--red-800)}
.confirm-overlay{position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:600;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:opacity .15s}
.confirm-overlay.open{opacity:1;pointer-events:all}
.confirm-dialog{background:var(--white);border-radius:var(--radius-xl);width:100%;max-width:400px;box-shadow:0 24px 60px rgba(0,0,0,.25);transform:scale(.96) translateY(8px);transition:transform .15s;overflow:hidden}
.confirm-overlay.open .confirm-dialog{transform:scale(1) translateY(0)}
.confirm-header{padding:20px;display:flex;align-items:flex-start;gap:14px}
.confirm-icon{width:40px;height:40px;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.confirm-icon.icon-reject{background:var(--rejected-bg);color:var(--rejected-txt)}
.confirm-text h4{font-size:15px;font-weight:700;color:var(--gray-900);margin-bottom:4px}
.confirm-text p{font-size:13px;color:var(--gray-500);line-height:1.5}
.confirm-footer{display:flex;justify-content:flex-end;gap:8px;padding:12px 20px 20px}
.btn-confirm-cancel{font-family:var(--font);font-size:13.5px;font-weight:500;color:var(--gray-600);background:var(--white);border:1.5px solid var(--gray-200);border-radius:var(--radius-md);padding:8px 16px;cursor:pointer;transition:var(--transition)}
.btn-confirm-cancel:hover{background:var(--gray-100)}
.btn-confirm-action{font-family:var(--font);font-size:13.5px;font-weight:600;color:var(--white);border:none;border-radius:var(--radius-md);padding:8px 18px;cursor:pointer;transition:var(--transition)}
.btn-confirm-action.action-reject{background:var(--red-700)}
.btn-confirm-action.action-reject:hover{background:var(--red-800)}
#toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(16px);background:var(--gray-900);color:var(--white);font-size:13.5px;font-weight:500;padding:12px 22px;border-radius:24px;opacity:0;pointer-events:none;transition:opacity .22s,transform .22s;z-index:999;white-space:nowrap}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
#toast.toast-reject{background:var(--red-800)}
#toast.toast-save{background:var(--red-700)}
@media (max-width:960px){.summary-cards{grid-template-columns:repeat(2,1fr)}}
@media (max-width:768px){
    .sidebar{transform:translateX(-100%)}
    .sidebar.open{transform:translateX(0);box-shadow:4px 0 24px rgba(0,0,0,.18)}
    .main-content{margin-left:0;padding:20px 16px 40px}
    .topbar-date{display:none}
    .admin-badge span{display:none}
    .modal-meta-grid,.form-grid{grid-template-columns:1fr}
}
@media (max-width:480px){
    .summary-cards{grid-template-columns:repeat(2,1fr);gap:10px}
    .table-topbar{flex-direction:column;align-items:flex-start}
    .table-topbar-right{width:100%;flex-wrap:wrap}
    .search-input{width:100%}
}

</style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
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
            <!-- Purchase Request parent -->
            <div class="sidebar-parent expanded" data-parent="pr">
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
                         data-view="pr" data-dept="<?= $dept['id'] ?>">
                        <span><?= htmlspecialchars($dept['name']) ?></span>
                        <?php if ($dept['count'] > 0): ?>
                            <span class="sidebar-count <?= $dept['id'] === 'all' ? 'count-all' : 'count-dept' ?>"><?= $dept['count'] ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Inventory parent -->
            <div class="sidebar-parent" data-parent="inv">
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

            <div class="sidebar-submenu" data-submenu="inv">
                <div class="sidebar-section-label sub-label">By Class / Type</div>
                <div class="sidebar-item sidebar-child active-inv" data-view="inv" data-class="all">
                    <span>All Classes</span>
                    <span class="sidebar-count count-all"><?= count($inventory_classes) ?></span>
                </div>
                <div id="invSidebarList">
                    <?php foreach ($inventory_classes as $cls):
                        $cnt = count(array_filter($inventory_items, fn($i) => $i['class_id'] === $cls['id']));
                    ?>
                        <div class="sidebar-item sidebar-child" data-view="inv" data-class="<?= $cls['id'] ?>">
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

        <!-- ═══════════ PURCHASE REQUEST VIEW ═══════════ -->
        <section class="view view-pr active" data-view-section="pr">
            <div class="summary-cards">
                <div class="scard scard-total"><div class="scard-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></div><div class="scard-info"><span class="scard-label">Total Requests</span><span class="scard-value" id="prTotal">0</span></div></div>
                <div class="scard scard-pending"><div class="scard-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div><div class="scard-info"><span class="scard-label">Pending</span><span class="scard-value" id="prPending">0</span></div></div>
                <div class="scard scard-approved"><div class="scard-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg></div><div class="scard-info"><span class="scard-label">Approved</span><span class="scard-value" id="prApproved">0</span></div></div>
                <div class="scard scard-rejected"><div class="scard-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></div><div class="scard-info"><span class="scard-label">Rejected</span><span class="scard-value" id="prRejected">0</span></div></div>
            </div>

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

            <div class="table-card">
                <div class="table-scroll">
                    <table class="requests-table">
                        <thead><tr><th>PR No.</th><th>Department</th><th>Requested By</th><th>Date</th><th>Items</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody id="prTbody"></tbody>
                    </table>
                </div>
                <div class="table-empty" id="prEmpty" style="display:none;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <p>No requests found.</p>
                </div>
            </div>
        </section>

        <!-- ═══════════ INVENTORY VIEW ═══════════ -->
        <section class="view view-inv" data-view-section="inv">

            <div class="summary-cards">
                <div class="scard scard-total"><div class="scard-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div><div class="scard-info"><span class="scard-label">Total Classes</span><span class="scard-value" id="invTotalClasses">0</span></div></div>
                <div class="scard scard-approved"><div class="scard-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="15" x2="15" y2="15"/></svg></div><div class="scard-info"><span class="scard-label">Total Items</span><span class="scard-value" id="invTotalItems">0</span></div></div>
                <div class="scard scard-pending"><div class="scard-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div><div class="scard-info"><span class="scard-label">Low Stock (&lt;30)</span><span class="scard-value" id="invLowStock">0</span></div></div>
                <div class="scard scard-rejected"><div class="scard-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><div class="scard-info"><span class="scard-label">Inventory Value</span><span class="scard-value" id="invTotalValue">₱0</span></div></div>
            </div>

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

            <div class="class-chips" id="classChips"></div>

            <div class="table-card">
                <div class="table-scroll">
                    <table class="requests-table inv-table">
                        <thead><tr><th>Item ID</th><th>Item Name</th><th>Class</th><th>Unit Size</th><th>Stock</th><th>Unit Price</th><th>Total Value</th><th>Actions</th></tr></thead>
                        <tbody id="invTbody"></tbody>
                    </table>
                </div>
                <div class="table-empty" id="invEmpty" style="display:none;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                    <p>No items in this class. Click "Add Item" to create one.</p>
                </div>
            </div>
        </section>

    </main>
</div>

<!-- ═══════════ PR EDIT MODAL ═══════════ -->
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
                    <thead><tr><th>#</th><th>Unit</th><th>Qty</th><th>Item Name</th><th>Description</th></tr></thead>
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

<!-- ═══════════ INVENTORY CLASS MODAL ═══════════ -->
<div class="modal-overlay" id="classModal">
    <div class="modal modal-sm">
        <div class="modal-header">
            <div class="modal-title-wrap"><h3 class="modal-title" id="classModalTitle">Add Class</h3></div>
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

<!-- ═══════════ INVENTORY ITEM MODAL ═══════════ -->
<div class="modal-overlay" id="itemModal">
    <div class="modal modal-md">
        <div class="modal-header">
            <div class="modal-title-wrap"><h3 class="modal-title" id="itemModalTitle">Add Item</h3></div>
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

<!-- ═══════════ CONFIRM DIALOG ═══════════ -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-dialog">
        <div class="confirm-header">
            <div class="confirm-icon icon-reject"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg></div>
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

<script>
    window.__BOOT__ = {
        requests: <?= json_encode($requests) ?>,
        departments: <?= json_encode($departments) ?>,
        invClasses: <?= json_encode($inventory_classes) ?>,
        invItems: <?= json_encode($inventory_items) ?>
    };
</script>
<script>
    /* Alaminos Admin – Purchase Request + Inventory */
(function () {
    const state = {
        view: 'pr',
        prDept: 'all',
        prStatus: 'all',
        prSearch: '',
        invClass: 'all',
        invSearch: '',
        editingItemId: null,
        editingClassId: null,
        requests: window.__BOOT__.requests,
        departments: window.__BOOT__.departments,
        invClasses: window.__BOOT__.invClasses,
        invItems: window.__BOOT__.invItems,
    };

    const $  = (s, r=document) => r.querySelector(s);
    const $$ = (s, r=document) => Array.from(r.querySelectorAll(s));
    const peso = n => '₱' + Number(n).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const uid = (prefix) => prefix + '-' + Math.random().toString(36).slice(2,7).toUpperCase();

    function toast(msg, type='') {
        const t = $('#toast');
        t.textContent = msg;
        t.className = 'show ' + (type ? 'toast-'+type : '');
        clearTimeout(window.__toastT);
        window.__toastT = setTimeout(()=> t.className = '', 2200);
    }

    function confirmDialog(title, message, onOk) {
        $('#confirmTitle').textContent = title;
        $('#confirmMessage').textContent = message;
        const ov = $('#confirmOverlay');
        ov.classList.add('open');
        const ok = $('#confirmOk'), cancel = $('#confirmCancel');
        const close = () => ov.classList.remove('open');
        ok.onclick = () => { close(); onOk && onOk(); };
        cancel.onclick = close;
    }

    /* ── VIEW SWITCHING ───────────────────────────────────────── */
    function setView(view) {
        state.view = view;
        $$('.view').forEach(v => v.classList.toggle('active', v.dataset.viewSection === view));
        // Sync sidebar parent active state
        $$('.sidebar-parent').forEach(p => p.classList.toggle('active', p.dataset.parent === view));
    }

    /* ── SIDEBAR ──────────────────────────────────────────────── */
    function bindSidebar() {
        $('#sidebarToggle').addEventListener('click', () => {
            $('#layout').classList.toggle('sidebar-collapsed');
            if (window.innerWidth <= 768) $('#sidebar').classList.toggle('open');
        });

        $$('.sidebar-parent').forEach(p => {
            p.addEventListener('click', () => {
                const key = p.dataset.parent;
                p.classList.toggle('expanded');
                $(`.sidebar-submenu[data-submenu="${key}"]`).classList.toggle('open');
                // Switch view when parent header is clicked too
                setView(key);
                if (key === 'pr') renderPR(); else renderInv();
            });
        });

        $('.sidebar').addEventListener('click', (e) => {
            const item = e.target.closest('.sidebar-item');
            if (!item) return;
            e.stopPropagation();
            const view = item.dataset.view;
            if (!view) return;

            $$(`.sidebar-item`).forEach(i => i.classList.remove('active','active-inv'));
            item.classList.add(view === 'inv' ? 'active-inv' : 'active');

            setView(view);
            if (view === 'pr') {
                state.prDept = item.dataset.dept;
                renderPR();
            } else {
                state.invClass = item.dataset.class;
                renderInv();
            }
        });
    }

    /* ══════════════════════════════════════════════════════════
       PURCHASE REQUEST
    ══════════════════════════════════════════════════════════ */
    function renderPR() {
        const list = state.requests.filter(r => {
            if (state.prDept !== 'all' && r.dept_id !== state.prDept) return false;
            if (state.prStatus !== 'all' && r.status !== state.prStatus) return false;
            if (state.prSearch) {
                const q = state.prSearch.toLowerCase();
                if (!r.id.toLowerCase().includes(q) && !r.requester.toLowerCase().includes(q)) return false;
            }
            return true;
        });

        const all = state.requests.filter(r => state.prDept === 'all' || r.dept_id === state.prDept);
        $('#prTotal').textContent    = all.length;
        $('#prPending').textContent  = all.filter(r=>r.status==='pending').length;
        $('#prApproved').textContent = all.filter(r=>r.status==='approved').length;
        $('#prRejected').textContent = all.filter(r=>r.status==='rejected').length;

        const deptObj = state.departments.find(d => d.id === state.prDept);
        $('#prHeading').textContent = deptObj ? deptObj.name : 'All Departments';
        $('#prSubcount').textContent = `${list.length} request${list.length===1?'':'s'}`;

        const tbody = $('#prTbody');
        tbody.innerHTML = '';
        if (!list.length) { $('#prEmpty').style.display = 'flex'; return; }
        $('#prEmpty').style.display = 'none';

        list.forEach(r => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><span class="pr-id">${r.id}</span></td>
                <td><span class="dept-label">${r.dept}</span></td>
                <td>${r.requester}</td>
                <td class="date-col">${r.date}</td>
                <td><span class="items-count">${r.items.length}</span></td>
                <td><span class="badge badge-${r.status}">${r.status[0].toUpperCase()+r.status.slice(1)}</span></td>
                <td><div class="action-btns">
                    <button class="btn-edit" data-pr="${r.id}">Edit</button>
                </div></td>`;
            tbody.appendChild(tr);
        });
    }

    function bindPR() {
        $('#prSearch').addEventListener('input', e => { state.prSearch = e.target.value; renderPR(); });
        $('#prStatusFilter').addEventListener('change', e => { state.prStatus = e.target.value; renderPR(); });
        $('#prTbody').addEventListener('click', e => {
            const b = e.target.closest('[data-pr]');
            if (b) openPRModal(b.dataset.pr);
        });
    }

    function openPRModal(id) {
        const r = state.requests.find(x => x.id === id);
        if (!r) return;
        $('#modalPRID').textContent = r.id;
        $('#modalStatusBadge').textContent = r.status[0].toUpperCase()+r.status.slice(1);
        $('#modalStatusBadge').className = 'status-badge badge badge-' + r.status;
        $('#metaDept').textContent = r.dept;
        $('#metaRequester').textContent = r.requester;
        $('#metaDate').textContent = r.date;
        $('#metaPurpose').textContent = r.purpose;

        $('#modalItemsBody').innerHTML = r.items.map((it,i)=>`
            <tr><td>${i+1}</td><td>${it.unit}</td><td>${it.qty}</td><td>${it.name}</td><td>${it.desc}</td></tr>
        `).join('');

        const statuses = [
            {key:'pending',  cls:'btn-status-pending', label:'Pending'},
            {key:'approved', cls:'btn-status-approve', label:'Approved'},
            {key:'rejected', cls:'btn-status-reject',  label:'Rejected'},
        ];
        $('#modalStatusButtons').innerHTML = statuses.map(s =>
            `<button class="${s.cls} ${r.status===s.key?'active-status':''}" data-status="${s.key}">${s.label}</button>`
        ).join('');

        $('#modalStatusButtons').onclick = (e) => {
            const b = e.target.closest('[data-status]');
            if (!b) return;
            r.status = b.dataset.status;
            openPRModal(id);
        };

        $('#prModal').classList.add('open');
    }
    $('#modalClose').addEventListener('click', () => $('#prModal').classList.remove('open'));
    $('#modalCancel').addEventListener('click', () => $('#prModal').classList.remove('open'));
    $('#modalSave').addEventListener('click', () => {
        $('#prModal').classList.remove('open');
        toast('Request updated', 'save');
        renderPR();
    });

    /* ══════════════════════════════════════════════════════════
       INVENTORY
    ══════════════════════════════════════════════════════════ */
    function renderInvSidebar() {
        const list = $('#invSidebarList');
        list.innerHTML = state.invClasses.map(cls => {
            const cnt = state.invItems.filter(i => i.class_id === cls.id).length;
            const active = state.invClass === cls.id ? 'active-inv' : '';
            return `<div class="sidebar-item sidebar-child ${active}" data-view="inv" data-class="${cls.id}">
                        <span>${cls.name}</span>
                        <span class="sidebar-count count-dept">${cnt}</span>
                    </div>`;
        }).join('');
        $('#invClassCount').textContent = state.invClasses.length;
    }

    function renderInvChips() {
        const chips = $('#classChips');
        const allActive = state.invClass === 'all' ? 'active' : '';
        let html = `<div class="class-chip ${allActive}" data-class="all">
                        All <span class="chip-count">${state.invItems.length}</span>
                    </div>`;
        state.invClasses.forEach(cls => {
            const cnt = state.invItems.filter(i => i.class_id === cls.id).length;
            const active = state.invClass === cls.id ? 'active' : '';
            html += `<div class="class-chip ${active}" data-class="${cls.id}">
                        <span>${cls.name}</span>
                        <span class="chip-count">${cnt}</span>
                        <button class="chip-delete" data-delete-class="${cls.id}" title="Delete class">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                     </div>`;
        });
        chips.innerHTML = html;
    }

    function stockBadge(s) {
        if (s < 30)  return `<span class="badge badge-rejected">Low · ${s}</span>`;
        if (s < 80)  return `<span class="badge badge-pending">Medium · ${s}</span>`;
        return `<span class="badge badge-approved">Good · ${s}</span>`;
    }

    function renderInv() {
        renderInvSidebar();
        renderInvChips();

        const items = state.invItems.filter(it => {
            if (state.invClass !== 'all' && it.class_id !== state.invClass) return false;
            if (state.invSearch) {
                const q = state.invSearch.toLowerCase();
                if (!it.name.toLowerCase().includes(q) && !it.id.toLowerCase().includes(q)) return false;
            }
            return true;
        });

        $('#invTotalClasses').textContent = state.invClasses.length;
        $('#invTotalItems').textContent   = state.invItems.length;
        $('#invLowStock').textContent     = state.invItems.filter(i => i.stock < 30).length;
        const value = state.invItems.reduce((a,b)=> a + b.stock * b.price, 0);
        $('#invTotalValue').textContent   = peso(value);

        const clsObj = state.invClasses.find(c => c.id === state.invClass);
        $('#invHeading').textContent  = clsObj ? clsObj.name : 'All Classes';
        $('#invSubcount').textContent = `${items.length} item${items.length===1?'':'s'}`;

        const tbody = $('#invTbody');
        tbody.innerHTML = '';
        if (!items.length) { $('#invEmpty').style.display = 'flex'; return; }
        $('#invEmpty').style.display = 'none';

        items.forEach(it => {
            const cls = state.invClasses.find(c => c.id === it.class_id);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><span class="pr-id">${it.id}</span></td>
                <td><span class="dept-label">${it.name}</span></td>
                <td><span class="items-count">${cls ? cls.name : '—'}</span></td>
                <td class="date-col">${it.unit}</td>
                <td>${stockBadge(it.stock)}</td>
                <td class="date-col">${peso(it.price)}</td>
                <td><span class="dept-label">${peso(it.stock * it.price)}</span></td>
                <td>
                    <div class="action-btns">
                        <button class="btn-edit" data-edit-item="${it.id}">Edit</button>
                        <button class="btn-view btn-delete" data-delete-item="${it.id}">Delete</button>
                    </div>
                </td>`;
            tbody.appendChild(tr);
        });
    }

    function bindInv() {
        $('#invSearch').addEventListener('input', e => { state.invSearch = e.target.value; renderInv(); });

        $('#classChips').addEventListener('click', e => {
            const del = e.target.closest('[data-delete-class]');
            if (del) {
                e.stopPropagation();
                deleteClass(del.dataset.deleteClass);
                return;
            }
            const chip = e.target.closest('[data-class]');
            if (chip) {
                state.invClass = chip.dataset.class;
                renderInv();
            }
        });

        $('#invTbody').addEventListener('click', e => {
            const ed = e.target.closest('[data-edit-item]');
            if (ed) return openItemModal(ed.dataset.editItem);
            const dl = e.target.closest('[data-delete-item]');
            if (dl) return deleteItem(dl.dataset.deleteItem);
        });

        $('#btnAddClass').addEventListener('click', () => openClassModal());
        $('#btnAddItem').addEventListener('click',  () => openItemModal());

        $$('[data-close-modal]').forEach(b => {
            b.addEventListener('click', () => $('#'+b.dataset.closeModal).classList.remove('open'));
        });
    }

    function openClassModal(id=null) {
        state.editingClassId = id;
        $('#classModalTitle').textContent = id ? 'Edit Class' : 'Add Class';
        $('#classNameInput').value = id ? (state.invClasses.find(c=>c.id===id)?.name || '') : '';
        $('#classModal').classList.add('open');
        setTimeout(()=> $('#classNameInput').focus(), 50);
    }
    $('#classSave').addEventListener('click', () => {
        const name = $('#classNameInput').value.trim();
        if (!name) { toast('Class name required'); return; }
        if (state.editingClassId) {
            const c = state.invClasses.find(c=>c.id===state.editingClassId);
            if (c) c.name = name;
        } else {
            state.invClasses.push({ id: name.toLowerCase().replace(/\s+/g,'-'), name });
        }
        $('#classModal').classList.remove('open');
        toast('Class saved', 'save');
        renderInv();
    });
    function deleteClass(id) {
        const cls = state.invClasses.find(c=>c.id===id);
        if (!cls) return;
        const itemCount = state.invItems.filter(i=>i.class_id===id).length;
        confirmDialog(
            'Delete Class?',
            `"${cls.name}" will be removed${itemCount?` along with ${itemCount} item(s)`:''}.`,
            () => {
                state.invClasses = state.invClasses.filter(c=>c.id!==id);
                state.invItems   = state.invItems.filter(i=>i.class_id!==id);
                if (state.invClass === id) state.invClass = 'all';
                renderInv();
                toast('Class deleted', 'reject');
            }
        );
    }

    function openItemModal(id=null) {
        state.editingItemId = id;
        $('#itemModalTitle').textContent = id ? 'Edit Item' : 'Add Item';

        $('#itemClass').innerHTML = state.invClasses.map(c =>
            `<option value="${c.id}">${c.name}</option>`).join('');

        const it = id ? state.invItems.find(i=>i.id===id) : null;
        $('#itemName').value  = it ? it.name  : '';
        $('#itemClass').value = it ? it.class_id : (state.invClass !== 'all' ? state.invClass : (state.invClasses[0]?.id || ''));
        $('#itemUnit').value  = it ? it.unit  : 'Piece';
        $('#itemStock').value = it ? it.stock : '';
        $('#itemPrice').value = it ? it.price : '';

        if (!state.invClasses.length) {
            toast('Create a class first'); return;
        }
        $('#itemModal').classList.add('open');
        setTimeout(()=> $('#itemName').focus(), 50);
    }
    $('#itemSave').addEventListener('click', () => {
        const data = {
            name:  $('#itemName').value.trim(),
            class_id: $('#itemClass').value,
            unit:  $('#itemUnit').value,
            stock: parseInt($('#itemStock').value) || 0,
            price: parseFloat($('#itemPrice').value) || 0,
        };
        if (!data.name)     { toast('Item name required'); return; }
        if (!data.class_id) { toast('Select a class');     return; }

        if (state.editingItemId) {
            const it = state.invItems.find(i=>i.id===state.editingItemId);
            Object.assign(it, data);
        } else {
            state.invItems.push({ id: uid('INV'), ...data });
        }
        $('#itemModal').classList.remove('open');
        toast('Item saved', 'save');
        renderInv();
    });
    function deleteItem(id) {
        const it = state.invItems.find(i=>i.id===id);
        if (!it) return;
        confirmDialog('Delete Item?', `"${it.name}" will be permanently removed.`, () => {
            state.invItems = state.invItems.filter(i=>i.id!==id);
            renderInv();
            toast('Item deleted', 'reject');
        });
    }

    bindSidebar();
    bindPR();
    bindInv();
    renderPR();
    renderInv();
})();


</script>
</body>
</html>
