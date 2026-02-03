<div class="header">
    <h1>New Patient</h1>
    <a href="?action=patients" class="btn btn-outline">← Back</a>
</div>

<div class="form-card">
    <form method="POST" action="?action=patients_store">
        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Phone *</label>
            <input type="tel" name="phone" required>
        </div>
        <div class="form-group">
            <label>Date of Birth *</label>
            <input type="date" name="date_of_birth" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Patient</button>
            <a href="?action=patients" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
