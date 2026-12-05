(function() {
  var root = document.querySelector('.dashboard[data-live-metrics-url]');
  if (!root) return;

  var endpoint = root.getAttribute('data-live-metrics-url');
  var pill = document.getElementById('liveSyncPill');
  var timeEl = document.getElementById('liveSyncTime');
  var refreshBtn = document.getElementById('liveSyncRefreshBtn');
  var inFlight = false;

  function setSyncing(active) {
    if (pill) {
      pill.classList.toggle('is-syncing', active);
    }
  }

  function flashCard(valueEl) {
    var card = valueEl.closest('.stat-card');
    if (!card) return;
    card.classList.remove('kpi-flash');
    void card.offsetWidth;
    card.classList.add('kpi-flash');
  }

  function updateKpis(stats) {
    if (!stats || typeof stats !== 'object') return;
    var nodes = root.querySelectorAll('[data-kpi]');
    nodes.forEach(function(el) {
      var key = el.getAttribute('data-kpi');
      var nextVal;
      if (key === 'paid_revenue') {
        nextVal = stats.paid_revenue_formatted !== undefined ? String(stats.paid_revenue_formatted) : null;
      } else if (stats[key] !== undefined && stats[key] !== null) {
        nextVal = String(stats[key]);
      }
      if (nextVal !== undefined && nextVal !== null && el.textContent.trim() !== nextVal.trim()) {
        el.textContent = nextVal;
        flashCard(el);
      }
    });
  }

  function renderAdminActivity(rows) {
    var tbody = document.getElementById('adminRecentActivityBody');
    if (!tbody || !Array.isArray(rows)) return;
    tbody.innerHTML = '';

    if (rows.length === 0) {
      var emptyTr = document.createElement('tr');
      var emptyTd = document.createElement('td');
      emptyTd.colSpan = 5;
      emptyTd.style.textAlign = 'center';
      emptyTd.style.color = 'var(--ink-muted)';
      emptyTd.style.padding = '24px';
      emptyTd.textContent = 'Belum ada catatan aktivitas kunjungan.';
      emptyTr.appendChild(emptyTd);
      tbody.appendChild(emptyTr);
      return;
    }

    rows.forEach(function(row) {
      var tr = document.createElement('tr');

      var tdTime = document.createElement('td');
      tdTime.className = 'tabular-nums';
      tdTime.textContent = row.visited_at || '-';

      var tdUser = document.createElement('td');
      if (row.user_role) {
        var strong = document.createElement('strong');
        strong.textContent = row.user_name || '-';
        var badge = document.createElement('span');
        badge.className = 'badge badge--gray';
        badge.style.marginLeft = '4px';
        badge.textContent = row.user_role;
        tdUser.appendChild(strong);
        tdUser.appendChild(badge);
      } else {
        var guest = document.createElement('span');
        guest.style.color = 'var(--ink-muted)';
        guest.textContent = row.user_name || 'Guest';
        tdUser.appendChild(guest);
      }

      var tdPage = document.createElement('td');
      tdPage.style.fontFamily = 'var(--font-mono)';
      tdPage.style.fontSize = '0.84rem';
      tdPage.textContent = row.page || '-';

      var tdIp = document.createElement('td');
      tdIp.className = 'tabular-nums';
      tdIp.style.fontSize = '0.84rem';
      tdIp.textContent = row.ip_address || '-';

      var tdBrowser = document.createElement('td');
      tdBrowser.style.color = 'var(--ink-secondary)';
      tdBrowser.textContent = row.browser || 'Other';

      tr.appendChild(tdTime);
      tr.appendChild(tdUser);
      tr.appendChild(tdPage);
      tr.appendChild(tdIp);
      tr.appendChild(tdBrowser);
      tbody.appendChild(tr);
    });
  }

  function renderWorkshopRecentBookings(rows) {
    var list = document.getElementById('workshopRecentBookingsList');
    if (!list || !Array.isArray(rows)) return;
    list.innerHTML = '';

    if (rows.length === 0) {
      var p = document.createElement('p');
      p.style.color = 'var(--ink-muted)';
      p.style.fontSize = '0.9rem';
      p.textContent = 'Belum ada booking masuk untuk bengkel ini.';
      list.appendChild(p);
      return;
    }

    rows.forEach(function(b) {
      var item = document.createElement('div');
      item.style.display = 'flex';
      item.style.justifyContent = 'space-between';
      item.style.alignItems = 'center';
      item.style.gap = '10px';
      item.style.padding = '10px 12px';
      item.style.borderRadius = '8px';
      item.style.background = 'var(--surface-page)';
      item.style.border = '1px solid var(--border-crisp)';

      var left = document.createElement('div');
      left.style.minWidth = '0';

      var nameEl = document.createElement('strong');
      nameEl.style.fontSize = '0.9rem';
      nameEl.style.display = 'block';
      nameEl.style.whiteSpace = 'nowrap';
      nameEl.style.overflow = 'hidden';
      nameEl.style.textOverflow = 'ellipsis';
      nameEl.textContent = b.customer_name || '-';

      var meta = document.createElement('span');
      meta.className = 'tabular-nums';
      meta.style.fontSize = '0.8rem';
      meta.style.color = 'var(--ink-secondary)';
      meta.textContent = (b.booking_date || '-') + ' · ' + (b.booking_time || '-');

      left.appendChild(nameEl);
      left.appendChild(meta);

      var badge = document.createElement('span');
      badge.className = 'badge badge--' + (b.status_color || 'gray');
      badge.textContent = b.status_label || '-';

      item.appendChild(left);
      item.appendChild(badge);
      list.appendChild(item);
    });
  }

  function renderCustomerActiveBookings(rows) {
    var section = document.getElementById('customerActiveBookingsSection');
    var list = document.getElementById('customerActiveBookingsList');
    if (!section || !list || !Array.isArray(rows)) return;

    section.hidden = rows.length === 0;
    list.innerHTML = '';

    var labels = ['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai'];
    rows.forEach(function(b) {
      var card = document.createElement('div');
      card.className = 'card';

      var top = document.createElement('div');
      top.style.display = 'flex';
      top.style.justifyContent = 'space-between';
      top.style.alignItems = 'center';
      top.style.flexWrap = 'wrap';
      top.style.gap = '12px';

      var info = document.createElement('div');

      var titleRow = document.createElement('div');
      titleRow.style.display = 'flex';
      titleRow.style.alignItems = 'center';
      titleRow.style.gap = '8px';
      titleRow.style.flexWrap = 'wrap';

      var wsName = document.createElement('strong');
      wsName.style.fontSize = '1rem';
      wsName.textContent = b.workshop_name || '-';
      titleRow.appendChild(wsName);

      if (b.booking_code) {
        var code = document.createElement('span');
        code.className = 'badge badge--gray tabular-nums';
        code.style.fontFamily = 'var(--font-mono)';
        code.textContent = b.booking_code;
        titleRow.appendChild(code);
      }

      var metaRow = document.createElement('div');
      metaRow.style.display = 'flex';
      metaRow.style.gap = '14px';
      metaRow.style.flexWrap = 'wrap';
      metaRow.style.marginTop = '4px';
      metaRow.style.fontSize = '0.84rem';
      metaRow.style.color = 'var(--ink-secondary)';

      var dateSpan = document.createElement('span');
      dateSpan.className = 'tabular-nums';
      dateSpan.textContent = (b.booking_date || '-') + ' · ' + (b.booking_time || '-');

      var priceSpan = document.createElement('span');
      priceSpan.className = 'tabular-nums';
      priceSpan.style.fontWeight = '600';
      priceSpan.style.color = 'var(--ink-primary)';
      priceSpan.textContent = b.total_price_formatted || 'Rp0';

      metaRow.appendChild(dateSpan);
      metaRow.appendChild(priceSpan);
      info.appendChild(titleRow);
      info.appendChild(metaRow);

      var actions = document.createElement('div');
      actions.style.display = 'flex';
      actions.style.alignItems = 'center';
      actions.style.gap = '8px';

      var badge = document.createElement('span');
      badge.className = 'badge badge--' + (b.status_color || 'gray');
      badge.textContent = b.status_label || '-';

      var inv = document.createElement('a');
      inv.href = b.invoice_url || '#';
      inv.className = 'btn btn--outline btn--sm';
      inv.textContent = 'Invoice';

      actions.appendChild(badge);
      actions.appendChild(inv);
      top.appendChild(info);
      top.appendChild(actions);

      var tracker = document.createElement('div');
      tracker.className = 'status-tracker';
      var curIdx = Number(b.status_step || 0);
      labels.forEach(function(lbl, idx) {
        var step = document.createElement('div');
        step.className = 'status-step' + (idx < curIdx ? ' is-done' : (idx === curIdx ? ' is-current' : ''));
        var dot = document.createElement('span');
        dot.className = 'status-step__dot';
        dot.textContent = String(idx + 1);
        var txt = document.createElement('span');
        txt.textContent = lbl;
        step.appendChild(dot);
        step.appendChild(txt);
        tracker.appendChild(step);
      });

      card.appendChild(top);
      card.appendChild(tracker);
      list.appendChild(card);
    });
  }

  function renderCustomerRecentBookings(rows) {
    var list = document.getElementById('customerRecentBookingsList');
    var empty = document.getElementById('customerRecentBookingsEmpty');
    if (!list || !Array.isArray(rows)) return;

    list.innerHTML = '';
    if (rows.length === 0) {
      list.hidden = true;
      if (empty) empty.hidden = false;
      return;
    }

    list.hidden = false;
    if (empty) empty.hidden = true;

    rows.forEach(function(b) {
      var card = document.createElement('div');
      card.className = 'card';
      card.style.display = 'flex';
      card.style.justifyContent = 'space-between';
      card.style.alignItems = 'center';
      card.style.flexWrap = 'wrap';
      card.style.gap = '12px';
      card.style.padding = '16px 20px';

      var left = document.createElement('div');
      var top = document.createElement('div');
      top.style.display = 'flex';
      top.style.alignItems = 'center';
      top.style.gap = '8px';
      top.style.flexWrap = 'wrap';

      var wsName = document.createElement('strong');
      wsName.style.fontSize = '0.96rem';
      wsName.textContent = b.workshop_name || '-';
      top.appendChild(wsName);

      if (b.booking_code) {
        var code = document.createElement('span');
        code.className = 'badge badge--gray tabular-nums';
        code.style.fontFamily = 'var(--font-mono)';
        code.textContent = b.booking_code;
        top.appendChild(code);
      }

      var sub = document.createElement('p');
      sub.className = 'tabular-nums';
      sub.style.fontSize = '0.84rem';
      sub.style.color = 'var(--ink-secondary)';
      sub.style.marginTop = '4px';
      sub.textContent = (b.booking_date || '-') + ' · ' + (b.booking_time || '-') + ' · ' + (b.total_price_formatted || 'Rp0');

      left.appendChild(top);
      left.appendChild(sub);

      var right = document.createElement('div');
      right.style.display = 'flex';
      right.style.alignItems = 'center';
      right.style.gap = '8px';

      var badge = document.createElement('span');
      badge.className = 'badge badge--' + (b.status_color || 'gray');
      badge.textContent = b.status_label || '-';

      var inv = document.createElement('a');
      inv.href = b.invoice_url || '#';
      inv.className = 'btn btn--outline btn--sm';
      inv.textContent = 'Invoice';

      right.appendChild(badge);
      right.appendChild(inv);
      card.appendChild(left);
      card.appendChild(right);
      list.appendChild(card);
    });
  }

  function applyLivePayload(data) {
    if (!data || typeof data !== 'object') return;
    if (timeEl && data.updated_at) {
      timeEl.textContent = 'Live · ' + data.updated_at;
    }

    updateKpis(data.stats);

    if (data.role === 'admin') {
      renderAdminActivity(data.recent_activity);
      if (typeof window.otogapUpdateAdminStatusChart === 'function' && data.booking_status_counts) {
        window.otogapUpdateAdminStatusChart(data.booking_status_counts);
      }
    } else if (data.role === 'bengkel' && data.has_workshop) {
      renderWorkshopRecentBookings(data.recent_bookings);
      if (typeof window.otogapUpdateWorkshopStatusChart === 'function' && data.status_data) {
        window.otogapUpdateWorkshopStatusChart(data.status_data);
      }
    } else if (data.role === 'customer') {
      renderCustomerActiveBookings(data.active_bookings);
      renderCustomerRecentBookings(data.recent_bookings);
    }
  }

  function fetchLiveMetrics() {
    if (inFlight) return;
    inFlight = true;
    setSyncing(true);

    fetch(endpoint, { headers: { 'Accept': 'application/json' } })
      .then(function(res) { return res.ok ? res.json() : null; })
      .then(function(data) {
        if (data) applyLivePayload(data);
      })
      .catch(function() {})
      .finally(function() {
        inFlight = false;
        setSyncing(false);
      });
  }

  if (refreshBtn) {
    refreshBtn.addEventListener('click', function() {
      fetchLiveMetrics();
    });
  }

  window.addEventListener('otogap:live-refresh', fetchLiveMetrics);
  setInterval(function() {
    if (!document.hidden) fetchLiveMetrics();
  }, 12000);
})();
