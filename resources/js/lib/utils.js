import { clsx } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs) {
    return twMerge(clsx(inputs));
}

export const functionOptions = [
    { label: 'Dental assistant', value: 'Dental assistant' },
    { label: 'Dental hygienist', value: 'Dental hygienist' },
];

export function valueUpdater(updaterOrValue, ref) {
    ref.value =
        typeof updaterOrValue === 'function'
            ? updaterOrValue(ref.value)
            : updaterOrValue;
}

export function formatDate(dateString) {
    const date = new Date(dateString);

    return new Intl.DateTimeFormat('de-DE', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    }).format(date);
}

export function calculateAge(dob) {
    // Parse the date of birth
    const birthDate = new Date(dob);
    const today = new Date();

    // Calculate the difference in years
    let age = today.getFullYear() - birthDate.getFullYear();

    // Adjust if the birthday hasn't occurred yet this year
    const monthDiff = today.getMonth() - birthDate.getMonth();
    const dayDiff = today.getDate() - birthDate.getDate();

    if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
        age--;
    }

    return age;
}

export function dateText(startDate, endDate) {
    const start = new Date(startDate);
    const end = new Date(endDate);

    const days = Math.round((end - start) / (1000 * 60 * 60 * 24)) + 1;

    const sameMonth =
        start.getMonth() === end.getMonth() &&
        start.getFullYear() === end.getFullYear();

    const startStr = start.toLocaleDateString(
        'de-CH',
        sameMonth ? { day: 'numeric' } : { day: 'numeric', month: 'long' },
    );

    const endStr = end.toLocaleDateString('de-CH', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });

    return `${days} Tage / ${startStr}. bis ${endStr}`;
}

export function formatRangeFormat(startDate, endDate) {
    const fmt = (d) =>
        new Date(d).toLocaleDateString('de-CH', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
        });

    return `${fmt(startDate)}-${fmt(endDate)}`;
}

export function isValidGermanDate(v) {
    if (!v) return false;

    const m = v.match(/^(\d{2})\.(\d{2})\.(\d{4})$/);
    if (!m) return false;

    const d = +m[1],
        mo = +m[2],
        y = +m[3];
    const date = new Date(y, mo - 1, d);

    return (
        date.getDate() === d &&
        date.getMonth() === mo - 1 &&
        date.getFullYear() === y
    );
}
