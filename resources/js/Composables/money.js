// Same currency as config/shop.php (currency_symbol).
export const CURRENCY_SYMBOL = '৳';

/** "৳1,250.00" */
export const money = (value) =>
    `${CURRENCY_SYMBOL}${Number(value ?? 0).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })}`;

/** "4.99" (cart table cells, where the design omits the currency sign) */
export const amount = (value) => Number(value ?? 0).toFixed(2);
