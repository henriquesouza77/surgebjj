function getProjectBase() {
    const path = window.location.pathname;
    if (path.includes('/frontend/')) {
        return path.split('/frontend/')[0];
    }
    const parts = path.split('/').filter(Boolean);
    return parts.length > 1 ? `/${parts[0]}` : '';
}

const API_BASE_URL = `${getProjectBase()}/Backend/public/api`;

export async function fetchAPI(endpoint, options = {}) {
    try {
        const response = await fetch(`${API_BASE_URL}${endpoint}`, {
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        });

        const text = await response.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            throw new Error(`Resposta inválida do servidor (HTTP ${response.status}): ${text.substring(0, 150)}...`);
        }

        if (!response.ok) throw new Error(data.error || 'Erro na requisição');
        return data;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}