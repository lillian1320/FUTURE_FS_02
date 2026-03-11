<?php include "../includes/header.php"; ?>
<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['admin']) && !isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}

include "../config/db.php";

$id = $_GET['id'];

// Get the lead
$result = mysqli_query($conn,"SELECT * FROM leads WHERE id=$id");
$row = mysqli_fetch_assoc($result);

// Get current user's identifier (for both admin and regular users)
$current_user_id = '';
if(isset($_SESSION['admin'])) {
    $current_user_id = $_SESSION['admin'];
} elseif(isset($_SESSION['username'])) {
    $current_user_id = $_SESSION['username'];
}

// Check if user is admin or owner
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
$is_owner = false;

// Check ownership - compare current user with created_by
if($current_user_id && !empty($row['created_by'])) {
    if(strpos($row['created_by'], $current_user_id) !== false) {
        $is_owner = true;
    }
}

if(!$is_admin && !$is_owner){
    header("Location: ../dashboard.php");
    exit();
}

?>

<style>
.form-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    padding: 30px;
    max-width: 600px;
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

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
    font-size: 14px;
}

.form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 14px;
    transition: all 0.3s;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    color: #333;
}

.form-input:focus, .form-select:focus, .form-textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
}

.form-textarea {
    min-height: 100px;
    resize: vertical;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 500px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}

.form-btn {
    padding: 16px 32px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s;
    font-family: 'Poppins', sans-serif;
}

.form-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.btn-cancel {
    padding: 16px 32px;
    background: #f0f0f0;
    color: #333;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
}

.btn-cancel:hover {
    background: #e0e0e0;
}

.alert-error {
    background: #ffebee;
    color: #c62828;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
}

.alert-error i {
    font-size: 20px;
}
</style>

<div class="form-card">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Edit Lead</h2>
        <a href="../dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'exists'): ?>
    <div class="alert-error">
        <i class="fas fa-exclamation-circle"></i>
        A lead with this email already exists!
    </div>
    <?php endif; ?>

    <form method="POST" action="update_lead.php">
        
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <div class="form-row">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-input" value="<?php echo $row['name']; ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-input" value="<?php echo $row['email']; ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-input" value="<?php echo $row['phone']; ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="New" <?php if($row['status']=='New') echo 'selected'; ?>>New</option>
                    <option value="Contacted" <?php if($row['status']=='Contacted') echo 'selected'; ?>>Contacted</option>
                    <option value="Converted" <?php if($row['status']=='Converted') echo 'selected'; ?>>Converted</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Lead Source</label>
            <select name="lead_source" class="form-select">
                <option value="">-- Select Source --</option>
                <option value="Website" <?php if($row['lead_source']=='Website') echo 'selected'; ?>>Website</option>
                <option value="Social Media" <?php if($row['lead_source']=='Social Media') echo 'selected'; ?>>Social Media</option>
                <option value="Referral" <?php if($row['lead_source']=='Referral') echo 'selected'; ?>>Referral</option>
                <option value="Advertisement" <?php if($row['lead_source']=='Advertisement') echo 'selected'; ?>>Advertisement</option>
                <option value="Cold Call" <?php if($row['lead_source']=='Cold Call') echo 'selected'; ?>>Cold Call</option>
                <option value="Other" <?php if($row['lead_source']=='Other') echo 'selected'; ?>>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Follow-up Date</label>
            <input type="date" name="follow_up_date" class="form-input" value="<?php echo $row['follow_up_date']; ?>">
        </div>

        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" class="form-textarea"><?php echo $row['notes']; ?></textarea>
        </div>

        <div class="form-actions">
            <a href="../dashboard.php" class="btn-cancel">Cancel</a>
            <button type="submit" class="form-btn"><i class="fas fa-save"></i> Update Lead</button>
        </div>

    </form>
</div>

<?php include "../includes/footer.php"; ?>

