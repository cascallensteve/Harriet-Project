# Fee Management System - Complete Guide

## Overview
The Fee Management System is a comprehensive solution for managing student fees, payments, and financial records in the E-Learning platform. It provides admins with tools to add, update, track, and manage student fees efficiently.

---

## 📋 Features

### 1. **Dashboard Statistics**
- **Total Students**: Count of students with fee records
- **Total Fees**: Sum of all fees charged
- **Total Paid**: Sum of all payments received
- **Total Balance**: Outstanding balance across all students

### 2. **Add/Update Student Fees**
- Select student from dropdown
- Choose fee type (Tuition, Registration, Library, Laboratory, Accommodation, Other)
- Enter total fees and amount paid
- Set due date
- Select payment status (Pending, Partial, Paid, Overdue)
- Automatically calculates balance due

### 3. **Fee Records Management**
- View all student fee records in a table
- See payment status with color-coded indicators
- Track due dates
- Delete fee records (with confirmation)
- Sort and filter records

### 4. **Payment Status Tracking**
- **Pending**: Fee not yet paid
- **Partial**: Partial payment received
- **Paid**: Full payment received
- **Overdue**: Payment past due date

---

## 🗄️ Database Setup

### Step 1: Run the SQL Script
Execute the `FEE_MANAGEMENT_SQL.sql` file in your MySQL database:

```bash
mysql -u root -p elearning < FEE_MANAGEMENT_SQL.sql
```

Or copy and paste the SQL commands in phpMyAdmin.

### Step 2: Verify Tables Created
The following tables will be created:

1. **student_fees** - Main fee records
2. **fee_categories** - Fee type configurations
3. **fee_payments** - Individual payment records
4. **fee_reminders** - Payment reminders
5. **semester_fees** - Semester-based fee structure
6. **fee_waivers** - Fee exemptions
7. **fee_audit_log** - Audit trail

---

## 📊 Database Tables

### 1. student_fees (Main Table)
```sql
CREATE TABLE student_fees (
  id INT PRIMARY KEY AUTO_INCREMENT,
  student_id VARCHAR(50),
  student_name VARCHAR(100),
  email VARCHAR(100),
  total_fees DECIMAL(10,2),
  amount_paid DECIMAL(10,2),
  balance_due DECIMAL(10,2),
  fee_type VARCHAR(50),
  payment_status VARCHAR(20),
  due_date DATE,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Fields:**
- `id`: Unique identifier
- `student_id`: Student ID from students table
- `student_name`: Full name of student
- `email`: Student email
- `total_fees`: Total amount charged
- `amount_paid`: Amount paid so far
- `balance_due`: Remaining balance
- `fee_type`: Type of fee (Tuition, Registration, etc.)
- `payment_status`: Current payment status
- `due_date`: Payment due date

### 2. fee_payments (Payment Tracking)
```sql
CREATE TABLE fee_payments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  student_fee_id INT,
  student_id VARCHAR(50),
  payment_amount DECIMAL(10,2),
  payment_date DATE,
  payment_method VARCHAR(50),
  transaction_id VARCHAR(100),
  receipt_number VARCHAR(100),
  notes TEXT,
  created_by INT,
  created_at TIMESTAMP
);
```

### 3. fee_categories (Fee Types)
```sql
CREATE TABLE fee_categories (
  id INT PRIMARY KEY AUTO_INCREMENT,
  category_name VARCHAR(50),
  description TEXT,
  default_amount DECIMAL(10,2),
  is_active TINYINT(1),
  created_at TIMESTAMP
);
```

### 4. semester_fees (Semester Configuration)
```sql
CREATE TABLE semester_fees (
  id INT PRIMARY KEY AUTO_INCREMENT,
  semester VARCHAR(50),
  academic_year VARCHAR(20),
  course_id INT,
  tuition_fee DECIMAL(10,2),
  registration_fee DECIMAL(10,2),
  library_fee DECIMAL(10,2),
  laboratory_fee DECIMAL(10,2),
  accommodation_fee DECIMAL(10,2),
  total_fee DECIMAL(10,2),
  is_active TINYINT(1),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

---

## 🚀 How to Use

### Adding a Student Fee

1. Go to **Admin Panel** → **Fees**
2. Fill in the form:
   - **Student ID**: Select from dropdown
   - **Fee Type**: Choose type of fee
   - **Total Fees**: Enter amount in KES
   - **Amount Paid**: Enter amount already paid
   - **Due Date**: Set payment deadline
   - **Payment Status**: Select current status
3. Click **Save Fee Record**
4. Success message will appear

### Updating a Fee Record

1. The system automatically updates if you submit a form with the same student ID and fee type
2. The balance due is automatically recalculated
3. Updated timestamp is recorded

### Viewing Fee Records

1. Scroll down to see all fee records in the table
2. Each row shows:
   - Student name and ID
   - Fee type (color-coded)
   - Total fees, amount paid, balance
   - Payment status (with icon)
   - Due date
   - Delete button

### Deleting a Fee Record

1. Click the trash icon in the Action column
2. Confirm deletion when prompted
3. Record will be removed from database

---

## 📈 Useful SQL Queries

### Get All Pending Fees for a Student
```sql
SELECT * FROM student_fees 
WHERE student_id = 'STU001' 
AND payment_status IN ('Pending', 'Partial', 'Overdue');
```

### Get Total Fees Collected by Type
```sql
SELECT fee_type, 
       SUM(amount_paid) as total_collected, 
       COUNT(*) as student_count 
FROM student_fees 
GROUP BY fee_type;
```

### Get Students with Overdue Fees
```sql
SELECT * FROM student_fees 
WHERE payment_status = 'Overdue' 
AND due_date < CURDATE();
```

### Get Payment History for a Student
```sql
SELECT sf.student_name, 
       fp.payment_amount, 
       fp.payment_date, 
       fp.payment_method, 
       fp.receipt_number
FROM fee_payments fp
JOIN student_fees sf ON fp.student_fee_id = sf.id
WHERE fp.student_id = 'STU001'
ORDER BY fp.payment_date DESC;
```

### Get Fee Collection Statistics
```sql
SELECT 
  COUNT(*) as total_records,
  SUM(total_fees) as total_fees_amount,
  SUM(amount_paid) as total_paid_amount,
  SUM(balance_due) as total_balance,
  ROUND((SUM(amount_paid) / SUM(total_fees)) * 100, 2) as collection_percentage
FROM student_fees;
```

### Update Balance After Payment
```sql
UPDATE student_fees 
SET amount_paid = amount_paid + 5000, 
    balance_due = total_fees - (amount_paid + 5000)
WHERE student_id = 'STU001' 
AND fee_type = 'Tuition';
```

---

## 🎨 UI Features

### Color-Coded Status Indicators
- **Green**: Paid ✓
- **Yellow**: Partial Payment ⏳
- **Blue**: Pending ⏱️
- **Red**: Overdue ⚠️

### Statistics Cards
- Display key metrics at the top
- Hover effects for interactivity
- Icons for visual clarity

### Responsive Design
- Works on desktop, tablet, and mobile
- Table scrolls horizontally on small screens
- Form adapts to screen size

---

## 🔒 Security Features

1. **Session Check**: Only logged-in admins can access
2. **SQL Injection Prevention**: Uses prepared statements
3. **Input Validation**: All inputs are validated and sanitized
4. **Confirmation Dialogs**: Deletion requires confirmation
5. **Error Handling**: Proper error messages for debugging

---

## 📝 Important Notes

1. **Student ID Required**: Student must exist in the students table
2. **Unique Fee Type per Student**: Each student can only have one record per fee type
3. **Auto-calculation**: Balance due is automatically calculated
4. **Timestamps**: All records have created_at and updated_at timestamps
5. **Email Field**: Email is automatically fetched from student record

---

## 🔧 Troubleshooting

### Issue: "Student ID not found"
- **Solution**: Ensure the student exists in the students table
- Check student ID spelling and format

### Issue: "Duplicate entry" error
- **Solution**: A fee record already exists for this student and fee type
- Update the existing record instead of creating a new one

### Issue: Form not submitting
- **Solution**: Ensure all required fields are filled
- Check browser console for JavaScript errors

### Issue: Balance calculation incorrect
- **Solution**: Ensure amount_paid is not greater than total_fees
- The system calculates: balance_due = total_fees - amount_paid

---

## 📞 Support

For issues or questions:
1. Check the troubleshooting section
2. Review the SQL queries for data verification
3. Check browser console for error messages
4. Verify database connection in includes/db.php

---

## 📄 File Structure

```
admin/
├── admin_fees.php              # Main fee management page
├── admin-sidebar.php           # Navigation sidebar
├── navbar.php                  # Top navigation bar
├── FEE_MANAGEMENT_SQL.sql      # Database setup script
└── FEE_MANAGEMENT_GUIDE.md     # This file
```

---

## ✅ Checklist for Setup

- [ ] Run FEE_MANAGEMENT_SQL.sql in database
- [ ] Verify all tables are created
- [ ] Check admin_fees.php is in admin folder
- [ ] Verify sidebar includes Fees link
- [ ] Test adding a fee record
- [ ] Test updating a fee record
- [ ] Test deleting a fee record
- [ ] Verify statistics display correctly

---

**Last Updated**: 2025-10-26
**Version**: 1.0
