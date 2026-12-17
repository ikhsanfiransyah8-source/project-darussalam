<?php
/**
 * Komponen Interaktif Live Lokasi (Leaflet + GPS Real-Time + Rute + Satelit)
 * Pondok Pesantren Darussalam Rajapolah Tasikmalaya
 * Koordinat Resmi: -7.1932, 108.1973
 */
$liveMapId = $liveMapId ?? 'darussalamLiveMap';
$site = $site ?? getSiteSettings();
?>
<!-- Leaflet CSS & JS (dimuat non-blocking dari CDN cepat agar tidak pernah menahan loading halaman) -->
<?php if (!defined('LEAFLET_LOADED')): define('LEAFLET_LOADED', true); ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js" defer crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<?php endif; ?>

<div class="live-loc-wrapper" data-live-map-root>
  <div class="live-loc-topbar">
    <div class="live-loc-status">
      <span class="live-pulse-dot" aria-hidden="true"></span>
      <strong>LIVE LOKASI KAMPUS</strong>
      <span class="live-loc-divider">•</span>
      <span class="live-clock" data-live-clock>Memuat waktu WIB...</span>
    </div>
    <div class="live-loc-layers">
      <button type="button" class="layer-chip active" data-layer="street"><i class="fa-solid fa-map"></i> Peta</button>
      <button type="button" class="layer-chip" data-layer="satellite"><i class="fa-solid fa-earth-asia"></i> Satelit</button>
    </div>
  </div>

  <div class="live-loc-body">
    <!-- Peta Interaktif -->
    <div class="live-map-stage">
      <div id="<?= e($liveMapId) ?>" class="live-map-canvas"
           data-lat="-7.1932"
           data-lng="108.1973"
           data-name="Pondok Pesantren Darussalam Rajapolah"
           data-address="Kp. Narunggul RT 03/01, Desa Tanjungpura, Kec. Rajapolah, Kab. Tasikmalaya, Jawa Barat 46155"></div>
      <button type="button" class="map-recenter-btn" data-recenter title="Pusatkan ke Pondok Pesantren Darussalam">
        <i class="fa-solid fa-crosshairs"></i> Pusat Pondok
      </button>
    </div>

    <!-- Panel Kontrol & Telemetri GPS -->
    <div class="live-loc-panel">
      <div class="live-loc-head">
        <span class="badge badge-success"><i class="fa-solid fa-location-dot"></i> Koordinat Resmi</span>
        <h3>Pondok Pesantren Darussalam Rajapolah</h3>
        <p><?= e($site['alamat']) ?></p>
      </div>

      <div class="live-metrics">
        <div class="live-metric-box">
          <span class="metric-lbl">Koordinat Pondok</span>
          <strong class="metric-val" style="font-size:.92rem;">-7.1932, 108.1973</strong>
        </div>
        <div class="live-metric-box">
          <span class="metric-lbl">Status GPS Anda</span>
          <strong class="metric-val" data-gps-state>Belum Aktif</strong>
        </div>
        <div class="live-metric-box">
          <span class="metric-lbl">Jarak ke Pondok</span>
          <strong class="metric-val" data-gps-distance>—</strong>
        </div>
        <div class="live-metric-box">
          <span class="metric-lbl">Estimasi Berkendara</span>
          <strong class="metric-val" data-gps-eta>—</strong>
        </div>
      </div>

      <div class="live-gps-note" data-gps-note>
        <i class="fa-solid fa-satellite-dish"></i>
        <span>Klik <strong>Aktifkan Live Lokasi Saya</strong> untuk melacak posisi Anda secara real-time, melihat rute jalan, dan menghitung jarak menuju pondok.</span>
      </div>

      <div class="live-loc-actions">
        <button type="button" class="btn btn-primary" data-track-btn style="width:100%;">
          <i class="fa-solid fa-location-crosshairs"></i> Aktifkan Live Lokasi Saya (GPS)
        </button>

        <div class="live-loc-sub-actions">
          <a href="https://www.google.com/maps/dir/?api=1&destination=-7.1932,108.1973"
             target="_blank" rel="noopener" class="btn btn-gold btn-sm" data-gmaps-link>
            <i class="fa-solid fa-diamond-turn-right"></i> Navigasi Google Maps
          </a>
          <button type="button" class="btn btn-outline btn-sm" data-copy-coord>
            <i class="fa-regular fa-copy"></i> Salin Koordinat
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (!defined('LIVE_MAP_SCRIPT_LOADED')): define('LIVE_MAP_SCRIPT_LOADED', true); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  // 1. Live Clock WIB (Asia/Jakarta)
  const updateClocks = () => {
    const now = new Date();
    const formatted = new Intl.DateTimeFormat('id-ID', {
      timeZone: 'Asia/Jakarta',
      weekday: 'short',
      day: '2-digit',
      month: 'short',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit'
    }).format(now);
    document.querySelectorAll('[data-live-clock]').forEach((el) => {
      el.textContent = formatted + ' WIB';
    });
  };
  updateClocks();
  setInterval(updateClocks, 1000);

  // Haversine helper (km)
  const haversineKm = (lat1, lon1, lat2, lon2) => {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(dLat / 2) ** 2 +
      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
      Math.sin(dLon / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  };

  const formatDuration = (minutes) => {
    if (minutes < 60) return Math.max(1, Math.round(minutes)) + ' menit';
    const h = Math.floor(minutes / 60);
    const m = Math.round(minutes % 60);
    return m > 0 ? `${h} jam ${m} mnt` : `${h} jam`;
  };

  const initAllLiveMaps = () => {
    if (typeof L === 'undefined') {
      // Coba ulang singkat jika script defer masih selesai dimuat
      setTimeout(() => {
        if (typeof L !== 'undefined') initAllLiveMaps();
      }, 600);
      return;
    }
    if (window.__dsLiveMapsDone) return;
    window.__dsLiveMapsDone = true;

    document.querySelectorAll('[data-live-map-root]').forEach((root) => {
    const canvas = root.querySelector('.live-map-canvas');
    if (!canvas) return;

    const pondokLat = parseFloat(canvas.dataset.lat);
    const pondokLng = parseFloat(canvas.dataset.lng);
    const pondokName = canvas.dataset.name || 'Pondok Pesantren Darussalam';
    const pondokAddr = canvas.dataset.address || '';

    const map = L.map(canvas.id, { scrollWheelZoom: false }).setView([pondokLat, pondokLng], 15);

    const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap contributors'
    });

    const satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      maxZoom: 19,
      attribution: 'Tiles &copy; Esri'
    });

    streetLayer.addTo(map);
    setTimeout(() => map.invalidateSize(), 450);

    // Custom Pesantren Pin
    const pondokIcon = L.divIcon({
      className: 'ds-map-pin-wrap',
      html: `<div class="ds-map-pin"><i class="fa-solid fa-mosque"></i></div>`,
      iconSize: [42, 42],
      iconAnchor: [21, 42],
      popupAnchor: [0, -38]
    });

    const pondokMarker = L.marker([pondokLat, pondokLng], { icon: pondokIcon }).addTo(map);
    pondokMarker.bindPopup(
      `<div style="min-width:210px;font-family:'Plus Jakarta Sans',sans-serif;">
        <strong style="color:#0b4f3a;font-size:.95rem;">${pondokName}</strong>
        <p style="margin:6px 0 8px;font-size:.82rem;color:#4a5d56;line-height:1.45;">${pondokAddr}</p>
        <a href="https://www.google.com/maps/dir/?api=1&destination=${pondokLat},${pondokLng}" target="_blank" rel="noopener"
           style="display:inline-block;background:#0b4f3a;color:#fff;padding:6px 11px;border-radius:7px;font-size:.78rem;font-weight:600;text-decoration:none;">
          Buka di Google Maps
        </a>
      </div>`
    ).openPopup();

    // Layer switcher
    root.querySelectorAll('[data-layer]').forEach((btn) => {
      btn.addEventListener('click', () => {
        root.querySelectorAll('[data-layer]').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        if (btn.dataset.layer === 'satellite') {
          map.removeLayer(streetLayer);
          satLayer.addTo(map);
        } else {
          map.removeLayer(satLayer);
          streetLayer.addTo(map);
    setTimeout(() => map.invalidateSize(), 450);
        }
      });
    });

    // Recenter button
    const recenterBtn = root.querySelector('[data-recenter]');
    if (recenterBtn) {
      recenterBtn.addEventListener('click', () => {
        map.flyTo([pondokLat, pondokLng], 16, { duration: 0.8 });
        pondokMarker.openPopup();
      });
    }

    // Copy coordinates
    const copyBtn = root.querySelector('[data-copy-coord]');
    if (copyBtn) {
      copyBtn.addEventListener('click', async () => {
        const text = `${pondokLat}, ${pondokLng}`;
        try {
          await navigator.clipboard.writeText(text);
          const orig = copyBtn.innerHTML;
          copyBtn.innerHTML = '<i class="fa-solid fa-check"></i> Tersalin!';
          setTimeout(() => { copyBtn.innerHTML = orig; }, 1800);
        } catch (_) {
          window.prompt('Salin koordinat Pondok Pesantren Darussalam:', text);
        }
      });
    }

    // Live GPS Tracking
    const trackBtn = root.querySelector('[data-track-btn]');
    const stateEl = root.querySelector('[data-gps-state]');
    const distEl = root.querySelector('[data-gps-distance]');
    const etaEl = root.querySelector('[data-gps-eta]');
    const noteEl = root.querySelector('[data-gps-note]');
    const gmapsLink = root.querySelector('[data-gmaps-link]');

    let watchId = null;
    let userMarker = null;
    let accuracyCircle = null;
    let routeLine = null;
    let lastRouteFetch = 0;

    const userIcon = L.divIcon({
      className: 'user-gps-pin-wrap',
      html: `<div class="user-gps-pin"><span></span></div>`,
      iconSize: [24, 24],
      iconAnchor: [12, 12]
    });

    const stopTracking = () => {
      if (watchId !== null) {
        navigator.geolocation.clearWatch(watchId);
        watchId = null;
      }
      trackBtn.classList.remove('btn-danger-live');
      trackBtn.innerHTML = '<i class="fa-solid fa-location-crosshairs"></i> Aktifkan Live Lokasi Saya (GPS)';
      stateEl.textContent = 'Dijeda';
    };

    const drawRoute = async (uLat, uLng) => {
      const now = Date.now();
      if (now - lastRouteFetch < 8000 && routeLine) return;
      lastRouteFetch = now;

      try {
        const res = await fetch(
          `https://router.project-osrm.org/route/v1/driving/${uLng},${uLat};${pondokLng},${pondokLat}?overview=full&geometries=geojson`
        );
        if (!res.ok) throw new Error('OSRM error');
        const data = await res.json();
        if (data.routes && data.routes.length > 0) {
          const r = data.routes[0];
          const coords = r.geometry.coordinates.map(([lng, lat]) => [lat, lng]);
          if (routeLine) map.removeLayer(routeLine);
          routeLine = L.polyline(coords, {
            color: '#0b4f3a',
            weight: 5,
            opacity: 0.85
          }).addTo(map);

          const km = r.distance / 1000;
          distEl.textContent = km < 1 ? `${Math.round(r.distance)} m` : `${km.toFixed(1)} km`;
          etaEl.textContent = formatDuration(r.duration / 60);
          return;
        }
      } catch (_) {
        // Fallback garis lurus + estimasi kecepatan rata-rata 40 km/jam
        if (routeLine) map.removeLayer(routeLine);
        routeLine = L.polyline([[uLat, uLng], [pondokLat, pondokLng]], {
          color: '#c89b3c',
          weight: 4,
          dashArray: '8, 8'
        }).addTo(map);
        const km = haversineKm(uLat, uLng, pondokLat, pondokLng);
        distEl.textContent = km < 1 ? `${Math.round(km * 1000)} m` : `${km.toFixed(1)} km`;
        etaEl.textContent = '~' + formatDuration((km / 40) * 60);
      }
    };

    if (trackBtn) {
      trackBtn.addEventListener('click', () => {
        if (watchId !== null) {
          stopTracking();
          return;
        }
        if (!('geolocation' in navigator)) {
          noteEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i><span>Browser Anda tidak mendukung fitur GPS Geolocation.</span>';
          return;
        }

        stateEl.textContent = 'Mencari sinyal...';
        trackBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menghubungkan GPS...';

        let firstFix = true;
        watchId = navigator.geolocation.watchPosition(
          (pos) => {
            const { latitude: uLat, longitude: uLng, accuracy } = pos.coords;

            stateEl.innerHTML = '<span style="color:#059669;">Live Aktif</span>';
            trackBtn.classList.add('btn-danger-live');
            trackBtn.innerHTML = '<i class="fa-solid fa-stop"></i> Hentikan Live Lokasi';

            if (!userMarker) {
              userMarker = L.marker([uLat, uLng], { icon: userIcon })
                .addTo(map)
                .bindPopup('<strong>Lokasi Anda Saat Ini</strong><br><small>Diperbarui otomatis secara live</small>');
            } else {
              userMarker.setLatLng([uLat, uLng]);
            }

            if (!accuracyCircle) {
              accuracyCircle = L.circle([uLat, uLng], {
                radius: Math.min(accuracy, 400),
                color: '#2563eb',
                fillColor: '#3b82f6',
                fillOpacity: 0.14,
                weight: 1.5
              }).addTo(map);
            } else {
              accuracyCircle.setLatLng([uLat, uLng]).setRadius(Math.min(accuracy, 400));
            }

            if (gmapsLink) {
              gmapsLink.href = `https://www.google.com/maps/dir/?api=1&origin=${uLat},${uLng}&destination=${pondokLat},${pondokLng}&travelmode=driving`;
            }

            noteEl.innerHTML = `<i class="fa-solid fa-circle-check" style="color:#059669;"></i><span>Posisi GPS Anda: <code>${uLat.toFixed(5)}, ${uLng.toFixed(5)}</code> (akurasi &plusmn;${Math.round(accuracy)} m). Peta &amp; rute diperbarui otomatis.</span>`;

            drawRoute(uLat, uLng);

            if (firstFix) {
              firstFix = false;
              const bounds = L.latLngBounds([[uLat, uLng], [pondokLat, pondokLng]]);
              map.fitBounds(bounds, { padding: [45, 45], maxZoom: 15 });
            }
          },
          (err) => {
            stopTracking();
            let reason = 'Izin akses lokasi ditolak atau sinyal GPS tidak tersedia.';
            if (err.code === 1) reason = 'Izin akses lokasi ditolak oleh browser. Silakan izinkan lokasi di ikon gembok/info pada address bar browser Anda.';
            if (err.code === 3) reason = 'Waktu pencarian GPS habis. Pastikan GPS perangkat aktif lalu coba lagi.';
            stateEl.textContent = 'Gagal';
            noteEl.innerHTML = `<i class="fa-solid fa-triangle-exclamation" style="color:#dc2626;"></i><span>${reason}</span>`;
          },
          { enableHighAccuracy: true, maximumAge: 5000, timeout: 15000 }
        );
      });
    }
    });
  };

  if (typeof L !== 'undefined') {
    initAllLiveMaps();
  } else {
    window.addEventListener('load', initAllLiveMaps);
    setTimeout(initAllLiveMaps, 500);
  }
});
</script>
<?php endif; ?>
