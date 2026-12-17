import { api } from '../api';
import { el, hanyaTerbaru, isiHalaman, isiTabel, jalankan, labelJenis, namaBarang, sel, SEL_TEBAL, waktuWib } from '../ui';

export default async function histories() {
    const jenis = document.getElementById('filter-jenis');

    const baris = (riwayat) => el('tr', {},
        sel(waktuWib(riwayat.tanggal_transaksi)),
        sel(namaBarang(riwayat.item), SEL_TEBAL),
        sel(labelJenis(riwayat.jenis_transaksi)),
        sel(`${riwayat.jumlah_perubahan > 0 ? '+' : ''}${riwayat.jumlah_perubahan} ${riwayat.item.satuan}`, SEL_TEBAL),
        sel(riwayat.stok_sebelum),
        sel(riwayat.stok_sesudah, SEL_TEBAL),
        sel(riwayat.user.nama, 'text-slate-600'));

    const muat = hanyaTerbaru(
        (page = 1) => api.get('/histories', { jenis: jenis.value, page }),
        ({ data, meta }) => {
            isiTabel(document.getElementById('daftar-riwayat'), data, baris, 'Belum ada riwayat.');
            isiHalaman(document.getElementById('halaman'), meta, (page) => jalankan(() => muat(page)));
        },
    );

    jenis.addEventListener('change', () => jalankan(muat));
    await muat();
}
