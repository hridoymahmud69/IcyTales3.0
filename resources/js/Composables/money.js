/** "$4.99" */
export const money = (value) => `$${Number(value ?? 0).toFixed(2)}`;

/** "4.99" (cart table cells, where the design omits the currency sign) */
export const amount = (value) => Number(value ?? 0).toFixed(2);
