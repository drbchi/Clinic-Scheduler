<?php $title = 'Appointments'; $activeMenu = 'appointments'; ?>




<div class="header">
    <h1>Appointments</h1>
    <a href="?action=appointments_create" class="btn btn-primary">+ New Appointment</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $appointment): ?>
            <tr>
                <td><?= $appointment['id'] ?></td>
                <td><?= htmlspecialchars($appointment['patient_name']) ?></td>
                <td><?= htmlspecialchars($appointment['doctor_name']) ?></td>
                <td><?= date('M d, Y', strtotime($appointment['appointment_date'])) ?></td>
                <td><?= date('h:i A', strtotime($appointment['appointment_time'])) ?></td>
                <td><?= $appointment['duration'] ?> mins</td>
                <td><?= ucfirst($appointment['status']) ?></td>
                <td class="actions">
                    <a href="?action=appointments_edit&id=<?= $appointment['id'] ?>" class="btn-icon" title="Edit">Edit</a>
                    <a href="?action=appointments_delete&id=<?= $appointment['id'] ?>" class="btn-icon" title="Delete" onclick="return confirm('Delete this appointment?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<style>
<style>

.table-header {
    display: flex;
    justify-content: flex-start; 
    margin-bottom: 15px;
}

.search-form {
    display: flex;
    width: 100%; 
    max-width: 500px; 
}

.search-form input {
    flex: 1; 
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 5px 0 0 5px;
    font-size: 14px;
    outline: none;
    height: 38px;
}

.search-form input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 3px rgba(59,130,246,0.5);
}

.search-form button {
    padding: 8px 16px;
    border: 1px solid #3b82f6;
    background-color: #3b82f6;
    color: white;
    border-radius: 0 5px 5px 0;
    cursor: pointer;
    font-weight: 600;
    height: 38px;
}

.search-form button:hover {
    background-color: #2563eb;
}
</style>