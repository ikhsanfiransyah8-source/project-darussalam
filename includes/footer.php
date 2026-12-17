  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-pattern" aria-hidden="true"></div>
    <div class="container footer-grid">
      <div class="footer-col footer-about">
        <div class="footer-brand">
          <img src="<?= e(url('assets/images/logo.svg')) ?>" alt="Logo Darussalam">
          <div>
            <span>Pondok Pesantren</span>
            <strong>DARUSSALAM RAJAPOLAH</strong>
          </div>
        </div>
        <p>
          Lembaga pendidikan Islam modern berbasis wakaf yang memadukan sistem KMI ala Gontor,
          kajian kitab kuning (Salafiyah), tahfidz Al-Qur'an, dan pendidikan formal terakreditasi A
          di Tasikmalaya, Jawa Barat.
        </p>
        <div class="social-links">
          <a href="https://www.darussalam-tasik.or.id/" target="_blank" rel="noopener" aria-label="Website Resmi"><i class="fa-solid fa-globe"></i></a>
          <a href="https://wa.me/<?= e(getWaNumber($site['telepon'])) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Tentang Pondok</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('profil.php#sambutan')) ?>">Sambutan Pimpinan</a></li>
          <li><a href="<?= e(url('profil.php#visi-misi')) ?>">Visi &amp; Misi</a></li>
          <li><a href="<?= e(url('profil.php#panca-jiwa')) ?>">Panca Jiwa Pondok</a></li>
          <li><a href="<?= e(url('profil.php#sejarah')) ?>">Sejarah Singkat</a></li>
          <li><a href="<?= e(url('profil.php#fasilitas')) ?>">Fasilitas Pesantren</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Unit &amp; Layanan</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('pendidikan.php#kmi')) ?>">KMI / Kepesantrenan</a></li>
          <li><a href="<?= e(url('pendidikan.php#smpt')) ?>">SMP Terpadu Darussalam</a></li>
          <li><a href="<?= e(url('pendidikan.php#smat')) ?>">SMA Terpadu Darussalam</a></li>
          <li><a href="<?= e(url('psb.php')) ?>">Pendaftaran Santri Baru (PSB)</a></li>
          <li><a href="<?= e(url('psb.php#biaya')) ?>">Rincian Biaya &amp; Beasiswa</a></li>
          <li><a href="<?= e(url('brosur-psb.php')) ?>" target="_blank">Unduh Brosur PSB (PDF)</a></li>
          <li><a href="<?= e(url('psb.php#faq')) ?>">FAQ PSB</a></li>
          <li><a href="<?= e(url('psb.php#cek-status')) ?>">Cek Status PSB</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Kontak Resmi</h4>
        <ul class="footer-contact">
          <li>
            <i class="fa-solid fa-location-dot"></i>
            <span><?= e($site['alamat']) ?></span>
          </li>
          <li>
            <i class="fa-brands fa-whatsapp"></i>
            <a href="https://wa.me/<?= e(getWaNumber($site['telepon'])) ?>" target="_blank" rel="noopener"><?= e($site['telepon']) ?></a>
          </li>
          <li>
            <i class="fa-regular fa-envelope"></i>
            <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
          </li>
          <li>
            <i class="fa-regular fa-clock"></i>
            <span>Layanan Sekretariat: Senin – Ahad, 08.00 – 16.00 WIB</span>
          </li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container footer-bottom-inner">
        <p>&copy; <?= date('Y') ?> <strong><?= e($site['nama_pesantren']) ?> Tasikmalaya</strong>. Seluruh Hak Cipta Dilindungi.</p>
        <div class="footer-bottom-links">
          <a href="<?= e(url('psb.php')) ?>">PSB Online</a>
          <span>•</span>
          <a href="<?= e(url('kontak.php')) ?>">Hubungi Kami</a>
          <span>•</span>
          <a href="<?= e(url('admin/login.php')) ?>">Portal Admin</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating WhatsApp Quick Button -->
  <a href="https://wa.me/<?= e(getWaNumber($site['telepon'])) ?>?text=Assalamu'alaikum%20Admin%20Pondok%20Pesantren%20Darussalam%20Rajapolah%2C%20saya%20ingin%20bertanya%20mengenai%20informasi%20PSB."
     class="wa-float" target="_blank" rel="noopener" aria-label="Hubungi WhatsApp Panitia PSB">
    <i class="fa-brands fa-whatsapp"></i>
    <span>Tanya PSB</span>
  </a>

  <script src="<?= e(url('assets/js/main.js?v=9')) ?>"></script>
</body>
</html>
