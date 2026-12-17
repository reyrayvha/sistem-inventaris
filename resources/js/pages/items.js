import { api } from '../api';
import { adalahAdmin, el, formKelola, hapus, isiPilihan, isiTabel, sel, SEL_TEBAL, tombolAksi } from '../ui';

export default async function items() {
    const admin = adalahAdmin();
    const daftarKategori = document.getElementById('daftar-kategori');
    const daftarBarang = document.getElementById('daftar-barang');
    const formBarang = document.getElementById('form-barang');
    let kelolaKategori;
    let kelolaBarang;

    async function hapusKategori(kategori) {
        await hapus(`/categories/${kategori.id}`, `Kategori ${kategori.nama_kategori}`, () => {
            kelolaKategori.batalJika(kategori.id);

            return muatKategori();
        });
    }

    async function hapusBarang(barang) {
        await hapus(`/items/${barang.id}`, `Barang ${barang.nama_barang}`, () => {
            kelolaBarang.batalJika(barang.id);

            return muatBarang();
        });
    }

    const kartuKategori = (kategori) => el('div', { class: 'rounded-lg border border-slate-200/80 bg-slate-50/70 p-3 flex items-start justify-between gap-2' },
        el('div', {},
            el('div', { class: 'text-xs font-semibold text-slate-900' }, kategori.nama_kategori),
            el('div', { class: 'text-[11px] text-slate-500' }, kategori.deskripsi ?? 'Tidak ada deskripsi')),
        admin ? el('div', { class: 'flex shrink-0 gap-2 text-xs' },
            tombolAksi('✎', `Ubah ${kategori.nama_kategori}`, 'text-blue-600', () => kelolaKategori.ubah(kategori.id, {
                nama_kategori: kategori.nama_kategori,
                deskripsi: kategori.deskripsi,
            })),
            tombolAksi('🗑', `Hapus ${kategori.nama_kategori}`, 'text-rose-600', () => hapusKategori(kategori))) : null);

    const barisBarang = (barang) => el('tr', {},
        sel(barang.kode_barang),
        sel(barang.nama_barang, SEL_TEBAL),
        sel(barang.category?.nama_kategori ?? '-'),
        sel(`${barang.stok_saat_ini} ${barang.satuan}`, SEL_TEBAL),
        sel(`${barang.stok_minimum} ${barang.satuan}`),
        admin ? el('td', { class: 'py-3 px-3 text-right space-x-2' },
            tombolAksi('✎', `Ubah ${barang.nama_barang}`, 'text-blue-600', () => kelolaBarang.ubah(barang.id, {
                kode_barang: barang.kode_barang,
                nama_barang: barang.nama_barang,
                category_id: barang.category?.id,
                satuan: barang.satuan,
                stok_minimum: barang.stok_minimum,
            })),
            tombolAksi('🗑', `Hapus ${barang.nama_barang}`, 'text-rose-600', () => hapusBarang(barang))) : null);

    async function muatKategori() {
        const { data } = await api.get('/categories');

        daftarKategori.replaceChildren(...(data.length
            ? data.map(kartuKategori)
            : [el('p', { class: 'text-xs text-slate-500' }, 'Belum ada kategori.')]));

        if (admin) {
            isiPilihan(formBarang.elements.category_id, data, (kategori) => kategori.nama_kategori, 'Pilih kategori');
        }
    }

    async function muatBarang() {
        const { data } = await api.get('/items');

        isiTabel(daftarBarang, data, barisBarang, 'Belum ada barang.');
    }

    // Nama kategori juga tampil di tabel barang, jadi keduanya dimuat bersama.
    const muatSemua = () => Promise.all([muatKategori(), muatBarang()]);

    if (admin) {
        kelolaKategori = formKelola(document.getElementById('form-kategori'), '/categories', 'Kategori', muatSemua);
        kelolaBarang = formKelola(formBarang, '/items', 'Barang', muatBarang);
    }

    await muatSemua();
}
