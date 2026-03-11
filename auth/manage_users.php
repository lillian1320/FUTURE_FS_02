<?php
session_start();
include "../config/db.php";

// Check if user is admin
if(!isset($_SESSION['admin']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

// Handle delete user
if(isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $delete_id");
    header("Location: manage_users.php");
    exit();
}

// Get all users
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");

include "../includes/header.php";
?>

<style>
.form-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    padding: 30px;
    max-width: 800px;
    margin: 0 auto;
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.form-header h2 {
    margin: 0;
    color: #333;
    font-size: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.form-header h2 i {
    color: #667eea;
}

.back-btn {
    padding: 10px 20px;
    background: #f0f0f0;
    color: #333;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.back-btn:hover {
    background: #e0e0e0;
}

.btn-add {
    padding: 10px 20px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.users-table {
    width: 100%;
    border-collapse: collapse;
}

.users-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: 600;
    color: #555;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #eee;
}

.users-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    color: #444;
}

.users-table tr:hover {
    background: #f8f9ff;
}

.role-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.role-admin {
    background: #fef5e7;
    color: #f39c12;
}

.role-user {
    background: #e8f5e9;
    color: #27ae60;
}

.btn-delete {
    padding: 8px 15px;
    background: #ffebee;
    color: #f44336;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
}

.btn-delete:hover {
    background: #f44336;
    color: white;
}

.no-users {
    text-align: center;
    padding: 40px;
    color: #888;
}
</style>

<div class="form-card">
    <div class="form-header">
        <h2><i class="fas fa-users"></i> Manage Users</h2>
        <div style="display: flex; gap: 10px;">
            <a href="register.php" class="btn-add"><i class="fas fa-plus"></i> Add User</a>
            <a href="../dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <table class="users-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($users) > 0): ?>
                <?php while($user = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><strong><?php echo $user['username']; ?></strong></td>
                    <td><?php echo $user['email']; ?></td>
                    <td>
                        <span class="role-badge role-<?php echo $user['role']; ?>">
                            <?php echo $user['role']; ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td>
                        <button class="btn-delete" onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo $user['username']; ?>')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">
                        <div class="no-users">
                            <i class="fas fa-user-slash" style="font-size: 40px; margin-bottom: 10px; color: #ccc;"></i>
                            <p>No users found. Create a new user to get started.</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(userId, username) {
    if(confirm('Are you sure you want to delete user "' + username + '"?')) {
        window.location.href = 'manage_users.php?delete=' + userId;
    }
}
</script>

<?php include "../includes/footer.php"; ?>

