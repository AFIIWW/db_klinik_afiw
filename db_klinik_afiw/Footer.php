</div>
    <footer class="bg-white border-top text-center text-muted small py-3 px-3">
      <div class="fw-semibold">&copy; <?= date('Y') ?> <?= htmlspecialchars($klinik['nama_klinik']) ?></div>
      <div>
        <?= htmlspecialchars($klinik['alamat']) ?>, <?= htmlspecialchars($klinik['kota']) ?>
        | Telp: <?= htmlspecialchars($klinik['telp']) ?>
      </div>
    </footer>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>