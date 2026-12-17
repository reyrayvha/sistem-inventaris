import { api } from '../api';
import { el, isiTabel, jalankan, pesan, saatKirim, sel, SEL_TEBAL, tombolAksi } from '../ui';

const lencana = (teks, warna) => el('span', { class: `inline-block rounded-full px-2.5 py-0.5 text-[11px] font-medium ${warna}` }, teks);

export default async function users() {
    const tabel = document.getElementById('daftar-user');
    const formUser = document.getElementById('form-user');
    const formPassword = document.getElementById('form-password');
    const dialog = document.getElementById('dialog-password');
    const idSaya = Number(tabel.dataset.saya);
    let dipilih;

    async function ubahStatus(user) {
        if (! confirm(`${user.is_active ? 'Nonaktifkan' : 'Aktifkan'} akun ${user.nama}?`)) {
            return;
        }

        await jalankan(async () => {
            await api.patch(`/users/${user.id}/status`, { is_active: ! user.is_active });
            pesan(`Akun ${user.nama} berhasil ${user.is_active ? 'dinonaktifkan' : 'diaktifkan'}.`);
            await muat();
        });
    }

    function bukaReset(user) {
        dipilih = user;
        formPassword.reset();
        document.getElementById('nama-reset').textContent = user.nama;
        dialog.showModal();
    }

    const baris = (user) => el('tr', {},
        sel(user.nama, SEL_TEBAL),
        sel(user.email),
        sel(user.role === 'ADMIN'
            ? lencana('Administrator', 'bg-purple-100 text-purple-700')
            : lencana('Petugas Gudang', 'bg-blue-100 text-blue-700')),
        sel(user.is_active
            ? lencana('Aktif', 'bg-emerald-100 text-emerald-700')
            : lencana('Nonaktif', 'bg-slate-200 text-slate-600')),
        el('td', { class: 'py-3 px-3 text-right space-x-3' },
            tombolAksi('Reset Password', `Reset password ${user.nama}`, 'text-blue-600', () => bukaReset(user)),
            // Admin tidak bisa menonaktifkan akunnya sendiri.
            user.id === idSaya ? null : tombolAksi(
                user.is_active ? 'Nonaktifkan' : 'Aktifkan',
                `${user.is_active ? 'Nonaktifkan' : 'Aktifkan'} ${user.nama}`,
                user.is_active ? 'text-rose-600' : 'text-emerald-700',
                () => ubahStatus(user),
            )));

    async function muat() {
        const { data } = await api.get('/users');

        isiTabel(tabel, data, baris, 'Belum ada akun.');
    }

    saatKirim(formUser, async (data) => {
        await api.post('/users', data);
        formUser.reset();
        pesan('Akun berhasil ditambahkan.');
        await muat();
    });

    saatKirim(formPassword, async (data) => {
        await api.patch(`/users/${dipilih.id}/password`, data);
        dialog.close();
        pesan(`Password ${dipilih.nama} berhasil diganti.`);
        // Kalau yang diganti password sendiri, sesi ini ikut dihapus dan pengguna diarahkan ke login.
        await muat();
    });

    dialog.querySelector('[data-batal]').addEventListener('click', () => dialog.close());
    await muat();
}
