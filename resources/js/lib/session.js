export async function saveSession(payload) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    const response = await fetch('/sessions', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify(payload),
    });

    if (response.status === 401) {
        window.location.assign('/login');

        return { ok: false, redirecting: true };
    }

    const data = await response.json().catch(() => ({}));

    return { ok: response.ok, status: response.status, data };
}
