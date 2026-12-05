/* ============================================================================
 * File        : assets/js/script.js
 * Fungsi      : Skrip interaktif ringan untuk LaundryGo (toggle sidebar mobile
 *               dan kalkulasi tarif hybrid semi-otomatis di form pesanan).
 * Pemilik     : Tim UI / Desain & Backend
 * Catatan     : Perhitungan di sisi browser hanya untuk pratinjau cepat;
 *               perhitungan akhir tetap diproses ulang secara aman di PHP.
 * ============================================================================ */

document.addEventListener('DOMContentLoaded', function () {
    // ------------------------------------------------------------------------
    // 1. Toggle Sidebar Navigasi pada Tampilan Mobile
    // ------------------------------------------------------------------------
    const menuToggle     = document.getElementById('menuToggle');
    const sidebar        = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (menuToggle && sidebar && sidebarOverlay) {
        function tutupSidebar() {
            sidebar.classList.remove('is-open');
            sidebarOverlay.classList.remove('is-active');
        }

        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('is-open');
            sidebarOverlay.classList.toggle('is-active');
        });

        sidebarOverlay.addEventListener('click', tutupSidebar);
    }

    // ------------------------------------------------------------------------
    // 2. Kalkulasi Tarif Hybrid Semi-Otomatis di Form Tambah Pesanan
    // ------------------------------------------------------------------------
    const formPesanan = document.getElementById('formTambahPesanan');
    if (!formPesanan) {
        return;
    }

    const selectLayanan       = document.getElementById('id_layanan');
    const inputHargaDasar     = document.getElementById('harga_dasar');
    const inputBerat          = document.getElementById('berat_jumlah');
    const selectAntarJemput   = document.getElementById('jenis_antar_jemput');
    const inputDiskon         = document.getElementById('diskon');
    const labelSatuanHarga    = document.getElementById('labelSatuanHarga');
    const labelSatuanBerat    = document.getElementById('labelSatuanBerat');

    const previewSubtotal     = document.getElementById('previewSubtotal');
    const previewAntarJemput  = document.getElementById('previewAntarJemput');
    const previewDiskon       = document.getElementById('previewDiskon');
    const previewTotal        = document.getElementById('previewTotal');

    // Mengubah angka menjadi format Rupiah yang mudah dibaca
    function formatRupiah(angka) {
        return 'Rp ' + Math.max(0, Math.round(angka)).toLocaleString('id-ID');
    }

    // Memperbarui label satuan (Kg / Pcs) sesuai layanan yang dipilih
    function perbaruiLabelSatuan() {
        const opsiTerpilih = selectLayanan.options[selectLayanan.selectedIndex];
        const satuan       = opsiTerpilih ? opsiTerpilih.getAttribute('data-satuan') : '';

        if (labelSatuanHarga) {
            labelSatuanHarga.textContent = satuan || 'Satuan';
        }
        if (labelSatuanBerat) {
            labelSatuanBerat.textContent = satuan || 'Kg / Pcs';
        }
    }

    // Menghitung ulang pratinjau subtotal, biaya antar-jemput, diskon, dan total
    function hitungPratinjauHarga() {
        const hargaDasar = parseFloat(inputHargaDasar.value) || 0;
        const berat      = parseFloat(String(inputBerat.value).replace(',', '.')) || 0;
        const diskon     = Math.max(0, parseFloat(inputDiskon.value) || 0);

        const opsiAntar        = selectAntarJemput.options[selectAntarJemput.selectedIndex];
        const biayaAntarJemput = opsiAntar ? (parseFloat(opsiAntar.getAttribute('data-biaya')) || 0) : 0;

        const subtotal   = Math.round(hargaDasar * berat);
        const totalAkhir = Math.max(0, (subtotal + biayaAntarJemput) - diskon);

        if (previewSubtotal) {
            previewSubtotal.textContent = formatRupiah(subtotal);
        }
        if (previewAntarJemput) {
            previewAntarJemput.textContent = formatRupiah(biayaAntarJemput);
        }
        if (previewDiskon) {
            previewDiskon.textContent = formatRupiah(diskon);
        }
        if (previewTotal) {
            previewTotal.textContent = formatRupiah(totalAkhir);
        }
    }

    // Saat jenis layanan diubah, isi harga_dasar otomatis (namun tetap bisa diedit manual)
    selectLayanan.addEventListener('change', function () {
        const opsiTerpilih = selectLayanan.options[selectLayanan.selectedIndex];
        const hargaStandar = opsiTerpilih ? opsiTerpilih.getAttribute('data-harga') : '';

        if (hargaStandar !== null && hargaStandar !== '') {
            inputHargaDasar.value = hargaStandar;
        } else {
            inputHargaDasar.value = '';
        }

        perbaruiLabelSatuan();
        hitungPratinjauHarga();
    });

    // Hitung ulang pratinjau setiap kali angka harga, berat, antar-jemput, atau diskon berubah
    inputHargaDasar.addEventListener('input', hitungPratinjauHarga);
    inputBerat.addEventListener('input', hitungPratinjauHarga);
    selectAntarJemput.addEventListener('change', hitungPratinjauHarga);
    inputDiskon.addEventListener('input', hitungPratinjauHarga);

    // Jalankan saat halaman pertama kali dibuka (berguna jika form terisi ulang setelah validasi)
    perbaruiLabelSatuan();
    hitungPratinjauHarga();
});
