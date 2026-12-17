// Alat bantu tampilan yang dipakai semua halaman.
import { api } from './api';

export const adalahAdmin = () => 'admin' in document.body.dataset;

// Membuat elemen HTML. Isinya selalu dianggap teks biasa, jadi data pengguna
// yang berisi tag HTML tidak akan dijalankan browser (aman dari XSS).
export function el(tag, atribut = {}, ...isi) {
    const elemen = document.createElement(tag);

    for (const [nama, nilai] of Object.entries(atribut)) {
        if (nama === 'onclick') {
            elemen.addEventListener('click', nilai);
        } else {
            elemen.setAttribute(nama, nilai);
        }
    }

    elemen.append(...isi.filter((bagian) => bagian !== null && bagian !== undefined));

    return elemen;
}

export function pesan(teks, berhasil = true) {
    const warna = berhasil
        ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
        : 'border-rose-200 bg-rose-50 text-rose-700';
    const kotak = el('div', { class: `rounded-lg border px-4 py-3 text-xs shadow-sm ${warna}` }, teks);

    document.getElementById('pesan')?.append(kotak);
    setTimeout(() => kotak.remove(), 5000);
}

// Error validasi berisi penjelasan per isian; error lain hanya punya satu pesan.
function penjelasan(error) {
    const daftar = Object.values(error.fields ?? {}).flat();

    return daftar.length ? daftar : [error.message];
}

// Menjalankan aksi dan menampilkan pesannya kalau gagal.
export async function jalankan(aksi) {
    try {
        await aksi();
    } catch (error) {
        console.error(error);
        pesan(penjelasan(error).join(' '), false);
    }
}

// Menghubungkan form dengan aksi. Error ditampilkan di bagian atas form.
export function saatKirim(form, aksi) {
    const galat = el('div', { class: 'rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700', role: 'alert' });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const tombol = form.querySelector('[type="submit"]');

        galat.remove();
        tombol.disabled = true; // mencegah tersimpan dua kali

        try {
            await aksi(Object.fromEntries(new FormData(form)));
        } catch (error) {
            galat.replaceChildren(...penjelasan(error).map((teks) => el('p', {}, teks)));
            form.prepend(galat);
        } finally {
            tombol.disabled = false;
        }
    });

    form.addEventListener('reset', () => galat.remove());
}

// Satu form untuk tambah dan ubah. Panggil ubah(id, data) untuk mengisinya dengan data lama.
export function formKelola(form, alamat, nama, selesai) {
    const tombol = form.querySelector('[type="submit"]');
    const batal = form.querySelector('[data-batal]');
    const labelTambah = tombol.textContent;
    let id = null;

    const modeTambah = () => {
        id = null;
        form.reset();
        tombol.textContent = labelTambah;
        batal.hidden = true;
    };

    batal.addEventListener('click', modeTambah);

    saatKirim(form, async (data) => {
        const berhasil = id === null ? 'ditambahkan' : 'diperbarui';

        await (id === null ? api.post(alamat, data) : api.put(`${alamat}/${id}`, data));
        modeTambah();
        pesan(`${nama} berhasil ${berhasil}.`);
        await selesai();
    });

    return {
        ubah(dataId, data) {
            form.reset();
            id = dataId;

            for (const [kolom, nilai] of Object.entries(data)) {
                form.elements[kolom].value = nilai ?? '';
            }

            tombol.textContent = 'Simpan Perubahan';
            batal.hidden = false;
            form.scrollIntoView({ block: 'center' });
            form.querySelector('input').focus({ preventScroll: true });
        },
        // Dipanggil setelah data dihapus, supaya form tidak mengubah data yang sudah tidak ada.
        batalJika(dataId) {
            if (id === dataId) {
                modeTambah();
            }
        },
    };
}

export async function hapus(alamat, nama, selesai) {
    if (! confirm(`Hapus ${nama}?`)) {
        return;
    }

    await jalankan(async () => {
        await api.delete(alamat);
        pesan(`${nama} berhasil dihapus.`);
        await selesai();
    });
}

// Sel tabel.
export const sel = (isi, kelas = 'text-slate-500') => el('td', { class: `py-3 px-3 ${kelas}` }, isi);
export const SEL_TEBAL = 'font-semibold text-slate-900';

export function tombolAksi(label, judul, warna, onclick) {
    return el('button', { type: 'button', title: judul, 'aria-label': judul, class: `${warna} hover:underline cursor-pointer`, onclick }, label);
}

export function isiTabel(tbody, data, buatBaris, kosong) {
    const jumlahKolom = tbody.closest('table').querySelectorAll('thead th').length;

    tbody.replaceChildren(...(data.length
        ? data.map(buatBaris)
        : [el('tr', {}, el('td', { colspan: jumlahKolom, class: 'py-6 px-3 text-center text-slate-500' }, kosong))]));
}

export function isiPilihan(select, data, label, pertama) {
    const dipilih = select.value;

    select.replaceChildren(
        el('option', { value: '' }, pertama),
        ...data.map((baris) => el('option', { value: baris.id }, label(baris))),
    );
    // Pilihan sebelumnya dipertahankan kalau datanya masih ada.
    select.value = data.some((baris) => String(baris.id) === dipilih) ? dipilih : '';
}

// Tombol Sebelumnya/Berikutnya untuk daftar yang datanya banyak.
export function isiHalaman(wadah, meta, pindah) {
    const tombol = (label, tujuan) => {
        const hasil = el('button', {
            type: 'button',
            class: 'rounded-lg border border-slate-300 px-3 py-1.5 enabled:hover:bg-slate-100 enabled:cursor-pointer',
            onclick: () => pindah(tujuan),
        }, label);

        hasil.disabled = tujuan < 1 || tujuan > meta.last_page;

        return hasil;
    };

    wadah.replaceChildren(
        el('span', {}, `Halaman ${meta.current_page} dari ${meta.last_page} (${meta.total} data)`),
        el('div', { class: 'flex gap-2' },
            tombol('Sebelumnya', meta.current_page - 1),
            tombol('Berikutnya', meta.current_page + 1)),
    );
}

// Kalau filter diganti cepat, balasan lama bisa datang belakangan.
// Hanya hasil dari permintaan terakhir yang ditampilkan.
export function hanyaTerbaru(ambil, tampilkan) {
    let nomor = 0;

    return async (...argumen) => {
        const milikku = ++nomor;
        const hasil = await ambil(...argumen);

        if (milikku === nomor) {
            tampilkan(hasil);
        }
    };
}

// Waktu dari API berformat UTC, ditampilkan sebagai WIB.
export const waktuWib = (iso) => new Date(iso).toLocaleString('id-ID', {
    timeZone: 'Asia/Jakarta',
    dateStyle: 'medium',
    timeStyle: 'short',
});

export const namaBarang = (item) => `[${item.kode_barang}] ${item.nama_barang}`;

const WARNA_JENIS = {
    MASUK: 'bg-emerald-100 text-emerald-700',
    KELUAR: 'bg-rose-100 text-rose-700',
    PENYESUAIAN: 'bg-blue-100 text-blue-700',
};

export const labelJenis = (jenis) => el('span', {
    class: `inline-block rounded px-2 py-0.5 text-[10px] font-semibold uppercase ${WARNA_JENIS[jenis]}`,
}, jenis);
