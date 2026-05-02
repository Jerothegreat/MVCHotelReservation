# Libraries Guide

Libraries are classes used to store **reusable business logic** that doesn't fit perfectly inside a Controller or a Model.

## Role in Your Project
We created `app/Libraries/ReservationService.php`. 

### Purpose:
The reservation page has complex math for calculating discounts (10%/15% cash) and surcharges (5% cheque, 10% credit card). 
Instead of putting this math inside the Controller, we put it in a **Service Library**.

## Why use Libraries?
1. **Clean Controllers**: Keeps your controllers short and focused on navigation.
2. **Reusability**: If you ever need to calculate a bill in a different part of the app (like a reporting tool), you can use the same Library without rewriting the logic.
3. **Testing**: It is much easier to write automated tests for a single logic class.

## Example Usage
```php
$service = new \App\Libraries\ReservationService();
$billing = $service->calculateBilling($formData);
```

## Learn More
Check out the [Official CI4 Library Guide](https://codeigniter.com/user_guide/general/libraries.html) for more details.
