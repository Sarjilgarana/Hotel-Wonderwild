# HOTEL WONDERWILD - PROJECT SUMMARY REPORT

---

## **FILE STRUCTURE**

```
Hotel Wonderwild/
│
├── PRESENTATION_GUIDE.md          (Project presentation and setup documentation)
├── README.md                       (Project information and instructions)
├── LICENSE                         (Project licensing)
├── hotel_management.sql            (Database schema and initial data)
│
└── project/
    │
    ├── index.php                   (Main landing page)
    ├── User_login.php              (User authentication/login page)
    ├── user_register.php           (User registration page)
    ├── logout.php                  (Session logout handler)
    ├── admin.php                   (Admin dashboard)
    │
    ├── Allot.php                   (Room allocation display page)
    ├── Allotsub.php                (Room allocation submission handler)
    ├── room.php                    (Room management interface)
    ├── roomadd.php                 (Add new room page)
    ├── roomsub.php                 (Room submission handler)
    ├── status.php                  (Room status viewer)
    ├── checkstat.php               (Check room status)
    ├── check2.php                  (Additional status check)
    │
    ├── book.php                    (Booking/reservation page)
    ├── Restaurant.php              (Restaurant/dining interface)
    ├── restadmin.php               (Restaurant admin panel)
    ├── dishorder.php               (Dish ordering page)
    ├── dishsub.php                 (Dish order submission handler)
    │
    ├── payments.php                (Payment processing page)
    ├── paysub.php                  (Payment submission handler)
    ├── paydone.php                 (Payment confirmation page)
    │
    ├── services.php                (Services management)
    ├── serv.php                    (Service details)
    ├── statres.php                 (Restaurant statistics)
    ├── insert.php                  (Data insertion handler)
    │
    ├── style.css                   (Main stylesheet)
    ├── layout.css                  (Layout stylesheet)
    ├── ie_style.css                (Internet Explorer compatibility styles)
    ├── ie_png.js                   (PNG fix for IE)
    ├── maxheight.js                (JavaScript utility for max height)
    │
    └── images/                     (Image assets directory)
        └── (graphics, logos, icons)
```

### **FILE CATEGORIES AND DESCRIPTIONS**

**Authentication & User Management:**
- `User_login.php` - Handles user login validation and session creation
- `user_register.php` - Manages new user registration with role assignment
- `logout.php` - Terminates user sessions and redirects to login

**Room Management Module:**
- `room.php` - Main interface for room management and viewing
- `roomadd.php` - Form to add new rooms to inventory
- `roomsub.php` - Backend handler for room data submission
- `Allot.php` - Displays room allocation to customers
- `Allotsub.php` - Processes room allocation requests
- `status.php` - Shows real-time room occupancy status
- `check2.php` & `checkstat.php` - Additional status checking utilities

**Reservation & Booking System:**
- `book.php` - Main booking interface for guests to reserve rooms

**Restaurant & Dining Services:**
- `Restaurant.php` - Guest-facing restaurant menu and ordering interface
- `restadmin.php` - Administrative panel for restaurant management
- `dishorder.php` - Display food ordering page
- `dishsub.php` - Processes food order submissions
- `statres.php` - Restaurant statistics and revenue reports

**Payment Processing:**
- `payments.php` - Main payment processing interface
- `paysub.php` - Handles payment submission and validation
- `paydone.php` - Displays payment confirmation and receipt

**Administrative & Utilities:**
- `admin.php` - Administrative dashboard for system management
- `services.php` - Hotel services management interface
- `serv.php` - Service details and information
- `insert.php` - General data insertion backend handler
- `index.php` - Application home page and entry point

**Frontend Assets:**
- `style.css` - Primary cascading stylesheet for modern browsers
- `layout.css` - Layout-specific styling
- `ie_style.css` - Internet Explorer compatibility fixes
- `ie_png.js` - PNG transparency fix for older IE versions
- `maxheight.js` - JavaScript utility for responsive height management
- `images/` - Image assets directory containing graphics and media files

**Database & Documentation:**
- `hotel_management.sql` - MySQL database schema with tables and sample data
- `PRESENTATION_GUIDE.md` - Step-by-step presentation and setup guide
- `README.md` - Project overview and setup instructions
- `LICENSE` - Software license information

---

## **PROJECT OVERVIEW**

Hotel Wonderwild is a comprehensive web-based hotel management system designed to streamline and automate all essential operations of a modern hotel. The system integrates guest management, room allocation, reservation processing, restaurant services, and payment administration into a single, unified platform. This application eliminates manual processes, reduces operational errors, and provides real-time visibility into hotel operations through role-based access control, enabling different departments to manage their specific functions efficiently.

### **TECHNOLOGY STACK**

The project is built on a robust and accessible technology foundation. The frontend utilizes HTML, CSS, and JavaScript to create a user-friendly web interface with responsive design elements and cross-browser compatibility (including Internet Explorer support). The backend is powered by PHP, a server-side scripting language that handles business logic and data processing. The database backbone is MySQL, a reliable relational database management system that stores all operational data. The entire system runs on Apache Server through XAMPP, a local development environment that packages Apache, MySQL, and PHP together, making deployment straightforward for both development and production environments.

### **CORE DATABASE STRUCTURE**

The system's database comprises seven main tables, each serving a specific operational purpose. The `users` table manages staff accounts with role-based access, storing user credentials, contact information, and role assignments. The `customers` table maintains guest information including names, addresses, contact numbers, and email addresses. The `rooms` table tracks inventory of all hotel rooms, their types (Premium, Business, Discounted), rental rates, and occupancy status. The `bookings` table records all reservations with check-in/check-out dates and booking status tracking. The `foodorders` table logs all restaurant orders for billing purposes. The `payments` table maintains comprehensive payment records including room charges, restaurant expenses, payment methods, and status tracking. The `sessions` table records user login activities for audit trails and security monitoring.

### **KEY FEATURES AND MODULES**

**User Registration and Authentication:** The system provides secure user registration with role-based assignment. New users can register by selecting their role (Manager, Administrator, Chef, Payment Accountant, or Rooms Alloting Head), providing personal information, and creating secure credentials. The authentication system verifies user identity before granting access to the application.

**Room Management:** This module allows administrators to manage room inventory, including room details, room types, rental rates, and real-time availability status. When rooms are occupied, the system tracks which customer is currently using the room, enabling efficient housekeeping coordination and maintenance scheduling. The `room.php`, `roomadd.php`, and `roomsub.php` files work together to provide complete room administration capabilities.

**Reservation and Booking System:** Guests can book rooms through the dedicated booking interface by specifying check-in and check-out dates and selecting their preferred room type. The system validates room availability, prevents double-booking, and maintains booking records. The `book.php` file handles all reservation-related operations.

**Restaurant Services:** The integrated restaurant module allows guests to order food items from a pre-configured menu. Each menu item has an associated price, and orders are linked to specific customers and dates. The `Restaurant.php`, `restadmin.php`, `dishorder.php`, and related files manage the complete dining workflow from menu display to order processing.

**Payment Processing:** The comprehensive payment module calculates total bills combining room charges (rental amount) and restaurant expenses. The system tracks payment status (Paid/Not Paid), payment methods (Cash, E-wallets, etc.), and the staff member who received the payment. This ensures complete financial accountability and facilitates revenue reconciliation through the `payments.php`, `paysub.php`, and `paydone.php` files.

**Role-Based Access Control:** The system enforces strict permission management where different user roles have access to different features. Managers oversee overall operations, Administrators manage users and systems, Chefs handle kitchen operations, Payment Accountants process billing, and Rooms Alloting Heads manage room assignments. Access control is maintained through the authentication layer beginning with `User_login.php`.

### **OPERATIONAL WORKFLOW**

The typical guest journey begins with reservation confirmation through the booking system, followed by check-in and room allocation. During their stay, guests can order meals through the restaurant service, and all charges are accumulated in the database. Upon checkout, the system generates comprehensive billing statements combining accommodation costs and food expenses. The payment module processes these bills and records transaction details for accounting purposes, with confirmation stored in the system.

### **SYSTEM BENEFITS**

Hotel Wonderwild eliminates administrative overhead through automation, reduces human errors in billing and reservations, provides management with real-time operational data, enables department-specific access control for focused responsibilities, maintains comprehensive audit trails through session tracking, and generates reports for business analysis. Staff members can focus on customer service rather than administrative tasks, and guests enjoy seamless service coordination across accommodations and dining.

### **DEPLOYMENT AND ACCESSIBILITY**

The application is deployed on a local server accessible via web browsers at `http://localhost/Hotel Wonderwild/project/`. The setup requires XAMPP installation, database initialization using the provided SQL file (`hotel_management.sql`), and proper file placement within the htdocs directory. The modular file structure makes the system portable and easy to deploy across different machines with minimal configuration requirements.

---

**Total Project Files: 38+ PHP/HTML pages + 5 CSS files + 2 JavaScript utilities + 1 Images directory + Database schema**

**Report Generated: April 2026**
