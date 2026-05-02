# Understanding MVC & CodeIgniter 4 Migration

Welcome to your newly migrated CodeIgniter 4 project! Since this is your first time using the **MVC (Model-View-Controller)** architecture and a PHP framework, this guide will explain how your legacy code was transformed and how the new system works.

---

## 1. What is MVC?

MVC is a design pattern that separates your application into three interconnected main logical components:

*   **Model (Data)**: Handles data logic and database interactions. It's responsible for retrieving, inserting, and updating information in the database.
*   **View (Interface)**: Handles the visual presentation (HTML, CSS, UI/UX). It displays the data passed to it by the Controller.
*   **Controller (Brain)**: The bridge between Models and Views. It receives the user's request, processes data using Models or Services, and loads the appropriate View to show the result.

**Why use MVC?**
In your legacy code, files like `page_admin.php` contained database queries, business logic, and HTML all in one file. This makes code hard to read and maintain as the project grows. MVC separates these concerns, making your code organized, secure, and easier to scale.

---

## 2. CodeIgniter 4 Directory Structure

Here is how your project is now organized in the `app/` folder:

*   **`app/Controllers/`**: Contains your Controllers (`Home.php`, `Reservation.php`, `Admin.php`, etc.).
*   **`app/Views/`**: Contains your HTML files (`home.php`, `reservation.php`, etc.).
*   **`app/Views/layouts/`**: Contains your master layout (`main.php`) which holds the shared header, footer, and CSS.
*   **`app/Models/`**: Contains your database interaction classes (`ReservationModel.php`).
*   **`app/Libraries/`**: Contains custom business logic classes (like `ReservationService.php` for billing calculations).
*   **`app/Config/Routes.php`**: The "map" of your website that connects URLs to specific Controllers.
*   **`public/`**: The web root. This is the only folder exposed to the internet. It contains your `index.php`, CSS, and images.
*   **`.env`**: Your environment configuration file holding database credentials.

---

## 3. How a Request Works (The MVC Flow)

Let's look at what happens when a user visits the **Reservation Page**:

1.  **Routing (`app/Config/Routes.php`)**:
    The user visits `/reservation`. The router looks at the URL and says, *"Ah, I need to send this to the `Reservation` Controller, specifically the `index()` method."*
    `$routes->get('reservation', 'Reservation::index');`

2.  **Controller (`app/Controllers/Reservation.php`)**:
    The `index()` method runs. It prepares the title and active state data.
    ```php
    public function index() {
        $data = ['activePage' => 'reservation', 'pageTitle' => '...'];
        return view('reservation', $data); // Sends data to the View
    }
    ```

3.  **View (`app/Views/reservation.php`)**:
    The View takes the data and renders the HTML form. It uses `<?= $this->extend('layouts/main') ?>` to automatically wrap itself in the global header and footer.

4.  **Submission (Controller + Model)**:
    When the user submits the form, it goes to `Reservation::submit()`.
    *   The **Controller** validates the data.
    *   It uses a **Service** (`ReservationService`) to calculate the bill.
    *   It calls the **Model** (`ReservationModel`) to save the data securely: `$model->save($saveData);`

---

## 4. Key Improvements in Your Project

### Unified Design System (Layouts)
In the legacy code, you used `include 'header.php';` on every page, and sometimes duplicated CSS. 
In CI4, we use **Layouts**. We created `app/Views/layouts/main.php`. Now, a view like `home.php` only contains its specific content and tells the framework: "Put my content inside the main layout."

### Secure Database Handling (Models)
Instead of writing raw SQL queries (`INSERT INTO...`) in your pages, we use **Models**. The `ReservationModel` handles everything safely:
```php
$model = new ReservationModel();
$model->save($data); // Inserts or updates automatically!
$reservations = $model->paginate(10); // Automatically handles pagination!
```

### Environment Configuration (.env)
Your database credentials are now safely stored in the `.env` file in the root directory. This makes it easy to switch between local development and live servers without changing your code.

---

## 5. Where is the old code?

Your original, procedural PHP files have been safely moved to the `legacy_app/` folder. They are isolated and kept as a backup and reference. 
*   Visiting `localhost/.../HotelReservationSystemPintonSalve` redirects to the legacy app.
*   Visiting `localhost/.../HotelReservationSystemPintonSalve/public` loads the new CodeIgniter 4 MVC app.

## 6. Next Steps for Learning

To learn more about CodeIgniter 4, check out their excellent documentation:
1.  **Controllers**: https://codeigniter.com/user_guide/incoming/controllers.html
2.  **Views & Layouts**: https://codeigniter.com/user_guide/outgoing/views.html
3.  **Models**: https://codeigniter.com/user_guide/models/model.html
