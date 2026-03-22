# Business Logic Flow (Logic Trace)

This document outlines the step-by-step logic tracing for critical business operations within the Petshop Integrated System.

## 1. The Checkout Process

When an Admin processes a sale through the POS Terminal, the following sequence of events occurs in the backend to ensure data integrity and accurate stock mutation.

**Step-by-Step Logic:**
1. **Initiation:** The `TransactionService::createTransaction($data)` is called with cart items and customer details.
2. **Database Transaction Start:** `DB::transaction()` begins. If any step fails hereafter, all database changes are rolled back.
3. **Pessimistic Locking & Validation:**
   - The system loops through each physical product in the cart.
   - It queries the product using `Product::lockForUpdate()->findOrFail()`. This locks the row in the database so no other transaction can modify it simultaneously.
   - It verifies if `$product->stock >= $item['qty']`. If not, an Exception is thrown.
4. **Discount Calculation:**
   - `DiscountService::calculateDiscount()` checks if the provided customer is a member.
   - If true, a 5% discount is applied to the subtotal.
5. **Transaction Record Creation:**
   - A unique Invoice Number is generated.
   - The `transactions` header table is inserted with the subtotal, discount, and final price.
6. **Stock Reduction via Context:**
   - The system loops through the items again to save into `transaction_details`.
   - Before decrementing the stock on the product model, it attaches context: `$product->withMutationContext('POS Transaction', $invoiceNumber)`.
   - It then decrements the stock: `$product->decrement('stock', $item['qty'])`.
7. **Observer Trigger (Stock Mutation):**
   - The `ProductObserver` listens for the `updated` event on the Product model.
   - It checks if the `stock` column is 'dirty' (has changed).
   - It calculates the difference (old stock vs new stock) and determines this is an `out` mutation.
   - It creates a record in the `stock_mutations` table, pulling the contextual description ("POS Transaction") and reference ($invoiceNumber) we attached in Step 6.
8. **Commit:** `DB::transaction` commits successfully.

---

## 2. The Booking Validation

To maintain the quality of service, the shop limits Grooming sessions to exactly 5 per day.

**Step-by-Step Logic:**
1. **Initiation:** Customer submits a grooming booking for a specific `$date` via `ReservationService::createBooking()`.
2. **Database Transaction Start:** `DB::transaction()` begins.
3. **Condition Check:** The service identifies the request type as `grooming`.
4. **Availability Verification (`hasGroomingSlot`):**
   - The system queries the `reservations` table for all records where `service_type` = 'grooming' AND `scheduled_date` = `$date`.
   - It filters for active statuses (`confirmed`, `completed`, `ongoing`).
   - Crucially, it applies `lockForUpdate()` during this count to ensure simultaneous booking attempts do not bypass the limit due to race conditions.
5. **Validation Rule:**
   - If `bookedCount < 5`, the validation passes.
   - If a 6th customer attempts to book, `bookedCount` will equal 5. The system immediately throws an Exception: *"Maaf, kuota grooming untuk tanggal ini sudah penuh"*.
6. **Commit / Rollback:** If valid, the new reservation is inserted and the transaction commits. If the 6th booking fails the check, the exception halts execution and rolls back smoothly, notifying the user.
