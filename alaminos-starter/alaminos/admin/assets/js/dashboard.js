/* ============================================================
   ALAMINOS – DASHBOARD JS  (Purchase Request)
   Fully self-contained – no external JS dependencies
   ============================================================ */
(function () {
    'use strict';

    /* ── Helpers ──────────────────────────────────────────────── */
    const $  = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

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

    /* ── State ────────────────────────────────────────────────── */
    const B = window.__BOOT__;
    const state = {
        prDept:   'all',
        prStatus: 'all',
        prSearch: '',
        requests:    B.requests,
        departments: B.departments,
    };

    /* ── Sidebar toggle ───────────────────────────────────────── */
    function bindSidebar() {
        $('#sidebarToggle').addEventListener('click', () => {
            $('#layout').classList.toggle('sidebar-collapsed');
            if (window.innerWidth <= 768) {
                $('#sidebar').classList.toggle('open');
            }
        });

        // Expand/collapse the PR submenu
        const prParent = $('.sidebar-parent[data-parent="pr"]');
        if (prParent) {
            prParent.addEventListener('click', () => {
                prParent.classList.toggle('expanded');
                const sub = $('.sidebar-submenu[data-submenu="pr"]');
                if (sub) sub.classList.toggle('open');
            });
        }

        // Department filter links in sidebar
        $('#sidebar').addEventListener('click', (e) => {
            const item = e.target.closest('.sidebar-item[data-dept]');
            if (!item) return;
            e.stopPropagation();
            $$('.sidebar-item').forEach(i => i.classList.remove('active'));
            item.classList.add('active');
            state.prDept = item.dataset.dept;
            renderPR();
        });
    }

    /* ── Purchase Request Render ──────────────────────────────── */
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

        // Summary counts for current dept filter
        const all = state.requests.filter(r =>
            state.prDept === 'all' || r.dept_id === state.prDept
        );
        $('#prTotal').textContent    = all.length;
        $('#prPending').textContent  = all.filter(r => r.status === 'pending').length;
        $('#prApproved').textContent = all.filter(r => r.status === 'approved').length;
        $('#prRejected').textContent = all.filter(r => r.status === 'rejected').length;

        // Heading
        const deptObj = state.departments.find(d => d.id === state.prDept);
        $('#prHeading').textContent  = deptObj ? deptObj.name : 'All Departments';
        $('#prSubcount').textContent = `${list.length} request${list.length === 1 ? '' : 's'}`;

        // Table rows
        const tbody = $('#prTbody');
        tbody.innerHTML = '';

        if (!list.length) {
            $('#prEmpty').style.display = 'flex';
            return;
        }
        $('#prEmpty').style.display = 'none';

        list.forEach(r => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><span class="pr-id">${r.id}</span></td>
                <td><span class="dept-label">${r.dept}</span></td>
                <td>${r.requester}</td>
                <td class="date-col">${r.date}</td>
                <td><span class="items-count">${r.items.length}</span></td>
                <td><span class="badge badge-${r.status}">${cap(r.status)}</span></td>
                <td>
                    <div class="action-btns">
                        <button class="btn-edit" data-pr="${r.id}">Edit</button>
                    </div>
                </td>`;
            tbody.appendChild(tr);
        });
    }

    function cap(s) {
        return s.charAt(0).toUpperCase() + s.slice(1);
    }

    /* ── PR Controls ──────────────────────────────────────────── */
    function bindPRControls() {
        $('#prSearch').addEventListener('input', e => {
            state.prSearch = e.target.value;
            renderPR();
        });
        $('#prStatusFilter').addEventListener('change', e => {
            state.prStatus = e.target.value;
            renderPR();
        });
        $('#prTbody').addEventListener('click', e => {
            const btn = e.target.closest('[data-pr]');
            if (btn) openPRModal(btn.dataset.pr);
        });
    }

    /* ── PR Modal ─────────────────────────────────────────────── */
    function openPRModal(id) {
        const r = state.requests.find(x => x.id === id);
        if (!r) return;

        $('#modalPRID').textContent           = r.id;
        $('#modalStatusBadge').textContent    = cap(r.status);
        $('#modalStatusBadge').className      = 'status-badge badge badge-' + r.status;
        $('#metaDept').textContent            = r.dept;
        $('#metaRequester').textContent       = r.requester;
        $('#metaDate').textContent            = r.date;
        $('#metaPurpose').textContent         = r.purpose;

        // Items table
        $('#modalItemsBody').innerHTML = r.items.map((it, i) => `
            <tr>
                <td>${i + 1}</td>
                <td>${it.unit}</td>
                <td>${it.qty}</td>
                <td>${it.name}</td>
                <td>${it.desc}</td>
            </tr>`
        ).join('');

        // Status buttons
        const statuses = [
            { key: 'pending',  cls: 'btn-status-pending',  label: 'Pending'  },
            { key: 'approved', cls: 'btn-status-approve',  label: 'Approved' },
            { key: 'rejected', cls: 'btn-status-reject',   label: 'Rejected' },
        ];
        const btnContainer = $('#modalStatusButtons');
        btnContainer.innerHTML = statuses.map(s =>
            `<button class="${s.cls}${r.status === s.key ? ' active-status' : ''}" data-status="${s.key}">${s.label}</button>`
        ).join('');

        btnContainer.onclick = (e) => {
            const b = e.target.closest('[data-status]');
            if (!b) return;
            r.status = b.dataset.status;
            openPRModal(id);   // re-render modal with updated status
        };

        $('#prModal').classList.add('open');
    }

    function bindPRModal() {
        $('#modalClose').addEventListener('click',  () => $('#prModal').classList.remove('open'));
        $('#modalCancel').addEventListener('click', () => $('#prModal').classList.remove('open'));
        $('#modalSave').addEventListener('click',   () => {
            $('#prModal').classList.remove('open');
            toast('Request updated', 'save');
            renderPR();
        });
    }

    /* ── Init ─────────────────────────────────────────────────── */
    bindSidebar();
    bindPRControls();
    bindPRModal();
    renderPR();

})();