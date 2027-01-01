export interface NamedItem {
    id: number;
    name: string;
}

export interface Place extends NamedItem {
    instruments_count: number | null;
}

export interface Room extends NamedItem {
    instruments_count: number | null;
    places: Place[];
}

export interface Building extends NamedItem {
    rooms: Room[];
}

export interface Location {
    place: NamedItem;
    room: NamedItem | null;
    building: NamedItem | null;
}

export interface Instrument {
    id: number;
    name: string;
    code: string;
    inventory_number: string;
    digital_resource: string;
    calibration_date: string | null;
    photo: string | null;
    updated_at: string | null;
    location?: Location | null;
}

export interface User {
    id: number;
    full_name: string;
    initials: string;
    name: string;
    lname: string;
    email: string;
    position: string;
    age: string;
    phone: string;
    address: string;
    about: string;
    photo: string | null;
    role: Role;
}

export interface Role {
    value: number;
    label: string;
}

export interface Paginated<T> {
    data: T[];
    links: { prev: string | null; next: string | null };
    meta: { current_page: number; last_page: number; from: number | null; to: number | null; total: number };
}

export interface AuthUser {
    id: number;
    name: string;
    email: string;
    initials: string;
    photo: string | null;
    isAdmin: boolean;
}

export interface Toast {
    kind: 'success' | 'error';
    message: string;
}

/** One month in a chart. */
export interface Point {
    label: string;
    value: number;
}
