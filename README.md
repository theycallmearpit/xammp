# 🎓 Smart Student Management & Placement Portal (ERP)

A comprehensive web-based platform for managing students, teachers, academics, and placements in an educational institution.

## 🎯 Project Overview

This is a full-featured **Student ERP System** with role-based access for:
- **Students** - Manage profile, view attendance, marks, notices, and apply for placements
- **Teachers** - Upload attendance, enter marks, post notices
- **Admin** - Manage users, subjects, placements, and system data

## 🛠 Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Server:** Apache (XAMPP/WAMP/LAMP)

## 📦 Project Structure

```
student/
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   ├── js/
│   │   └── images/
│   ├── uploads/
│   │   └── resumes/
│   ├── student/
│   │   ├── dashboard.php
│   │   ├── profile.php
│   │   ├── attendance.php
│   │   ├── marks.php
│   │   ├── notices.php
│   │   └── placement.php
│   ├── teacher/
│   │   ├── dashboard.php
│   │   ├── profile.php
│   │   ├── attendance.php
│   │   ├── marks.php
│   │   └── notices.php
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── students.php
│   │   ├── teachers.php
│   │   ├── subjects.php
│   │   ├── notices.php
│   │   ├── placements.php
│   │   └── reports.php
│   ├── login.php
│   └── unauthorized.php
├── app/
│   ├── backend/
│   │   ├── Database.php
│   │   ├── Auth.php
│   │   └── Helpers.php
│   ├── views/
│   └── controllers/
├── config/
│   └── config.php
├── database/
│   └── schema.sql
├── logout.php
├── index.php
└── README.md
```

## 🚀 Installation & Setup

### 1. **Prerequisites**
- XAMPP/WAMP/LAMP installed with PHP 7.4+
- MySQL 5.7+
- Apache Server

### 2. **Database Setup**

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database named `student_erp`
3. Import the SQL schema:
   - Go to **Import** tab
   - Select `database/schema.sql`
   - Click **Go**

### 3. **Configuration**

1. Update `config/config.php` with your database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', ''); // Your password
define('DB_NAME', 'student_erp');
```

2. Ensure upload directory is writable:
```bash
chmod 755 public/uploads/resumes/
```

### 4. **Start the Server**

- **XAMPP:** Start Apache and MySQL from Control Panel
- **WAMP:** Start all services
- Access: `http://localhost/student/public/login.php`

## 📝 Default Credentials

The system comes with pre-configured demo accounts:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@erp.com | admin123 |
| Student | student@erp.com | student123 |
| Teacher | teacher@erp.com | teacher123 |

⚠️ **Change these passwords immediately in production!**

## ✨ Features Implemented (Phase 1)

### ✅ Authentication System
- Role-based login (Student, Teacher, Admin)
- Secure password hashing using bcrypt
- Session management with timeout
- Flash messages for user feedback

### ✅ Student Dashboard
- Personal profile management
- Resume upload functionality
- Attendance tracking with percentage calculation
- Marks viewing with grade calculation
- GPA and CGPA tracking
- Notice board access
- Placement portal

### ✅ Teacher Dashboard
- Subject management
- Mark entry for students
- Attendance marking
- Notice posting
- Student list management

### ✅ Admin Dashboard
- User management (Students & Teachers)
- Subject allocation
- Placement management
- System-wide notices
- User registration (student/teacher)
- Reports and analytics

### ✅ Attendance Module
- Teacher: Mark attendance by subject
- Student: View attendance with percentage calculation
- Automatic attendance percentage
- Color-coded alerts for low attendance

### ✅ Marks Module
- Assignment, Midterm, Practical, Endterm marks
- Automatic total calculation
- Grade assignment (A+, A, B+, B, C, D, F)
- GPA calculation (4.0 scale)
- Historical records by semester

### ✅ Notice Board
- Post notices (Teachers & Admin)
- Urgent notice marking
- Expiry date setting
- File attachments support
- Role-based visibility

### ✅ Placement Module
- Company listing with details
- Application submission
- Eligibility checking (based on CGPA)
- Placement status tracking
- Salary package display

## 📚 Database Tables

| Table | Purpose |
|-------|---------|
| users | User accounts with role-based access |
| students | Student information and academic details |
| teachers | Teacher information and specialization |
| subjects | Course subjects with teacher assignment |
| enrollments | Student-Subject enrollment mapping |
| attendance | Daily attendance records |
| marks | Student marks and grades |
| notices | System announcements and notices |
| companies | Job opportunities for placements |
| placements | Student placement applications |

## 🔐 Security Features

✅ Password hashing using bcrypt  
✅ SQL injection prevention (prepared statements)  
✅ XSS protection (input sanitization)  
✅ CSRF protection (session tokens)  
✅ Role-based access control  
✅ Session timeout management  
✅ Input validation and sanitization  

## 🎨 UI/UX Features

- 📱 Responsive Bootstrap 5 design
- 🎯 Intuitive navigation with sidebars
- 📊 Data visualization (progress bars, charts)
- 🎨 Color-coded status indicators
- ⚡ Smooth transitions and hover effects
- 📈 Gradient backgrounds
- 🔔 Alert messages and notifications

## 🔧 Usage Guide

### For Students:
1. **Login** → Access Student Dashboard
2. **Profile** → Update personal information, upload resume
3. **Attendance** → View class attendance percentage
4. **Marks** → Check grades and GPA
5. **Notices** → Read important announcements
6. **Placements** → Browse and apply for companies

### For Teachers:
1. **Login** → Access Teacher Dashboard
2. **Attendance** → Mark daily attendance by subject
3. **Marks** → Enter marks (assignment, midterm, practical, endterm)
4. **Notices** → Post important notices
5. **Profile** → Manage personal details

### For Admin:
1. **Login** → Access Admin Dashboard
2. **Students** → Add/Edit/Delete student accounts
3. **Teachers** → Manage teacher accounts
4. **Subjects** → Create and assign subjects
5. **Placements** → Add companies and track placements
6. **Reports** → View system statistics

## 🚦 API Endpoints (Backend)

The application uses traditional PHP with direct database queries. Future versions can be refactored to use RESTful APIs.

### User Management
- POST `/public/student/profile.php` - Update student profile
- GET `/public/admin/students.php` - List all students
- POST `/public/admin/students.php` - Add new student

### Attendance
- GET `/public/student/attendance.php` - View attendance
- POST `/public/teacher/attendance.php` - Mark attendance

### Marks
- GET `/public/student/marks.php` - View marks
- POST `/public/teacher/marks.php` - Upload marks

## 📋 Common Tasks

### Add a New Student
1. Login as Admin
2. Go to **Students** section
3. Click **Add Student**
4. Fill details and click **Register**

### Mark Attendance
1. Login as Teacher
2. Go to **Attendance** section
3. Select subject and date
4. Mark students present/absent
5. Save

### Upload Marks
1. Login as Teacher
2. Go to **Marks** section
3. Select subject and semester
4. Enter marks for each component
5. Grades are auto-calculated

### Post a Notice
1. Login as Teacher/Admin
2. Go to **Notices** section
3. Fill title, content, and attachments
4. Set urgency and visibility
5. Post notice

## 🐛 Troubleshooting

### Database Connection Error
- Ensure MySQL is running
- Check credentials in `config/config.php`
- Verify database `student_erp` exists

### File Upload Error
- Ensure `public/uploads/resumes/` folder exists and is writable
- Check PHP `upload_max_filesize` setting

### Session Not Persisting
- Ensure PHP `session.save_path` is writable
- Check browser cookie settings

### CSS/JS Not Loading
- Verify file paths in HTML
- Clear browser cache
- Check file permissions

## 🚀 Future Enhancements (Phase 2)

- [ ] Online fee payment integration
- [ ] Email notifications system
- [ ] Advanced analytics and reporting
- [ ] AI-based placement recommendations
- [ ] Document verification system
- [ ] Internal messaging/chat system
- [ ] Mobile app (Android/iOS)
- [ ] REST API development
- [ ] Database optimization
- [ ] Automated backups

## 📞 Support & Contact

For issues or improvements:
1. Check the troubleshooting section
2. Review the code comments
3. Test database connectivity
4. Verify file permissions

## 📄 License

This project is created for educational purposes. Feel free to modify and use according to your needs.

## 👨‍💻 Version

**Version:** 1.0 (Phase 1 - Core System)  
**Last Updated:** November 2025

---

**Happy Learning! 🎓**
