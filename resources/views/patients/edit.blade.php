<?php $title = 'Edit Patient'; $activeMenu = 'patients'; ob_start(); ?>

<div class="header">
    <h1>Edit Patient</h1>
    <a href="?action=patients" class="btn btn-outline">← Back</a>
</div>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" action="?action=patients_update&id=<?= $patient['id'] ?>">
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($patient['name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($patient['email']) ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" name="phone" id="phone" value="<?= htmlspecialchars($patient['phone']) ?>" required>
        </div>
        <div class="form-group">
            <label for="date_of_birth">Date of Birth *</label>
            <input type="date" name="date_of_birth" id="date_of_birth" value="<?= $patient['date_of_birth'] ?>" required>
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea name="address" id="address" rows="3"><?= htmlspecialchars($patient['address']) ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Patient</button>
            <a href="?action=patients" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../app.blade.php'; ?>
