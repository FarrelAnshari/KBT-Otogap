<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="@yield('meta_description', 'OtoGap adalah platform pencarian bengkel mobil dan motor terverifikasi dengan peta interaktif, estimasi biaya transparan, dan booking servis online.')">
  <meta name="theme-color" content="#16181D">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="OtoGap">
  <meta property="og:title" content="@yield('title', 'OtoGap') — OtoGap">
  <meta property="og:description" content="@yield('meta_description', 'Temukan bengkel terverifikasi terdekat di peta interaktif, bandingkan estimasi tarif, dan booking servis tanpa antre.')">
  <meta property="og:image" content="{{ asset('logo.svg') }}">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  <title>@yield('title', 'OtoGap') — OtoGap</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css?v=11') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=3') }}">
  <script>
    (function() {
      try {
        var saved = localStorage.getItem('otogap_theme');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.dataset.theme = saved || (prefersDark ? 'dark' : 'light');
      } catch (e) {}
    })();
  </script>
  @yield('head')
</head>
<body class="@yield('body_class')">

<header class="navbar" id="siteNavbar">
  <div class="container navbar__inner">
    <a href="{{ route('home') }}" class="brand" aria-label="OtoGap Beranda">
      @include('components.brand-logo', ['size' => 'md'])
    </a>

    <nav class="navlinks" aria-label="Navigasi utama">
      <a href="{{ route('home') }}" class="navlink {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
      <a href="{{ route('workshops.index') }}" class="navlink {{ request()->routeIs('workshops.*') ? 'is-active' : '' }}">Cari Bengkel</a>
      <a href="{{ route('layanan') }}" class="navlink {{ request()->routeIs('layanan') ? 'is-active' : '' }}">Layanan</a>
      <a href="{{ route('promos.index') }}" class="navlink {{ request()->routeIs('promos.index') ? 'is-active' : '' }}">Promo</a>
      <a href="{{ route('tentang') }}" class="navlink {{ request()->routeIs('tentang') ? 'is-active' : '' }}">Tentang Kami</a>
    </nav>

    <div class="navbar__actions">
      <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Ganti tema tampilan" title="Ganti tema Light / Dark">
        <i data-lucide="moon" class="icon-sm" id="themeToggleIcon"></i>
      </button>
      @auth
        @php
          $navNotifications = collect();
          $unreadNotifCount = 0;
          try {
            if (\Illuminate\Support\Facades\Schema::hasTable('app_notifications')) {
              $navNotifications = \App\Models\AppNotification::where('user_id', Auth::id())
                ->orderByDesc('created_at')
                ->take(5)
                ->get();
              $unreadNotifCount = \App\Models\AppNotification::where('user_id', Auth::id())
                ->whereNull('read_at')
                ->count();
            }
          } catch (\Throwable $e) {
            $navNotifications = collect();
            $unreadNotifCount = 0;
          }
        @endphp

        <div class="notif-wrap" id="notifWrap">
          <button type="button" class="notif-btn" id="notifToggleBtn" aria-label="Notifikasi" aria-expanded="false" aria-controls="notifMenu">
            <i data-lucide="bell" class="icon-sm"></i>
            <span class="notif-badge" id="notifBadge" {{ $unreadNotifCount > 0 ? '' : 'hidden' }}>{{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}</span>
          </button>
          <div class="notif-menu" id="notifMenu" role="region" aria-label="Daftar Notifikasi">
            <div class="notif-menu__head">
              <strong>Notifikasi</strong>
              <form action="{{ route('notifications.readAll') }}" method="POST" id="notifReadAllForm" style="margin:0;{{ $unreadNotifCount > 0 ? '' : 'display:none;' }}">
                @csrf
                <button type="submit" class="notif-mark-all">Tandai dibaca</button>
              </form>
            </div>
            @if(app()->environment('local'))
              <div class="notif-bot-bar">
                <span class="notif-bot-bar__status">
                  <span class="notif-bot-dot" id="liveBotDot"></span>
                  <span id="liveBotStatusText">Bot Simulasi: Aktif</span>
                </span>
                <span class="notif-bot-bar__actions">
                  <button type="button" class="notif-bot-btn" id="liveBotToggleBtn">Jeda</button>
                  <button type="button" class="notif-bot-btn" id="liveBotPulseBtn">Picu</button>
                </span>
              </div>
            @endif
            <div class="notif-menu__list" id="notifMenuList">
              @forelse($navNotifications as $notif)
                <form action="{{ route('notifications.read', $notif->id) }}" method="POST" style="margin:0;">
                  @csrf
                  <button type="submit" class="notif-item {{ $notif->read_at ? '' : 'is-unread' }}">
                    <div class="notif-item__title">{{ $notif->title }}</div>
                    <div class="notif-item__msg">{{ \Illuminate\Support\Str::limit($notif->message, 84) }}</div>
                    <div class="notif-item__time">{{ $notif->created_at->diffForHumans() }}</div>
                  </button>
                </form>
              @empty
                <div class="notif-empty">Belum ada notifikasi baru.</div>
              @endforelse
            </div>
            <a href="{{ route('notifications.index') }}" class="notif-menu__foot">Lihat Semua Notifikasi</a>
          </div>
        </div>

        <span class="nav-divider" aria-hidden="true"></span>

        <a href="{{ route('dashboard') }}" class="nav-user-pill" title="Buka Dashboard">
          <span class="nav-user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
          <span class="nav-user-name">{{ Auth::user()->name }}</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline-flex;">
          @csrf
          <button type="submit" class="nav-logout-btn" title="Keluar dari akun">
            <i data-lucide="log-out" class="icon-sm"></i>
            <span>Keluar</span>
          </button>
        </form>
      @else
        <span class="nav-divider" aria-hidden="true"></span>
        <a href="{{ route('login') }}" class="btn btn--ghost btn--sm">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Daftar</a>
      @endauth
    </div>

    <button type="button" class="navtoggle" id="mobileNavOpen" aria-label="Buka menu navigasi" aria-controls="mobileNavDrawer" aria-expanded="false">
      <i data-lucide="menu" class="icon"></i>
    </button>
  </div>
</header>

<dialog class="app-drawer" id="mobileNavDrawer" aria-label="Menu navigasi">
  <div class="app-drawer__panel">
    <div class="app-drawer__head">
      <a href="{{ route('home') }}" class="brand" aria-label="OtoGap Beranda">
        @include('components.brand-logo', ['size' => 'sm'])
      </a>
      <button type="button" class="app-drawer__close" id="mobileNavClose" aria-label="Tutup menu" autofocus>
        <i data-lucide="x" class="icon"></i>
      </button>
    </div>

    <nav class="app-drawer__nav" aria-label="Menu mobile">
      <a href="{{ route('home') }}" class="app-drawer__link {{ request()->routeIs('home') ? 'is-active' : '' }}">
        <i data-lucide="home" class="icon"></i> Beranda
      </a>
      <a href="{{ route('workshops.index') }}" class="app-drawer__link {{ request()->routeIs('workshops.*') ? 'is-active' : '' }}">
        <i data-lucide="map-pin" class="icon"></i> Cari Bengkel
      </a>
      <a href="{{ route('layanan') }}" class="app-drawer__link {{ request()->routeIs('layanan') ? 'is-active' : '' }}">
        <i data-lucide="wrench" class="icon"></i> Layanan
      </a>
      <a href="{{ route('promos.index') }}" class="app-drawer__link {{ request()->routeIs('promos.index') ? 'is-active' : '' }}">
        <i data-lucide="tag" class="icon"></i> Promo
      </a>
      <a href="{{ route('tentang') }}" class="app-drawer__link {{ request()->routeIs('tentang') ? 'is-active' : '' }}">
        <i data-lucide="info" class="icon"></i> Tentang Kami
      </a>
    </nav>

    <div class="app-drawer__footer">
      @auth
        <a href="{{ route('notifications.index') }}" class="btn btn--outline btn--full">
          <i data-lucide="bell" class="icon-sm"></i>
          <span>Notifikasi</span>
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn--charcoal btn--full">
          <i data-lucide="layout-dashboard" class="icon-sm"></i>
          <span>Dashboard ({{ Auth::user()->name }})</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn--outline btn--full">
            <i data-lucide="log-out" class="icon-sm"></i>
            <span>Keluar</span>
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn btn--outline btn--full">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn--primary btn--full">Daftar Sekarang</a>
      @endauth
    </div>
  </div>
</dialog>

<main>
  @yield('content')
</main>

<footer class="footer">
  <div class="container footer__grid">
    <div class="footer__brand">
      @include('components.brand-logo', ['size' => 'md', 'light' => true])
      <p>Platform pencarian, estimasi harga transparan, dan booking bengkel otomotif terverifikasi di Indonesia.</p>
      <div class="footer__social">
        <a href="#" aria-label="Instagram"><i data-lucide="instagram" class="icon-sm"></i></a>
        <a href="#" aria-label="Facebook"><i data-lucide="facebook" class="icon-sm"></i></a>
        <a href="#" aria-label="LinkedIn"><i data-lucide="linkedin" class="icon-sm"></i></a>
      </div>
    </div>

    <div class="footer__col">
      <h4>Platform</h4>
      <a href="{{ route('workshops.index') }}">Cari Bengkel</a>
      <a href="{{ route('layanan') }}">Kategori Layanan</a>
      <a href="{{ route('tentang') }}">Tentang Kami</a>
      <a href="{{ route('register', ['role' => 'bengkel']) }}">Daftar Mitra</a>
    </div>

    <div class="footer__col">
      <h4>Dukungan</h4>
      <a href="{{ route('emergency.index') }}">Darurat SOS</a>
      <a href="{{ route('bookings.track') }}">Lacak Booking</a>
      <a href="{{ route('contact.show') }}">Hubungi Kami</a>
      <a href="{{ route('home') }}#faq">Pertanyaan Umum</a>
      <a href="{{ route('login') }}">Masuk Akun</a>
    </div>

    <div class="footer__col">
      <h4>Info Promo</h4>
      <p style="font-size:0.86rem;">Dapatkan kabar bengkel mitra baru dan promo servis berkala.</p>
      <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter" onsubmit="event.preventDefault(); var form = this; fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: new FormData(form) }).then(function(r) { return r.json().then(function(d) { return { ok: r.ok, data: d }; }); }).then(function(res) { if (res.ok) { window.showOtogapToast(res.data.message || 'Berhasil berlangganan info promo.', 'success'); form.reset(); } else { window.showOtogapToast((res.data && res.data.message) || 'Periksa kembali email Anda.', 'error'); } }).catch(function() { form.submit(); });">
        @csrf
        <label for="newsletterEmail" class="sr-only">Alamat email</label>
        <input id="newsletterEmail" name="email" type="email" placeholder="Alamat email" required>
        <button type="submit" aria-label="Kirim email">
          <i data-lucide="send" class="icon-sm"></i>
        </button>
      </form>
    </div>
  </div>

  <div class="container footer__bottom">
    <span>&copy; {{ date('Y') }} OtoGap. Seluruh hak cipta dilindungi.</span>
    <span style="display:flex;gap:16px;">
      <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a>
      <a href="{{ route('legal.terms') }}">Syarat &amp; Ketentuan</a>
    </span>
  </div>
</footer>

@if(session('success'))
<div class="toast toast--success" role="status" id="flashToast">
  <i data-lucide="check-circle-2" class="icon"></i>
  <span>{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div class="toast toast--error" role="alert" id="flashToast">
  <i data-lucide="alert-circle" class="icon"></i>
  <span>{{ session('error') }}</span>
</div>
@endif

<div class="floating-actions">
  <button type="button" id="scrollTopBtn" class="fab-btn fab-btn--top" aria-label="Kembali ke atas" onclick="window.scrollTo({top:0})">
    <i data-lucide="arrow-up" class="icon"></i>
  </button>
  <a href="https://wa.me/6281234567890?text=Halo%20OtoGap%2C%20saya%20butuh%20bantuan" target="_blank" rel="noopener" class="fab-btn fab-btn--wa" aria-label="Chat WhatsApp Support">
    <i data-lucide="message-circle" class="icon"></i>
  </a>
</div>

<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script>
window.showOtogapToast = function(message, type) {
  var existing = document.getElementById('dynamicToast');
  if (existing) existing.remove();
  var toast = document.createElement('div');
  toast.id = 'dynamicToast';
  toast.className = 'toast toast--' + (type === 'error' ? 'error' : 'success');
  toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
  var iconName = type === 'error' ? 'alert-circle' : 'check-circle-2';
  toast.innerHTML = '<i data-lucide="' + iconName + '" class="icon"></i><span></span>';
  toast.querySelector('span').textContent = message;
  document.body.appendChild(toast);
  if (window.lucide) lucide.createIcons();
  setTimeout(function() {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 220ms ease';
    setTimeout(function() { toast.remove(); }, 240);
  }, 3200);
};

window.setupDialogDrawer = function(dialogId, openBtnId, closeBtnId) {
  var dialog = document.getElementById(dialogId);
  var openBtn = document.getElementById(openBtnId);
  var closeBtn = document.getElementById(closeBtnId);
  if (!dialog || !openBtn) return;

  function openDrawer() {
    if (typeof dialog.showModal === 'function') {
      dialog.showModal();
    } else {
      dialog.setAttribute('open', '');
    }
    openBtn.setAttribute('aria-expanded', 'true');
  }

  function closeDrawer() {
    if (typeof dialog.close === 'function' && dialog.open) {
      dialog.close();
    } else {
      dialog.removeAttribute('open');
    }
    openBtn.setAttribute('aria-expanded', 'false');
  }

  openBtn.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  dialog.addEventListener('click', function(e) {
    if (e.target === dialog) closeDrawer();
  });
  dialog.addEventListener('close', function() {
    openBtn.setAttribute('aria-expanded', 'false');
  });
};

document.addEventListener('DOMContentLoaded', function() {
  if (window.lucide) {
    lucide.createIcons();
  }

  window.setupDialogDrawer('mobileNavDrawer', 'mobileNavOpen', 'mobileNavClose');
  window.setupDialogDrawer('dashNavDrawer', 'dashDrawerOpen', 'dashDrawerClose');

  var notifToggleBtn = document.getElementById('notifToggleBtn');
  var notifMenu = document.getElementById('notifMenu');
  if (notifToggleBtn && notifMenu) {
    notifToggleBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      var open = notifMenu.classList.toggle('is-open');
      notifToggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function(e) {
      if (!notifMenu.contains(e.target) && e.target !== notifToggleBtn) {
        notifMenu.classList.remove('is-open');
        notifToggleBtn.setAttribute('aria-expanded', 'false');
      }
    });
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && notifMenu.classList.contains('is-open')) {
        notifMenu.classList.remove('is-open');
        notifToggleBtn.setAttribute('aria-expanded', 'false');
      }
    });

    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    var notifBadge = document.getElementById('notifBadge');
    var notifMenuList = document.getElementById('notifMenuList');
    var notifReadAllForm = document.getElementById('notifReadAllForm');
    var lastTopNotifId = @json($navNotifications->first()?->id ?? 0);

    function renderNotificationDropdown(data, notifyNew) {
      if (!data) return;
      var unread = Number(data.unread_count || 0);
      if (notifBadge) {
        if (unread > 0) {
          notifBadge.textContent = unread > 9 ? '9+' : String(unread);
          notifBadge.hidden = false;
        } else {
          notifBadge.hidden = true;
        }
      }
      if (notifReadAllForm) {
        notifReadAllForm.style.display = unread > 0 ? '' : 'none';
      }
      if (notifMenuList && Array.isArray(data.items)) {
        notifMenuList.innerHTML = '';
        if (data.items.length === 0) {
          var empty = document.createElement('div');
          empty.className = 'notif-empty';
          empty.textContent = 'Belum ada notifikasi baru.';
          notifMenuList.appendChild(empty);
        } else {
          data.items.forEach(function(item) {
            var form = document.createElement('form');
            form.action = item.read_url;
            form.method = 'POST';
            form.style.margin = '0';

            var tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;
            form.appendChild(tokenInput);

            var btn = document.createElement('button');
            btn.type = 'submit';
            btn.className = 'notif-item' + (item.is_unread ? ' is-unread' : '');

            var title = document.createElement('div');
            title.className = 'notif-item__title';
            title.textContent = item.title;

            var msg = document.createElement('div');
            msg.className = 'notif-item__msg';
            msg.textContent = item.message;

            var time = document.createElement('div');
            time.className = 'notif-item__time';
            time.textContent = item.time_ago;

            btn.appendChild(title);
            btn.appendChild(msg);
            btn.appendChild(time);
            form.appendChild(btn);
            notifMenuList.appendChild(form);
          });

          var newest = data.items[0];
          if (notifyNew && newest && Number(newest.id) > Number(lastTopNotifId || 0)) {
            if (window.showOtogapToast) {
              window.showOtogapToast(newest.title + ' — ' + newest.message, 'success');
            }
            window.dispatchEvent(new CustomEvent('otogap:live-refresh', { detail: { source: 'notification' } }));
          }
          if (newest) {
            lastTopNotifId = Number(newest.id);
          }
        }
      }
    }

    function pollNotifications(notifyNew) {
      return fetch("{{ route('notifications.poll') }}", {
        headers: { 'Accept': 'application/json' }
      }).then(function(res) {
        return res.ok ? res.json() : null;
      }).then(function(data) {
        if (data) renderNotificationDropdown(data, notifyNew);
        return data;
      }).catch(function() { return null; });
    }

    if (notifReadAllForm) {
      notifReadAllForm.addEventListener('submit', function(e) {
        e.preventDefault();
        fetch(notifReadAllForm.action, {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        }).then(function() {
          pollNotifications(false);
        }).catch(function() {
          notifReadAllForm.submit();
        });
      });
    }

    setInterval(function() {
      if (!document.hidden) pollNotifications(true);
    }, 15000);

    @if(app()->environment('local'))
    var BOT_KEY = 'otogap_live_bot_enabled';
    var botDot = document.getElementById('liveBotDot');
    var botStatusText = document.getElementById('liveBotStatusText');
    var botToggleBtn = document.getElementById('liveBotToggleBtn');
    var botPulseBtn = document.getElementById('liveBotPulseBtn');
    var botTimer = null;

    function isBotEnabled() {
      try {
        var val = localStorage.getItem(BOT_KEY);
        return val === null ? true : val === '1';
      } catch (e) { return true; }
    }

    function syncBotUi() {
      var on = isBotEnabled();
      if (botDot) botDot.classList.toggle('is-paused', !on);
      if (botStatusText) botStatusText.textContent = on ? 'Bot Simulasi: Aktif' : 'Bot Simulasi: Dijeda';
      if (botToggleBtn) botToggleBtn.textContent = on ? 'Jeda' : 'Aktifkan';
    }

    function runBotWave(forcedCount) {
      return fetch("{{ route('demo.bot.tick') }}", {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(forcedCount ? { count: forcedCount } : {})
      }).then(function(res) {
        return res.ok ? res.json() : null;
      }).then(function(res) {
        pollNotifications(true);
        if (res && Array.isArray(res.events) && res.events.length > 0) {
          window.dispatchEvent(new CustomEvent('otogap:live-refresh', { detail: { source: 'bot', events: res.events } }));
        }
        return res;
      }).catch(function() { return null; });
    }

    function scheduleNextBotWave() {
      if (botTimer) clearTimeout(botTimer);
      if (!isBotEnabled()) return;
      // Random delay between 12 and 26 seconds for organic multi-role bursts
      var delayMs = Math.floor(12000 + Math.random() * 14000);
      botTimer = setTimeout(function() {
        if (!document.hidden && isBotEnabled()) {
          runBotWave(null).finally(scheduleNextBotWave);
        } else {
          scheduleNextBotWave();
        }
      }, delayMs);
    }

    if (botToggleBtn) {
      botToggleBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        var next = !isBotEnabled();
        try { localStorage.setItem(BOT_KEY, next ? '1' : '0'); } catch (err) {}
        syncBotUi();
        if (next) scheduleNextBotWave();
        else if (botTimer) clearTimeout(botTimer);
      });
    }

    if (botPulseBtn) {
      botPulseBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        botPulseBtn.disabled = true;
        runBotWave(2).finally(function() {
          botPulseBtn.disabled = false;
        });
      });
    }

    syncBotUi();
    if (isBotEnabled()) {
      setTimeout(function() {
        if (!document.hidden && isBotEnabled()) {
          runBotWave(null).finally(scheduleNextBotWave);
        } else {
          scheduleNextBotWave();
        }
      }, 4500);
    }
    @endif
  }

  var flashToast = document.getElementById('flashToast');
  if (flashToast) {
    setTimeout(function() {
      flashToast.style.opacity = '0';
      flashToast.style.transition = 'opacity 240ms ease';
      setTimeout(function() { flashToast.remove(); }, 260);
    }, 3600);
  }

  var navbar = document.getElementById('siteNavbar');
  var topBtn = document.getElementById('scrollTopBtn');
  window.addEventListener('scroll', function() {
    if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 8);
    if (topBtn) topBtn.classList.toggle('is-visible', window.scrollY > 360);
  }, { passive: true });

  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register("{{ asset('sw.js') }}").catch(function() {});
  }

  var themeBtn = document.getElementById('themeToggleBtn');
  function syncThemeIcon() {
    if (!themeBtn) return;
    var isDark = document.documentElement.dataset.theme === 'dark';
    themeBtn.innerHTML = '<i data-lucide="' + (isDark ? 'sun' : 'moon') + '" class="icon-sm"></i>';
    themeBtn.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
    if (window.lucide) lucide.createIcons();
  }
  syncThemeIcon();
  if (themeBtn) {
    themeBtn.addEventListener('click', function() {
      var next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
      document.documentElement.dataset.theme = next;
      try { localStorage.setItem('otogap_theme', next); } catch (e) {}
      syncThemeIcon();
      window.dispatchEvent(new CustomEvent('otogap:theme-changed', { detail: { theme: next } }));
    });
  }
});
</script>
@yield('scripts')
</body>
</html>
