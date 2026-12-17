import { api } from '../api';
import { el, hanyaTerbaru, isiPilihan, isiTabel, jalankan, namaBarang, pesan, saatKirim, sel, SEL_TEBAL } from '../ui';

export default async function stock() {
    const filter = document.getElementById('filter-stok');
    const form = document.getElementById('form-penyesuaian');

    const baris = (barang) => {
        const minimum = barang.status === 'MINIMUM';

        return el('tr', {},
            sel(barang.kode_barang),
            sel(barang.nama_barang, SEL_TEBAL),
            sel(barang.category?.nama_kategori ?? '-'),
            sel(`${barang.stok_saat_ini} ${barang.satuan}`, SEL_TEBAL),
            sel(el('span', {
                class: `inline-block rounded-full px-2.5 py-0.5 text-[11px] font-medium ${minimum ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700'}`,
            }, minimum ? 'Stok Minimum' : 'Aman')));
    };

    const muatTabel = hanyaTerbaru(
        () => api.get('/items', Object.fromEntries(new FormData(filter))),
        ({ data }) => isiTabel(document.getElementById('daftar-stok'), data, baris, 'Tidak ada barang yang cocok.'),
    );

    async function muatPilihan() {
        const { data } = await api.get('/items');

        isiPilihan(form.elements.item_id, data, (barang) => `${namaBarang(barang)} (Sistem: ${barang.stok_saat_ini})`, 'Pilih barang');
    }

    // Pencarian menunggu sebentar sampai selesai mengetik.
    let tunggu;

    filter.addEventListener('input', () => {
        clearTimeout(tunggu);
        tunggu = setTimeout(() => jalankan(muatTabel), 300);
    });
    filter.addEventListener('submit', (event) => event.preventDefault());

    saatKirim(form, async (data) => {
        const { data: transaksi } = await api.post('/transactions/adjustment', data);

        form.reset();
        pesan(`Stok ${transaksi.item.nama_barang} disesuaikan: ${transaksi.stok_sebelum} → ${transaksi.stok_sesudah} ${transaksi.item.satuan}.`);
        await Promise.all([muatPilihan(), muatTabel()]);
    });

    const [{ data: kategori }] = await Promise.all([api.get('/categories'), muatPilihan(), muatTabel()]);

    isiPilihan(filter.elements.category_id, kategori, (barisKategori) => barisKategori.nama_kategori, 'Semua kategori');
}
