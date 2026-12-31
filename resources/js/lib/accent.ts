/** Colours in scripts/material-theme.mjs, set on an element with data-accent. */
const accents = ['blue', 'orange', 'green', 'magenta', 'violet', 'teal'] as const;

export type Accent = (typeof accents)[number];

/** A building keeps its colour on every page. Without an id: the main colour. */
export const accentOf = (id?: number): Accent => accents[((id ?? 1) - 1) % accents.length];
