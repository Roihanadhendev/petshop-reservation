# Petshop Integrated System

## Project Overview

The "Petshop Integrated System" is a comprehensive management application designed to handle Point of Sale (POS) transactions, stock inventory, and service reservations (such as Grooming and Pet Hotel operations). It provides separate interfaces tailored to the needs of the Business Owner, Store Administrators, and Customers (Pelanggan), streamlining the end-to-end workflow of a modern pet shop.

## System Architecture

This application is built using the robust **TALL Stack**:
- **Tailwind CSS**: For utility-first, responsive, and modern UI styling.
- **Alpine.js**: For lightweight javascript interactions on the frontend.
- **Laravel 11**: As the core backend framework handling routing, ORM, and API logic.
- **Livewire 3**: For building dynamic, reactive front-end interfaces without leaving PHP.

### Service Layer Pattern
To maintain clean controllers and modular logic, the application employs a **Service Layer Pattern**. Complex business operations, such as creating transactions or booking reservations, are encapsulated in dedicated Service classes (e.g., `TransactionService`, `ReservationService`, `DiscountService`).

## Feature List

### Phase 1: Core Fundamentals
- Role-based Access Control (Owner, Admin, Customer).
- Product & Category Management.
- Customer & Pet Profiles.

### Phase 2: Transactions & Inventory
- Point of Sale (POS) Terminal with real-time cart.
- Automated Member Discounts (5%).
- Automated Stock Mutation Tracking using Eloquent Observers.

### Phase 3: Services & Reservations
- Online Booking system for Grooming and Pet Hotel.
- Pessimistic locking to prevent overbooking (strict 5 slots/day for Grooming).
- Reservation Management & Conversion to POS transactions.

## Database Documentation

The system contains the following core tables structured via interconnected relationships:
- **`users`**: Manages the application actors (Owner, Admin) accessing the system.
- **`customers`**: Core client profiles (`user_id` allows Pelanggan web login). Has a one-to-many relationship with `pets` and `transactions`.
- **`pets`**: Animals registered to customers for services. Has a one-to-many relationship with `reservations`.
- **`suppliers`**: Vendors providing inventory.
- **`categories`** & **`products`**: Inventory management. Categories have many products.
- **`transactions`** & **`transaction_details`**: POS records. `transactions` holds the header/invoice information; `transaction_details` links each line item back to `products`.
- **`rooms`** & **`reservations`**: Service entities. `rooms` represent physical pet hotel capacity, while `reservations` track bookings associated with a `pet` and potentially a `room`.
- **`stock_mutations`**: History table auto-populated by Observers tracking every `product` quantity change in/out.
- **`stock_orders`**: Draft/Sent supplier WhatsApp orders.

## Code Standards
The application enforces strict data integrity using database transactions and pessimistic locking.
For example, in the `TransactionService`, when processing a sale:
1. The entire operation is wrapped in a `DB::transaction()`.
2. Products being purchased are locked using `$product = Product::lockForUpdate()->findOrFail($item['product_id']);` to prevent race conditions during concurrent sales.
3. If an error occurs (such as insufficient stock being discovered), the transaction safely rolls back, guaranteeing the database remains consistent.
