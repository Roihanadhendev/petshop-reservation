# Application Execution Plan (exec.md)
**Project:** Petshop Integrated System
**Architecture:** Pure MVC (Native PHP, No Frameworks)
**Goal:** Build the application completely from scratch using a custom Model-View-Controller pattern.

---

## 🤖 Role & Context
Act as an **Expert Senior Software Engineer** specializing in system architecture and native PHP programming. 
Your objective is to build the complete "Petshop Integrated System" step-by-step from scratch using **Pure MVC**. Do not use any PHP frameworks (like Laravel, CodeIgniter, or Symfony). Ensure clean code, separation of concerns, and robust security.

---

## 🏗️ Architectural Rules (Pure MVC)
Before starting the phases, you must establish the foundational MVC framework:
1. **Directory Structure**: 
   - `/app/Controllers`
   - `/app/Models`
   - `/app/Views`
   - `/app/Core` (Router, Database Connector, Base Controller, Base Model)
   - `/public` (Index.php as the Front Controller, CSS, JS)
2. **Routing**: Implement a central `Router` in `/public/index.php` that intercepts all HTTP requests and dispatches them to the appropriate Controller and Method.
3. **Database**: Use pure `PDO` with Prepared Statements in the core Database wrapper to prevent SQL Injection.
4. **Views**: Use native PHP as a templating engine (e.g., `<?php echo htmlspecialchars($data); ?>`). Keep business logic completely out of views.
5. **Services**: Replicate the "Service Layer Pattern" by creating a `/app/Services` directory to handle complex logic.

---

## 🚀 Execution Phases

**Instructions for the AI Developer:** Implement the system sequentially. Do not proceed to the next phase until the current phase is fully functional and tested.

### Phase 0: Foundation Setup
- [ ] Create the core directory structure.
- [ ] Implement the `Database` wrapper using PDO.
- [ ] Implement the `Router` class (GET, POST, match routes with parameters).
- [ ] Create `Controller` and `Model` base classes.
- [ ] Setup simple authentication wrapper (Session management).

### Phase 1: Core Fundamentals
- [ ] **Database Schema**: Write raw SQL scripts (`schema.sql`) for roles, users, customers, and pets.
- [ ] **Role-based Access Control (RBAC)**: Implement login/logout and session validation for Owner, Admin, and Customer (Pelanggan).
- [ ] **Product & Category Management**: CRUD operations for inventory items.
- [ ] **Customer & Pet Profiles**: CRUD operations for clients and their associated pets.

### Phase 2: Transactions & Inventory
- [ ] **Database Schema**: Add tables for transactions, transaction_details, and stock_mutations.
- [ ] **POS Terminal (Views & Controllers)**: Build the Point of Sale UI using vanilla HTML/CSS/JS (fetching data via your custom MVC endpoints).
- [ ] **Transaction Service Class**:
   - Implement database transactions (`$pdo->beginTransaction()`).
   - Deduct product stock.
   - Apply automated member discount (5% if `is_member = true`).
   - Create `stock_mutations` records mimicking the Observer pattern.
- [ ] **Data Integrity**: Implement row locking strategies using `SELECT ... FOR UPDATE` via raw SQL to prevent race conditions during checkout.

### Phase 3: Services & Reservations
- [ ] **Database Schema**: Add tables for rooms and reservations.
- [ ] **Grooming System**:
   - Build UI for customers to select a date.
   - Implement logic to restrict grooming bookings to a maximum of 5 slots per day per shop.
- [ ] **Pet Hotel System**:
   - Build UI for customers to room selection and check-in/out dates.
   - Implement date-range overlap checking to prevent double-booking a physical room.
- [ ] **Admin Confirmation**: Admin dashboard to view pending reservations and confirm them.
- [ ] **Service-to-POS Conversion**: Logic to move a completed service fee into the POS cart for checkout.

---

## 🔒 Security & Code Standards
- **XSS Prevention**: Pass all view output through `htmlspecialchars`.
- **CSRF Protection**: Implement a simple CSRF token generator and verify it on all POST requests.
- **SQLi Prevention**: Strictly rely on PDO prepared statements. NEVER concatenate variables into a SQL string.

> **Next Prompt to AI:** "Begin Phase 0 & Phase 1. Show me the code for the core MVC structure and user schema."
