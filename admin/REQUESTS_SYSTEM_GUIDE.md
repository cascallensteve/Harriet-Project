# Student Requests System - Complete Guide

## Overview
The Student Requests System allows students to submit requests to the administration with auto-filled personal information, and provides admins with a comprehensive management interface to view, track, and respond to all requests.

## Features

### Student Features
✅ Auto-filled student information (ID, Name, Email, Intake, Year)
✅ Simple form with only essential fields to fill
✅ Multiple request types (Academic, Finance, Accommodation, etc.)
✅ Department selection
✅ Detailed request description
✅ Success confirmation message
✅ Responsive design

### Admin Features
✅ View all student requests
✅ Filter by status (Pending, In Progress, Resolved)
✅ Filter by request type
✅ Search by student name, ID, or email
✅ View detailed request information
✅ Update request status
✅ Add admin notes
✅ Delete requests
✅ Statistics dashboard
✅ Timestamps for tracking

## Database Setup

### Create Requests Table
Run the following SQL script in phpMyAdmin:

```sql
CREATE TABLE IF NOT EXISTS requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    intake VARCHAR(100) NOT NULL,
    year_of_study VARCHAR(50) NOT NULL,
    request_type VARCHAR(100) NOT NULL,
    department VARCHAR(100),
    request_details LONGTEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    admin_notes LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_student_id (student_id),
    INDEX idx_status (status),
    INDEX idx_request_type (request_type),
    INDEX idx_created_at (created_at)
);
```

**File Location**: `admin/CREATE_REQUESTS_TABLE.sql`

## File Structure

### Student Pages
- **`pages/request_new.php`** - Student request form with auto-filled fields

### Admin Pages
- **`admin/admin_requests.php`** - Main admin requests management page
- **`admin/get_request_details.php`** - Modal content for viewing/editing requests

### Database
- **`admin/CREATE_REQUESTS_TABLE.sql`** - SQL schema for requests table

### Sidebar
- **`admin/admin-sidebar.php`** - Updated with "Student Requests" link

## How to Use

### For Students

1. **Access the Request Form**
   - Click "SEND REQUESTS" in the student dashboard navigation
   - Or navigate to `pages/request_new.php`

2. **Fill Out the Form**
   - Your information is automatically filled:
     - Full Name
     - Student ID
     - Email Address
     - Intake
     - Year of Study
   - You only need to fill:
     - Request Type (select from dropdown)
     - Department
     - Request Details (describe your request)

3. **Submit Request**
   - Click "Submit Request" button
   - You'll see a success message
   - Your request is now in the system

### For Admins

1. **Access Requests Management**
   - Log in as admin
   - Click "Student Requests" in the sidebar
   - Or navigate to `admin/admin_requests.php`

2. **View All Requests**
   - See all requests in a table format
   - View statistics (Total, Pending, Resolved, In Progress)

3. **Filter Requests**
   - Search by student name, ID, or email
   - Filter by status (Pending, In Progress, Resolved)
   - Filter by request type
   - Click "Filter" to apply

4. **View Request Details**
   - Click "View" button on any request
   - Modal opens with full details
   - See student information and request details

5. **Update Request Status**
   - In the modal, select new status
   - Add admin notes if needed
   - Click "Update Request"
   - Status and notes are saved

6. **Delete Request**
   - Click "Delete" button on any request
   - Confirm deletion
   - Request is removed from system

## Request Types

Students can select from these request types:
- 📚 Academic
- 💰 Finance
- 🏠 Accommodation
- 💻 IT Support
- 📖 Library
- ⚽ Sports
- 🏥 Health Services
- 📋 Administration
- 📝 Examinations
- 👥 Student Affairs
- ❓ Other

## Request Status

Requests can have the following statuses:
- **Pending** - Request received, not yet reviewed
- **In Progress** - Request is being handled
- **Resolved** - Request has been completed

## Database Schema

### Requests Table

| Column | Type | Description |
|--------|------|-------------|
| request_id | INT | Primary key, auto-increment |
| student_id | INT | Foreign key to students table |
| full_name | VARCHAR(255) | Student's full name |
| email | VARCHAR(255) | Student's email |
| intake | VARCHAR(100) | Student's intake |
| year_of_study | VARCHAR(50) | Student's year of study |
| request_type | VARCHAR(100) | Type of request |
| department | VARCHAR(100) | Department related to request |
| request_details | LONGTEXT | Detailed description of request |
| status | VARCHAR(50) | Current status (Pending/In Progress/Resolved) |
| admin_notes | LONGTEXT | Notes added by admin |
| created_at | TIMESTAMP | When request was created |
| updated_at | TIMESTAMP | When request was last updated |
| resolved_at | TIMESTAMP | When request was resolved |

## Setup Instructions

### Step 1: Create Database Table
1. Open phpMyAdmin
2. Select 'elearning' database
3. Go to SQL tab
4. Copy contents of `admin/CREATE_REQUESTS_TABLE.sql`
5. Execute the query

### Step 2: Update Student Dashboard Link
The request form link should point to `pages/request_new.php`

In `pages/students_dashboard.php`, update the request link:
```html
<a href="request_new.php" class="nav-link ...">
    <i class="fas fa-envelope mr-2"></i> SEND REQUESTS
</a>
```

### Step 3: Verify Admin Sidebar
The "Student Requests" link has been added to `admin/admin-sidebar.php`

### Step 4: Test the System
1. Log in as student
2. Click "SEND REQUESTS"
3. Fill out the form
4. Submit
5. Log in as admin
6. Click "Student Requests"
7. Verify request appears

## Features in Detail

### Auto-filled Student Information
- Student ID
- Full Name
- Email Address
- Intake
- Year of Study

These fields are:
- Automatically populated from student profile
- Read-only (cannot be edited)
- Clearly marked as "Auto-filled from your profile"

### Request Form Fields
- **Request Type** (Required) - Dropdown with 11 options
- **Department** (Required) - Text input
- **Request Details** (Required) - Textarea with minimum 10 characters

### Admin Dashboard Statistics
- **Total Requests** - Count of all requests
- **Pending** - Count of pending requests
- **Resolved** - Count of resolved requests
- **In Progress** - Count of in-progress requests

### Filtering and Search
- **Search** - By student name, ID, or email
- **Status Filter** - By request status
- **Type Filter** - By request type
- **Reset** - Clear all filters

### Request Details Modal
- Student information display
- Request information display
- Status update dropdown
- Admin notes textarea
- Previous notes display
- Timestamps
- Update button

## Security Features

✅ Session validation (admin only)
✅ SQL injection prevention (prepared statements)
✅ CSRF protection (session-based)
✅ Input validation and sanitization
✅ Foreign key constraints
✅ Automatic timestamps

## Performance Optimization

✅ Database indexes on frequently queried columns
✅ Efficient SQL queries
✅ Pagination ready (can be added)
✅ Modal loading via AJAX
✅ Responsive design

## Troubleshooting

### "Table doesn't exist" error
- Ensure SQL script was executed
- Check database name is 'elearning'
- Verify table was created in phpMyAdmin

### Auto-filled fields are empty
- Ensure student is logged in
- Check student record exists in database
- Verify student_id session variable is set

### Admin can't see requests
- Ensure admin is logged in
- Check "Student Requests" link in sidebar
- Verify requests table has data
- Check browser console for errors

### Modal won't open
- Check browser console for errors
- Verify `get_request_details.php` exists
- Check file permissions
- Try refreshing the page

## Future Enhancements

- Email notifications to students
- Email notifications to admins
- Request priority levels
- Request categories
- Attachment support
- Request history/timeline
- Bulk actions
- Export to PDF/Excel
- Request templates
- SLA tracking
- Automated responses

## Best Practices

1. **For Students**
   - Provide detailed request information
   - Include all relevant details
   - Use appropriate request type
   - Check request status regularly

2. **For Admins**
   - Review requests regularly
   - Update status promptly
   - Add clear notes for students
   - Follow up on old requests

## Support

For issues or questions:
1. Check this documentation
2. Review the troubleshooting section
3. Check browser console for errors
4. Verify database setup
5. Check file permissions

## Version History

- **v1.0** (Oct 28, 2025) - Initial release
  - Student request form with auto-filled fields
  - Admin management interface
  - Status tracking
  - Search and filter functionality
