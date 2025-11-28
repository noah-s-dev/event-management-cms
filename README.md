# Event Management CMS

## Technologies Used
- PHP (for backend logic and server-side scripting)
- MySQL (for database storage)
- HTML & CSS (for frontend structure and styling)
- XAMPP (recommended for local development)

## Project Overview
This is a minimal event management CMS built with PHP and MySQL. It allows users to create and manage events with details like title, date, time, location, description, and category. The system includes user authentication and a public listing of events. Focus is on simplicity and ease of use.

## Key Features
- User registration and login with password hashing
- Event creation, editing, deletion (with fields: title, date, time, location, description, category)
- Dashboard for managing personal events
- Public event listing on the home page
- Responsive design for mobile-friendliness
- Basic security measures (prepared statements to prevent SQL injection)
- Event categorization with predefined categories

## User Roles
- **Registered Users:** Can register, log in, and manage their own events (add, edit, delete). They can view all events publicly but only modify their own.
- **Visitors (Unauthenticated):** Can view the public list of upcoming events but cannot manage them.

(Note: There are no admin roles in this minimal implementation; all registered users have the same privileges.)

## Project Structure
- `db_setup.sql`: SQL script to create the database and tables (users, events, categories)
- `config.php`: Database connection configuration
- `index.php`: Home page with public event listing
- `register.php`: User registration page
- `login.php`: User login page
- `logout.php`: Logout script
- `dashboard.php`: User dashboard for managing events
- `add_event.php`: Form to add a new event
- `edit_event.php`: Form to edit an existing event
- `delete_event.php`: Script to delete an event
- `styles.css`: Basic CSS for styling
- `README.md`: Project documentation

## Setup Instructions
1. **Database Setup:**
   - Create a MySQL database named `event_cms`.
   - Import the `event_cms.sql` file to create the necessary tables and insert default categories.

2. **Configuration:**
   - Update `config.php` with your database credentials if different from defaults (localhost, root, no password).

3. **Run the Application:**
   - Place the project folder in your web server's root directory (e.g., XAMPP's htdocs).
   - Start your web server and MySQL.
   - Access `http://localhost/project_name/index.php` in your browser (replace `project_name` with your actual project folder name).
   - For example, if your folder is named `event-management-cms`, access `http://localhost/event-management-cms/index.php`.

## Usage
- Visit the home page to see upcoming events.
- Register a new account via the registration link.
- Log in to access your dashboard.
- From the dashboard, add new events, edit or delete existing ones.
- Assign categories to events for better organization.
- Log out when finished.

## Intended Use
This CMS is intended for small-scale event management, such as for personal use, small organizations, or educational purposes. It provides a simple way to organize and share event information without complex features.

# 🔐 License
**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a Pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com). 