import { api } from '../api';
import { saatKirim } from '../ui';

export default function login() {
    const password = document.getElementById('password');
    const tombolLihat = document.getElementById('togglePassword');

    tombolLihat.addEventListener('click', () => {
        const tersembunyi = password.type === 'password';

        password.type = tersembunyi ? 'text' : 'password';
        tombolLihat.textContent = tersembunyi ? 'Sembunyi' : 'Lihat';
    });

    saatKirim(document.getElementById('form-login'), async (data) => {
        await api.post('/auth/login', data);
        location.href = '/dashboard';
    });
}
