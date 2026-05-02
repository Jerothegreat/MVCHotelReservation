# Views Guide

Views are the **presentation layer** of your application. They contain the HTML, CSS, and JavaScript that your users see.

## Role in Your Project
Views in CodeIgniter are "dumb" on purpose. They don't handle database logic; they only receive data from the Controller and display it.
- `home.php`: The landing page UI.
- `reservation.php`: The booking form and billing summary UI.
- `admin.php`: The dashboard table and edit form UI.
- `profile.php`: The storytelling UI.
- `contacts.php`: The maps and contact form UI.

## Best Practices
1. **Extension**: All our views use `<?= $this->extend('layouts/main') ?>` to inherit the shared header and footer.
2. **Escaping**: Always use `esc($variable)` when printing user data to prevent security vulnerabilities (XSS).
3. **Sections**: Views wrap their specific content in `<?= $this->section('content') ?>` blocks.

## Learn More
Check out the [Official CI4 View Guide](https://codeigniter.com/user_guide/outgoing/views.html) for more details.
