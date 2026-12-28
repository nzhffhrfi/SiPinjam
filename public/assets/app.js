$(function () {
    const isAdmin = document.body.dataset.role === 'admin';
    const csrfHeader = $('meta[name="csrf-header"]').attr('content');
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const csrfName = $('meta[name="csrf-name"]').attr('content');
    let resources = [];

    $('#today-label').text(new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(new Date()));
    $('#user-avatar').text(($('.profile-copy strong').text() || 'S').trim().charAt(0).toUpperCase());

    $.ajaxSetup({
        beforeSend: function (xhr) {
            if (csrfHeader && csrfToken) xhr.setRequestHeader(csrfHeader, csrfToken);
            if (csrfName && csrfToken) xhr.setRequestHeader(csrfName, csrfToken);
        }
    });

    function request(method, url, data) {
        return $.ajax({ method, url, data: data ? JSON.stringify(data) : undefined, contentType: 'application/json', dataType: 'json' });
    }

    function toast(message, error) {
        const $toast = $('#app-toast');
        $toast.toggleClass('toast-error', !!error);
        $toast.find('.toast-body').text(message);
        bootstrap.Toast.getOrCreateInstance($toast[0], { delay: 3500 }).show();
    }

    function cardMarkup(item) {
        const room = item.category === 'Ruangan';
        const icon = room ? 'bi-door-open' : 'bi-box-seam';
        const tint = room ? 'room' : 'inventory';
        const description = item.description || 'Fasilitas kampus siap digunakan untuk mendukung kegiatanmu.';
        const manage = isAdmin ? `<div class="resource-manage"><button class="resource-edit" data-id="${item.id}" aria-label="Edit ${escapeHtml(item.name)}"><i class="bi bi-pencil-square"></i></button><button class="resource-delete" data-id="${item.id}" aria-label="Hapus ${escapeHtml(item.name)}"><i class="bi bi-trash3"></i></button></div>` : '';
        return `<article class="resource-card"><div class="resource-card-top"><span class="resource-icon ${tint}"><i class="bi ${icon}"></i></span><span class="category-pill ${tint}">${escapeHtml(item.category)}</span></div><h3>${escapeHtml(item.name)}</h3><p>${escapeHtml(description)}</p><div class="resource-meta"><span><i class="bi bi-geo-alt"></i>${escapeHtml(item.location)}</span><span><i class="bi bi-stack"></i>${room ? '1 ruang' : `${item.quantity} unit`}</span></div><button class="resource-book" data-id="${item.id}">Ajukan peminjaman <i class="bi bi-arrow-up-right"></i></button>${manage}</article>`;
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char];
        });
    }

    function loadResources() {
        return request('GET', '/api/resources').done(function (response) {
            resources = response.data;
            renderResources();
            const options = resources.map(function (item) {
                return `<option value="${item.id}" data-category="${escapeHtml(item.category)}" data-quantity="${item.quantity}">${escapeHtml(item.name)} · ${escapeHtml(item.category)}</option>`;
            }).join('');
            $('#booking-resource').html(options || '<option value="">Belum ada fasilitas</option>');
            updateQuantityField();
        });
    }

    function renderResources() {
        const filter = $('#resource-filter').val() || 'Semua';
        const visible = resources.filter(item => filter === 'Semua' || item.category === filter);
        $('#resource-list').html(visible.length ? visible.map(cardMarkup).join('') : '<div class="empty-state">Belum ada fasilitas pada kategori ini.</div>');
    }

    function loadBookings() {
        return request('GET', '/api/bookings').done(function (response) {
            const rows = response.data.map(function (item) {
                const statusClass = { 'Menunggu': 'pending', 'Disetujui': 'approved', 'Ditolak': 'rejected', 'Selesai': 'completed' }[item.status] || 'pending';
                const date = item.start_date === item.end_date ? item.start_date : `${item.start_date} — ${item.end_date}`;
                const adminControls = isAdmin && item.status === 'Menunggu'
                    ? `<button class="table-action approve-booking" data-id="${item.id}" title="Setujui"><i class="bi bi-check-lg"></i></button><button class="table-action reject-booking" data-id="${item.id}" title="Tolak"><i class="bi bi-x-lg"></i></button>`
                    : '';
                const cancel = (item.status === 'Menunggu' && (!isAdmin || item.user_id)) ? `<button class="table-action cancel-booking" data-id="${item.id}" title="Batalkan"><i class="bi bi-trash3"></i></button>` : '';
                return `<tr><td><div class="table-resource"><span class="mini-resource-icon"><i class="bi ${item.category === 'Ruangan' ? 'bi-door-open' : 'bi-box-seam'}"></i></span><div><strong>${escapeHtml(item.resource_name)}</strong><small>${escapeHtml(item.category)} · ${item.quantity} unit</small></div></div></td>${isAdmin ? `<td>${escapeHtml(item.full_name)}</td>` : ''}<td class="date-cell">${escapeHtml(date)}</td><td class="purpose-cell">${escapeHtml(item.purpose)}</td><td><span class="status-pill ${statusClass}">${escapeHtml(item.status)}</span></td><td><div class="table-actions">${adminControls}${cancel}</div></td></tr>`;
            }).join('');
            const columns = isAdmin ? 6 : 5;
            $('#booking-list').html(rows || `<tr><td colspan="${columns}" class="empty-cell">Belum ada peminjaman. Buat permintaan pertamamu.</td></tr>`);
        });
    }

    function loadDashboard() {
        return request('GET', '/api/dashboard').done(function (response) {
            $('#stat-total').text(response.stats.resources);
            $('#stat-rooms').text(response.stats.rooms);
            $('#stat-inventory').text(response.stats.inventory);
            $('#stat-pending').text(response.stats.pending);
        });
    }

    function reloadAll() {
        return $.when(loadDashboard(), loadResources(), loadBookings());
    }

    function updateQuantityField() {
        const $option = $('#booking-resource option:selected');
        const room = $option.data('category') === 'Ruangan';
        $('#booking-quantity').val(1).attr('max', $option.data('quantity') || 1);
        $('#booking-quantity').closest('.mt-3').toggle(!room);
    }

    $('#resource-filter').on('change', renderResources);
    $('#booking-resource').on('change', updateQuantityField);
    $('#menu-toggle').on('click', function () { $('.sidebar').toggleClass('sidebar-open'); });

    $(document).on('click', '.resource-book', function () {
        $('#booking-resource').val(String($(this).data('id'))).trigger('change');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('bookingModal')).show();
    });

    $('#booking-form').on('submit', function (event) {
        event.preventDefault();
        const values = Object.fromEntries(new FormData(this).entries());
        values.quantity = Number(values.quantity);
        request('POST', '/api/bookings', values).done(function (response) {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('bookingModal')).hide();
            $('#booking-form')[0].reset();
            toast(response.message);
            reloadAll();
        }).fail(showError);
    });

    function showError(xhr) {
        const message = xhr.responseJSON?.message || 'Permintaan gagal diproses. Periksa koneksi dan coba lagi.';
        const errors = xhr.responseJSON?.errors;
        toast(errors ? Object.values(errors).join(' ') : message, true);
    }

    if (isAdmin) {
        function openResource(item) {
            $('#resource-form')[0].reset();
            $('#resource-id').val(item ? item.id : '');
            $('#resource-modal-title').text(item ? 'Edit fasilitas' : 'Tambah fasilitas');
            if (item) {
                $('#resource-name').val(item.name);
                $('#resource-category').val(item.category);
                $('#resource-location').val(item.location);
                $('#resource-quantity').val(item.quantity);
                $('#resource-description').val(item.description);
            }
            $('#resource-quantity').prop('readonly', $('#resource-category').val() === 'Ruangan').val($('#resource-category').val() === 'Ruangan' ? 1 : $('#resource-quantity').val());
            bootstrap.Modal.getOrCreateInstance(document.getElementById('resourceModal')).show();
        }

        $('#add-resource').on('click', function () { openResource(null); });
        $('#resource-category').on('change', function () {
            const room = $(this).val() === 'Ruangan';
            $('#resource-quantity').prop('readonly', room);
            if (room) $('#resource-quantity').val(1);
        });
        $(document).on('click', '.resource-edit', function () {
            const item = resources.find(resource => Number(resource.id) === Number($(this).data('id')));
            if (item) openResource(item);
        });
        $('#resource-form').on('submit', function (event) {
            event.preventDefault();
            const values = Object.fromEntries(new FormData(this).entries());
            values.quantity = Number(values.quantity);
            const id = $('#resource-id').val();
            request(id ? 'PUT' : 'POST', id ? `/api/resources/${id}` : '/api/resources', values).done(function (response) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('resourceModal')).hide();
                toast(response.message);
                reloadAll();
            }).fail(showError);
        });
        $(document).on('click', '.resource-delete', function () {
            const id = $(this).data('id');
            if (window.confirm('Hapus fasilitas ini?')) request('DELETE', `/api/resources/${id}`).done(function (response) {
                toast(response.message);
                reloadAll();
            }).fail(showError);
        });
        $(document).on('click', '.approve-booking', function () {
            request('PUT', `/api/bookings/${$(this).data('id')}`, { status: 'Disetujui' }).done(function (response) {
                toast(response.message);
                reloadAll();
            }).fail(showError);
        });
        $(document).on('click', '.reject-booking', function () {
            request('PUT', `/api/bookings/${$(this).data('id')}`, { status: 'Ditolak' }).done(function (response) {
                toast(response.message);
                reloadAll();
            }).fail(showError);
        });
    }

    $(document).on('click', '.cancel-booking', function () {
        if (window.confirm('Batalkan permintaan peminjaman ini?')) request('DELETE', `/api/bookings/${$(this).data('id')}`).done(function (response) {
            toast(response.message);
            reloadAll();
        }).fail(showError);
    });

    reloadAll().fail(showError);
});
