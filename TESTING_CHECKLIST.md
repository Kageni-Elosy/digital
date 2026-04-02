# Quick Verification Checklist

## Pre-Setup
- [ ] XAMPP is installed and running (Apache + MySQL)
- [ ] Project folder is in `c:\xampp\htdocs\maize_record_system\`

## Database Setup
- [ ] Created database `digital_maize_system` in phpMyAdmin
- [ ] Imported `database_setup.sql` file
- [ ] Verified all 3 tables exist: users, farmers, deliveries

## Testing Add Farmer Function

### Test 1: Access the form
1. [ ] Navigate to http://localhost/maize_record_system/
2. [ ] Login with `admin` / `1234`
3. [ ] Click "➕ Add Farmer" button
4. [ ] Farmer registration form should load

### Test 2: Submit a farmer
1. [ ] Fill in form:
   - Full Name: `John Kipchoge`
   - Contact Number: `0712345678`
   - Location: `Nairobi, Kenya`
2. [ ] Click "👤 Register Farmer" button
3. [ ] Should redirect to dashboard
4. [ ] Success message should appear:
   - ✓ Farmer registered successfully! (Code: FM..., ID: 1)
5. [ ] Check that "Total Farmers" count increased by 1

### Test 3: Verify database entry
1. [ ] Open phpMyAdmin
2. [ ] Go to `digital_maize_system` → `farmers` table
3. [ ] New farmer record should appear with:
   - farmer_code: FM[timestamp][random]
   - name: John Kipchoge
   - contact: 0712345678
   - location: Nairobi, Kenya
   - status: active

### Test 4: Test validation
1. [ ] Try to submit form with empty fields
2. [ ] Browser should show "required" error
3. [ ] Try to submit with only one field filled
4. [ ] Browser should show "required" error for other fields

### Test 5: Add multiple farmers
1. [ ] Register 3-4 different farmers
2. [ ] Each should get unique farmer code
3. [ ] Dashboard counter should show correct total
4. [ ] All should appear in database

## Troubleshooting

### If farmer doesn't save:
1. [ ] Check `farm_submit.log` file for error messages
2. [ ] Verify database connection: visit http://localhost/maize_record_system/test_connection.php
3. [ ] Check MySQL is running
4. [ ] Review browser console (F12) for JavaScript errors

### If you see "Connection failed":
1. [ ] Ensure MySQL service is running
2. [ ] Edit `config.php` and verify:
   - `$host = "localhost"`
   - `$dbname = "digital_maize_system"`
   - `$username = "root"`
   - `$password = ""`

### If tables don't exist:
1. [ ] Re-run `database_setup.sql` import in phpMyAdmin
2. [ ] Verify database selected before import

## Success Indicators
- ✓ Form accepts input without errors
- ✓ Success message displays after submission
- ✓ Dashboard farmer count increases
- ✓ New farmer appears in phpMyAdmin database
- ✓ Each farmer has unique code and ID
- ✓ Can register multiple farmers continuously

