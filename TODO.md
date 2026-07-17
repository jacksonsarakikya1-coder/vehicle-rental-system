# TODO - Vehicle Rental System (Pay Now)

## Completed
- [x] Fix `payments/process_payment.php` to behave like `payments/make_payment.php`
  - validates booking ownership
  - processes only when `payment_status = 'Pending'`
  - inserts into `payments`
  - updates `bookings` and `vehicles` statuses in a transaction
  - supports both submit field names

## Next
- [ ] Verify UI flow allows paying after booking creation (e.g., ensure pending bookings show **Pay Now**)
- [ ] If any bookings are not changing from Pending -> Paid, inspect DB values and adjust status strings


