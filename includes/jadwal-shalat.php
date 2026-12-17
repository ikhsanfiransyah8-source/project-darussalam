<?php
/**
 * Widget Jadwal Shalat Wilayah Rajapolah, Kab. Tasikmalaya (Metode Kemenag RI)
 * + Tanggal Hijriah & Live Countdown Waktu Shalat Berikutnya
 * Mendukung tampilan kompak di sidebar ($prayerCompact = true) maupun full-width.
 */
$prayerCompact = !empty($prayerCompact);
?>
<?php if ($prayerCompact): ?>
  <div class="side-widget" id="prayerWidget" data-lat="-7.1932" data-lng="108.1973">
    <div class="side-widget-head">Jadwal Shalat Tasikmalaya</div>
    <div class="side-widget-body">
      <div class="side-prayer-dates">
        <div id="prayerMasehi" style="font-size:.82rem;color:var(--text-muted);">Memuat tanggal...</div>
        <strong id="prayerHijri" style="font-size:.86rem;color:var(--emerald-900);">Memuat tanggal Hijriah...</strong>
      </div>

      <div class="side-prayer-next">
        <span id="prayerNextLabel">Menuju Waktu Shalat</span>
        <strong id="prayerCountdown">--:--:--</strong>
      </div>

      <div class="side-prayer-list" id="prayerGrid">
        <div class="prayer-item" data-prayer="Imsak"><span class="p-name">Imsak</span><strong class="p-time" data-time="Imsak">03:58</strong></div>
        <div class="prayer-item" data-prayer="Fajr"><span class="p-name">Subuh</span><strong class="p-time" data-time="Fajr">04:08</strong></div>
        <div class="prayer-item" data-prayer="Dhuhr"><span class="p-name">Dzuhur</span><strong class="p-time" data-time="Dhuhr">11:42</strong></div>
        <div class="prayer-item" data-prayer="Asr"><span class="p-name">Ashar</span><strong class="p-time" data-time="Asr">15:02</strong></div>
        <div class="prayer-item" data-prayer="Maghrib"><span class="p-name">Maghrib</span><strong class="p-time" data-time="Maghrib">17:52</strong></div>
        <div class="prayer-item" data-prayer="Isha"><span class="p-name">Isya</span><strong class="p-time" data-time="Isha">19:05</strong></div>
      </div>
      <div style="margin-top:8px;font-size:.73rem;color:var(--text-light);">Sumber: Kemenag RI (Rajapolah, Kab. Tasikmalaya)</div>
    </div>
  </div>
<?php else: ?>
<section class="prayer-strip" aria-label="Jadwal Shalat Tasikmalaya">
  <div class="container">
    <div class="prayer-card-wrap" id="prayerWidget" data-lat="-7.1932" data-lng="108.1973">
      <div class="prayer-header">
        <div class="prayer-title-group">
          <div class="prayer-icon-badge"><i class="fa-solid fa-mosque"></i></div>
          <div>
            <div class="prayer-eyebrow">Jadwal Shalat • Kab. Tasikmalaya (Kemenag RI)</div>
            <div class="prayer-dates">
              <span id="prayerMasehi">Memuat tanggal...</span>
              <span class="prayer-dot">•</span>
              <strong id="prayerHijri" class="prayer-hijri">Memuat tanggal Hijriah...</strong>
            </div>
          </div>
        </div>

        <div class="prayer-countdown-box">
          <span class="prayer-next-label" id="prayerNextLabel">Menuju Waktu Shalat</span>
          <strong class="prayer-countdown" id="prayerCountdown">--:--:--</strong>
        </div>
      </div>

      <div class="prayer-grid" id="prayerGrid">
        <div class="prayer-item" data-prayer="Imsak"><span class="p-name">Imsak</span><strong class="p-time" data-time="Imsak">03:58</strong></div>
        <div class="prayer-item" data-prayer="Fajr"><span class="p-name">Subuh</span><strong class="p-time" data-time="Fajr">04:08</strong></div>
        <div class="prayer-item" data-prayer="Dhuhr"><span class="p-name">Dzuhur</span><strong class="p-time" data-time="Dhuhr">11:42</strong></div>
        <div class="prayer-item" data-prayer="Asr"><span class="p-name">Ashar</span><strong class="p-time" data-time="Asr">15:02</strong></div>
        <div class="prayer-item" data-prayer="Maghrib"><span class="p-name">Maghrib</span><strong class="p-time" data-time="Maghrib">17:52</strong></div>
        <div class="prayer-item" data-prayer="Isha"><span class="p-name">Isya</span><strong class="p-time" data-time="Isha">19:05</strong></div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const widget = document.getElementById('prayerWidget');
  if (!widget) return;

  const lat = widget.dataset.lat || '-7.1932';
  const lng = widget.dataset.lng || '108.1973';
  const masehiEl = document.getElementById('prayerMasehi');
  const hijriEl = document.getElementById('prayerHijri');
  const nextLblEl = document.getElementById('prayerNextLabel');
  const countdownEl = document.getElementById('prayerCountdown');

  const prayerLabels = {
    Imsak: 'Imsak',
    Fajr: 'Subuh',
    Dhuhr: 'Dzuhur',
    Asr: 'Ashar',
    Maghrib: 'Maghrib',
    Isha: 'Isya'
  };

  const hijriMonthsId = {
    1: 'Muharram', 2: 'Safar', 3: 'Rabiul Awal', 4: 'Rabiul Akhir',
    5: 'Jumadil Awal', 6: 'Jumadil Akhir', 7: 'Rajab', 8: "Sya'ban",
    9: 'Ramadhan', 10: 'Syawal', 11: 'Dzulqaidah', 12: 'Dzulhijjah'
  };

  let timings = {
    Imsak: '03:58',
    Fajr: '04:08',
    Dhuhr: '11:42',
    Asr: '15:02',
    Maghrib: '17:52',
    Isha: '19:05'
  };

  const getJakartaNow = () => {
    const parts = new Intl.DateTimeFormat('en-CA', {
      timeZone: 'Asia/Jakarta',
      year: 'numeric', month: '2-digit', day: '2-digit',
      hour: '2-digit', minute: '2-digit', second: '2-digit',
      hour12: false
    }).formatToParts(new Date());
    const map = {};
    parts.forEach((p) => { map[p.type] = p.value; });
    return {
      dateKey: `${map.year}-${map.month}-${map.day}`,
      ddmmyyyy: `${map.day}-${map.month}-${map.year}`,
      h: parseInt(map.hour, 10) % 24,
      m: parseInt(map.minute, 10),
      s: parseInt(map.second, 10)
    };
  };

  const setDatesFallback = () => {
    const now = new Date();
    masehiEl.textContent = new Intl.DateTimeFormat('id-ID', {
      timeZone: 'Asia/Jakarta',
      weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    }).format(now);

    try {
      const hStr = new Intl.DateTimeFormat('id-ID-u-ca-islamic', {
        timeZone: 'Asia/Jakarta',
        day: 'numeric', month: 'long', year: 'numeric'
      }).format(now);
      hijriEl.textContent = hStr;
    } catch (_) {
      hijriEl.textContent = 'Kalender Hijriah';
    }
  };

  const cleanTime = (t) => String(t || '').replace(/\s*\(.*\)$/, '').trim().slice(0, 5);

  const renderTimings = (tObj, hijriObj) => {
    Object.keys(prayerLabels).forEach((key) => {
      if (tObj[key]) {
        timings[key] = cleanTime(tObj[key]);
        const el = widget.querySelector(`[data-time="${key}"]`);
        if (el) el.textContent = timings[key];
      }
    });
    if (hijriObj && hijriObj.day && hijriObj.month && hijriObj.year) {
      const mNum = parseInt(hijriObj.month.number, 10);
      const mName = hijriMonthsId[mNum] || hijriObj.month.en || '';
      hijriEl.textContent = `${hijriObj.day} ${mName} ${hijriObj.year} H`;
    }
  };

  const updateCountdown = () => {
    const now = getJakartaNow();
    const nowSec = now.h * 3600 + now.m * 60 + now.s;
    const order = ['Fajr', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];

    let nextKey = null;
    let diffSec = 0;

    for (const key of order) {
      const [hh, mm] = timings[key].split(':').map(Number);
      const targetSec = hh * 3600 + mm * 60;
      if (targetSec > nowSec) {
        nextKey = key;
        diffSec = targetSec - nowSec;
        break;
      }
    }

    if (!nextKey) {
      nextKey = 'Fajr';
      const [hh, mm] = timings.Fajr.split(':').map(Number);
      diffSec = (24 * 3600 - nowSec) + (hh * 3600 + mm * 60);
    }

    const hrs = String(Math.floor(diffSec / 3600)).padStart(2, '0');
    const mins = String(Math.floor((diffSec % 3600) / 60)).padStart(2, '0');
    const secs = String(diffSec % 60).padStart(2, '0');

    nextLblEl.textContent = `Menuju ${prayerLabels[nextKey]} (${timings[nextKey]} WIB)`;
    countdownEl.textContent = `${hrs}:${mins}:${secs}`;

    widget.querySelectorAll('.prayer-item').forEach((item) => {
      item.classList.toggle('is-next', item.dataset.prayer === nextKey);
    });
  };

  setDatesFallback();

  const { dateKey, ddmmyyyy } = getJakartaNow();
  const cacheKey = `ds_prayer_${dateKey}`;
  let loadedFromCache = false;

  try {
    const cached = JSON.parse(localStorage.getItem(cacheKey) || 'null');
    if (cached && cached.timings) {
      renderTimings(cached.timings, cached.hijri);
      loadedFromCache = true;
    }
  } catch (_) {}

  if (!loadedFromCache) {
    fetch(`https://api.aladhan.com/v1/timings/${ddmmyyyy}?latitude=${lat}&longitude=${lng}&method=20`)
      .then((res) => res.ok ? res.json() : Promise.reject())
      .then((json) => {
        if (json && json.data && json.data.timings) {
          const payload = {
            timings: json.data.timings,
            hijri: json.data.date ? json.data.date.hijri : null
          };
          renderTimings(payload.timings, payload.hijri);
          try { localStorage.setItem(cacheKey, JSON.stringify(payload)); } catch (_) {}
          updateCountdown();
        }
      })
      .catch(() => {});
  }

  updateCountdown();
  setInterval(updateCountdown, 1000);
});
</script>
