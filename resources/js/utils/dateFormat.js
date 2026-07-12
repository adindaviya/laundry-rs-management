/**
 * Format date to Indonesian locale
 * @param {string|Date} date - Date to format
 * @param {string} format - Format type: 'datetime', 'date', 'short'
 * @returns {string} Formatted date string
 */
export function formatDate(date, format = 'datetime') {
    if (!date) return '-';

    const d = new Date(date);
    if (isNaN(d.getTime())) return '-';

    const options = {
        datetime: {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        },
        date: {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
        },
        short: {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        },
    };

    const formatter = new Intl.DateTimeFormat('id-ID', options[format] || options.datetime);

    if (format === 'datetime') {
        // Format: dd-mm-yyyy HH:ii
        const parts = formatter.formatToParts(d);
        const day = parts.find(p => p.type === 'day')?.value || '';
        const month = parts.find(p => p.type === 'month')?.value || '';
        const year = parts.find(p => p.type === 'year')?.value || '';
        const hour = parts.find(p => p.type === 'hour')?.value || '';
        const minute = parts.find(p => p.type === 'minute')?.value || '';
        return `${day}-${month}-${year} ${hour}:${minute}`;
    }

    if (format === 'date') {
        // Format: yyyy-mm-dd for distribusi
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    return formatter.format(d);
}
