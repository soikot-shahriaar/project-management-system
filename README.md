# 🚀 Project Management System

A modern, responsive web-based project management system built with PHP and MySQL. This application provides comprehensive project and task management capabilities with a beautiful, user-friendly interface featuring modern design, enhanced security, and improved user experience.

## 🛠️ Technologies Used

### **Backend Technologies**
- **PHP 8.0+** - Server-side scripting language with PDO database abstraction
- **MySQL 8.0+** - Relational database management system
- **PDO** - Secure database operations with prepared statements
- **bcrypt** - Secure password hashing for user authentication

### **Frontend Technologies**
- **HTML5** - Semantic markup structure
- **CSS3** - Modern styling with custom design system and animations
- **JavaScript (ES6+)** - Interactive functionality and AJAX operations
- **Bootstrap 5.3** - Responsive UI framework
- **Bootstrap Icons** - Comprehensive icon library

### **Development Tools**
- **XAMPP** - Local development environment (Apache + MySQL + PHP)
- **phpMyAdmin** - Database administration interface
- **Git** - Version control system
- **VS Code** - Code editor (recommended)

### **Design System**
- **Custom CSS Variables** - Consistent design tokens and theming
- **Modern Color Palette** - Indigo-based primary colors with dark mode support
- **Responsive Design** - Mobile-first approach with breakpoint optimization
- **Accessibility** - WCAG compliant with proper ARIA labels
- **Animations** - Smooth transitions and micro-interactions
- **Glassmorphism** - Modern glass-like UI effects

## 🎯 Project Overview

The Project Management System is a comprehensive web application designed to streamline project workflows and enhance team collaboration. It provides an intuitive interface for managing projects, tasks, and team members with real-time updates, progress tracking, and modern design aesthetics.

### **Core Functionality**
- **Project Management**: Create, organize, and track projects with detailed analytics
- **Task Management**: Assign, prioritize, and monitor tasks with Kanban board view
- **User Management**: Secure authentication with enhanced validation and session management
- **Dashboard Analytics**: Real-time project statistics with visual indicators
- **Kanban Boards**: Visual task organization with drag-and-drop functionality
- **Responsive Design**: Works seamlessly on all devices and screen sizes
- **Modern UI/UX**: Beautiful interface with smooth animations and interactions

### **Target Users**
- **Project Managers**: Oversee project progress and team coordination
- **Team Members**: Manage assigned tasks and track progress efficiently
- **Stakeholders**: Monitor project status and deliverables with clear visualizations

## ✨ Key Features

### **🔐 Authentication & Security**
- **Secure Registration**: Comprehensive input validation with detailed error messages
- **Enhanced Login**: Secure authentication with proper session management
- **Password Security**: bcrypt hashing with PASSWORD_DEFAULT algorithm
- **Session Protection**: CSRF protection and secure session handling
- **Input Sanitization**: XSS prevention and SQL injection protection
- **Validation System**: Real-time form validation with user-friendly error messages

### **📊 Dashboard & Analytics**
- **Real-time Statistics**: Live project and task counts
- **Progress Tracking**: Visual completion indicators
- **Overdue Alerts**: Highlighted overdue tasks with priority indicators
- **Quick Actions**: Fast access to common functions
- **Performance Metrics**: Project completion rates and team productivity

### **📁 Project Management**
- **Multi-project Support**: Create and manage unlimited projects
- **Deadline Management**: Set and track project deadlines with alerts
- **Status Tracking**: Comprehensive status management (Planning, Active, Completed, On Hold)
- **Project Overview**: Detailed project analytics with task breakdowns
- **Team Assignment**: Flexible team member management
- **Project Views**: List and detail views with filtering options

### **✅ Task Management**
- **Comprehensive Task System**: Full CRUD operations for tasks
- **Priority Management**: Three-level priority system (High, Medium, Low)
- **Status Tracking**: Visual status indicators (To Do, In Progress, Done)
- **Due Date Management**: Smart due date handling with overdue alerts
- **Advanced Filtering**: Search and filter by status, priority, project, and text
- **Dual View Modes**: List view and Kanban board view
- **Quick Actions**: One-click status updates and task management

### **👥 User Management**
- **Enhanced Registration**: Improved validation with specific error messages
- **Profile Management**: User profile editing and management
- **Role-based Access**: Flexible permission system
- **Team Collaboration**: User assignment and team coordination
- **Activity Tracking**: User login and activity monitoring

### **🎨 Modern UI/UX**
- **Responsive Design**: Optimized for all devices and screen sizes
- **Modern Color Scheme**: Professional indigo-based color palette
- **Typography**: Clean, readable fonts with proper hierarchy
- **Smooth Animations**: CSS transitions and micro-interactions
- **Intuitive Navigation**: Clear navigation with breadcrumbs
- **Dark Mode Support**: Automatic dark mode based on system preferences
- **Glassmorphism Effects**: Modern glass-like UI components
- **Enhanced Logo**: Interactive logo with hover effects and animations

### **📱 Mobile Responsive**
- **Mobile-first Design**: Optimized for mobile devices
- **Touch-friendly Interface**: Large touch targets and gestures
- **Tablet Optimization**: Perfect layout for tablet devices
- **Progressive Web App Ready**: PWA capabilities for future enhancement

## 👤 User Roles

### **Administrator**
- **Full System Access**: Manage all projects and users
- **User Management**: Create, edit, and delete user accounts
- **System Configuration**: Configure application settings
- **Data Management**: Backup and restore system data
- **Analytics Access**: View system-wide statistics and reports

### **Project Manager**
- **Project Creation**: Create and manage projects with full control
- **Team Assignment**: Assign team members to projects and tasks
- **Task Management**: Create, assign, and monitor tasks
- **Progress Monitoring**: Track project and task progress in real-time
- **Reporting**: Generate comprehensive project reports
- **Deadline Management**: Set and enforce project deadlines

### **Team Member**
- **Task Management**: View and update assigned tasks efficiently
- **Project Access**: Access assigned projects with appropriate permissions
- **Progress Updates**: Update task status and progress regularly
- **Communication**: Collaborate with team members through task comments
- **Personal Dashboard**: View personal task overview and statistics

### **Stakeholder**
- **Project Viewing**: View project progress and status with read-only access
- **Reporting**: Access project reports and analytics
- **Read-Only Access**: Limited to viewing permissions for security

## 📁 Project Structure

```
project-management-system/
├── 📁 config/
│   └── database.php              # Database configuration and PDO connection
├── 📁 includes/
│   ├── auth.php                  # Enhanced authentication and user management
│   ├── footer.php                # Footer template with copyright
│   ├── header.php                # Header template with modern navigation
│   ├── project.php               # Project management functions
│   ├── session.php               # Session management and utilities
│   └── task.php                  # Task management functions
├── 📁 pages/
│   ├── dashboard.php             # Main dashboard with analytics
│   ├── login.php                 # Enhanced login page with modern design
│   ├── logout.php                # Secure logout handler
│   ├── project_create.php        # Project creation form
│   ├── project_detail.php        # Project detail and Kanban board
│   ├── project_edit.php          # Project editing (under construction)
│   ├── projects.php              # Project listing with filtering
│   ├── profile.php               # User profile (under construction)
│   ├── register.php              # Enhanced registration page
│   ├── task_actions.php          # AJAX task operations
│   ├── task_create.php           # Task creation form
│   ├── task_detail.php           # Task details (under construction)
│   ├── task_edit.php             # Task editing (under construction)
│   └── tasks.php                 # Comprehensive task management page
├── 📁 assets/
│   └── 📁 css/
│       └── style.css             # Enhanced custom CSS with modern design
├── 📁 sql/
│   └── database.sql              # Database schema with fixed password hashes
├── index.php                     # Main entry point with routing
└── README.md                     # Comprehensive project documentation
```

### **File Organization Principles**

#### **Separation of Concerns**
- **Configuration**: Isolated in `config/` directory with secure credential management
- **Business Logic**: Contained in `includes/` classes with proper error handling
- **Presentation**: User interface in `pages/` directory with modern design
- **Static Assets**: Organized in `assets/` subdirectories for optimal performance
- **Database**: Schema and migrations in `sql/` directory with sample data

#### **Security Through Structure**
- **Protected Includes**: Core files in `includes/` are not directly accessible
- **Configuration Security**: Database credentials isolated in config files
- **Asset Organization**: Static files separated from executable PHP
- **Clear Entry Points**: Single main entry point with proper routing and validation

## 🚀 Setup Instructions

### **Prerequisites**
- **XAMPP 8.0+** (Apache + MySQL + PHP)
- **PHP 8.0+** with PDO and bcrypt support
- **MySQL 8.0+** or MariaDB 10.3+
- **Modern Web Browser** (Chrome, Firefox, Safari, Edge)

#### **Database Setup**
1. **Start XAMPP** and ensure Apache and MySQL are running
2. **Open phpMyAdmin** (http://localhost/phpmyadmin)
3. **Create Database**:
   - Click "New" to create a new database
   - Name it `project_management` (exact name required)
   - Click "Create"
4. **Import Schema**:
   - Select the `project_management` database
   - Click "Import" tab
   - Choose `sql/database.sql`
   - Click "Go" to import

#### **Configuration**
1. **Verify Database Config** 
```php
// config/database.php
private $host = 'localhost';
private $db_name = 'project_management';  
private $username = 'root';
private $password = '';
```
2. **Check File Permissions**:
   - Ensure web server can read all files
   - Verify `config/` directory is accessible

#### **Access Application**
1. **Open Browser** and navigate to:
   ```
   http://localhost/project-management-system/
   ```
   **Note**: The application uses relative paths and will work correctly on `http://localhost/project-management-system/` without requiring port 8080.
2. **Login** with default credentials or register new account

### **Default Login Credentials**
- **Email**: `admin@example.com`
- **Password**: `password123`
- **Username**: `admin`

**Additional Test Accounts**:
- `john@example.com` / `password123`
- `jane@example.com` / `password123`
- `mike@example.com` / `password123`

## 📖 Usage

### **Getting Started**

#### **1. User Registration**
1. Navigate to the login page
2. Click "Sign up here" link
3. Fill in registration form with validation:
   - **Username**: 3-50 characters, letters/numbers/underscores only
   - **Email**: Valid email format, must be unique
   - **Password**: Minimum 6 characters
   - **First and Last name**: Required, max 50 characters each
4. Click "Register" to create account

#### **2. Creating Your First Project**
1. **Login** to your account
2. **Click "New Project"** button on dashboard
3. **Fill Project Details**:
   - Project title (required)
   - Description (optional)
   - Deadline (optional)
   - Status (Planning, Active, Completed, On Hold)
4. **Click "Create Project"**

#### **3. Adding Tasks**
1. **Navigate** to project detail page
2. **Click "Add Task"** button
3. **Fill Task Details**:
   - Task title (required)
   - Description (optional)
   - Assign to team member (optional)
   - Priority (High, Medium, Low)
   - Due date (optional)
4. **Click "Create Task"**

### **Project Management Workflow**

#### **1. Project Planning**
- Create project with initial details and scope
- Set realistic deadlines and milestones
- Assign team members with appropriate roles
- Define project requirements and deliverables

#### **2. Task Organization**
- Break down project into manageable tasks
- Set task priorities based on importance and urgency
- Assign tasks to appropriate team members
- Set individual task deadlines and dependencies

#### **3. Progress Tracking**
- Monitor task completion and project progress
- Update task status regularly (To Do → In Progress → Done)
- Track project milestones and deadlines
- Address overdue tasks and bottlenecks

#### **4. Project Completion**
- Mark all tasks as completed
- Update project status to "Completed"
- Review project outcomes and lessons learned
- Archive completed projects for future reference

### **Advanced Features**

#### **Kanban Board**
- **Visual Task Management**: Drag and drop tasks between status columns
- **Status Tracking**: Clear progression from To Do → In Progress → Done
- **Real-time Updates**: Instant status changes with AJAX
- **Progress Visualization**: Visual project progress indicators
- **Task Details**: Quick access to task information and actions

#### **Task Filtering & Search**
- **Text Search**: Find tasks by title or description
- **Status Filter**: Filter by task status (All, To Do, In Progress, Done)
- **Priority Filter**: Filter by priority level (All, High, Medium, Low)
- **Project Filter**: Filter by specific project
- **Combined Filters**: Use multiple filters simultaneously

#### **Dashboard Analytics**
- **Project Statistics**: Total, active, and completed projects
- **Task Overview**: Total, in progress, and completed tasks
- **Overdue Alerts**: Highlighted overdue tasks with priority indicators
- **Quick Actions**: Fast access to create projects and tasks
- **Performance Metrics**: Project completion rates and team productivity

#### **Enhanced User Experience**
- **Modern Design**: Beautiful interface with smooth animations
- **Responsive Layout**: Perfect display on all devices
- **Interactive Elements**: Hover effects and micro-interactions
- **Error Handling**: Clear, helpful error messages
- **Loading States**: Visual feedback for all operations

## 🎯 Intended Use

### **Primary Use Cases**

#### **Small to Medium Teams**
- **Startup Teams**: Manage product development and feature releases
- **Marketing Agencies**: Track client projects and campaign deliverables
- **Design Studios**: Organize design projects and client deliverables
- **Consulting Firms**: Manage client engagements and project timelines

#### **Educational Institutions**
- **Student Projects**: Manage group assignments and research projects
- **Faculty Research**: Track research projects and publication timelines
- **Department Initiatives**: Organize departmental projects and events

#### **Non-Profit Organizations**
- **Event Planning**: Manage fundraising events and volunteer coordination
- **Program Management**: Track community programs and initiatives
- **Grant Management**: Organize grant-funded projects and reporting


## 🔧 Troubleshooting

### **Common Issues**

#### **Database Connection Issues**
- **Error**: "Connection failed"
  - **Solution**: Verify XAMPP is running and MySQL service is active
  - **Check**: Database credentials in `config/database.php`

#### **Login Problems**
- **Error**: "Invalid credentials"
  - **Solution**: Use correct email/password combination
  - **Default**: `admin@example.com` / `password123`

#### **Registration Issues**
- **Error**: "Invalid input data"
  - **Solution**: Follow validation requirements:
    - Username: 3-50 chars, letters/numbers/underscores only
    - Email: Valid format, unique
    - Password: Minimum 6 characters
    - Names: Required, max 50 characters

#### **Page Not Found**
- **Error**: 404 errors on pages
  - **Solution**: Ensure all files are in correct directories
  - **Check**: File permissions and web server configuration

#### **URL Redirect Issues**
- **Error**: Redirects to `http://localhost:8080/project_name` instead of `http://localhost/project_name`
  - **Solution**: The application uses relative paths for all redirects and automatically handles port removal
  - **Check**: Ensure your web server (Apache/XAMPP) is configured to run on port 80 (default HTTP port)
  - **Note**: If you need to use a different port, the redirect functions will automatically remove port 8080 from URLs

### **Performance Optimization**

#### **Database Optimization**
- **Indexes**: Ensure proper database indexes are created
- **Queries**: Optimize slow queries using EXPLAIN
- **Connection Pooling**: Consider connection pooling for high traffic

#### **Frontend Optimization**
- **CSS Minification**: Minify CSS files for production
- **JavaScript Optimization**: Minify and bundle JavaScript files
- **Image Optimization**: Compress images for faster loading

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a Pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---