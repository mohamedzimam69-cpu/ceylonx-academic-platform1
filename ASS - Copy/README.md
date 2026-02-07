# CeylonX - Next Gen Digital Solutions

A modern academic assistance platform built with PHP, MySQL, HTML, CSS, and JavaScript, designed to run on WAMP server.

## 🚀 WAMP Server Setup Instructions

### Prerequisites
- WAMP Server installed on Windows
- Web browser (Chrome, Firefox, etc.)

### Installation Steps

1. **Start WAMP Server**
   - Launch WAMP Server
   - Ensure the WAMP icon is green (all services running)
   - If orange/red, click the icon and start all services

2. **Copy Project Files**
   - Copy this entire project folder to `C:\wamp64\www\`
   - Rename the folder to something simple like `ceylonx`
   - Final path should be: `C:\wamp64\www\ceylonx\`

3. **Run Setup Script**
   - Open your browser
   - Navigate to: `http://localhost/ceylonx/setup.php`
   - The setup script will automatically:
     - Create the database `ceylonx_db`
     - Create all required tables
     - Insert default admin user
     - Test database operations

4. **Access the Application**
   - **Main Website**: `http://localhost/ceylonx/index.php`
   - **Admin Panel**: `http://localhost/ceylonx/admin/login.php`

### Default Admin Credentials
- **Username**: `admin`
- **Password**: `admin123`

## 📁 Project Structure

```
ceylonx/
├── index.php                 # Main website homepage
├── setup.php                 # Database setup script
├── submit_assignment.php     # Assignment submission handler
├── contact.php              # Contact form handler
├── database_setup.sql       # SQL schema (backup)
├── config/
│   └── database.php         # Database configuration
├── admin/
│   ├── index.php           # Admin dashboard
│   ├── login.php           # Admin login
│   ├── logout.php          # Admin logout
│   ├── assignments.php     # Assignment management
│   └── contacts.php        # Contact management
└── assets/
    ├── css/
    │   └── style.css       # Main stylesheet
    ├── js/
    │   └── script.js       # JavaScript functionality
    └── images/             # Image assets
```

## 🛠️ Features

### Public Website
- Modern responsive design
- Service showcase
- Assignment submission form
- Contact form
- Mobile-friendly navigation

### Admin Panel
- Secure login system
- Dashboard with statistics
- Assignment management
- Contact message management
- Status tracking and updates

### Database Features
- Automatic database creation
- Secure password hashing
- Data validation
- Status tracking
- Timestamp logging

## 🔧 Configuration

### Database Settings (config/database.php)
```php
private $host = 'localhost';
private $db_name = 'ceylonx_db';
private $username = 'root';
private $password = '';  // Default WAMP MySQL password
```

### WAMP Compatibility
- Uses MySQLi and PDO for database connections
- Compatible with PHP 7.4+ (WAMP default)
- No external dependencies required
- Works with default WAMP configuration

## 📊 Database Schema

### Tables Created:
1. **assignments** - Stores assignment submissions
2. **contacts** - Stores contact form messages  
3. **admin_users** - Stores admin login credentials

### Sample Data Included:
- Default admin user
- Sample assignments
- Sample contact messages

## 🚨 Troubleshooting

### Common Issues:

1. **WAMP Icon Not Green**
   - Check if Apache and MySQL services are running
   - Restart WAMP services
   - Check for port conflicts (80, 3306)

2. **Database Connection Error**
   - Verify MySQL service is running
   - Check database credentials in `config/database.php`
   - Ensure `ceylonx_db` database exists

3. **404 Error on Pages**
   - Verify files are in correct WAMP directory
   - Check file permissions
   - Ensure Apache is running

4. **Form Submissions Not Working**
   - Check PHP error logs in WAMP
   - Verify database connection
   - Check browser console for JavaScript errors

### Getting Help:
- Check WAMP logs: `C:\wamp64\logs\`
- Enable PHP error display in `php.ini`
- Use browser developer tools for debugging

## 🔒 Security Notes

- Change default admin password after setup
- Update database credentials for production
- Enable HTTPS for production deployment
- Regular backup of database recommended

## 📱 Mobile Responsive

The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones
- All modern browsers

## 🎨 Customization

### Styling
- Edit `assets/css/style.css` for design changes
- Modern dark theme with blue accents
- CSS Grid and Flexbox layouts
- Smooth animations and transitions

### Functionality
- Modify `assets/js/script.js` for behavior changes
- AJAX form submissions
- Mobile navigation
- Form validation

## 📞 Support

For technical support or questions:
- Email: mohamedzimam69@gmail.com
- WhatsApp: 0776465222
- Business Hours: 9:00 AM – 9:00 PM

## 📄 License

This project is for educational and reference purposes only. Please follow your institution's academic integrity policies.

---

**CeylonX - Next Gen Digital Solutions**  
*Empowering the Next Generation of Tech Professionals*