<?php include "../includes/header.php"; ?>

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

.form-input.error {
    border-color: #e74c3c;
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
    width: 100%;
    justify-content: center;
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
        <h2><i class="fas fa-user-plus"></i> Add New Lead</h2>
        <a href="../dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'exists'): ?>
    <div class="alert-error">
        <i class="fas fa-exclamation-circle"></i>
        A lead with this email already exists!
    </div>
    <?php endif; ?>

    <form method="POST" action="save_lead.php">

        <div class="form-row">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-input" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-input" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-input" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="New">New</option>
                    <option value="Contacted">Contacted</option>
                    <option value="Converted">Converted</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Lead Source</label>
            <select name="lead_source" class="form-select">
                <option value="">-- Select Source --</option>
                <option value="Website">Website</option>
                <option value="Social Media">Social Media</option>
                <option value="Referral">Referral</option>
                <option value="Advertisement">Advertisement</option>
                <option value="Cold Call">Cold Call</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Follow-up Date</label>
            <input type="date" name="follow_up_date" class="form-input">
        </div>

        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" class="form-textarea"></textarea>
        </div>

        <div class="form-actions">
            <a href="../dashboard.php" class="btn-cancel">Cancel</a>
            <button type="submit" class="form-btn"><i class="fas fa-save"></i> Save Lead</button>
        </div>

    </form>
</div>

<?php include "../includes/footer.php"; ?>

