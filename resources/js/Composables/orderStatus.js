/** StatusBadge tone for each order status (labels come from Order::STATUSES). */
export const orderStatusTones = {
    pending: 'amber',
    processing: 'blue',
    completed: 'green',
    cancelled: 'red',
};

/** StatusBadge tone for each payment status (labels come from Order::PAYMENT_STATUSES). */
export const paymentStatusTones = {
    unpaid: 'gray',
    pending: 'amber',
    paid: 'green',
    failed: 'red',
    cancelled: 'red',
};
