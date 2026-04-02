# Delivery History Feature

## ✅ What's New

**New page:** `delivery_history.php`

View complete history of all deliveries with filtering options:
- **All Deliveries** - Active + Archived
- **Active Only** - Currently showing on dashboard
- **Archived Only** - Hidden from dashboard (but in database)

## Features

### 📊 Statistics at a Glance
- Active deliveries count
- Archived deliveries count
- Total value (active only)
- Total weight delivered (active only)

### 🔍 Filter Options
- **All** - See everything in one view
- **Active** - Only deliveries showing on dashboard
- **Archived** - Only hidden deliveries

### 📋 Detailed Table View
Displays for each delivery:
- Delivery Code (unique identifier)
- Farmer Name (stored with delivery)
- Weight (Kg)
- Price per Kg (Ksh)
- Total Amount (Ksh)
- Delivery Date
- Status (Active ✓ or Archived 📁)

### 📈 Summary Information
- Total records shown
- Total weight delivered
- Total value delivered

## How to Access

### From Dashboard
1. Click **📜 History** in navigation menu
2. Or go directly to: `http://localhost/maize_record_system/delivery_history.php`

### From Any Page
Navigation includes "📜 History" link:
- Dashboard
- Add Delivery
- Manage Deliveries

## How to Use

### View All Deliveries
1. Click **📊 All** button
2. See complete list with both active and archived deliveries

### View Active Only
1. Click **✓ Active** button
2. See only deliveries showing on dashboard
3. Shows count: Active (X)

### View Archived Only
1. Click **📁 Archived** button
2. See only archived deliveries
3. Shows count: Archived (X)

## Understanding the Status

### ✓ Active (Green Badge)
- ✅ Shows on dashboard
- ✅ Included in reports
- ✅ Counted in statistics
- ✅ Appears in recent activity

### 📁 Archived (Yellow Badge)
- ❌ Not on dashboard
- ❌ Not in reports
- ❌ Not counted in statistics
- ✅ Still in database (permanent record)

## Example Workflow

### 1. Record Deliveries
Go to: **+ Record Delivery**
- Enter farmer, weight, price
- Click Save
- Appears as **✓ Active**

### 2. View History Anytime
Go to: **📜 History**
- See all deliveries
- Check totals
- Filter as needed

### 3. Archive When Done
Go to: **📋 Manage**
- Find the delivery
- Click **📁 Archive**
- Delivery moves to archived

### 4. Verify in History
Go to: **📜 History**
- Click **📁 Archived** filter
- See the archived delivery
- Data is safe and unchanged

## Statistics Shown

### Active Deliveries Card
- Shows count of deliveries on dashboard
- Example: "5 deliveries currently showing"

### Archived Deliveries Card
- Shows count of hidden deliveries
- Example: "3 deliveries hidden but in database"

### Total Value Card
- Sum of all active deliveries
- Calculated as: weight_kg × price_per_kg
- Does NOT include archived

### Total Weight Card
- Sum of all weight delivered (active only)
- In kilograms
- Does NOT include archived

## Filter Button Counts

Each filter button shows count in parentheses:
- **📊 All (15)** - 15 total deliveries in database
- **✓ Active (12)** - 12 currently showing
- **📁 Archived (3)** - 3 hidden from view

## Table Summary Row

At bottom of table:
```
Total Records: 12 | Total Weight: 250.50 Kg | Total Value: Ksh 6,265.00
```

Sums are for currently filtered view (respects active/archived filter).

## Database Behind the Scenes

All deliveries are stored with:
- `archived = 0` → Shows as Active
- `archived = 1` → Shows as Archived

History page just queries and displays based on filter.

## Pages Linked to History

✅ **Dashboard** - Quick access to history via menu  
✅ **Add Delivery** - Link to history after adding  
✅ **Manage Deliveries** - Easy navigation between pages  
✅ **All delivery pages** - Consistent navigation  

## Tips

💡 **Check history regularly** - See what's been delivered and when  
💡 **Archive old deliveries** - Clean up dashboard, keep records  
💡 **Filter by status** - Find specific deliveries quickly  
💡 **Use dates** - Delivery history is sorted by date (newest first)  
💡 **No data loss** - Archived deliveries are permanent  

## URL Parameters

- `/delivery_history.php` - Shows ALL
- `/delivery_history.php?filter=active` - Shows ACTIVE only
- `/delivery_history.php?filter=archived` - Shows ARCHIVED only

## Next Steps

1. Go to Dashboard
2. Click **📜 History**
3. Start exploring your delivery records!

---

**Status: ✅ READY TO USE**

The delivery history feature is fully integrated and accessible from all pages!
