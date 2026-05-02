# Layouts Guide

Layouts are **master templates** that allow you to define a common UI shell (header, footer, navigation) once and reuse it across every page.

## Role in Your Project
We use `app/Views/layouts/main.php` as the primary layout. It holds:
- Global `<head>` tags (Google Fonts, Tailwind CSS).
- The "Royal" navigation bar.
- The shared footer.

## How it works
1. **Extend**: A child view starts with `<?= $this->extend('layouts/main') ?>`.
2. **Sections**: The layout has "holes" created with `<?= $this->renderSection('content') ?>`.
3. **Fill**: The child view fills those holes using `<?= $this->section('content') ?> ... <?= $this->endSection() ?>`.

## Benefits
- **No Duplication**: If you want to change a link in the navigation menu, you only edit **one file** instead of five.
- **Consistency**: Ensures the look and feel of the site is identical on every page.

## Learn More
Check out the [Official CI4 View Layouts Guide](https://codeigniter.com/user_guide/outgoing/view_layouts.html) for more details.
