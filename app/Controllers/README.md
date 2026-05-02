# Controllers Guide

Controllers are the **brains** of your application. Their job is to receive a user's request (via a URL), process any necessary data, and then load the correct view.

## Role in Your Project
In this project, every page has a matching Controller:
- `Home.php`: Manages the landing page.
- `Reservation.php`: Manages the booking form and submissions.
- `Admin.php`: Manages the reservation ledger and CRUD operations.
- `Profile.php`: Manages the company story and mission.
- `Contacts.php`: Manages the contact information and message form.

## Common Tasks
1. **Handling Requests**: Controllers have methods (like `index()`, `submit()`, `delete()`) that correspond to actions.
2. **Calling Models**: Controllers ask Models to fetch or save data.
3. **Passing Data**: Controllers create a `$data` array and pass it to the view: `return view('my_page', $data);`
4. **Validation**: Controllers check if form data is correct before saving it to the database.

## Learn More
Check out the [Official CI4 Controller Guide](https://codeigniter.com/user_guide/incoming/controllers.html) for more details.
