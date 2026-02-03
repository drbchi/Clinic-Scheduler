<?php $title = 'New Appointment'; $activeMenu = 'appointments'; ob_start(); ?>

<div class="header">
    <h1>New Appointment</h1>
    <a href="?action=appointments" class="btn btn-outline">← Back</a>
</div>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" action="?action=appointments_store">
        <div class="form-group">
            <label for="patient_id">Patient *</label>
            <select name="patient_id" id="patient_id" required>
                <option value="">Select Patient</option>
                <?php foreach ($patients as $patient): ?>
                    <option value="<?= $patient['id'] ?>"><?= htmlspecialchars($patient['name']) ?> - <?= htmlspecialchars($patient['phone']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="doctor_id">Doctor *</label>
            <select name="doctor_id" id="doctor_id" required>
                <option value="">Select Doctor</option>
                <?php foreach ($doctors as $doctor): ?>
                    <option value="<?= $doctor['id'] ?>"><?= htmlspecialchars($doctor['name']) ?> - <?= htmlspecialchars($doctor['specialty']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="appointment_date">Date *</label>
            <input type="date" name="appointment_date" id="appointment_date" required min="<?= date('Y-m-d') ?>">
        </div>

        <div class="form-group">
            <label for="appointment_time">Time *</label>
            <input type="time" name="appointment_time" id="appointment_time" required>
        </div>

        <div class="form-group">
            <label for="duration">Duration *</label>
            <select name="duration" id="duration" required>
                <option value="30" selected>30 minutes</option>
                <option value="45">45 minutes</option>
                <option value="60">60 minutes</option>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea name="notes" id="notes" rows="4" placeholder="Additional notes..."></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Appointment</button>
            <a href="?action=appointments" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>


