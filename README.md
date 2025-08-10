# Student/Faculty Management System

A PHP-based web application for managing student and faculty information, including leave management and user authentication.

## Features

- **User Authentication**: Login system for students and faculty
- **Student Dashboard**: View and manage student information
- **Faculty Dashboard**: Faculty-specific interface
- **Leave Management**: Process and retrieve leave requests
- **Password Management**: Update user passwords
- **Database Integration**: MySQL database connectivity

## Files Structure

- `login.html` - Main login page
- `login.php` - Login authentication logic
- `homepage_stu.html` - Student dashboard
- `homepage_fac.html` - Faculty dashboard
- `db_connection.php` - Database connection configuration
- `process_leave.php` - Leave request processing
- `retrieve_leaves.php` - Retrieve leave information
- `retrieve_student_info.php` - Get student details
- `update_password.php` - Password update functionality

## Setup Instructions

### Prerequisites
- PHP 7.0 or higher
- MySQL/MariaDB database
- Web server (Apache/Nginx) or PHP built-in server

### Installation
1. Clone this repository
2. Set up a MySQL database
3. Update database credentials in `db_connection.php`
4. Create necessary database tables
5. Start your web server
6. Access the application via `login.html`

### Database Configuration
Update the following in `db_connection.php`:
- `$servername` - Database server address
- `$username` - Database username
- `$password` - Database password
- `$dbname` - Database name

## Usage
1. Open `login.html` in your web browser
2. Enter your credentials
3. Navigate through the respective dashboard based on your role

## Technologies Used
- PHP
- MySQL
- HTML/CSS
- JavaScript (if applicable)

## License
This project is open source and available under the MIT License.
