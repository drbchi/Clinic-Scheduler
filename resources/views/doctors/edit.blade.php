<?php $title = 'Edit Doctor'; $activeMenu = 'doctors'; ob_start(); ?>

<div class="header">
    <h1>Edit Doctor</h1>
    <a href="?action=doctors" class="btn btn-outline">← Back</a>
</div>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" action="?action=doctors_update&id=<?= $doctor['id'] ?>">
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($doctor['name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="specialty">Specialty *</label>
            <input type="text" name="specialty" id="specialty" value="<?= htmlspecialchars($doctor['specialty']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($doctor['email']) ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" name="phone" id="phone" value="<?= htmlspecialchars($doctor['phone']) ?>" required>
        </div>
        <div class="form-group">
            <label for="working_start">Working Hours Start *</label>
            <input type="time" name="working_start" id="working_start" value="<?= substr($doctor['working_start'],0,5) ?>" required>
        </div>
        <div class="form-group">
            <label for="working_end">Working Hours End *</label>
            <input type="time" name="working_end" id="working_end" value="<?= substr($doctor['working_end'],0,5) ?>" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Doctor</button>
            <a href="?action=doctors" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../app.blade.php'; ?>
