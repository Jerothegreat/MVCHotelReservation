# Models Guide

Models are the **data layer** of your application. They are responsible for all communication with your database.

## Role in Your Project
We use Models to keep your database logic separate from your UI.
- `ReservationModel.php`: Handles the `reservations` table. It lets you `save()`, `find()`, `update()`, and `delete()` records easily.
- `RoomRateModel.php`: Handles the `room_rates` table to fetch pricing data.

## Why use Models instead of raw SQL?
1. **Security**: Models automatically prevent SQL injection attacks.
2. **Simplicity**: You don't need to write long `SELECT` or `INSERT` strings. CodeIgniter's Query Builder does it for you.
3. **Automatic Features**: Models can automatically handle timestamps (`created_at`) and pagination.

## Example Usage
```php
$model = new \App\Models\ReservationModel();
$reservations = $model->findAll(); // Gets everything!
```

## Learn More
Check out the [Official CI4 Model Guide](https://codeigniter.com/user_guide/models/model.html) for more details.
