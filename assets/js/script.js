/* ============================================================================
 * File        : assets/js/script.js
 * Fungsi      : Skrip interaktif ringan untuk LaundryGo (toggle sidebar mobile
 *               dan kalkulasi pratinjau tarif di form admin maupun publik).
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
    // 2. Kalkulasi Pratinjau Harga di Form Admin (#formTambahPesanan)
    //    dan Form Pemesanan Mandiri Publik (#formPesanMandiri)
    // ------------------------------------------------------------------------
    const formPesanan = document.getElementById('formTambahPesanan') || document.getElementById('formPesanMandiri');
    if (!formPesanan) {
        return;
    }

    const selectLayanan       = document.getElementById('id_layanan');
    const inputHargaDasar     = document.getElementById('harga_dasar'); // Hanya ada di form admin
    const inputBerat          = document.getElementById('berat_jumlah');
    const selectAntarJemput   = document.getElementById('jenis_antar_jemput');
    const inputDiskon         = document.getElementById('diskon');      // Hanya ada di form admin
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

    // Mengambil harga dasar aktif (dari input manual admin atau data-harga layanan)
    function ambilHargaDasarAktif() {
        if (inputHargaDasar) {
            return parseFloat(inputHargaDasar.value) || 0;
        }
        const opsiTerpilih = selectLayanan.options[selectLayanan.selectedIndex];
        return opsiTerpilih ? (parseFloat(opsiTerpilih.getAttribute('data-harga')) || 0) : 0;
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
        const hargaDasar = ambilHargaDasarAktif();
        const berat      = parseFloat(String(inputBerat.value).replace(',', '.')) || 0;
        const diskon     = inputDiskon ? Math.max(0, parseFloat(inputDiskon.value) || 0) : 0;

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

    // Saat jenis layanan diubah, isi harga_dasar otomatis (jika di form admin) & hitung ulang
    selectLayanan.addEventListener('change', function () {
        if (inputHargaDasar) {
            const opsiTerpilih = selectLayanan.options[selectLayanan.selectedIndex];
            const hargaStandar = opsiTerpilih ? opsiTerpilih.getAttribute('data-harga') : '';
            inputHargaDasar.value = (hargaStandar !== null && hargaStandar !== '') ? hargaStandar : '';
        }

        perbaruiLabelSatuan();
        hitungPratinjauHarga();
    });

    if (inputHargaDasar) {
        inputHargaDasar.addEventListener('input', hitungPratinjauHarga);
    }
    inputBerat.addEventListener('input', hitungPratinjauHarga);
    selectAntarJemput.addEventListener('change', hitungPratinjauHarga);
    if (inputDiskon) {
        inputDiskon.addEventListener('input', hitungPratinjauHarga);
    }

    // Jalankan saat halaman pertama kali dibuka
    perbaruiLabelSatuan();
    hitungPratinjauHarga();
});
