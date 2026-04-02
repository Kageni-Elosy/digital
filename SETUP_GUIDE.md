# Maize Record System - Setup Guide

## Database Setup Instructions

### Step 1: Create Database
1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Create a new database named: `digital_maize_system`

### Step 2: Import SQL Schema
1. In phpMyAdmin, select the `digital_maize_system` database
2. Click the **Import** tab
3. Click **Choose File** and select `database_setup.sql` from your project folder
4. Click **Import** button

### Step 3: Verify Tables Were Created
You should now see these tables in the database:
- `users` - System user accounts
- `farmers` - Farmer information
- `deliveries` - Delivery records

### Step 4: Access the System
1. Start Apache and MySQL in XAMPP Control Panel
2. Navigate to: http://localhost/maize_record_system/
3. Login with:
   - **Username:** admin
   - **Password:** 1234

## Adding a New Farmer - How It Works

### Process Flow:
1. Click **"Register New Farmer"** from the dashboard
2. Fill in the form fields:
   - **Full Name** - Farmer's complete name
   - **Contact Number** - Phone number for communication
   - **Location** - Farm location/address
3. Click **"Register Farmer"** button
4. The system will:
   - Validate all fields are filled
   - Generate a unique Farmer Code (FM + timestamp)
   - Save the farmer to the database
   - Show a success message with the farmer ID and code
   - Redirect to the dashboard

### Stored Information:
When a farmer is registered, the database saves:
- Farmer ID (auto-generated)
- Farmer Code (unique identifier like FM20260312153045123)
- Name
- Contact Number
- Location
- Registration Date
- Status (Active/Inactive)

## Technical Details

### Configuration
- **Database Host:** localhost
- **Database Name:** digital_maize_system
- **Database User:** root
- **Database Password:** (empty)

### Technologies Used
- **Backend:** PHP with PDO database abstraction
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **Authentication:** Session-based

### Important Files
- `config.php` - Database connection configuration
- `add_farmer.php` - Farmer registration page
- `database_setup.sql` - Database schema
- `dashboard.php` - Main dashboard

## Troubleshooting

### Issue: "Connection failed" message
**Solution:** 
- Ensure MySQL service is running in XAMPP
- Check that database credentials in `config.php` are correct
- Verify the database `digital_maize_system` exists

### Issue: Table doesn't exist error
**Solution:**
- Run the `database_setup.sql` file again through phpMyAdmin

### Issue: Form submission doesn't save data
**Solution:**
- Check browser console for any JavaScript errors
- Verify database tables exist
- Check `farm_submit.log` file for error details
- Ensure all form fields are filled before submitting

## Next Steps

After setting up the system, you can:
1. Register multiple farmers
2. Record milk deliveries for each farmer
3. View reports and payment summaries
4. Manage user accounts (admin feature)
