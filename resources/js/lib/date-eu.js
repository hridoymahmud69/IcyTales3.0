import dayjs from 'dayjs';

export function DateEU(value) {
    if (!value) return '—';
    return dayjs(value).format('DD.MM.YYYY HH:mm');
}
export function dateFormat(value) {
    if (!value) return '—';
    return dayjs(value).format('DD.MM.YYYY');
}
