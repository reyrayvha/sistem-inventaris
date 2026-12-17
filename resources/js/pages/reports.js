import { api } from '../api';
import { el, hanyaTerbaru, isiHalaman, isiTabel, jalankan, labelJenis, namaBarang, sel, SEL_TEBAL, waktuWib } from '../ui';

export default async function reports() {
    const form = document.getElementById('filter-laporan');
    const filter = () => Object.fromEntries(new FormData(form));

    const baris = (transaksi) => el('tr', {},
        sel(waktuWib(transaksi.tanggal_transaksi)),
        sel(namaBarang(transaksi.item), SEL_TEBAL),
        sel(labelJenis(transaksi.jenis_transaksi)),
        sel(`${transaksi.jumlah} ${transaksi.item.satuan}`, SEL_TEBAL),
        sel(transaksi.supplier?.nama_supplier ?? '-'),
        sel(transaksi.keterangan ?? '-'),
        sel(transaksi.user.nama, 'text-slate-600'));

    const muat = hanyaTerbaru(
        (page = 1) => api.get('/reports', { ...filter(), page }),
        ({ data, meta }) => {
            isiTabel(document.getElementById('daftar-laporan'), data, baris, 'Tidak ada data transaksi pada rentang tanggal tersebut.');
            isiHalaman(document.getElementById('halaman'), meta, (page) => jalankan(() => muat(page)));
        },
    );

    for (const tombol of document.querySelectorAll('[data-unduh]')) {
        tombol.addEventListener('click', async () => {
            tombol.disabled = true;
            await jalankan(() => api.unduh('/reports/export', { ...filter(), format: tombol.dataset.unduh }));
            tombol.disabled = false;
        });
    }

    form.addEventListener('change', () => jalankan(muat));
    form.addEventListener('submit', (event) => event.preventDefault());
    await muat();
}
