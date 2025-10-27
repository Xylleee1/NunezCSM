<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

// ✅ Access control — only for students
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    echo "<p class='text-center mt-5'>Access denied.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

$student_id = $_SESSION['user_id'];

// Fetch all borrow requests by this student + check if penalties exist
$requests = mysqli_query($conn, "
    SELECT br.*, 
           a.name AS apparatus_name, 
           u.full_name AS faculty_name,
           IF(p.amount IS NOT NULL AND p.status != 'paid', 1, 0) AS has_penalty
    FROM borrow_requests br
    LEFT JOIN apparatus a ON br.apparatus_id = a.apparatus_id
    LEFT JOIN users u ON br.faculty_id = u.user_id
    LEFT JOIN transactions t ON br.request_id = t.request_id
    LEFT JOIN penalties p ON t.transaction_id = p.transaction_id
    WHERE br.student_id = $student_id
    ORDER BY br.date_requested DESC
");
?>

<style>
.page-header {
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 3px solid #FF6F00;
}
.page-header h2 {
    background: linear-gradient(135deg, #FF6F00, #FFA040);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-size: 26px;
    font-weight: 700;
    margin: 0;
}
.page-header p {
    color: #666;
    margin-top: 6px;
}

.section-card {
    background: #fff;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.table-responsive { overflow-x: auto; }

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.table thead {
    background: linear-gradient(135deg, #FF6F00, #FFA040);
    color: #fff;
}
.table th, .table td {
    padding: 14px 16px;
    text-align: left;
    font-size: 14px;
    border-bottom: 1px solid #f0f0f0;
}
.table tbody tr:hover { background: #fff5eb; }

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 13px;
    text-transform: capitalize;
    display: inline-block;
}
.status-pending { background: #FFC107; color: #fff; font-weight: 300; }
.status-approved { background: #16A34A; color: #fff; font-weight: 300; }
.status-released { background: #0EA5E9; color: #fff; font-weight: 300; }
.status-returned { background: #7C3AED; color: #fff; font-weight: 300; }
.status-rejected { background: #E11D48; color: #fff; font-weight: 300; }

/* Penalty badge */
.penalty-badge {
    background: #E11D48;
    color: #fff;
    padding: 10px 10px;
    font-size: 11px;
    border-radius: 12px;
    margin-left: 6px;
}

.empty-state {
    text-align: center;
    color: #999;
    padding: 40px 20px;
    font-style: italic;
}
</style>

<div class="page-header">
    <h2>My Request Tracker</h2>
    <p>Track all your borrowing requests and their current status.</p>
</div>

<div class="section-card table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Apparatus</th>
                <th>Quantity</th>
                <th>Instructor</th>
                <th>Date Needed</th>
                <th>Status</th>
                <th>Purpose</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($requests) > 0): ?>
            <?php while ($r = mysqli_fetch_assoc($requests)): ?>
                <tr>
                    <td><?= $r['request_id']; ?></td>
                    <td><?= htmlspecialchars($r['apparatus_name'] ?? '—'); ?></td>
                    <td><?= $r['quantity']; ?></td>
                    <td><?= htmlspecialchars($r['faculty_name'] ?? '—'); ?></td>
                    <td><?= date('M d, Y', strtotime($r['date_needed'])); ?></td>
                    <td>
                        <?php
                            $status = strtolower($r['status']);
                            echo "<span class='status-badge status-$status'>" . ucfirst($status) . "</span>";
                            if ($r['has_penalty']) {
                                echo "<span class='penalty-badge'>Penalty!</span>";
                            }
                        ?>
                    </td>
                    <td><?= htmlspecialchars($r['purpose']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="empty-state">You have not made any requests yet.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
