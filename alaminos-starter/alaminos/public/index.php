<?php
    $today = date('F d, Y');
    $today_value = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Request – Municipality of Alaminos</title>
    <link rel="stylesheet" href="../assets/scss/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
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
.topbar{position:fixed;top:0;left:0;right:0;height:var(--topbar-h);background:var(--red-700);border-bottom:3px solid var(--red-900);display:flex;align-items:center;justify-content:space-between;padding:0 20px 0 16px;z-index:200;box-shadow:0 2px 8px rgba(0,0,0,.2)}
.topbar-left{display:flex;align-items:center;gap:14px}
.sidebar-toggle{width:36px;height:36px;border:none;background:rgba(255,255,255,.12);border-radius:var(--radius-md);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;flex-shrink:0;transition:background .2s,transform .2s}
.sidebar-toggle:hover{background:rgba(255,255,255,.22)}
.sidebar-toggle:active{transform:scale(.92)}
.sidebar-toggle span{display:block;width:18px;height:2px;background:var(--white);border-radius:2px;transition:transform .28s cubic-bezier(.4,0,.2,1),opacity .2s,width .22s;transform-origin:center}
.layout.sidebar-collapsed .sidebar-toggle span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.layout.sidebar-collapsed .sidebar-toggle span:nth-child(2){opacity:0;width:0}
.layout.sidebar-collapsed .sidebar-toggle span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.topbar-brand{display:flex;align-items:center;gap:12px}
.logo-placeholder{width:40px;height:40px;border-radius:50%;overflow:hidden;border:2px solid rgba(255,255,255,.35);flex-shrink:0}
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
</head>
<body>

    <!-- HEADER -->
    <header class="site-header">
        <div class="header-inner">
            <div class="header-brand">
                <!-- Replace src with actual logo path -->
                <div class="logo-placeholder" aria-label="Municipality of Alaminos Logo">
                 <img src="assets/img/logoalaminos.jpg" alt="Municipality of Alaminos Logo">

                </div>
                <div class="brand-text">
                    <span class="brand-title">Municipality of Alaminos</span>
                    <span class="brand-sub">Laguna</span>
                </div>
            </div>
            <div class="header-office">
                <span>General Services Office</span>
            </div>
        </div>
    </header>

    <!-- PAGE WRAPPER -->
    <main class="page-main">

        <div class="form-card">

            <!-- FORM HEADER -->
            <div class="form-header">
                <h1 class="form-title">Purchase Request</h1>
                <div class="form-meta">
                    <div class="meta-field">
                        <label>PR No.</label>
                        <span class="pr-number">____________</span>
                    </div>
                    <div class="meta-field">
                        <label>Date</label>
                        <span class="pr-date"><?php echo $today; ?></span>
                        <input type="hidden" name="date" value="<?php echo $today_value; ?>">
                    </div>
                </div>
            </div>

            <!-- REQUESTER INFO -->
            <section class="section-requester">
                <div class="field-row">
                    <div class="field-group">
                        <label for="requester_name" class="field-label">Requested By <span class="required">*</span></label>
                        <input
                            type="text"
                            id="requester_name"
                            name="requester_name"
                            class="field-input"
                            placeholder="Full Name"
                            required
                        >
                    </div>
                    <div class="field-group">
                        <label for="department" class="field-label">Department / Office <span class="required">*</span></label>
                        <select id="department" name="department" class="field-select" required>
                            <option value="" disabled selected>Select Department</option>
                        
                            <option value="GSO">GSO</option>
                            <option value="Accounting_Office">Accounting Office</option>
                            <option value="Budget_Office">Bugget Office</option>
                            <option value="Agriculture">Agriculture</option>
                            <option value="MENRO">MENRO</option>
                            <option value="LYDO">LYDO</option>
                            <option value="Tourism">Tourism</option>
                            <option value="Sanguniang_Bayan_Office">Sanguniang Bayan Office</option>
                            <option value="Vice_Mayors_Office">Vice Mayors Office</option>
                            <option value="DSWD">DSWD</option>
                            <option value="Comelec">Comelec</option>
                            <option value="MPDG">MPDG</option>
                            <option value="MCR">MCR</option>
                            <option value="MTO">MTO</option>
                            <option value="Assessors_Office">Assessors Office</option>
                            <option value="DSWD_PDAO">DSWD PDAO</option>
                            <option value="DSWD_SENIOR_CITIZEN">DSWD SENIOR CITIZEN</option>
                            <option value="HR">HR</option>
                            <option value="Engineering_Office">Engineering Office</option>
                            <option value="BPLO">BPLO</option>
                            <option value="PESO">PESO</option>
                            <option value="Mayor's_Office">Mayor's Office</option>
                            <option value="DILG">DILG</option>
                          
                        </select>
                    </div>
                </div>
                <div class="field-group full-width">
                    <label for="purpose" class="field-label">Purpose / Justification <span class="required">*</span></label>
                    <textarea
                        id="purpose"
                        name="purpose"
                        class="field-textarea"
                        rows="2"
                        placeholder="Brief description of the purpose of this request..."
                        required
                    ></textarea>
                </div>
            </section>

            <!-- ITEMS TABLE -->
            <section class="section-items">
                <div class="section-label">
                    <span>Requested Items</span>
                    <button type="button" class="btn-add-row" onclick="addRow()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add Item
                    </button>
                </div>

                <div class="table-wrapper">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th class="col-no">#</th>
                                <th class="col-unit">Unit</th>
                                <th class="col-qty">Quantity</th>
                                <th class="col-name">Item Name</th>
                                <th class="col-desc">Description</th>
                                <th class="col-action"></th>
                            </tr>
                        </thead>
                        <tbody id="items-tbody">
                            <!-- Row 1 -->
                            <tr class="item-row">
                                <td class="col-no"><span class="row-num">1</span></td>
                                <td class="col-unit">
                                    <select name="unit[]" class="cell-select" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="piece">Piece</option>
                                        <option value="bottle">Bottle</option>
                                        <option value="gallon">Gallon</option>
                                        <option value="box">Box</option>
                                        <option value="pack">Pack</option>
                                        <option value="ream">Ream</option>
                                        <option value="set">Set</option>
                                        <option value="roll">Roll</option>
                                        <option value="liter">Liter</option>
                                        <option value="kg">Kilogram</option>
                                        <option value="meter">Meter</option>
                                        <option value="pair">Pair</option>
                                    </select>
                                </td>
                                <td class="col-qty">
                                    <input type="number" name="quantity[]" class="cell-input qty-input" placeholder="0" min="1" required>
                                </td>
                                <td class="col-name">
                                    <input type="text" name="item_name[]" class="cell-input" placeholder="Item name" required>
                                </td>
                                <td class="col-desc">
                                    <input type="text" name="description[]" class="cell-input" placeholder="Specifications / details">
                                </td>
                                <td class="col-action">
                                    <button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove row">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- FORM ACTIONS -->
            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="clearForm()">Clear Form</button>
                <button type="submit" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Submit Request
                </button>
            </div>

            <!-- FOOTER NOTE -->
            <p class="form-note">
                All fields marked with <span class="required">*</span> are required. Once submitted, your request will be reviewed by the General Services Office.
            </p>

        </div>

    </main>

    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> Municipality of Alaminos, Pangasinan. All rights reserved.</p>
    </footer>

    <script src="../assets/js/script.js"></script>

    <script>
        // Row counter
        let rowCount = 1;

        function addRow() {
            rowCount++;
            const tbody = document.getElementById('items-tbody');
            const newRow = document.createElement('tr');
            newRow.className = 'item-row';
            newRow.innerHTML = `
                <td class="col-no"><span class="row-num">${rowCount}</span></td>
                <td class="col-unit">
                    <select name="unit[]" class="cell-select" required>
                        <option value="" disabled selected>Select</option>
                        <option value="piece">Piece</option>
                        <option value="bottle">Bottle</option>
                        <option value="gallon">Gallon</option>
                        <option value="box">Box</option>
                        <option value="pack">Pack</option>
                        <option value="ream">Ream</option>
                        <option value="set">Set</option>
                        <option value="roll">Roll</option>
                        <option value="liter">Liter</option>
                        <option value="kg">Kilogram</option>
                        <option value="meter">Meter</option>
                        <option value="pair">Pair</option>
                    </select>
                </td>
                <td class="col-qty">
                    <input type="number" name="quantity[]" class="cell-input qty-input" placeholder="0" min="1" required>
                </td>
                <td class="col-name">
                    <input type="text" name="item_name[]" class="cell-input" placeholder="Item name" required>
                </td>
                <td class="col-desc">
                    <input type="text" name="description[]" class="cell-input" placeholder="Specifications / details">
                </td>
                <td class="col-action">
                    <button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove row">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                    </button>
                </td>
            `;
            tbody.appendChild(newRow);
            renumberRows();
        }

        function removeRow(btn) {
            const rows = document.querySelectorAll('.item-row');
            if (rows.length <= 1) {
                alert('At least one item is required.');
                return;
            }
            btn.closest('.item-row').remove();
            renumberRows();
        }

        function renumberRows() {
            document.querySelectorAll('.item-row').forEach((row, i) => {
                row.querySelector('.row-num').textContent = i + 1;
            });
            rowCount = document.querySelectorAll('.item-row').length;
        }

        function clearForm() {
            if (confirm('Are you sure you want to clear the form?')) {
                document.querySelector('#requester_name').value = '';
                document.querySelector('#department').value = '';
                document.querySelector('#purpose').value = '';
                const tbody = document.getElementById('items-tbody');
                const rows = tbody.querySelectorAll('.item-row');
                rows.forEach((row, i) => { if (i > 0) row.remove(); });
                tbody.querySelector('.item-row').querySelectorAll('input, select').forEach(el => {
                    el.value = el.tagName === 'SELECT' ? '' : '';
                });
                rowCount = 1;
            }
        }
    </script>

</body>
</html>