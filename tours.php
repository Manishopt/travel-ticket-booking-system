<?php
/**
 * Tours Listing Page
 * Display tours with filtering by destination, start date, and max price
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

$page_title = 'Browse Tours';

// Get filter parameters from query string
$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$start_date = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
$max_price = isset($_GET['max_price']) ? trim($_GET['max_price']) : '';

// Build SQL query with filters
$sql = "SELECT * FROM tours WHERE 1=1";
$params = [];

// Filter by destination (title or location)
if (!empty($search_query)) {
    $sql .= " AND (title LIKE :search OR location LIKE :search)";
    $params[':search'] = '%' . $search_query . '%';
}

// Filter by start date (tours on or after this date)
if (!empty($start_date)) {
    $sql .= " AND start_date >= :start_date";
    $params[':start_date'] = $start_date;
}

// Filter by max price
if (!empty($max_price) && is_numeric($max_price)) {
    $sql .= " AND price <= :max_price";
    $params[':max_price'] = (int)$max_price;
}

// Order by start date
$sql .= " ORDER BY start_date ASC";

// Execute query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tours = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Available Tours</h1>
        <p>Find your perfect getaway from our curated tour packages</p>
    </div>
    
    <!-- Filter Form -->
    <div class="filter-section">
        <form action="tours.php" method="GET" class="filter-form">
            <div class="form-row">
                <div class="form-group">
                    <input 
                        type="text" 
                        name="q" 
                        placeholder="Search destination..."
                        value="<?php echo e($search_query); ?>"
                        class="form-control"
                    >
                </div>
                
                <div class="form-group">
                    <input 
                        type="date" 
                        name="start_date" 
                        value="<?php echo e($start_date); ?>"
                        class="form-control"
                    >
                </div>
                
                <div class="form-group">
                    <input 
                        type="number" 
                        name="max_price" 
                        placeholder="Max price (₹)"
                        value="<?php echo e($max_price); ?>"
                        class="form-control"
                        min="0"
                    >
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <?php if (!empty($search_query) || !empty($start_date) || !empty($max_price)): ?>
                        <a href="tours.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Tours Grid -->
    <?php if (count($tours) > 0): ?>
        <div class="tours-grid">
            <?php foreach ($tours as $tour): ?>
                <div class="card">
                    <div class="card-header">
                        <h3><?php echo e($tour['title']); ?></h3>
                        <span class="location">📍 <?php echo e($tour['location']); ?></span>
                    </div>
                    <div class="card-body">
                        <p class="description"><?php echo e(substr($tour['description'], 0, 150)); ?>...</p>
                        <div class="tour-details">
                            <div class="detail-item">
                                <strong>Start Date:</strong> <?php echo e(format_date($tour['start_date'])); ?>
                            </div>
                            <div class="detail-item">
                                <strong>Duration:</strong> <?php echo e($tour['duration_days']); ?> days
                            </div>
                            <div class="detail-item price">
                                <strong>Price:</strong> <?php echo e(format_currency($tour['price'])); ?> per person
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo e($BASE_URL); ?>/tour.php?id=<?php echo e($tour['id']); ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="notice notice-info">
            <p>No tours found matching your criteria. Try adjusting your filters.</p>
            <a href="tours.php" class="btn btn-primary">View All Tours</a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
