

# Student-Lecturer Communication Portal

A comprehensive web application for efficient communication between students and lecturers, featuring assignment submission, forum discussions, and private messaging.

## Features

### For Students:
- **Dashboard**: Overview of assignments, messages, and forum activity
- **Student Forum**: Private group chat for students only
- **General Forum**: Open discussion area for students and staff
- **Private Messaging**: Send and receive messages to/from other students and staff
- **Assignment Submission**: Submit assignments with file uploads
- **Profile Management**: Update personal information and settings

### For Staff/Lecturers:
- **Dashboard**: Manage assignments, review submissions, and monitor communications
- **Staff Forum**: Private discussion area for staff members only
- **General Forum**: Participate in open discussions with students
- **Assignment Management**: Create, edit, and grade assignments
- **Private Messaging**: Communicate with students and other staff members
- **Submission Review**: Grade and provide feedback on student submissions

## Technology Stack

- **Backend**: PHP 7.4+ with PDO for database operations
- **Database**: MySQL 5.7+ or MariaDB 10.3+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.3 for responsive design
- **Icons**: Font Awesome 6.0
- **Security**: CSRF protection, password hashing, input sanitization

## Installation Instructions

### Prerequisites
- XAMPP, WAMP, or similar local server environment
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Safari, Edge)

### Setup Steps

1. **Download and Extract**
   - Place the project files in your web server directory (e.g., `C:\xampp\htdocs\final`)

2. **Database Setup**
   - Start your MySQL server
   - Open phpMyAdmin or MySQL command line
   - Import the database schema:
     ```sql
     -- Run the contents of database_schema.sql
     ```
   - Or manually create the database by running the SQL commands in `database_schema.sql`

3. **Configuration**
   - Open `includes/config.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USERNAME', 'root');
     define('DB_PASSWORD', '');
     define('DB_NAME', 'student_lecturer_portal');
     ```

4. **File Permissions**
   - Ensure the `uploads/` directory is writable
   - Set appropriate permissions for file uploads

5. **Access the Application**
   - Open your web browser
   - Navigate to `http://localhost/final/`
   - You should see the login page

### Default Login Credentials

**Administrator Account:**
- Username: `admin`
- Password: `admin123`
- Role: Staff

*Note: Change the default password immediately after first login*

## Project Structure

```
final/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   ├── auth.js           # Authentication JavaScript
│   │   └── dashboard.js      # Dashboard functionality
│   └── images/               # Image assets
├── includes/
│   ├── config.php           # Database configuration
│   ├── auth.php             # Authentication functions
│   └── logout.php           # Logout handler
├── pages/
│   ├── student/
│   │   └── dashboard.php    # Student dashboard
│   └── staff/
│       └── dashboard.php    # Staff dashboard
├── uploads/
│   └── assignments/         # Assignment file uploads
├── index.php               # Login/Registration page
├── database_schema.sql     # Database structure
└── README.md              # This file
```

## Database Schema

The application uses the following main tables:

- **users**: Store user information for both students and staff
- **forum_categories**: Define different forum sections
- **forum_topics**: Store forum discussion topics
- **forum_replies**: Store replies to forum topics
- **private_messages**: Handle private messaging between users
- **assignments**: Store assignment information created by staff
- **assignment_submissions**: Track student assignment submissions
- **notifications**: System notifications for users

## Security Features

- **Password Hashing**: Uses PHP's `password_hash()` function
- **CSRF Protection**: Prevents cross-site request forgery attacks
- **Input Sanitization**: All user inputs are sanitized
- **SQL Injection Prevention**: Uses prepared statements
- **Session Management**: Secure session handling
- **File Upload Security**: Validates file types and sizes

## Usage Guide

### For Students:

1. **Registration**: Create an account with student role
2. **Login**: Access the student dashboard
3. **View Assignments**: Check pending and submitted assignments
4. **Submit Work**: Upload assignment files before due dates
5. **Participate in Forums**: Join discussions in student and general forums
6. **Send Messages**: Communicate privately with peers and instructors

### For Staff:

1. **Login**: Access the staff dashboard with lecturer credentials
2. **Create Assignments**: Set up new assignments with due dates
3. **Review Submissions**: Grade student work and provide feedback
4. **Manage Forums**: Moderate discussions and participate in staff forums
5. **Communicate**: Send messages to students and colleagues

## Customization

### Styling
- Modify `assets/css/style.css` to change the appearance
- Update CSS variables in `:root` for color scheme changes
- Bootstrap classes can be customized or overridden

### Functionality
- Add new features by creating additional PHP files
- Extend database schema as needed
- Implement additional security measures

## Troubleshooting

### Common Issues:

1. **Database Connection Error**
   - Check MySQL server is running
   - Verify database credentials in `config.php`
   - Ensure database exists and is accessible

2. **File Upload Issues**
   - Check `uploads/` directory permissions
   - Verify PHP upload settings in `php.ini`
   - Ensure sufficient disk space

3. **Login Problems**
   - Clear browser cache and cookies
   - Check if user account is active
   - Verify password is correct

4. **Styling Issues**
   - Ensure CSS files are loading correctly
   - Check for JavaScript errors in browser console
   - Verify Bootstrap CDN links are accessible

## Future Enhancements

- Real-time chat functionality using WebSockets
- Email notifications for important events
- Mobile application development
- Advanced file management system
- Integration with external learning management systems
- Multi-language support
- Advanced reporting and analytics

## Support

For technical support or questions about the application:
1. Check this README file for common solutions
2. Review the code comments for implementation details
3. Test with the provided default credentials
4. Ensure all prerequisites are properly installed

## License

This project is developed for educational purposes. Feel free to modify and extend according to your needs.
=======
# LearnConnect
School website for assignment,payment,result and chat tracking

