/** Colours in resources/css/theme.css, set on an element with data-accent. */
const accents = ['green', 'orange', 'blue', 'pink', 'amber', 'violet'] as const;

export type Accent = (typeof accents)[number];

/** A building keeps its colour on every page. Without an id: the first colour. */
export const accentOf = (id?: number): Accent => accents[((id ?? 1) - 1) % accents.length];
