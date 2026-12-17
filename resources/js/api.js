// Satu-satunya tempat halaman memanggil API. Daftar alamatnya ada di docs/API-CONTRACT.md.

export class ApiError extends Error {
    constructor(status, error) {
        super(error.message);
        this.status = status;
        this.code = error.code;
        this.fields = error.fields ?? {};
    }
}

// Laravel menaruh token CSRF di cookie; token itu dikirim balik lewat header.
function tokenCsrf() {
    const cookie = document.cookie.split('; ').find((c) => c.startsWith('XSRF-TOKEN='));

    return cookie ? decodeURIComponent(cookie.slice('XSRF-TOKEN='.length)) : '';
}

async function kirim(method, alamat, data) {
    const headers = { Accept: 'application/json' };

    if (method !== 'GET') {
        headers['X-XSRF-TOKEN'] = tokenCsrf();
        headers['Content-Type'] = 'application/json';
    }

    let respons;

    try {
        respons = await fetch(`/api${alamat}`, {
            method,
            headers,
            credentials: 'same-origin',
            body: data === undefined ? undefined : JSON.stringify(data),
        });
    } catch {
        throw new ApiError(0, { code: 'NETWORK', message: 'Tidak bisa terhubung ke server. Periksa koneksi internet.' });
    }

    if (respons.ok) {
        return respons;
    }

    const isi = await respons.json().catch(() => null);
    const error = isi?.error ?? { code: 'SERVER_ERROR', message: 'Terjadi kesalahan pada server. Coba lagi nanti.' };

    // Sesi habis, atau akun dinonaktifkan saat sedang dipakai.
    const harusLogin = respons.status === 401 || error.code === 'ACCOUNT_INACTIVE';

    if (harusLogin && location.pathname !== '/login') {
        location.href = '/login';
    }

    if (respons.status === 419) {
        error.message = 'Halaman sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    }

    throw new ApiError(respons.status, error);
}

// Filter yang kosong tidak ikut dikirim.
function denganFilter(alamat, filter = {}) {
    const query = new URLSearchParams(Object.entries(filter).filter(([, nilai]) => nilai)).toString();

    return query ? `${alamat}?${query}` : alamat;
}

async function json(method, alamat, data) {
    const respons = await kirim(method, alamat, data);

    return respons.status === 204 ? null : respons.json();
}

export const api = {
    get: (alamat, filter) => json('GET', denganFilter(alamat, filter)),
    post: (alamat, data) => json('POST', alamat, data),
    put: (alamat, data) => json('PUT', alamat, data),
    patch: (alamat, data) => json('PATCH', alamat, data),
    delete: (alamat) => json('DELETE', alamat),

    async unduh(alamat, filter) {
        const respons = await kirim('GET', denganFilter(alamat, filter));
        const nama = respons.headers.get('Content-Disposition')?.match(/filename="?([^";]+)"?/)?.[1];
        const url = URL.createObjectURL(await respons.blob());
        const link = document.createElement('a');

        link.href = url;
        link.download = nama ?? 'laporan';
        link.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    },
};
