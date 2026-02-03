


<div class="header">
    <h1>Patients</h1>
    <a href="?action=patients_create" class="btn btn-primary">+ New Patient</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= date('M d, Y', strtotime($row['date_of_birth'])) ?></td>
                <td>
                    <a href="?action=patients_edit&id=<?= $row['id'] ?>">Edit</a>
                    <a href="?action=patients_delete&id=<?= $row['id'] ?>" onclick="return confirm('Delete this patient?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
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