# Adding Farmer Name to Deliveries

The system has been updated to save the farmer's name with each delivery. To enable this feature, you need to add a `farmer_name` column to the deliveries table.

## Option 1: Automatic Setup (Recommended)

1. Open **phpMyAdmin**: http://localhost/phpmyadmin
2. Select database: **digital_maize_system**
3. Click the **SQL** tab
4. Paste this SQL command:

```sql
ALTER TABLE deliveries ADD COLUMN farmer_name VARCHAR(150) AFTER farmer_id;
```

5. Click **Go**

## Option 2: Manual Setup

1. In phpMyAdmin, select **digital_maize_system** database
2. Click the **deliveries** table
3. Click **Structure** tab
4. Click **Modify** next to the `farmer_id` row
5. In the "After" field, select: **farmer_id**
6. Click **Save**
7. In the new row that appears, fill:
   - **Field name:** `farmer_name`
   - **Type:** VARCHAR
   - **Length:** 150
8. Click **Save**

## Option 3: Using the SQL File

1. In phpMyAdmin, go to **SQL** tab
2. Click **Choose File**
3. Select: `add_farmer_name_column.sql`
4. Click **Go**

## Verify the Column Was Added

1. Go to phpMyAdmin
2. Select **digital_maize_system** → **deliveries**
3. Click **Structure** tab
4. You should see `farmer_name` column listed

## How It Works Now

When a delivery is recorded:

### **Before:**
- delivery_code
- farmer_id ← Only ID stored
- weight_kg
- price_per_kg
- delivery_date

### **After:**
- delivery_code
- farmer_id
- **farmer_name** ← Farmer's name also stored ✅
- weight_kg
- price_per_kg
- delivery_date

## Test It

1. Go to: http://localhost/maize_record_system/test_delivery.php
2. Fill the form:
   - Select a farmer
   - Weight: 50
   - Price: 25
3. Click **Test Insert**
4. Check phpMyAdmin → deliveries table
5. New record should have **farmer_name** populated ✅

## Troubleshooting

### If you see: "Unknown column 'farmer_name'"
- The column hasn't been added yet
- Run one of the setup options above

### If delivery still doesn't save
- Make sure the `farmer_name` column was added successfully
- Check `delivery_submit.log` file for error details
- Visit: http://localhost/maize_record_system/test_delivery.php for diagnostics

## Files Updated

✅ **add_delivery.php** - Now stores farmer_name  
✅ **debug_delivery.php** - Tests farmer_name insertion  
✅ **test_delivery.php** - Allows manual testing  
✅ **add_farmer_name_column.sql** - SQL migration script  

---

**Status:** Ready to enable farmer name storage once column is added!

