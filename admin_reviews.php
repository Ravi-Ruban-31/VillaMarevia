<?php
require_once 'config.php';
requireAdmin();

// Handle review approval
if (isset($_GET['approve'])) {
    $review_id = (int)$_GET['approve'];
    $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved', approved_at = NOW() WHERE id = ?");
    $stmt->execute([$review_id]);
    redirect('admin_reviews.php', 'Review approved successfully!');
}

// Handle review rejection
if (isset($_GET['reject'])) {
    $review_id = (int)$_GET['reject'];
    $stmt = $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$review_id]);
    redirect('admin_reviews.php', 'Review rejected!');
}

// Handle review deletion
if (isset($_GET['delete'])) {
    $review_id = (int)$_GET['delete'];
    
    // First, delete any associated photos
    $stmt = $pdo->prepare("SELECT photos FROM reviews WHERE id = ?");
    $stmt->execute([$review_id]);
    $review = $stmt->fetch();
    
    if ($review && $review['photos']) {
        $photos = json_decode($review['photos'], true);
        foreach ($photos as $photo) {
            $file_path = 'uploads/reviews/' . $photo;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
    }
    
    // Then delete the review
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$review_id]);
    redirect('admin_reviews.php', 'Review deleted successfully!');
}

// Get all reviews - FIXED QUERY
try {
    $reviews = $pdo->query("
        SELECT r.* 
        FROM reviews r
        ORDER BY r.created_at DESC
    ")->fetchAll();
} catch (PDOException $e) {
    die("Error fetching reviews: " . $e->getMessage());
}

// Get stats for dashboard
$stats = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
    FROM reviews
")->fetch();

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-layout { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .sidebar { background: #1f2937; color: #fff; padding: 20px; }
        .sidebar nav a { display: block; padding: 12px 16px; color: #d1d5db; text-decoration: none; margin-bottom: 4px; border-radius: 6px; }
        .sidebar nav a.active { background: #374151; color: #fff; }
        .sidebar nav a:hover { background: #4b5563; }
        .main-content { padding: 30px; background: #f9fafb; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; border: none; font-size: 0.875rem; }
        .btn-sm { padding: 6px 12px; font-size: 0.75rem; }
        .btn-success { background: #10b981; color: #fff; }
        .btn-warning { background: #f59e0b; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .table { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .badge { padding: 4px 8px; border-radius: 999px; font-size: 0.75rem; font-weight: 500; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #b91c1c; }
        .badge-villa { background: #dbeafe; color: #1e40af; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-number { font-size: 2rem; font-weight: bold; margin-bottom: 8px; }
        .star-rating { color: #fbbf24; }
        .review-text { max-height: 100px; overflow: hidden; position: relative; }
        .review-text.expanded { max-height: none; }
        .read-more { background: linear-gradient(transparent, #fff); position: absolute; bottom: 0; left: 0; right: 0; padding: 20px 0 5px; text-align: center; }
        .read-more.hidden { display: none; }
        .review-photos { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
        .review-photo { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; cursor: pointer; }
        .photo-modal .modal-body img { max-width: 100%; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <h2 class="h4 mb-4">Admin Panel</h2>
            <nav>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="admin_bookings.php">Bookings</a>
                <a href="admin_villas.php">Villas</a>
                <a href="admin_vehicles.php">Vehicles</a>
                <a href="admin_guides.php">Guides</a>
                <a href="admin_users.php">Users</a>
                <a href="admin_reviews.php" class="active">Reviews</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <h1 class="h2">Manage Reviews</h1>
            </div>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?? 'success' ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number text-primary"><?= $stats['total'] ?></div>
                    <div class="stat-label">Total Reviews</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number text-warning"><?= $stats['pending'] ?></div>
                    <div class="stat-label">Pending Review</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number text-success"><?= $stats['approved'] ?></div>
                    <div class="stat-label">Approved</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number text-danger"><?= $stats['rejected'] ?></div>
                    <div class="stat-label">Rejected</div>
                </div>
            </div>

            <?php if (empty($reviews)): ?>
                <div class="alert alert-info">
                    No reviews found. Reviews will appear here when customers submit them.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Review Details</th>
                                <th>Rating</th>
                                <th>Villa & Stay Date</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $review): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="flex-grow-1">
                                            <div class="fw-bold"><?= htmlspecialchars($review['name']) ?></div>
                                            <div class="text-muted small"><?= htmlspecialchars($review['email']) ?></div>
                                            <div class="text-muted small mt-1">Trip: <?= htmlspecialchars($review['trip_type'] ?? 'Not specified') ?></div>
                                            
                                            <div class="fw-bold mt-2"><?= htmlspecialchars($review['title']) ?></div>
                                            
                                            <div class="review-text mt-1" id="review-text-<?= $review['id'] ?>">
                                                <?= nl2br(htmlspecialchars($review['body'])) ?>
                                                <?php if (strlen($review['body']) > 150): ?>
                                                    <div class="read-more" id="read-more-<?= $review['id'] ?>">
                                                        <button type="button" class="btn btn-sm btn-link p-0" onclick="toggleReview(<?= $review['id'] ?>)">Read more</button>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Review Photos -->
                                            <?php if ($review['photos']): ?>
                                                <?php $photos = json_decode($review['photos'], true); ?>
                                                <?php if (!empty($photos)): ?>
                                                    <div class="review-photos">
                                                        <?php foreach ($photos as $photo): ?>
                                                            <img src="uploads/reviews/<?= htmlspecialchars($photo) ?>" 
                                                                 alt="Review photo" 
                                                                 class="review-photo"
                                                                 onclick="viewPhoto('<?= htmlspecialchars($photo) ?>')">
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="star-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?= $i <= $review['rating'] ? '' : '-o' ?>"></i>
                                        <?php endfor; ?>
                                        <div class="small text-muted mt-1"><?= $review['rating'] ?>/5</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <span class="badge badge-villa">
                                            <i class="fas fa-home"></i> <?= htmlspecialchars($review['villa']) ?>
                                        </span>
                                        <div class="text-muted mt-1">
                                            <?= date('M Y', strtotime($review['stay_month'])) ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $review['status'] ?>">
                                        <?= ucfirst($review['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="small">
                                        <?= date('M j, Y', strtotime($review['created_at'])) ?><br>
                                        <span class="text-muted"><?= date('g:i A', strtotime($review['created_at'])) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <?php if ($review['status'] === 'pending'): ?>
                                            <a href="?approve=<?= $review['id'] ?>" class="btn btn-sm btn-success" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <a href="?reject=<?= $review['id'] ?>" class="btn btn-sm btn-warning" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        <?php elseif ($review['status'] === 'approved'): ?>
                                            <a href="?reject=<?= $review['id'] ?>" class="btn btn-sm btn-warning" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        <?php elseif ($review['status'] === 'rejected'): ?>
                                            <a href="?approve=<?= $review['id'] ?>" class="btn btn-sm btn-success" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="?delete=<?= $review['id'] ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this review permanently?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Photo Modal -->
    <div class="modal fade" id="photoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Review Photo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalPhoto" src="" alt="Review photo" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle review text expansion
        function toggleReview(reviewId) {
            const textElement = document.getElementById('review-text-' + reviewId);
            const readMoreElement = document.getElementById('read-more-' + reviewId);
            
            textElement.classList.toggle('expanded');
            if (textElement.classList.contains('expanded')) {
                readMoreElement.innerHTML = '<button type="button" class="btn btn-sm btn-link p-0" onclick="toggleReview(' + reviewId + ')">Show less</button>';
            } else {
                readMoreElement.innerHTML = '<button type="button" class="btn btn-sm btn-link p-0" onclick="toggleReview(' + reviewId + ')">Read more</button>';
            }
        }

        // View photo in modal
        function viewPhoto(photoName) {
            const modal = new bootstrap.Modal(document.getElementById('photoModal'));
            document.getElementById('modalPhoto').src = 'uploads/reviews/' + photoName;
            modal.show();
        }
    </script>
</body>
</html>