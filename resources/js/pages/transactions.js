import { api } from '../api';
import { isiPilihan, namaBarang, pesan, saatKirim } from '../ui';

const form = () => document.getElementById('form-transaksi');

async function muatBarang(label) {
    const { data } = await api.get('/items');

    isiPilihan(form().elements.item_id, data, label, 'Pilih barang');
}

function hubungkanForm(alamat, jenis, label) {
    saatKirim(form(), async (data) => {
        const { data: transaksi } = await api.post(alamat, data);

        form().reset();
        pesan(`${jenis} berhasil disimpan. Stok ${transaksi.item.nama_barang}: ${transaksi.stok_sebelum} → ${transaksi.stok_sesudah} ${transaksi.item.satuan}.`);
        // Dimuat ulang supaya angka stok di pilihan selalu terbaru.
        await muatBarang(label);
    });
}

export async function barangMasuk() {
    const label = (barang) => `${namaBarang(barang)} (Stok: ${barang.stok_saat_ini} ${barang.satuan})`;

    hubungkanForm('/transactions/in', 'Barang masuk', label);

    const [{ data: supplier }] = await Promise.all([api.get('/suppliers'), muatBarang(label)]);

    isiPilihan(form().elements.supplier_id, supplier, (baris) => baris.nama_supplier, 'Pilih supplier');

    // Datang dari tombol "+ Restock" di dashboard: barangnya langsung terpilih.
    const barangId = new URLSearchParams(location.search).get('item_id');

    if (barangId) {
        form().elements.item_id.value = barangId;
    }
}

export async function barangKeluar() {
    const label = (barang) => `${namaBarang(barang)} — Tersedia: ${barang.stok_saat_ini} ${barang.satuan}`;

    hubungkanForm('/transactions/out', 'Barang keluar', label);
    await muatBarang(label);
}
