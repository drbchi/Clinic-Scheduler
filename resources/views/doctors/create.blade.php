<div class="header">
    <h1>New Doctor</h1>
    <a href="?action=doctors" class="btn btn-outline">← Back</a>
</div>

<div class="form-card">
    <form method="POST" action="?action=doctors_store">
        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Specialty *</label>
            <input type="text" name="specialty" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Phone *</label>
            <input type="tel" name="phone" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Doctor</button>
            <a href="?action=doctors" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
