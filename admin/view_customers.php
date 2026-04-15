<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// First, check what columns exist in orders table
$columns = $conn->query("SHOW COLUMNS FROM orders");
$available_columns = [];
while($col = $columns->fetch_assoc()) {
    $available_columns[] = $col['Field'];
}

// Determine available contact fields
$has_phone = in_array('customer_phone', $available_columns) || in_array('phone', $available_columns);
$has_email = in_array('customer_email', $available_columns) || in_array('email', $available_columns);
$has_address = in_array('shipping_address', $available_columns);

// Use the correct column names
$phone_field = in_array('customer_phone', $available_columns) ? 'customer_phone' : (in_array('phone', $available_columns) ? 'phone' : 'NULL');
$email_field = in_array('customer_email', $available_columns) ? 'customer_email' : (in_array('email', $available_columns) ? 'email' : 'NULL');

// Get filter parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'latest';

// Build query to get unique customers from orders table
$where_clauses = [];
if ($search) {
    $where_clauses[] = "(customer_name LIKE '%$search%')";
    if($has_phone) $where_clauses[] = "($phone_field LIKE '%$search%')";
    if($has_email) $where_clauses[] = "($email_field LIKE '%$search%')";
}
$where_sql = !empty($where_clauses) ? "WHERE " . implode(" OR ", $where_clauses) : "";

// Sorting
$order_by = "ORDER BY last_order DESC";
if ($sort == 'oldest') {
    $order_by = "ORDER BY first_order ASC";
} elseif ($sort == 'name_asc') {
    $order_by = "ORDER BY customer_name ASC";
} elseif ($sort == 'name_desc') {
    $order_by = "ORDER BY customer_name DESC";
} elseif ($sort == 'spent_desc') {
    $order_by = "ORDER BY total_spent DESC";
}

// Build the SELECT query with available fields
$select_fields = "customer_name, COUNT(*) as order_count, SUM(total) as total_spent, 
                  MIN(created_at) as first_order, MAX(created_at) as last_order";
if($has_phone) $select_fields .= ", MAX($phone_field) as customer_phone";
if($has_email) $select_fields .= ", MAX($email_field) as customer_email";

// Get unique customers from orders
$customers_query = $conn->query("
    SELECT $select_fields
    FROM orders 
    WHERE customer_name IS NOT NULL AND customer_name != ''
    GROUP BY customer_name
    $order_by
");

// Get statistics
$total_customers = $conn->query("
    SELECT COUNT(DISTINCT customer_name) as total 
    FROM orders 
    WHERE customer_name IS NOT NULL AND customer_name != ''
")->fetch_assoc()['total'] ?? 0;

$total_orders = $conn->query("
    SELECT COUNT(*) as total 
    FROM orders 
    WHERE customer_name IS NOT NULL
")->fetch_assoc()['total'] ?? 0;

$total_spent = $conn->query("
    SELECT SUM(total) as total 
    FROM orders 
    WHERE status='delivered'
")->fetch_assoc()['total'] ?? 0;

// Get top customer
$top_customer = $conn->query("
    SELECT 
        customer_name, 
        COUNT(*) as order_count, 
        SUM(total) as total_spent
    FROM orders 
    WHERE customer_name IS NOT NULL AND status='delivered'
    GROUP BY customer_name
    ORDER BY total_spent DESC
    LIMIT 1
")->fetch_assoc();
?>

<style>
.customers-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0 0 10px 0;
    color: white;
}

.page-header p {
    margin: 0;
    opacity: 0.9;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    margin: 10px 0;
}

.stat-label {
    color: #666;
    font-size: 14px;
}

.filter-section {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-form {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: flex-end;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.filter-group input,
.filter-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a67d8;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}

.data-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow-x: auto;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.data-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: bold;
    color: #555;
    border-bottom: 2px solid #dee2e6;
}

.data-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.data-table tr:hover {
    background: #f8f9fa;
}

.customer-avatar {
    width: 40px;
    height: 40px;
    background: #667eea;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    background: #d4edda;
    color: #155724;
}

@media (max-width: 768px) {
    .data-table {
        font-size: 12px;
    }
    
    .data-table th,
    .data-table td {
        padding: 8px;
    }
    
    .filter-form {
        flex-direction: column;
    }
    
    .filter-group {
        width: 100%;
    }
}
</style>

<div class="customers-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <h1>👥 Customer Management</h1>
        <p>View and manage all customers (based on order history)</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Customers</div>
            <div class="stat-number" style="color: #667eea;"><?php echo $total_customers; ?></div>
            <small>Unique customers</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-number" style="color: #28a745;"><?php echo $total_orders; ?></div>
            <small>Placed by customers</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Spent</div>
            <div class="stat-number" style="color: #ffc107;">KES <?php echo number_format($total_spent, 2); ?></div>
            <small>All time revenue</small>
        </div>
        <?php if($top_customer && $top_customer['customer_name']): ?>
        <div class="stat-card">
            <div class="stat-label">Top Customer</div>
            <div class="stat-number" style="font-size: 18px;"><?php echo htmlspecialchars(substr($top_customer['customer_name'], 0, 15)); ?></div>
            <small>KES <?php echo number_format($top_customer['total_spent'], 2); ?></small>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" class="filter-form">
            <div class="filter-group">
                <label>Search Customer</label>
                <input type="text" name="search" placeholder="Customer name..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="filter-group">
                <label>Sort By</label>
                <select name="sort">
                    <option value="latest" <?php echo $sort == 'latest' ? 'selected' : ''; ?>>Latest Order</option>
                    <option value="oldest" <?php echo $sort == 'oldest' ? 'selected' : ''; ?>>First Order</option>
                    <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Name (Z-A)</option>
                    <option value="spent_desc" <?php echo $sort == 'spent_desc' ? 'selected' : ''; ?>>Highest Spent</option>
                </select>
            </div>
            <div class="filter-group">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="view_customers.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
    
    <!-- Customers Table -->
    <?php if($customers_query && $customers_query->num_rows > 0): ?>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <?php if($has_phone || $has_email): ?>
                        <th>Contact</th>
                        <?php endif; ?>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>First Order</th>
                        <th>Last Order</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($customer = $customers_query->fetch_assoc()): 
                        $initial = strtoupper(substr($customer['customer_name'], 0, 1));
                    ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div class="customer-avatar"><?php echo $initial; ?></div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($customer['customer_name']); ?></strong>
                                    </div>
                                </div>
                             </div>
                            <?php if($has_phone || $has_email): ?>
                            <td>
                                <?php if($has_email && !empty($customer['customer_email'])): ?>
                                    <div>📧 <?php echo htmlspecialchars($customer['customer_email']); ?></div>
                                <?php endif; ?>
                                <?php if($has_phone && !empty($customer['customer_phone'])): ?>
                                    <div>📞 <?php echo htmlspecialchars($customer['customer_phone']); ?></div>
                                <?php endif; ?>
                                <?php if(empty($customer['customer_email']) && empty($customer['customer_phone'])): ?>
                                    <div style="color: #999;">No contact info</div>
                                <?php endif; ?>
                             </div>
                            <?php endif; ?>
                            <td><?php echo $customer['order_count']; ?></div>
                            <td style="color: #28a745; font-weight: bold;">KES <?php echo number_format($customer['total_spent'], 2); ?></div>
                            <td><?php echo date('M d, Y', strtotime($customer['first_order'])); ?></div>
                            <td><?php echo date('M d, Y', strtotime($customer['last_order'])); ?></div>
                            <td><span class="status-badge">Active</span></div>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
             </div>
        </div>
        
        <div style="margin-top: 20px; text-align: center; color: #999;">
            <small>Showing <?php echo $customers_query->num_rows; ?> customers</small>
        </div>
        
    <?php else: ?>
        <div style="background: white; border-radius: 10px; padding: 60px; text-align: center;">
            <p style="font-size: 18px; color: #999;">No customers found.</p>
            <?php if($search): ?>
                <p>Try adjusting your search criteria.</p>
                <a href="view_customers.php" class="btn btn-primary">Clear Search</a>
            <?php else: ?>
                <p>Customers will appear here once they place orders.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
</div>

