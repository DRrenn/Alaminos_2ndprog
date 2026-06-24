/* ============================================================
   ALAMINOS – INVENTORY JS
   Fully self-contained – no external JS dependencies
   ============================================================ */
(function () {
    'use strict';

    /* ── Helpers ──────────────────────────────────────────────── */
    const $  = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

    const peso = n =>
        '₱' + Number(n).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });

    const uid = prefix =>
        prefix + '-' + Math.random().toString(36).slice(2, 7).toUpperCase();

    function toast(msg, type = '') {
        const t = $('#toast');
        t.textContent = msg;
        t.className   = 'show' + (type ? ' toast-' + type : '');
        clearTimeout(window.__toastTimer);
        window.__toastTimer = setTimeout(() => { t.className = ''; }, 2200);
    }

    function confirmDialog(title, message, onOk) {
        $('#confirmTitle').textContent   = title;
        $('#confirmMessage').textContent = message;
        const ov = $('#confirmOverlay');
        ov.classList.add('open');
        const close = () => ov.classList.remove('open');
        $('#confirmOk').onclick     = () => { close(); onOk && onOk(); };
        $('#confirmCancel').onclick = close;
    }

    function openModal(id)  { $('#' + id).classList.add('open'); }
    function closeModal(id) { $('#' + id).classList.remove('open'); }

    /* ── State ────────────────────────────────────────────────── */
    const B = window.__BOOT__;
    const state = {
        invClass:       'all',
        invSearch:      '',
        editingItemId:  null,
        editingClassId: null,
        invClasses: B.invClasses,
        invItems:   B.invItems,
    };

    /* ── Sidebar toggle ───────────────────────────────────────── */
    function bindSidebar() {
        $('#sidebarToggle').addEventListener('click', () => {
            $('#layout').classList.toggle('sidebar-collapsed');
            if (window.innerWidth <= 768) {
                $('#sidebar').classList.toggle('open');
            }
        });

        // Expand/collapse the inventory submenu
        const invParent = $('.sidebar-parent[data-parent="inv"]');
        if (invParent) {
            invParent.addEventListener('click', () => {
                invParent.classList.toggle('expanded');
                const sub = $('.sidebar-submenu[data-submenu="inv"]');
                if (sub) sub.classList.toggle('open');
            });
        }

        // Class filter links in sidebar
        $('#sidebar').addEventListener('click', (e) => {
            const item = e.target.closest('.sidebar-item[data-class]');
            if (!item) return;
            e.stopPropagation();
            $$('.sidebar-item').forEach(i => i.classList.remove('active'));
            item.classList.add('active');
            state.invClass = item.dataset.class;
            renderInv();
        });
    }

    /* ── Sidebar inventory list (dynamic) ────────────────────── */
    function renderInvSidebar() {
        const list = $('#invSidebarList');
        list.innerHTML = state.invClasses.map(cls => {
            const cnt    = state.invItems.filter(i => i.class_id === cls.id).length;
            const active = state.invClass === cls.id ? 'active' : '';
            return `
                <div class="sidebar-item sidebar-child ${active}" data-class="${cls.id}">
                    <span>${cls.name}</span>
                    <span class="sidebar-count count-dept">${cnt}</span>
                </div>`;
        }).join('');
        $('#invClassCount').textContent = state.invClasses.length;

        // Update "All Classes" active state
        const allItem = $('.sidebar-item[data-class="all"]');
        if (allItem) {
            allItem.classList.toggle('active', state.invClass === 'all');
        }
    }

    /* ── Class Chips ──────────────────────────────────────────── */
    function renderInvChips() {
        const chips    = $('#classChips');
        const allActive = state.invClass === 'all' ? 'active' : '';
        let html = `
            <div class="class-chip ${allActive}" data-class="all">
                All <span class="chip-count">${state.invItems.length}</span>
            </div>`;

        state.invClasses.forEach(cls => {
            const cnt    = state.invItems.filter(i => i.class_id === cls.id).length;
            const active = state.invClass === cls.id ? 'active' : '';
            html += `
                <div class="class-chip ${active}" data-class="${cls.id}">
                    <span>${cls.name}</span>
                    <span class="chip-count">${cnt}</span>
                    <button class="chip-delete" data-delete-class="${cls.id}" title="Delete class">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>`;
        });
        chips.innerHTML = html;
    }

    /* ── Stock Badge ──────────────────────────────────────────── */
    function stockBadge(s) {
        if (s < 30) return `<span class="badge badge-rejected">Low · ${s}</span>`;
        if (s < 80) return `<span class="badge badge-pending">Medium · ${s}</span>`;
        return `<span class="badge badge-approved">Good · ${s}</span>`;
    }

    /* ── Inventory Render ─────────────────────────────────────── */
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

        // Summary cards
        $('#invTotalClasses').textContent = state.invClasses.length;
        $('#invTotalItems').textContent   = state.invItems.length;
        $('#invLowStock').textContent     = state.invItems.filter(i => i.stock < 30).length;
        const totalValue = state.invItems.reduce((acc, it) => acc + it.stock * it.price, 0);
        $('#invTotalValue').textContent   = peso(totalValue);

        // Heading
        const clsObj = state.invClasses.find(c => c.id === state.invClass);
        $('#invHeading').textContent  = clsObj ? clsObj.name : 'All Classes';
        $('#invSubcount').textContent = `${items.length} item${items.length === 1 ? '' : 's'}`;

        // Table rows
        const tbody = $('#invTbody');
        tbody.innerHTML = '';

        if (!items.length) {
            $('#invEmpty').style.display = 'flex';
            return;
        }
        $('#invEmpty').style.display = 'none';

        items.forEach(it => {
            const cls = state.invClasses.find(c => c.id === it.class_id);
            const tr  = document.createElement('tr');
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
                        <button class="btn-edit"   data-edit-item="${it.id}">Edit</button>
                        <button class="btn-delete" data-delete-item="${it.id}">Delete</button>
                    </div>
                </td>`;
            tbody.appendChild(tr);
        });
    }

    /* ── Inventory Controls ───────────────────────────────────── */
    function bindInvControls() {
        // Search
        $('#invSearch').addEventListener('input', e => {
            state.invSearch = e.target.value;
            renderInv();
        });

        // Chips: class filter + delete
        $('#classChips').addEventListener('click', e => {
            const del = e.target.closest('[data-delete-class]');
            if (del) { e.stopPropagation(); deleteClass(del.dataset.deleteClass); return; }
            const chip = e.target.closest('[data-class]');
            if (chip) { state.invClass = chip.dataset.class; renderInv(); }
        });

        // Table: edit / delete
        $('#invTbody').addEventListener('click', e => {
            const ed = e.target.closest('[data-edit-item]');
            if (ed) { openItemModal(ed.dataset.editItem); return; }
            const dl = e.target.closest('[data-delete-item]');
            if (dl) { deleteItem(dl.dataset.deleteItem); }
        });

        // Toolbar buttons
        $('#btnAddClass').addEventListener('click', () => openClassModal());
        $('#btnAddItem').addEventListener('click',  () => openItemModal());
    }

    /* ── Class Modal ──────────────────────────────────────────── */
    function openClassModal(id = null) {
        state.editingClassId = id;
        $('#classModalTitle').textContent = id ? 'Edit Class' : 'Add Class';
        $('#classNameInput').value = id
            ? (state.invClasses.find(c => c.id === id)?.name || '')
            : '';
        openModal('classModal');
        setTimeout(() => $('#classNameInput').focus(), 50);
    }

    function bindClassModal() {
        $$('[data-close-modal="classModal"]').forEach(b =>
            b.addEventListener('click', () => closeModal('classModal'))
        );
        $('#classSave').addEventListener('click', () => {
            const name = $('#classNameInput').value.trim();
            if (!name) { toast('Class name is required'); return; }

            if (state.editingClassId) {
                const c = state.invClasses.find(c => c.id === state.editingClassId);
                if (c) c.name = name;
            } else {
                const newId = name.toLowerCase().replace(/\s+/g, '-');
                state.invClasses.push({ id: newId, name });
            }
            closeModal('classModal');
            toast('Class saved', 'save');
            renderInv();
        });
    }

    function deleteClass(id) {
        const cls = state.invClasses.find(c => c.id === id);
        if (!cls) return;
        const itemCount = state.invItems.filter(i => i.class_id === id).length;
        confirmDialog(
            'Delete Class?',
            `"${cls.name}" will be removed${itemCount ? ` along with ${itemCount} item(s)` : ''}.`,
            () => {
                state.invClasses = state.invClasses.filter(c => c.id !== id);
                state.invItems   = state.invItems.filter(i => i.class_id !== id);
                if (state.invClass === id) state.invClass = 'all';
                toast('Class deleted', 'reject');
                renderInv();
            }
        );
    }

    /* ── Item Modal ───────────────────────────────────────────── */
    function openItemModal(id = null) {
        if (!state.invClasses.length) {
            toast('Create a class first');
            return;
        }
        state.editingItemId = id;
        $('#itemModalTitle').textContent = id ? 'Edit Item' : 'Add Item';

        // Populate class dropdown
        $('#itemClass').innerHTML = state.invClasses.map(c =>
            `<option value="${c.id}">${c.name}</option>`
        ).join('');

        const it = id ? state.invItems.find(i => i.id === id) : null;
        $('#itemName').value  = it ? it.name  : '';
        $('#itemClass').value = it
            ? it.class_id
            : (state.invClass !== 'all' ? state.invClass : (state.invClasses[0]?.id || ''));
        $('#itemUnit').value  = it ? it.unit  : 'Piece';
        $('#itemStock').value = it ? it.stock : '';
        $('#itemPrice').value = it ? it.price : '';

        openModal('itemModal');
        setTimeout(() => $('#itemName').focus(), 50);
    }

    function bindItemModal() {
        $$('[data-close-modal="itemModal"]').forEach(b =>
            b.addEventListener('click', () => closeModal('itemModal'))
        );
        $('#itemSave').addEventListener('click', () => {
            const data = {
                name:     $('#itemName').value.trim(),
                class_id: $('#itemClass').value,
                unit:     $('#itemUnit').value,
                stock:    parseInt($('#itemStock').value)  || 0,
                price:    parseFloat($('#itemPrice').value) || 0,
            };
            if (!data.name)     { toast('Item name is required'); return; }
            if (!data.class_id) { toast('Select a class');        return; }

            if (state.editingItemId) {
                const it = state.invItems.find(i => i.id === state.editingItemId);
                Object.assign(it, data);
            } else {
                state.invItems.push({ id: uid('INV'), ...data });
            }
            closeModal('itemModal');
            toast('Item saved', 'save');
            renderInv();
        });
    }

    function deleteItem(id) {
        const it = state.invItems.find(i => i.id === id);
        if (!it) return;
        confirmDialog(
            'Delete Item?',
            `"${it.name}" will be permanently removed.`,
            () => {
                state.invItems = state.invItems.filter(i => i.id !== id);
                toast('Item deleted', 'reject');
                renderInv();
            }
        );
    }

    /* ── Init ─────────────────────────────────────────────────── */
    bindSidebar();
    bindInvControls();
    bindClassModal();
    bindItemModal();
    renderInv();

})();