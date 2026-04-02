# Delivery Management System - Archive & Clear Feature

## What Changed

### ✅ Archive Deliveries from UI
- **Archive:** Hide deliveries from dashboard and reports (but keep in database)
- **Restore:** Bring archived deliveries back to UI
- **Delete:** Permanently remove deliveries from database

### ✅ Farmer List (Always Database-Only)
- Farmer list is **never** stored in browser (localStorage)
- Always fetched fresh from database every time
- Dropdown in delivery form loads from database each time

## How to Use

### Step 1: Add the "archived" Column to Database

**Run this SQL in phpMyAdmin:**

```sql
ALTER TABLE deliveries ADD COLUMN archived TINYINT(1) DEFAULT 0 AFTER price_per_kg;
```

### Step 2: Use Manage Deliveries Page

1. Go to: **http://localhost/maize_record_system/manage_deliveries.php**
2. You'll see all deliveries with three options per delivery:
   - **📁 Archive** - Hide from UI (keeps in database)
   - **🔄 Restore** - Show in UI again
   - **🗑️ Delete** - Remove permanently from database

### Step 3: Dashboard Auto-Updates

Once deliveries are archived:
- ✅ Dashboard won't show them in recent activity
- ✅ Reports won't include them in statistics
- ✅ Delivery count will reflect only active deliveries
- ✅ Total payments will exclude archived deliveries

## Database Structure

### Deliveries Table Now Has:
```
- id
- delivery_code
- farmer_id
- farmer_name (newly added in previous step)
- weight_kg
- price_per_kg
- delivery_date
- archived (NEW) - 0 = visible in UI, 1 = hidden from UI
- created_at
- updated_at
```

## How It Works

### Active Delivery (archived = 0)
- ✅ Shows in dashboard
- ✅ Included in reports
- ✅ Counted in statistics
- ✅ Shows in "Recent Deliveries"

### Archived Delivery (archived = 1)
- ❌ Hidden from dashboard
- ❌ Not in reports
- ❌ Not in statistics
- ❌ Not in "Recent Deliveries"
- ✅ Still in database (can be restored)

### Deleted Delivery
- ❌ Removed from database completely
- ⚠️ Cannot be recovered (use with caution!)

## Files Updated

✅ **add_delivery.php** - Only fetches non-archived deliveries  
✅ **dashboard.php** - Only shows active deliveries in stats and recent activity  
✅ **reports.php** - Only includes active deliveries in reports  
✅ **manage_deliveries.php** - NEW! Interface to archive/restore/delete deliveries  
✅ **add_archived_column.sql** - SQL script to add archived column  
✅ **script.js** - Already has localStorage.clear() - farmer list always from database  

## SQL Queries Updated

All queries now filter: `WHERE archived = 0` to exclude archived deliveries from UI

Examples:
```sql
-- Count only active deliveries
SELECT COUNT(*) FROM deliveries WHERE archived = 0;

-- Total payments for active deliveries only
SELECT SUM(weight_kg * price_per_kg) FROM deliveries WHERE archived = 0;

-- Recent active deliveries
SELECT * FROM deliveries WHERE archived = 0 ORDER BY delivery_date DESC;
```

## Testing the Archive Feature

1. **Add a test delivery:**
   - Go to http://localhost/maize_record_system/add_delivery.php
   - Record a delivery (e.g., 50 Kg @ 25 Ksh)
   - It should appear on dashboard

2. **Archive it:**
   - Go to http://localhost/maize_record_system/manage_deliveries.php
   - Click "📁 Archive" on that delivery
   - It will disappear from dashboard

3. **Verify in phpMyAdmin:**
   - digital_maize_system → deliveries table
   - The delivery record is still there with `archived = 1`

4. **Restore it:**
   - Go back to manage_deliveries.php
   - Click "🔄 Restore" 
   - It reappears on dashboard

## Farmer List - Always Database-Only

✅ **No caching** - Farmer dropdown loads fresh from database each time  
✅ **No localStorage** - script.js explicitly clears localStorage  
✅ **No in-memory storage** - All farmer data comes direct from PHP  
✅ **Updates instantly** - New farmers appear in dropdown immediately  

---

## Setup Instructions

### Step 1: Add archived Column
```sql
ALTER TABLE deliveries ADD COLUMN archived TINYINT(1) DEFAULT 0 AFTER price_per_kg;
```

### Step 2: Navigate to Manage Deliveries
- http://localhost/maize_record_system/manage_deliveries.php

### Step 3: Use the Interface
- Archive/restore deliveries as needed
- Or delete permanently if required

---

**Status: ✅ READY TO USE**

The system now supports:
- ✅ Clearing deliveries from UI (archive)
- ✅ Keeping deliveries in database (archive = 1)
- ✅ Farmer list always from database (no caching)
