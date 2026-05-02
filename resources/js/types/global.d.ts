import type { route as routeFn } from 'ziggy-js';

declare global {
    const route: typeof routeFn;
}


export interface DivideTextOptions {
    preserveWords?: boolean;
    trim?: boolean;
}
