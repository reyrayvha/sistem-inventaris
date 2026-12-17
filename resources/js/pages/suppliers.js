import { api } from '../api';
import { adalahAdmin, el, formKelola, hapus, isiTabel, sel, SEL_TEBAL, tombolAksi } from '../ui';

export default async function suppliers() {
    const admin = adalahAdmin();
    let kelola;

    async function hapusSupplier(supplier) {
        await hapus(`/suppliers/${supplier.id}`, `Supplier ${supplier.nama_supplier}`, () => {
            kelola.batalJika(supplier.id);

            return muat();
        });
    }

    const baris = (supplier) => el('tr', {},
        sel(supplier.nama_supplier, SEL_TEBAL),
        sel(supplier.kontak),
        sel(supplier.alamat ?? '-'),
        admin ? el('td', { class: 'py-3 px-3 text-right space-x-2' },
            tombolAksi('✎', `Ubah ${supplier.nama_supplier}`, 'text-blue-600', () => kelola.ubah(supplier.id, {
                nama_supplier: supplier.nama_supplier,
                kontak: supplier.kontak,
                alamat: supplier.alamat,
            })),
            tombolAksi('🗑', `Hapus ${supplier.nama_supplier}`, 'text-rose-600', () => hapusSupplier(supplier))) : null);

    async function muat() {
        const { data } = await api.get('/suppliers');

        isiTabel(document.getElementById('daftar-supplier'), data, baris, 'Belum ada supplier.');
    }

    if (admin) {
        kelola = formKelola(document.getElementById('form-supplier'), '/suppliers', 'Supplier', muat);
    }

    await muat();
}
