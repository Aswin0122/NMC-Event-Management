# NMC Event Management System - Installation Instructions

## Prerequisites
- XAMPP (Apache + MySQL + PHP) installed on your system
- Web browser (Chrome, Firefox, Edge, etc.)

## Installation Steps

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start Apache module
3. Start MySQL module
4. Wait for both modules to show green status

### Step 2: Set Up Database
1. Open your web browser
2. Navigate to: http://localhost/phpmyadmin
3. Click on "Import" tab
4. Click "Choose File" and select the `database.sql` file from this project
5. Scroll down and click "Go" button
6. The database should be imported successfully

### Step 3: Configure Database Connection
1. Open `db.php` file in a text editor
2. Verify the database settings:
   ```php
   $db_host = 'localhost';
   $db_user = 'root';
   $db_password = '';
   $db_name = 'nmc_event_management';
   ```
3. If your MySQL has a password, update `$db_password` accordingly

### Step 4: Set Up Project Files
1. Copy the entire project folder
2. Navigate to your XAMPP htdocs directory:
   - For Windows: `C:\xampp\htdocs\`
   - For Mac: `/Applications/XAMPP/htdocs/`
3. Create a new folder named `nmc-events`
4. Paste all project files into this folder

### Step 5: Create Uploads Directory
1. Navigate to: `C:\xampp\htdocs\nmc-events\uploads\`
2. Create a folder named `events`
3. Make sure the folder is writable

### Step 6: Access the Application
1. Open your web browser
2. Navigate to: http://localhost/nmc-events/

## How to Use

### Student Features:
1. **Register**: Click "Register" and fill in your details
2. **Login**: Use your registered email and password
3. **Browse Events**: View all events on the home page
4. **Event Details**: Click on any event to see full details
5. **Register for Events**: Click "Register for this Event" button

### Admin Features:
1. **Admin Login**: Go to http://localhost/nmc-events/admin-login.php
2. **Default Credentials**:
   - Username: `admin`
   - Password: `admin123`
3. **Admin Dashboard**: After login, you'll see:
   - Total events count
   - Total students count
   - Total registrations count
   - Recent events list
   - Recent registrations
4. **Add Event**: Click "Add Event" to create new events with images
5. **Edit Event**: Click "Edit" on any event to modify it
6. **Delete Event**: Click "Delete" to remove an event
7. **View Registrations**: See all student registrations

## Project Structure
```
nmc-events/
├── index.php              # Home page with events
├── events.php             # All events listing
├── register.php           # Student registration
├── login.php              # Student login
├── logout.php             # Logout script
├── student-dashboard.php  # Student dashboard
├── event-details.php      # Event details page
├── admin-login.php        # Admin login
├── admin-dashboard.php    # Admin dashboard
├── add-event.php          # Add new event
├── edit-event.php         # Edit event
├── view-registrations.php # View all registrations
├── register-event.php     # AJAX event registration
├── db.php                 # Database configuration
├── database.sql           # Database schema
├── style.css              # Stylesheet
├── script.js              # JavaScript validations
└── uploads/
    └── events/            # Event images folder
```

## Adding Sample Images
1. Go to the `uploads/events/` folder
2. Add JPEG or PNG images for events
3. Update the database to reference these images, or use the admin panel to upload

## Troubleshooting
- **Database Connection Error**: Check MySQL is running and credentials are correct
- **Image Not Showing**: Check `uploads/events/` folder exists and has proper permissions
- **Session Errors**: Make sure PHP session is working properly
- **Permission Errors**: Ensure folder permissions allow writing

## Security Notes
- Change the admin password after first login
- Use strong passwords for student accounts
- The current setup is for development/testing purposes

## Support
For any issues or questions, please check:
- XAMPP documentation: https://www.apachefriends.org/docs/
- PHP documentation: https://www.php.net/docs.php
