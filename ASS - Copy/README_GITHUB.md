# CeylonX - Next Gen Digital Solutions

A modern academic assistance platform built with PHP, MySQL, HTML, CSS, and JavaScript.

![CeylonX Screenshot](https://via.placeholder.com/800x400/0a0a0a/00d4ff?text=CeylonX+Academic+Platform)

## 🚀 Features

- **Modern Responsive Design** - Clean, professional interface
- **Assignment Submission System** - Students can submit project requirements
- **Contact Management** - Direct communication channel
- **Admin Dashboard** - Complete backend management
- **Database Integration** - MySQL database with secure authentication
- **Mobile Responsive** - Works on all devices

## 🛠️ Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Styling**: Custom CSS with modern dark theme
- **Icons**: Font Awesome 6.0
- **Fonts**: Google Fonts (Inter)

## 📦 Installation

### Prerequisites
- Web server (Apache/Nginx) or WAMP/XAMPP
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Quick Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR-USERNAME/ceylonx-academic-platform.git
   cd ceylonx-academic-platform
   ```

2. **Database Configuration**
   ```bash
   cp config/database.sample.php config/database.php
   ```
   Edit `config/database.php` with your database credentials.

3. **Database Setup**
   - Import `database_setup.sql` into your MySQL database
   - Or run the setup script: `http://localhost/your-folder/setup.php`

4. **Access the Application**
   - Website: `http://localhost/your-folder/index.php`
   - Admin: `http://localhost/your-folder/admin/login.php`

### Default Admin Credentials
- **Username**: `admin`
- **Password**: `admin123`

## 📁 Project Structure

```
ceylonx/
├── index.php                 # Main homepage
├── setup.php                 # Database setup script
├── submit_assignment.php     # Assignment handler
├── contact.php              # Contact form handler
├── database_setup.sql       # Database schema
├── config/
│   ├── database.php         # Database config (create from sample)
│   └── database.sample.php  # Sample database config
├── admin/
│   ├── index.php           # Admin dashboard
│   ├── login.php           # Admin login
│   ├── assignments.php     # Assignment management
│   └── contacts.php        # Contact management
└── assets/
    ├── css/style.css       # Main stylesheet
    ├── js/script.js        # JavaScript functionality
    └── images/             # Image assets
```

## 🎨 Screenshots

### Main Website
- Modern dark theme with gradient effects
- Responsive design for all devices
- Professional service showcase

### Admin Panel
- Secure login system
- Dashboard with statistics
- Assignment and contact management
- Status tracking system

## 🔧 Configuration

### Database Settings
Update `config/database.php`:
```php
private $host = 'localhost';
private $db_name = 'ceylonx_db';
private $username = 'your_username';
private $password = 'your_password';
```

### Customization
- **Colors**: Edit CSS variables in `assets/css/style.css`
- **Content**: Update text in `index.php`
- **Contact Info**: Modify contact details in the contact section

## 🚀 Deployment

### Local Development (WAMP/XAMPP)
1. Copy files to `htdocs` or `www` folder
2. Start Apache and MySQL services
3. Run setup script or import SQL file
4. Access via `http://localhost/folder-name`

### Production Deployment
1. Upload files to web hosting
2. Create database and import SQL
3. Update `config/database.php` with production credentials
4. Ensure proper file permissions

## 🔒 Security Features

- **SQL Injection Protection** - Prepared statements
- **XSS Prevention** - Input sanitization
- **Password Hashing** - Secure password storage
- **Session Management** - Secure admin authentication
- **Input Validation** - Server-side validation

## 📱 Mobile Responsive

Fully responsive design with breakpoints:
- **Desktop**: 1200px and above
- **Tablet**: 768px - 1199px
- **Mobile**: Below 768px

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Support

For support or questions:
- **Email**: mohamedzimam69@gmail.com
- **WhatsApp**: 0776465222
- **Business Hours**: 9:00 AM – 9:00 PM

## 🏷️ Version

**Current Version**: 1.0.0  
**Last Updated**: January 2026

---

**CeylonX - Next Gen Digital Solutions**  
*Empowering the Next Generation of Tech Professionals*

⭐ **Star this repository if you found it helpful!**