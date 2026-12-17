import { api } from '../api';
import { el, isiTabel, sel, SEL_TEBAL } from '../ui';

export default async function dashboard() {
    const { data } = await api.get('/dashboard/summary');

    document.getElementById('total-barang').textContent = data.total_barang;
    document.getElementById('total-supplier').textContent = data.total_supplier;
    document.getElementById('total-riwayat').textContent = data.total_riwayat;
    document.getElementById('total-minimum').textContent = `${data.total_stok_minimum} Barang`;

    isiTabel(document.getElementById('daftar-minimum'), data.barang_stok_minimum, (barang) => el('tr', {},
        sel(barang.kode_barang),
        sel(barang.nama_barang, SEL_TEBAL),
        sel(barang.category?.nama_kategori ?? '-'),
        sel(`${barang.stok_saat_ini} ${barang.satuan}`, 'font-semibold text-rose-600'),
        sel(`${barang.stok_minimum} ${barang.satuan}`),
        sel(el('a', {
            href: `/transactions/stock-in?item_id=${barang.id}`,
            class: 'inline-block rounded-md bg-slate-900 px-3 py-1.5 text-[11px] font-medium text-white hover:bg-slate-800 transition',
        }, '+ Restock'), 'text-right'),
    ), 'Semua stok masih di atas batas minimum.');
}
