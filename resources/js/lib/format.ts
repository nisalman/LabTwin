import type { Location } from '@/types';

const dateFormat = new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
const dateTimeFormat = new Intl.DateTimeFormat('en-GB', { dateStyle: 'medium', timeStyle: 'short' });

/** "2026-02-14" is a calendar day: read it as local, not as UTC midnight. */
export const formatDate = (value: string | null) =>
    value ? dateFormat.format(new Date(value.length === 10 ? `${value}T00:00` : value)) : 'Not recorded';

export const formatDateTime = (value: string) => dateTimeFormat.format(new Date(value));

export const plural = (count: number, one: string, many = `${one}s`) => `${count} ${count === 1 ? one : many}`;

export const locationLine = (location?: Location | null) =>
    location
        ? [location.building?.name, location.room?.name, location.place.name].filter(Boolean).join(', ')
        : 'No location recorded';

/** The location without its building, for use next to a BuildingChip. */
export const roomLine = (location?: Location | null) =>
    location ? [location.room?.name, location.place.name].filter(Boolean).join(', ') : 'No location recorded';
