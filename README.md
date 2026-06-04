# College Result Management System

A fully functional web-based application developed using Core PHP and MySQL database for managing student results in colleges, schools, and universities.

## 🚀 Features

### Student Panel
- **Simple Search**: Students can directly search results using their roll number
- **Comprehensive Result Display**: 
  - Student Photo & Personal Details (Name, Father's Name, Roll Number, Semester, Branch)
  - Subject-wise Marks with Status (Pass/Fail)
  - Total Marks, Grade, and Final Result Status
- **Print & Export**: Option to print the result or save as PDF
- **No Login Required**: Simple, fast, and user-friendly interface

### Admin Panel
- **Secure Authentication**: Admin login system with session management
- **Dashboard**: Real-time statistics and overview
  - Total students, subjects, and results count
  - Pass/Fail ratio visualization
  - Branch-wise student distribution
  - Recent results display
- **Student Management (CRUD)**:
  - Add new students with photo upload
  - Edit student details
  - Delete students from the system
- **Subject Management (CRUD)**:
  - Add subjects branch & semester-wise
  - Edit or delete subjects easily
- **Result Management (CRUD)**:
  - Add student results subject-wise
  - Update/Edit existing results
  - Delete results when needed
  - Auto-calculate grades and pass/fail status

## 🛠 Technologies Used

- **Frontend**: HTML5, CSS3, Bootstrap 5, Font Awesome
- **Backend**: Core PHP 7+
- **Database**: MySQL 5.7+
- **Server**: XAMPP / WAMP (Localhost)

## 📋 System Requirements

- PHP 7.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx Web Server
- PHP Extensions:
  - mysqli
  - mbstring
  - gd (for image processing)

## 📥 Installation Process

### Step 1: Setup Local Server
1. Install XAMPP or WAMP server on your computer
2. Start Apache & MySQL from the XAMPP/WAMP control panel

### Step 2: Database Setup
1. Open your browser and go to `http://localhost/phpmyadmin`
2. Create a new database named `college_db`
3. Import the provided SQL file (`college_db.sql`) into the database

### Step 3: Project Setup
1. Copy the entire project folder to:
   - XAMPP: `C:/xampp/htdocs/`
   - WAMP: `C:/wamp/www/`
2. Ensure the project is in a folder named `College Result Management System`

### Step 4: Database Configuration (if needed)
1. Open `includes/db.php` file
2. Update database connection settings if different from default:
   ```php
   $host = "localhost";
   $username = "root";
   $password = "";
   $database = "college_db";
   ```

### Step 5: Access the Application
1. Open your browser and visit:
   ```
   http://localhost/College Result Management System/
   ```

## 🔑 Default Login Credentials

### Admin Panel
- **Username**: `admin`
- **Password**: `admin123`

### Sample Student Roll Numbers for Testing
- `2021001` - Rahul Kumar (Computer Science)
- `2021002` - Priya Sharma (Computer Science)
- `2021003` - Amit Singh (Information Technology)
- `2021004` - Neha Patel (Computer Science)
- `2021005` - Vikram Reddy (Information Technology)

## 📁 Project Structure

```
College Result Management System/
├── admin/
│   ├── login.php          # Admin login page
│   ├── dashboard.php      # Admin dashboard
│   ├── students.php       # Student management
│   ├── subjects.php       # Subject management
│   ├── results.php        # Result management
│   └── logout.php         # Admin logout
├── includes/
│   └── db.php             # Database connection and helper functions
├── uploads/               # Student photos upload directory
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── index.php              # Main student search interface
├── college_db.sql         # Database schema and sample data
└── README.md              # This file
```

## 🎯 How to Use

### For Students
1. Visit the main page
2. Enter your roll number in the search box
3. Click "Search Results"
4. View your complete result with all details
5. Use the "Print Result" button to get a printable version

### For Administrators
1. Click "Admin Panel" button on the main page
2. Login with admin credentials
3. Use the dashboard to view statistics
4. Navigate through the sidebar to manage:
   - Students (Add/Edit/Delete)
   - Subjects (Add/Edit/Delete)
   - Results (Add/Edit/Delete)

## 📊 Database Schema

### Tables:
1. **admin** - Admin user credentials
2. **students** - Student information and details
3. **subjects** - Subject information with branch and semester
4. **results** - Student results with marks, grades, and status

### Key Relationships:
- Each student can have multiple results
- Each result belongs to one student and one subject
- Subjects are organized by branch and semester

## 🎨 Features Highlights

### Grading System
- **A+**: 90% and above
- **A**: 80-89%
- **B**: 70-79%
- **C**: 60-69%
- **D**: 50-59%
- **E**: 40-49%
- **F**: Below 40% (Fail)

### Security Features
- SQL Injection prevention with prepared statements
- XSS protection with input sanitization
- Session-based admin authentication
- Input validation and error handling

### User Interface
- Responsive design for all devices
- Modern gradient-based design
- Bootstrap 5 components
- Font Awesome icons
- Print-friendly result pages

## 🔧 Customization

### Adding New Branches
Edit the branch options in:
- `admin/students.php`
- `admin/subjects.php`

### Modifying Grading System
Update the `calculateGrade()` function in `includes/db.php`

### Changing Max Marks
Modify subject max marks through the admin panel or directly in the database

## 🐛 Troubleshooting

### Common Issues:
1. **Database Connection Error**: Check MySQL server is running and credentials are correct
2. **Photo Upload Issue**: Ensure `uploads/` folder has write permissions
3. **Blank Page**: Check PHP error logs and ensure all required extensions are enabled
4. **Login Issues**: Verify admin credentials in database

### Error Logging:
Enable PHP error reporting by adding to top of files:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 📞 Support

For installation support or customization services:
- **Email**: projectworldsofficial@gmail.com
- **WhatsApp**: +91 7000830947

## 📄 License

This project is provided for educational purposes. Redistribution requires proper attribution.

---

**Note**: This system is designed for educational institutions and can be customized according to specific requirements. The default setup includes sample data for testing purposes.
