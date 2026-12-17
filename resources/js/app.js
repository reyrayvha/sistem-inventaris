// Titik masuk JavaScript. Tiap halaman menulis namanya di <body data-page="...">,
// lalu file yang sesuai di folder pages/ dijalankan.
import { api } from './api';
import { jalankan } from './ui';
import dashboard from './pages/dashboard';
import histories from './pages/histories';
import items from './pages/items';
import login from './pages/login';
import reports from './pages/reports';
import stock from './pages/stock';
import suppliers from './pages/suppliers';
import { barangKeluar, barangMasuk } from './pages/transactions';
import users from './pages/users';

const halaman = {
    dashboard,
    histories,
    items,
    login,
    reports,
    stock,
    suppliers,
    users,
    'stock-in': barangMasuk,
    'stock-out': barangKeluar,
};

document.getElementById('logout')?.addEventListener('click', () => jalankan(async () => {
    await api.post('/auth/logout');
    location.href = '/login';
}));

const mulai = halaman[document.body.dataset.page];

if (mulai) {
    jalankan(mulai);
}
