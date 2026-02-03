<?php $title = 'Edit Appointment'; $activeMenu = 'appointments'; ?>

<div class="header">
    <h1>Edit Appointment</h1>
    <a href="?action=appointments" class="btn btn-outline">← Back</a>
</div>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" action="?action=appointments_update&id=<?= $appointment['id'] ?>">
        <div class="form-group">
            <label for="patient_id">Patient *</label>
            <select name="patient_id" id="patient_id" required>
                <?php foreach ($patients as $patient): ?>
                    <option value="<?= $patient['id'] ?>" <?= $patient['id'] == $appointment['patient_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($patient['name']) ?> - <?= htmlspecialchars($patient['phone']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="doctor_id">Doctor *</label>
            <select name="doctor_id" id="doctor_id" required>
                <?php foreach ($doctors as $doctor): ?>
                    <option value="<?= $doctor['id'] ?>" <?= $doctor['id'] == $appointment['doctor_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($doctor['name']) ?> - <?= htmlspecialchars($doctor['specialty']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="appointment_date">Date *</label>
            <input type="date" name="appointment_date" id="appointment_date" required value="<?= $appointment['appointment_date'] ?>">
        </div>

        <div class="form-group">
            <label for="appointment_time">Time *</label>
            <input type="time" name="appointment_time" id="appointment_time" required value="<?= $appointment['appointment_time'] ?>">
        </div>

        <div class="form-group">
            <label for="duration">Duration *</label>
            <select name="duration" id="duration" required>
                <option value="30" <?= $appointment['duration'] == 30 ? 'selected' : '' ?>>30 minutes</option>
                <option value="45" <?= $appointment['duration'] == 45 ? 'selected' : '' ?>>45 minutes</option>
                <option value="60" <?= $appointment['duration'] == 60 ? 'selected' : '' ?>>60 minutes</option>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea name="notes" id="notes" rows="4"><?= htmlspecialchars($appointment['notes']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">Status *</label>
            <select name="status" id="status" required>
                <option value="scheduled" <?= $appointment['status'] == 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                <option value="completed" <?= $appointment['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                <option value="cancelled" <?= $appointment['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Appointment</button>
            <a href="?action=appointments" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
