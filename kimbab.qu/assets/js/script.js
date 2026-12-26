document.addEventListener('DOMContentLoaded', function () {
  var rupiah = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };

  function tampilError(form, pesan) {
    var box = form.querySelector('.alert-error');
    if (!box) { return; }
    box.textContent = pesan;
    box.hidden = false;
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  // ---------- Slider foto di hero ----------
  var slider = document.querySelector('.slider');
  if (slider && slider.querySelector('.slider-dots')) {
    var track = slider.querySelector('.slider-track');
    var jumlahSlide = slider.querySelectorAll('.slide').length;
    var dots = slider.querySelector('.slider-dots');
    var posisi = 0;
    var timer = null;

    for (var i = 0; i < jumlahSlide; i++) {
      var d = document.createElement('button');
      d.type = 'button';
      d.setAttribute('aria-label', 'Foto ' + (i + 1));
      d.dataset.index = i;
      dots.appendChild(d);
    }

    var tampil = function (n) {
      posisi = (n + jumlahSlide) % jumlahSlide;
      track.style.transform = 'translateX(-' + (posisi * 100) + '%)';
      dots.querySelectorAll('button').forEach(function (b, idx) {
        b.classList.toggle('aktif', idx === posisi);
      });
    };

    var mulai = function () {
      clearInterval(timer);
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
      timer = setInterval(function () { tampil(posisi + 1); }, 4000);
    };

    slider.querySelector('.prev').addEventListener('click', function () { tampil(posisi - 1); mulai(); });
    slider.querySelector('.next').addEventListener('click', function () { tampil(posisi + 1); mulai(); });
    dots.addEventListener('click', function (e) {
      if (e.target.dataset.index !== undefined) {
        tampil(parseInt(e.target.dataset.index, 10));
        mulai();
      }
    });
    slider.addEventListener('mouseenter', function () { clearInterval(timer); });
    slider.addEventListener('mouseleave', mulai);

    tampil(0);
    mulai();
  }

  // ---------- Filter kategori menu ----------
  var tombolFilter = document.querySelectorAll('.filter-menu button');
  if (tombolFilter.length) {
    var kartuMenu = document.querySelectorAll('.kartu-menu');
    var pesanKosong = document.getElementById('menu-kosong');

    tombolFilter.forEach(function (tombol) {
      tombol.addEventListener('click', function () {
        var pilihan = tombol.dataset.filter;
        var jumlahTampil = 0;

        tombolFilter.forEach(function (b) {
          b.classList.toggle('aktif', b === tombol);
          b.setAttribute('aria-pressed', b === tombol ? 'true' : 'false');
        });

        kartuMenu.forEach(function (k) {
          var cocok = pilihan === 'semua' || k.dataset.kategori === pilihan;
          k.hidden = !cocok;
          if (cocok) { jumlahTampil++; }
        });

        if (pesanKosong) { pesanKosong.hidden = jumlahTampil > 0; }
      });
    });
  }

  // ---------- Form pemesanan ----------
  var form = document.getElementById('form-pesan');
  if (form) {
    var selProduk = document.getElementById('id_produk');
    var inJumlah  = document.getElementById('jumlah');
    var totalEl   = document.getElementById('total_tampil');
    var panelQris = document.getElementById('panel-qris');
    var rNama     = document.getElementById('r_nama');
    var rHarga    = document.getElementById('r_harga');
    var rStok     = document.getElementById('r_stok');
    var rJumlah   = document.getElementById('r_jumlah');
    var rMetode   = document.getElementById('r_metode');
    var rTotal    = document.getElementById('r_total');
    var rFoto     = document.getElementById('r_foto');
    var rInisial  = document.getElementById('r_inisial');

    var metodeDipilih = function () {
      var r = form.querySelector('input[name="metode_bayar"]:checked');
      return r ? r.value : '';
    };

    var dataProduk = function () {
      var opt = selProduk.options[selProduk.selectedIndex];
      if (!opt || !opt.value) { return null; }
      return {
        nama: opt.dataset.nama,
        harga: parseInt(opt.dataset.harga, 10),
        stok: parseInt(opt.dataset.stok, 10),
        gambar: opt.dataset.gambar || ''
      };
    };

    var hitung = function () {
      var p = dataProduk();
      var jml = parseInt(inJumlah.value, 10);
      var valid = !isNaN(jml) && jml >= 1;
      var total = (p && valid) ? p.harga * jml : 0;
      var metode = metodeDipilih();

      totalEl.textContent = rupiah(total);
      rTotal.textContent = rupiah(total);
      rJumlah.textContent = (valid ? jml : 0) + ' porsi';
      rMetode.textContent = metode;
      panelQris.hidden = metode !== 'QRIS';

      if (p) {
        inJumlah.max = p.stok;
        rNama.textContent = p.nama;
        rHarga.textContent = rupiah(p.harga);
        rStok.textContent = p.stok;
        rInisial.textContent = p.nama.charAt(0).toUpperCase();
        if (p.gambar) {
          rFoto.src = p.gambar;
          rFoto.alt = p.nama;
          rFoto.hidden = false;
          rInisial.hidden = true;
        } else {
          rFoto.hidden = true;
          rInisial.hidden = false;
        }
      } else {
        inJumlah.removeAttribute('max');
        rNama.textContent = 'Belum memilih menu';
        rHarga.textContent = rupiah(0);
        rStok.textContent = '—';
        rInisial.textContent = 'DS';
        rFoto.hidden = true;
        rInisial.hidden = false;
      }
    };

    selProduk.addEventListener('change', hitung);
    inJumlah.addEventListener('input', hitung);
    form.querySelectorAll('input[name="metode_bayar"]').forEach(function (r) {
      r.addEventListener('change', hitung);
    });

    document.getElementById('kurang').addEventListener('click', function () {
      var n = parseInt(inJumlah.value, 10) || 1;
      inJumlah.value = Math.max(1, n - 1);
      hitung();
    });

    document.getElementById('tambah').addEventListener('click', function () {
      var p = dataProduk();
      var n = parseInt(inJumlah.value, 10) || 0;
      inJumlah.value = p ? Math.min(p.stok, n + 1) : n + 1;
      hitung();
    });

    hitung();

    form.addEventListener('submit', function (e) {
      var nama = form.nama_pelanggan.value.trim();
      var hp = form.no_hp.value.trim();
      var p = dataProduk();
      var jml = parseInt(inJumlah.value, 10);
      var msg = '';

      if (nama === '' || hp === '' || !p || inJumlah.value === '') {
        msg = 'Semua kolom wajib diisi, termasuk memilih menu.';
      } else if (!/^\+?[0-9]{8,15}$/.test(hp)) {
        msg = 'Nomor HP harus berupa angka, 8 sampai 15 digit.';
      } else if (isNaN(jml) || jml < 1) {
        msg = 'Jumlah pesanan minimal 1.';
      } else if (jml > p.stok) {
        msg = 'Jumlah melebihi stok. Sisa stok hanya ' + p.stok + '.';
      } else if (metodeDipilih() === '') {
        msg = 'Pilih metode pembayaran.';
      }
      if (msg) { e.preventDefault(); tampilError(form, msg); }
    });
  }

  // ---------- Form produk: validasi ----------
  document.querySelectorAll('.form-produk').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      var nama = f.nama_produk.value.trim();
      var harga = parseInt(f.harga.value, 10);
      var stok = parseInt(f.stok.value, 10);
      var msg = '';

      if (nama === '' || f.harga.value === '' || f.stok.value === '') {
        msg = 'Nama, harga, dan stok wajib diisi.';
      } else if (isNaN(harga) || harga < 1) {
        msg = 'Harga harus lebih dari 0.';
      } else if (isNaN(stok) || stok < 0) {
        msg = 'Stok tidak boleh negatif.';
      }
      if (msg) { e.preventDefault(); tampilError(f, msg); }
    });
  });

  // ---------- Konfirmasi hapus ----------
  document.querySelectorAll('.form-hapus').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!confirm(f.dataset.pesan || 'Yakin ingin menghapus data ini?')) { e.preventDefault(); }
    });
  });
});
