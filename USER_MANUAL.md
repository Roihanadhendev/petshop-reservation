# User Manual: Petshop Integrated System

This manual provides instructions tailored to the three primary roles in the system: **Owner**, **Admin**, and **Pelanggan**.

---

## 1. For Owner

The Owner has full visibility into the shop's financial health and inventory status.

### How to Access the Dashboard
1. Log in to the application using your Owner credentials.
2. Upon successful login, you will automatically be redirected to the **Owner Dashboard**.
3. The dashboard provides a high-level overview of daily revenue, incoming reservations, and critical stock alerts.

### How to read the Weekly Stock Recap and Financial Reports
1. Navigate to the **"Reports"** or **"Inventory Recap"** menu on the sidebar.
2. The **Weekly Stock Recap** details the exact number of items sold, restocked, and the current balance, triggered automatically by the system's `StockMutation` records.
3. The **Financial Reports** show total revenue divided by service (Grooming, Hotel) and standard retail transactions over the selected period. 

---

## 2. For Admin

Admins handle day-to-day operations, sales, and managing customer requests.

### Steps for POS Transaction
1. Navigate to the **POS Terminal** menu.
2. **Searching Products:** Use the search bar to find products by name or SKU. Click on a product to add it to the cart.
3. **Applying Member Discount:** 
   - Select the customer from the "Select Customer" dropdown.
   - *Logic Explanation:* If the customer is registered as a member (`is_member = true`), the system's `DiscountService` automatically calculates a **5% discount** on the subtotal.
4. Review the final price, select the payment method, and click **Process Payment**.
5. **Printing Receipts:** Upon successful transaction, a confirmation modal will appear with an option to **Print Receipt**.

### Managing Reservations
1. Navigate to the **Reservation List** menu.
2. You will see a list of bookings (Grooming and Hotel).
3. **Confirming:** Review pending reservations. If space and time permit, click **Confirm**.
4. **Converting to POS:** Once the service is completed, click the **Checkout** or **Convert to POS** button on the reservation card. This will automatically transfer the service fee into the POS cart for final payment.

### Ordering Stock via WhatsApp
1. Go to the **Inventory / Products** management page.
2. For products running low on stock, click the **Order Stock** button.
3. You will be redirected to WhatsApp with a pre-filled template addressed to the supplier, detailing the product name and requested quantity.

---

## 3. For Pelanggan (Customers)

Customers can book services and view available products online.

### Landing Page Navigation
1. The landing page provides information about our services.
2. Use the top navigation bar to access the **Book Services** section or the **Pet Profile** area after logging in.

### How to Book Grooming
1. Click on **Book Grooming**.
2. Select your Pet and the desired **Date**.
3. *Grooming Limit Logic:* The shop can only handle a maximum of **5 grooming sessions per day**. If the date you select already has 5 confirmed or ongoing bookings, the system will show an error: *"Maaf, kuota grooming untuk tanggal ini sudah penuh"*. You must select a different date.
4. Click **Submit Booking**.

### How to Book Pet Hotel
1. Click on **Book Hotel**.
2. Select your Pet and choose a **Room**.
3. Select your **Check-in** and **Check-out** dates.
4. *Date Selection Logic:* The system checks for any overlapping bookings for that specific room. If the room is already occupied during your selected date range, you will be prompted to choose a different room or adjust your dates.
5. Click **Submit Booking**.
