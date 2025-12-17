# Notifications System - Complete Flow Documentation

## 📋 Overview
यह document notifications system का complete flow explain करता है - database से लेकर frontend display तक।

---

## 🗄️ 1. Database Structure

### Table: `notifications`
```sql
- id (bigint, primary key)
- user_id (bigint, foreign key -> users.id)
- type (varchar, nullable) - e.g., 'timesheet_approved', 'payslip_uploaded'
- title (varchar) - Notification title
- message (text) - Notification message
- data (json, nullable) - Additional data (timesheet_id, payslip_id, etc.)
- read_at (timestamp, nullable) - When notification was read
- created_at (timestamp)
- updated_at (timestamp)
```

### Migration File
`database/migrations/2025_12_03_120000_create_notifications_table.php`

---

## 🔄 2. Notification Creation Flow

### A. Automatic Notifications (via Observers)

#### 2.1 Timesheet Status Change
**File:** `app/Observers/TimesheetObserver.php`

**Trigger:** जब timesheet का status change होता है (approved/rejected)

**Flow:**
```
1. Admin timesheet approve/reject करता है
   ↓
2. Timesheet model update होता है
   ↓
3. TimesheetObserver::updated() trigger होता है
   ↓
4. Status change check होता है (isDirty('status'))
   ↓
5. Notification create होता है:
   - user_id: timesheet.staff_id
   - type: 'timesheet_approved' या 'timesheet_rejected'
   - title: 'Timesheet Approved' या 'Timesheet Rejected'
   - message: Date और admin_notes के साथ
   - data: {timesheet_id, date, admin_notes}
```

**Code Example:**
```php
// TimesheetObserver.php
if ($newStatus === 'approved' && $oldStatus !== 'approved') {
    Notification::create([
        'user_id' => $timesheet->staff_id,
        'type' => 'timesheet_approved',
        'title' => 'Timesheet Approved',
        'message' => 'Your timesheet for ' . $timesheet->date . ' has been approved.',
        'data' => ['timesheet_id' => $timesheet->id, 'date' => $timesheet->date],
    ]);
}
```

#### 2.2 Payslip Upload
**File:** `app/Observers/PayslipObserver.php`

**Trigger:** जब नया payslip upload होता है

**Flow:**
```
1. Admin payslip upload करता है
   ↓
2. Payslip model create होता है
   ↓
3. PayslipObserver::created() trigger होता है
   ↓
4. Notification create होता है:
   - user_id: payslip.staff_id
   - type: 'payslip_uploaded'
   - title: 'New Payslip Uploaded'
   - message: Pay period के साथ
   - data: {payslip_id, pay_period}
```

### B. Manual Notification Creation
कहीं भी manually notification create कर सकते हैं:

```php
use App\Models\Notification;

Notification::create([
    'user_id' => $userId,
    'type' => 'custom_type',
    'title' => 'Custom Title',
    'message' => 'Custom message',
    'data' => ['key' => 'value'],
]);
```

---

## 🌐 3. API Endpoints

### Base URL
`/api/notifications` (defined in `routes/web.php`)

### Endpoints

#### 3.1 Get Recent Notifications
**Route:** `GET /api/notifications/recent`
**Controller:** `NotificationsController::recent()`
**Auth:** Required (middleware: auth)

**Response:**
```json
[
  {
    "id": 1,
    "type": "timesheet_approved",
    "title": "Timesheet Approved",
    "message": "Your timesheet for 2025-12-01 has been approved.",
    "data": {"timesheet_id": 5, "date": "2025-12-01"},
    "read_at": null,
    "is_read": false,
    "created_at": "2 hours ago"
  }
]
```

#### 3.2 Get Unread Count
**Route:** `GET /api/notifications/unread-count`
**Controller:** `NotificationsController::unreadCount()`
**Auth:** Required

**Response:**
```json
{
  "unread_count": 3
}
```

#### 3.3 Mark Notification as Read
**Route:** `POST /api/notifications/{id}/mark-read`
**Controller:** `NotificationsController::markRead($id)`
**Auth:** Required

**Request:** CSRF token required
**Response:**
```json
{
  "success": true,
  "is_read": true
}
```

#### 3.4 Mark All as Read
**Route:** `POST /api/notifications/mark-all-read`
**Controller:** `NotificationsController::markAllRead()`
**Auth:** Required

**Request:** CSRF token required
**Response:**
```json
{
  "success": true
}
```

---

## 🎨 4. Frontend Display Flow

### 4.1 HTML Structure
**File:** `resources/views/layouts/app.blade.php`

```html
<!-- Notification Bell Button -->
<button id="notifBellBtn">
  <svg>...</svg>
  <span id="notifBadge" class="hidden">0</span>
</button>

<!-- Notification Dropdown -->
<div id="notifDropdown" class="hidden">
  <div>
    <p>Notifications</p>
    <button id="markAllReadBtn">Mark all as read</button>
  </div>
  <div id="notifContainer">
    <!-- Notifications will be loaded here -->
  </div>
</div>
```

### 4.2 JavaScript Flow

#### Initialization (Page Load)
```
1. Page load होता है
   ↓
2. updateUnreadCount() automatically call होता है
   ↓
3. API: GET /api/notifications/unread-count
   ↓
4. Badge update होता है (count > 0 होने पर visible)
   ↓
5. setInterval() हर 30 seconds में count refresh करता है
```

#### Opening Notification Dropdown
```
1. User notification bell पर click करता है
   ↓
2. notifDropdown toggle होता है (hidden/visible)
   ↓
3. loadNotifications() call होता है
   ↓
4. API: GET /api/notifications/recent
   ↓
5. Response parse होता है
   ↓
6. HTML generate होता है (notifications.map())
   ↓
7. notifContainer में render होता है
   ↓
8. updateUnreadCount() call होता है (badge update के लिए)
```

#### Marking as Read
```
1. User "Make as read" button click करता है
   ↓
2. markNotificationAsRead(notifId) call होता है
   ↓
3. API: POST /api/notifications/{id}/mark-read
   ↓
4. Notification update होता है (read_at = now())
   ↓
5. loadNotifications() refresh call होता है
   ↓
6. UI update होता है (notification "read" style में change)
   ↓
7. updateUnreadCount() call होता है (badge count decrease)
```

#### Mark All as Read
```
1. User "Mark all as read" button click करता है
   ↓
2. markAllAsRead() call होता है
   ↓
3. API: POST /api/notifications/mark-all-read
   ↓
4. सभी unread notifications update होते हैं
   ↓
5. loadNotifications() refresh call होता है
   ↓
6. सभी notifications "read" style में change होते हैं
   ↓
7. Badge hidden हो जाता है (count = 0)
```

---

## 🔍 5. Complete User Journey Example

### Scenario: Timesheet Approval

```
Step 1: Staff member timesheet submit करता है
   ↓
Step 2: Admin timesheet review करता है
   ↓
Step 3: Admin timesheet approve करता है
   ↓
Step 4: TimesheetObserver trigger होता है
   ↓
Step 5: Notification database में create होता है:
   {
     user_id: staff_member_id,
     type: 'timesheet_approved',
     title: 'Timesheet Approved',
     message: 'Your timesheet for 2025-12-01 has been approved.',
     read_at: null
   }
   ↓
Step 6: Staff member page refresh करता है या 30 seconds wait करता है
   ↓
Step 7: updateUnreadCount() automatically call होता है
   ↓
Step 8: Badge में "1" दिखता है (red circle)
   ↓
Step 9: Staff member notification bell click करता है
   ↓
Step 10: loadNotifications() call होता है
   ↓
Step 11: Notification dropdown में notification दिखता है
   ↓
Step 12: Staff member notification read करता है
   ↓
Step 13: (Optional) "Make as read" click करता है
   ↓
Step 14: Notification marked as read होता है
   ↓
Step 15: Badge count decrease होता है (0 होने पर hidden)
```

---

## 📊 6. Data Flow Diagram

```
┌─────────────────┐
│   Admin Action  │
│ (Approve/Reject │
│   Timesheet)    │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  Model Update   │
│  (Timesheet)    │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│    Observer     │
│ (TimesheetObs)  │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  Notification   │
│    Created      │
│  (Database)     │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  Frontend JS    │
│ updateUnread()  │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  API Call       │
│ /unread-count   │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  Badge Update   │
│  (UI Visible)   │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  User Clicks    │
│  Bell Icon      │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  API Call       │
│ /recent         │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  Notifications  │
│  Displayed      │
└─────────────────┘
```

---

## 🛠️ 7. Key Files & Their Roles

| File | Role |
|------|------|
| `database/migrations/2025_12_03_120000_create_notifications_table.php` | Database schema |
| `app/Models/Notification.php` | Eloquent model |
| `app/Observers/TimesheetObserver.php` | Auto-create on timesheet status change |
| `app/Observers/PayslipObserver.php` | Auto-create on payslip upload |
| `app/Providers/AppServiceProvider.php` | Register observers |
| `app/Http/Controllers/NotificationsController.php` | API endpoints |
| `routes/web.php` | Route definitions |
| `resources/views/layouts/app.blade.php` | Frontend HTML & JavaScript |

---

## 🔧 8. Configuration

### Observer Registration
**File:** `app/Providers/AppServiceProvider.php`

```php
public function boot(): void
{
    Payslip::observe(PayslipObserver::class);
    Timesheet::observe(TimesheetObserver::class);
}
```

### Route Definition
**File:** `routes/web.php`

```php
Route::middleware('auth')->group(function () {
    Route::prefix('/api/notifications')->group(function () {
        Route::get('/unread-count', [NotificationsController::class, 'unreadCount']);
        Route::get('/recent', [NotificationsController::class, 'recent']);
        Route::post('/{id}/mark-read', [NotificationsController::class, 'markRead']);
        Route::post('/mark-all-read', [NotificationsController::class, 'markAllRead']);
    });
});
```

---

## ✅ 9. Testing Checklist

- [ ] Timesheet approve करने पर notification create होता है
- [ ] Timesheet reject करने पर notification create होता है
- [ ] Payslip upload करने पर notification create होता है
- [ ] Badge count सही दिखता है
- [ ] Notification dropdown open होता है
- [ ] Notifications list properly display होता है
- [ ] "Make as read" button काम करता है
- [ ] "Mark all as read" button काम करता है
- [ ] Badge count automatically update होता है (30 seconds)
- [ ] Unread notifications properly highlight होते हैं

---

## 🐛 10. Troubleshooting

### Issue: Notifications नहीं दिख रहे
**Check:**
1. Database में notifications exist करते हैं?
2. Browser console में errors हैं?
3. API calls successful हैं? (Network tab check करें)
4. User authenticated है?

### Issue: Badge count update नहीं हो रहा
**Check:**
1. `updateUnreadCount()` function call हो रहा है?
2. API response correct है?
3. JavaScript errors हैं?

### Issue: Observer notifications create नहीं हो रहे
**Check:**
1. Observer registered है? (`AppServiceProvider`)
2. Model update properly हो रहा है?
3. Database connection working है?

---

## 📝 11. Future Enhancements

- Real-time notifications (WebSockets/Pusher)
- Email notifications
- Push notifications (mobile)
- Notification preferences (user settings)
- Notification categories/filtering
- Notification sound alerts

---

**Last Updated:** December 2025
**Version:** 1.0

