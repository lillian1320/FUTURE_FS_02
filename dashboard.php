<?php
session_start();

if(!isset($_SESSION['admin']) && !isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

include "config/db.php";
include "includes/header.php";

// Get current user info
$current_user = '';
$user_role = '';
if(isset($_SESSION['admin'])) {
    $current_user = $_SESSION['admin'];
    $user_role = 'Admin';
} elseif(isset($_SESSION['username'])) {
    $current_user = $_SESSION['username'];
    $user_role = $_SESSION['role'];
}

// Get statistics
$total_leads = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM leads"))['count'];
$new_leads = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM leads WHERE status='New'"))['count'];
$contacted_leads = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM leads WHERE status='Contacted'"))['count'];
$converted_leads = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM leads WHERE status='Converted'"))['count'];

// Handle search
$search = "";
if(isset($_GET['search']) && !empty($_GET['search'])){
    $search = $_GET['search'];
    $query = "SELECT * FROM leads WHERE 
              name LIKE '%$search%' OR 
              email LIKE '%$search%' OR 
              phone LIKE '%$search%' OR 
              status LIKE '%$search%' OR
              lead_source LIKE '%$search%' OR
              created_by LIKE '%$search%'
              ORDER BY id DESC";
} else {
    $query = "SELECT * FROM leads ORDER BY id DESC";
}

// Handle CSV Export
if(isset($_GET['export']) && $_GET['export'] == 'csv'){
    $export_result = mysqli_query($conn, "SELECT * FROM leads ORDER BY id DESC");
    
    $filename = "leads_export_" . date('Y-m-d') . ".csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, array('No', 'Name', 'Email', 'Phone', 'Status', 'Lead Source', 'Follow-up Date', 'Notes', 'Created By', 'Created At'));
    
    $i = 1;
    while($row = mysqli_fetch_assoc($export_result)){
        fputcsv($output, array($i++, $row['name'], $row['email'], $row['phone'], $row['status'], $row['lead_source'], $row['follow_up_date'], $row['notes'], $row['created_by'], $row['created_at']));
    }
    fclose($output);
    exit();
}

$result = mysqli_query($conn,$query);
?>

<style>
.user-welcome {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 15px 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.user-welcome h3 {
    margin: 0;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-badge {
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.user-actions {
    display: flex;
    gap: 10px;
}

.user-actions a {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 8px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.3s;
}

.user-actions a:hover {
    background: rgba(255,255,255,0.3);
}

.created-by {
    font-size: 12px;
    color: #667eea;
    display: flex;
    align-items: center;
    gap: 5px;
}

.created-by-admin {
    color: #764ba2;
    font-weight: 600;
}

.view-only {
    color: #888;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 5px;
}
</style>

<div class="dashboard-container">
    <div class="user-welcome">
        <h3><i class="fas fa-user-circle"></i> Welcome, <?php echo $current_user; ?>!</h3>
        <div style="display: flex; align-items: center; gap: 15px;">
            <span class="user-badge"><?php echo $user_role; ?></span>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <div class="user-actions">
                <a href="auth/manage_users.php"><i class="fas fa-users-cog"></i> Manage Users</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="dashboard-header">
        <div class="header-left">
            <h1><i class="fas fa-chart-pie"></i> CRM Dashboard</h1>
            <p>Manage your leads and track performance</p>
        </div>
        <div class="header-right">
            <a href="leads/add_lead.php" class="btn-dash btn-primary"><i class="fas fa-plus"></i> Add Lead</a>
<a href="export_csv.php" class="btn-dash btn-secondary"><i class="fas fa-download"></i> Export</a>
        </div>
    </div>

    <div class="stats-container-dash">
        <div class="stat-card-dash total">
            <div class="stat-icon-dash"><i class="fas fa-users"></i></div>
            <div class="stat-info-dash">
                <span class="stat-label-dash">Total Leads</span>
                <span class="stat-value-dash"><?php echo $total_leads; ?></span>
            </div>
        </div>
        
        <div class="stat-card-dash new">
            <div class="stat-icon-dash"><i class="fas fa-star"></i></div>
            <div class="stat-info-dash">
                <span class="stat-label-dash">New</span>
                <span class="stat-value-dash"><?php echo $new_leads; ?></span>
            </div>
        </div>
        
        <div class="stat-card-dash contacted">
            <div class="stat-icon-dash"><i class="fas fa-comments"></i></div>
            <div class="stat-info-dash">
                <span class="stat-label-dash">Contacted</span>
                <span class="stat-value-dash"><?php echo $contacted_leads; ?></span>
            </div>
        </div>
        
        <div class="stat-card-dash converted">
            <div class="stat-icon-dash"><i class="fas fa-trophy"></i></div>
            <div class="stat-info-dash">
                <span class="stat-label-dash">Converted</span>
                <span class="stat-value-dash"><?php echo $converted_leads; ?></span>
            </div>
        </div>
    </div>

    <div class="search-container-dash">
        <form method="GET" class="search-form-dash">
            <div class="search-box-dash">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search leads..." value="<?php echo $search; ?>">
            </div>
            <button type="submit" class="btn-search-dash">Search</button>
            <?php if($search): ?>
                <a href="dashboard.php" class="btn-clear-dash">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-container-dash">
        <div class="table-header-dash">
            <h3><i class="fas fa-list"></i> All Leads</h3>
            <span class="count-badge-dash"><?php echo mysqli_num_rows($result); ?> leads</span>
        </div>
        
        <div class="table-responsive">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Source</th>
                        <th>Follow-up</th>
                        <th>Created By</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo $row['name']; ?></strong></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><span class="status-dash status-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                        <td><?php echo $row['lead_source'] ?: '-'; ?></td>
                        <td><?php echo $row['follow_up_date'] ?: '-'; ?></td>
                        <td>
                            <?php 
                            $created_by = $row['created_by'] ?: 'System';
                            $is_admin = strpos($created_by, '(Admin)') !== false;
                            ?>
                            <span class="created-by <?php echo $is_admin ? 'created-by-admin' : ''; ?>">
                                <i class="fas fa-user"></i> <?php echo $created_by; ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td>
                            <?php 
                            // Get current user's identifier (for both admin and regular users)
                            $current_user_id = '';
                            if(isset($_SESSION['admin'])) {
                                $current_user_id = $_SESSION['admin'];
                            } elseif(isset($_SESSION['username'])) {
                                $current_user_id = $_SESSION['username'];
                            }
                            
                            // Check if user can edit/delete
                            $can_edit = false;
                            $is_admin = isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
                            $is_owner = false;
                            
                            // Check ownership - compare current user with created_by
                            if($current_user_id && !empty($row['created_by'])) {
                                if(strpos($row['created_by'], $current_user_id) !== false) {
                                    $is_owner = true;
                                }
                            }
                            
                            if($is_admin || $is_owner) {
                                $can_edit = true;
                            }
                            
                            if($can_edit): ?>
                            <div class="action-btns-dash">
                                <a href="leads/edit_lead.php?id=<?php echo $row['id']; ?>" class="btn-action-dash edit"><i class="fas fa-edit"></i></a>
                                <a href="leads/delete_lead.php?id=<?php echo $row['id']; ?>" class="btn-action-dash delete" onclick="return confirm('Delete this lead?');"><i class="fas fa-trash"></i></a>
                            </div>
                            <?php else: ?>
                            <span class="view-only"><i class="fas fa-eye"></i> View Only</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

