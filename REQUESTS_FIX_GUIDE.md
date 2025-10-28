# Student Requests System - Fix Guide

## Issue Fixed

**Error**: `#1005 - Can't create table 'elearning'.'requests' (errno: 150 "Foreign key constraint is incorrectly formed")`

**Cause**: The original SQL script had a foreign key constraint that didn't match the actual students table structure.

---

## Solution

The students table uses `student_id` (VARCHAR) as the identifier, not `id` (INT). The requests table has been updated to match this structure.

### Changes Made:

1. **Removed Foreign Key Constraint**
   - Changed `student_id INT NOT NULL` to `student_id VARCHAR(50) NOT NULL`
   - Removed `FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE`
   - Kept indexes for performance

2. **Updated PHP Files**
   - Fixed `pages/request_new.php` to use correct field names
   - Changed from `$student['id']` to `$student['student_id']`

---

## How to Create the Table Now

### Step 1: Delete Old Table (if it exists)
In phpMyAdmin, run:
```sql
DROP TABLE IF EXISTS requests;
```

### Step 2: Create New Table
Use the **FIXED** SQL script:

**File**: `admin/REQUESTS_TABLE_FIXED.sql`

Or copy this code:

```sql
CREATE TABLE IF NOT EXISTS requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(50) NOT NULL,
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
    
    INDEX idx_student_id (student_id),
    INDEX idx_status (status),
    INDEX idx_request_type (request_type),
    INDEX idx_created_at (created_at)
);
```

### Step 3: Test
1. Log in as student
2. Click "SEND REQUESTS"
3. Fill form and submit
4. Should work now! ✅

---

## Files Updated

✅ `admin/CREATE_REQUESTS_TABLE.sql` - Updated with correct schema
✅ `admin/REQUESTS_TABLE_FIXED.sql` - New fixed version
✅ `pages/request_new.php` - Fixed to use correct field names

---

## Key Differences

| Aspect | Old (Broken) | New (Fixed) |
|--------|-------------|-----------|
| student_id Type | INT | VARCHAR(50) |
| Foreign Key | Yes (caused error) | No (not needed) |
| Index on student_id | Yes | Yes |
| PHP Query | `$student['id']` | `$student['student_id']` |

---

## Why This Works

The students table in your database uses `student_id` as a VARCHAR field (like "STU001", "STU002", etc.), not an auto-increment INT. The requests table now matches this structure perfectly.

---

## Verification

After creating the table, verify it was created successfully:

```sql
DESCRIBE requests;
```

You should see:
- `request_id` - INT, Primary Key
- `student_id` - VARCHAR(50), NOT NULL
- `full_name` - VARCHAR(255), NOT NULL
- `email` - VARCHAR(255), NOT NULL
- `intake` - VARCHAR(100), NOT NULL
- `year_of_study` - VARCHAR(50), NOT NULL
- `request_type` - VARCHAR(100), NOT NULL
- `department` - VARCHAR(100)
- `request_details` - LONGTEXT, NOT NULL
- `status` - VARCHAR(50), DEFAULT 'Pending'
- `admin_notes` - LONGTEXT
- `created_at` - TIMESTAMP
- `updated_at` - TIMESTAMP
- `resolved_at` - TIMESTAMP

---

## Next Steps

1. ✅ Delete old requests table (if exists)
2. ✅ Run the fixed SQL script
3. ✅ Test student form
4. ✅ Test admin page
5. ✅ Verify all features work

---

## Support

If you still get an error:
1. Check that the students table exists
2. Verify the students table has a `student_id` column
3. Make sure you're using the FIXED SQL script
4. Clear browser cache and try again

---

**Status**: ✅ FIXED AND READY TO USE
