<?php
require_once 'config.php';
requireGuide();

$guide_id = $_SESSION['user_id'];

// Get guide information
$guide_stmt = $pdo->prepare("SELECT id FROM guides WHERE user_id = ?");
$guide_stmt->execute([$guide_id]);
$guide = $guide_stmt->fetch();

if (!$guide) {
    die("Guide profile not found. Please contact administrator.");
}

// Handle bulk availability update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_availability'])) {
    $dates = $_POST['dates'] ?? [];
    $is_available = (int)($_POST['is_available'] ?? 1);  // FIXED: Get actual value
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Generate actual dates based on selection
    $actual_dates = [];
    $today = date('Y-m-d');
    
    foreach ($dates as $date_option) {
        switch ($date_option) {
            case 'all-weekdays':
                for ($i = 0; $i < 30; $i++) {
                    $date = date('Y-m-d', strtotime("+$i days"));
                    if (date('N', strtotime($date)) <= 5) { // 1-5 = Mon-Fri
                        $actual_dates[] = $date;
                    }
                }
                break;
            case 'all-weekend':
                for ($i = 0; $i < 30; $i++) {
                    $date = date('Y-m-d', strtotime("+$i days"));
                    if (date('N', strtotime($date)) >= 6) { // 6-7 = Sat-Sun
                        $actual_dates[] = $date;
                    }
                }
                break;
            case 'next-7-days':
                for ($i = 0; $i < 7; $i++) {
                    $actual_dates[] = date('Y-m-d', strtotime("+$i days"));
                }
                break;
            case 'next-30-days':
                for ($i = 0; $i < 30; $i++) {
                    $actual_dates[] = date('Y-m-d', strtotime("+$i days"));
                }
                break;
        }
    }
    
    $actual_dates = array_unique($actual_dates);
    sort($actual_dates);
    
    foreach ($actual_dates as $date) {
        // Try different column names - FIXED
        try {
            $check_stmt = $pdo->prepare("SELECT id FROM guide_availability WHERE guide_id = ? AND date = ?");
            $check_stmt->execute([$guide['id'], $date]);
        } catch (PDOException $e) {
            // Try user_id instead
            try {
                $check_stmt = $pdo->prepare("SELECT id FROM guide_availability WHERE user_id = ? AND date = ?");
                $check_stmt->execute([$guide_id, $date]);
            } catch (PDOException $e2) {
                // Try guide_user_id
                try {
                    $check_stmt = $pdo->prepare("SELECT id FROM guide_availability WHERE guide_user_id = ? AND date = ?");
                    $check_stmt->execute([$guide['id'], $date]);
                } catch (PDOException $e3) {
                    // Table might not exist or have different structure
                    error_log("Availability table error: " . $e3->getMessage());
                    continue;
                }
            }
        }
        
        if ($check_stmt->fetch()) {
            // Update existing record
            try {
                $stmt = $pdo->prepare("UPDATE guide_availability SET is_available = ?, notes = ? WHERE guide_id = ? AND date = ?");
                $stmt->execute([$is_available, $notes, $guide['id'], $date]);
            } catch (PDOException $e) {
                try {
                    $stmt = $pdo->prepare("UPDATE guide_availability SET is_available = ?, notes = ? WHERE user_id = ? AND date = ?");
                    $stmt->execute([$is_available, $notes, $guide_id, $date]);
                } catch (PDOException $e2) {
                    try {
                        $stmt = $pdo->prepare("UPDATE guide_availability SET is_available = ?, notes = ? WHERE guide_user_id = ? AND date = ?");
                        $stmt->execute([$is_available, $notes, $guide['id'], $date]);
                    } catch (PDOException $e3) {
                        error_log("Update error: " . $e3->getMessage());
                    }
                }
            }
        } else {
            // Insert new record
            try {
                $stmt = $pdo->prepare("INSERT INTO guide_availability (guide_id, date, is_available, notes) VALUES (?, ?, ?, ?)");
                $stmt->execute([$guide['id'], $date, $is_available, $notes]);
            } catch (PDOException $e) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO guide_availability (user_id, date, is_available, notes) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$guide_id, $date, $is_available, $notes]);
                } catch (PDOException $e2) {
                    try {
                        $stmt = $pdo->prepare("INSERT INTO guide_availability (guide_user_id, date, is_available, notes) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$guide['id'], $date, $is_available, $notes]);
                    } catch (PDOException $e3) {
                        error_log("Insert error: " . $e3->getMessage());
                    }
                }
            }
        }
    }
    redirect('guide_availability.php', 'Availability updated successfully!');
}

// Handle single date availability update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['single_availability'])) {
    $date = $_POST['date'];
    $is_available = (int)($_POST['is_available'] ?? 1);  // FIXED: Get actual value
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Try different column names - FIXED
    $updated = false;
    
    // Method 1: Try guide_id
    try {
        $check_stmt = $pdo->prepare("SELECT id FROM guide_availability WHERE guide_id = ? AND date = ?");
        $check_stmt->execute([$guide['id'], $date]);
        
        if ($check_stmt->fetch()) {
            $stmt = $pdo->prepare("UPDATE guide_availability SET is_available = ?, notes = ? WHERE guide_id = ? AND date = ?");
            $stmt->execute([$is_available, $notes, $guide['id'], $date]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO guide_availability (guide_id, date, is_available, notes) VALUES (?, ?, ?, ?)");
            $stmt->execute([$guide['id'], $date, $is_available, $notes]);
        }
        $updated = true;
    } catch (PDOException $e) {
        // Method 2: Try user_id
        try {
            $check_stmt = $pdo->prepare("SELECT id FROM guide_availability WHERE user_id = ? AND date = ?");
            $check_stmt->execute([$guide_id, $date]);
            
            if ($check_stmt->fetch()) {
                $stmt = $pdo->prepare("UPDATE guide_availability SET is_available = ?, notes = ? WHERE user_id = ? AND date = ?");
                $stmt->execute([$is_available, $notes, $guide_id, $date]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO guide_availability (user_id, date, is_available, notes) VALUES (?, ?, ?, ?)");
                $stmt->execute([$guide_id, $date, $is_available, $notes]);
            }
            $updated = true;
        } catch (PDOException $e2) {
            // Method 3: Try guide_user_id
            try {
                $check_stmt = $pdo->prepare("SELECT id FROM guide_availability WHERE guide_user_id = ? AND date = ?");
                $check_stmt->execute([$guide['id'], $date]);
                
                if ($check_stmt->fetch()) {
                    $stmt = $pdo->prepare("UPDATE guide_availability SET is_available = ?, notes = ? WHERE guide_user_id = ? AND date = ?");
                    $stmt->execute([$is_available, $notes, $guide['id'], $date]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO guide_availability (guide_user_id, date, is_available, notes) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$guide['id'], $date, $is_available, $notes]);
                }
                $updated = true;
            } catch (PDOException $e3) {
                // Create table if it doesn't exist
                try {
                    $pdo->exec("CREATE TABLE IF NOT EXISTS guide_availability (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        guide_id INT NOT NULL,
                        date DATE NOT NULL,
                        is_available BOOLEAN DEFAULT TRUE,
                        notes TEXT,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        UNIQUE KEY unique_guide_date (guide_id, date)
                    )");
                    
                    // Now try the insert
                    $stmt = $pdo->prepare("INSERT INTO guide_availability (guide_id, date, is_available, notes) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$guide['id'], $date, $is_available, $notes]);
                    $updated = true;
                } catch (PDOException $e4) {
                    error_log("Failed to create table: " . $e4->getMessage());
                    die("Error: Unable to manage availability. Please contact administrator.");
                }
            }
        }
    }
    
    if ($updated) {
        redirect('guide_availability.php', 'Availability updated for ' . date('M j, Y', strtotime($date)) . '!');
    }
}

// Get current month and year
$current_month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
$current_year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

// Calculate previous and next months
$prev_month = $current_month == 1 ? 12 : $current_month - 1;
$prev_year = $current_month == 1 ? $current_year - 1 : $current_year;
$next_month = $current_month == 12 ? 1 : $current_month + 1;
$next_year = $current_month == 12 ? $current_year + 1 : $current_year;

// Get number of days in month
$days_in_month = cal_days_in_month(CAL_GREGORIAN, $current_month, $current_year);

// Get first day of month (1 = Monday, 7 = Sunday)
$first_day = date('N', strtotime("$current_year-$current_month-01"));

// Get availability for the month - FIXED QUERY
$start_date = "$current_year-$current_month-01";
$end_date = "$current_year-$current_month-$days_in_month";
$availability_data = [];

try {
    $availability_stmt = $pdo->prepare("SELECT * FROM guide_availability WHERE guide_id = ? AND date BETWEEN ? AND ? ORDER BY date ASC");
    $availability_stmt->execute([$guide['id'], $start_date, $end_date]);
    $availability_data = $availability_stmt->fetchAll();
} catch (PDOException $e) {
    try {
        $availability_stmt = $pdo->prepare("SELECT * FROM guide_availability WHERE user_id = ? AND date BETWEEN ? AND ? ORDER BY date ASC");
        $availability_stmt->execute([$guide_id, $start_date, $end_date]);
        $availability_data = $availability_stmt->fetchAll();
    } catch (PDOException $e2) {
        try {
            $availability_stmt = $pdo->prepare("SELECT * FROM guide_availability WHERE guide_user_id = ? AND date BETWEEN ? AND ? ORDER BY date ASC");
            $availability_stmt->execute([$guide['id'], $start_date, $end_date]);
            $availability_data = $availability_stmt->fetchAll();
        } catch (PDOException $e3) {
            // Table might not exist yet, that's ok
            $availability_data = [];
        }
    }
}

// Get bookings for the month
$bookings_data = [];
try {
    $bookings_stmt = $pdo->prepare("SELECT check_in FROM bookings WHERE guide_id = ? AND status = 'confirmed' AND check_in BETWEEN ? AND ?");
    $bookings_stmt->execute([$guide['id'], $start_date, $end_date]);
    $bookings_data = $bookings_stmt->fetchAll();
} catch (PDOException $e) {
    try {
        $bookings_stmt = $pdo->prepare("SELECT check_in FROM bookings WHERE guide_assigned = ? AND booking_status = 'confirmed' AND check_in BETWEEN ? AND ?");
        $bookings_stmt->execute([$guide['id'], $start_date, $end_date]);
        $bookings_data = $bookings_stmt->fetchAll();
    } catch (PDOException $e2) {
        // No bookings or different column names
        $bookings_data = [];
    }
}

// Create availability map
$availability_map = [];
foreach ($availability_data as $av) {
    $availability_map[$av['date']] = $av;
}

// Create bookings map
$bookings_map = [];
foreach ($bookings_data as $booking) {
    $bookings_map[$booking['check_in']] = true;
}

$flash = getFlashMessage();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Availability - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; margin-bottom: 4px; border-radius: 6px; }
        .sidebar nav a.active { background: #374151; color: #fff; }
        .sidebar nav a:hover { background: #4b5563; }
        .main-content { padding: 30px; background: #f9fafb; }
        .calendar { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .calendar-header { display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 1px solid #e5e7eb; }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 1px; background: #e5e7eb; }
        .calendar-day { background: #fff; min-height: 100px; padding: 8px; position: relative; }
        .calendar-day.other-month { background: #f9fafb; color: #9ca3af; }
        .calendar-day.today { background: #f0f9ff; }
        .calendar-day-header { background: #f9fafb; padding: 10px; text-align: center; font-weight: 600; }
        .day-number { font-weight: 600; margin-bottom: 4px; }
        .availability-status { font-size: 0.75rem; padding: 2px 6px; border-radius: 4px; display: inline-block; }
        .status-available { background: #d1fae5; color: #065f46; }
        .status-unavailable { background: #fee2e2; color: #b91c1c; }
        .status-booked { background: #dbeafe; color: #1e40af; }
        .status-default { background: #f3f4f6; color: #6b7280; }
        .quick-actions { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
        .legend { display: flex; gap: 15px; justify-content: center; margin-top: 15px; }
        .legend-item { display: flex; align-items: center; gap: 5px; font-size: 0.875rem; }
        .legend-color { width: 15px; height: 15px; border-radius: 3px; }
        .day-actions { position: absolute; bottom: 8px; left: 8px; right: 8px; }
        .btn-xs { padding: 2px 6px; font-size: 0.7rem; }
        .bulk-form { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <h2 class="h4 mb-4">Guide Panel</h2>
            <nav>
                <a href="guide_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="guide_booking.php"><i class="fas fa-calendar-check"></i> My Bookings</a>
                <a href="guide_availability.php" class="active"><i class="fas fa-calendar-day"></i> Availability</a>
                <a href="guide_profile.php"><i class="fas fa-user-edit"></i> My Profile</a>
               
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="page-header d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2">Manage Availability</h1>
                    <p class="text-muted mb-0">Set your available dates for guiding services</p>
                </div>
                <div>
                    <a href="guide_dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?? 'success' ?> alert-dismissible fade show">
                    <?= htmlspecialchars($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Quick Bulk Actions -->
            <div class="bulk-form">
                <h5 class="mb-3">Quick Availability Settings</h5>
                <form method="POST" class="row g-3 align-items-end">
                    <input type="hidden" name="bulk_availability" value="1">
                    <div class="col-md-3">
                        <label class="form-label">Set for Dates</label>
                        <select name="dates[]" class="form-select" multiple required>
                            <option value="all-weekdays">All Weekdays (Mon-Fri)</option>
                            <option value="all-weekend">All Weekend (Sat-Sun)</option>
                            <option value="next-7-days">Next 7 Days</option>
                            <option value="next-30-days">Next 30 Days</option>
                        </select>
                        <small class="form-text text-muted">Hold Ctrl to select multiple</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Availability</label>
                        <select name="is_available" class="form-select" required>
                            <option value="1">Available</option>
                            <option value="0">Unavailable</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Notes (Optional)</label>
                        <input type="text" name="notes" class="form-control" placeholder="e.g., Family event, Vacation, etc.">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Apply</button>
                    </div>
                </form>
            </div>

            <!-- Calendar Navigation -->
            <div class="calendar">
                <div class="calendar-header">
                    <a href="?month=<?= $prev_month ?>&year=<?= $prev_year ?>" class="btn btn-outline-primary">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                    <h4 class="mb-0"><?= date('F Y', strtotime("$current_year-$current_month-01")) ?></h4>
                    <a href="?month=<?= $next_month ?>&year=<?= $next_year ?>" class="btn btn-outline-primary">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

                <!-- Day Headers -->
                <div class="calendar-grid">
                    <div class="calendar-day-header">Monday</div>
                    <div class="calendar-day-header">Tuesday</div>
                    <div class="calendar-day-header">Wednesday</div>
                    <div class="calendar-day-header">Thursday</div>
                    <div class="calendar-day-header">Friday</div>
                    <div class="calendar-day-header">Saturday</div>
                    <div class="calendar-day-header">Sunday</div>

                    <!-- Empty days for first week -->
                    <?php for ($i = 1; $i < $first_day; $i++): ?>
                        <div class="calendar-day other-month"></div>
                    <?php endfor; ?>

                    <!-- Calendar days -->
                    <?php for ($day = 1; $day <= $days_in_month; $day++): ?>
                        <?php
                        $date = sprintf("%04d-%02d-%02d", $current_year, $current_month, $day);
                        $is_today = $date == date('Y-m-d');
                        $day_of_week = date('N', strtotime($date));
                        
                        // Determine status
                        $status = 'default';
                        $status_text = 'Not Set';
                        
                        if (isset($bookings_map[$date])) {
                            $status = 'booked';
                            $status_text = 'Booked';
                        } elseif (isset($availability_map[$date])) {
                            $status = $availability_map[$date]['is_available'] ? 'available' : 'unavailable';
                            $status_text = $availability_map[$date]['is_available'] ? 'Available' : 'Unavailable';
                        }
                        ?>
                        
                        <div class="calendar-day <?= $is_today ? 'today' : '' ?>">
                            <div class="day-number"><?= $day ?></div>
                            <span class="availability-status status-<?= $status ?>">
                                <?= $status_text ?>
                            </span>
                            
                            <?php if (!isset($bookings_map[$date])): ?>
                                <div class="day-actions">
                                    <button type="button" class="btn btn-xs btn-outline-primary w-100" 
                                            data-bs-toggle="modal" data-bs-target="#availabilityModal"
                                            data-date="<?= $date ?>"
                                            data-available="<?= isset($availability_map[$date]) ? $availability_map[$date]['is_available'] : '1' ?>"
                                            data-notes="<?= isset($availability_map[$date]) ? htmlspecialchars($availability_map[$date]['notes']) : '' ?>">
                                        <i class="fas fa-edit"></i> Set
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Start new row after Sunday -->
                        <?php if (($first_day + $day - 1) % 7 == 0 && $day != $days_in_month): ?>
                            </div><div class="calendar-grid">
                        <?php endif; ?>
                    <?php endfor; ?>

                    <!-- Empty days for last week -->
                    <?php
                    $total_cells = $first_day + $days_in_month - 1;
                    $remaining_cells = 42 - $total_cells;
                    for ($i = 0; $i < $remaining_cells; $i++):
                    ?>
                        <div class="calendar-day other-month"></div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Legend -->
            <div class="legend">
                <div class="legend-item">
                    <div class="legend-color status-available"></div>
                    <span>Available</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color status-unavailable"></div>
                    <span>Unavailable</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color status-booked"></div>
                    <span>Booked</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color status-default"></div>
                    <span>Not Set</span>
                </div>
            </div>
        </main>
    </div>

    <!-- Availability Modal -->
    <div class="modal fade" id="availabilityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Set Availability</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="single_availability" value="1">
                    <input type="hidden" name="date" id="modalDate">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="text" class="form-control" id="modalDateDisplay" readonly>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_available" id="availableYes" value="1" checked>
                                <label class="form-check-label" for="availableYes">
                                    Available for bookings
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_available" id="availableNo" value="0">
                                <label class="form-check-label" for="availableNo">
                                    Not available
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea name="notes" id="modalNotes" class="form-control" rows="3" placeholder="Reason for unavailability..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Availability</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const availabilityModal = document.getElementById('availabilityModal');
    
    availabilityModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const date = button.getAttribute('data-date');
        let isAvailable = button.getAttribute('data-available');
        const notes = button.getAttribute('data-notes') || '';
        
        // Convert to boolean for reliable comparison
        const isAvailableBool = (isAvailable === '1' || isAvailable === 1 || isAvailable === 'true');
        
        // Format date for display
        const dateObj = new Date(date + 'T00:00:00');
        const formattedDate = dateObj.toLocaleDateString('en-US', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
        
        // Set modal values
        document.getElementById('modalDate').value = date;
        document.getElementById('modalDateDisplay').value = formattedDate;
        document.getElementById('modalNotes').value = notes;
        
        // Clear both radios first
        document.getElementById('availableYes').checked = false;
        document.getElementById('availableNo').checked = false;
        
        // Set the correct radio based on boolean value
        if (isAvailableBool) {
            document.getElementById('availableYes').checked = true;
        } else {
            document.getElementById('availableNo').checked = true;
        }
    });
});
    </script>
</body>
</html>