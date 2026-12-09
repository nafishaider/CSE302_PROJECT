<?php
require_once 'config.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $student_id = (int)($_POST['student_id'] ?? 0);
    $user_id = (int)($_POST['user_id'] ?? 0);
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $student_no = trim($_POST['student_no'] ?? '');
    $department = trim($_POST['department'] ?? 'CSE');
    $year_input = trim($_POST['batch_year'] ?? '');
    $batch_year = $year_input === '' ? null : (int)$year_input;

    try {
        if ($action === 'update') {
            if (!$student_id || !$user_id || $name === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) || $student_no === '') {
                throw new Exception('Please complete all required fields with a valid email address.');
            }
            $conn->begin_transaction();

            $stmt = $conn->prepare('UPDATE users SET full_name=?, email=? WHERE user_id=? AND role="student"');
            $stmt->bind_param('ssi', $name, $email, $user_id);
            $stmt->execute();

            $stmt = $conn->prepare('UPDATE students SET student_no=?, department=?, batch_year=? WHERE student_id=? AND user_id=?');
            $stmt->bind_param('ssiii', $student_no, $department, $batch_year, $student_id, $user_id);
            $stmt->execute();

            $conn->commit();
            flash('Student information updated successfully.');
        } elseif ($action === 'add') {
            $password = $_POST['password'] ?? '';
            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                $student_no === '' || strlen($password) < 8) {
                throw new Exception('Enter all required details and a password of at least 8 characters.');
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $conn->begin_transaction();

            $stmt = $conn->prepare('INSERT INTO users(full_name,email,password_hash,role) VALUES(?,?,?,"student")');
            $stmt->bind_param('sss', $name, $email, $hash);
            $stmt->execute();
            $new_user_id = $conn->insert_id;

            $stmt = $conn->prepare('INSERT INTO students(user_id,student_no,department,batch_year) VALUES(?,?,?,?)');
            $stmt->bind_param('issi', $new_user_id, $student_no, $department, $batch_year);
            $stmt->execute();

            $conn->commit();
            flash('New student account created successfully.');
        } elseif ($action === 'delete') {
            if (!$user_id) {
                throw new Exception('Invalid student account.');
            }
            $stmt = $conn->prepare('DELETE FROM users WHERE user_id=? AND role="student"');
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            flash('Student account deleted. Its course registrations were also removed.');
        }
    } catch (Throwable $e) {
        try { $conn->rollback(); } catch (Throwable $ignored) {}
        if ($e instanceof mysqli_sql_exception) {
            flash('Could not save. The email address or student ID may already be in use.', 'error');
        } else {
            flash($e->getMessage(), 'error');
        }
    }

    header('Location: manage_students.php');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT st.student_id, st.user_id, st.student_no, st.department,
        st.batch_year, u.full_name, u.email
        FROM students st JOIN users u ON st.user_id=u.user_id
        WHERE st.student_id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$rows = $conn->query('SELECT st.student_id, st.user_id, st.student_no, st.department,
    st.batch_year, u.full_name, u.email
    FROM students st JOIN users u ON st.user_id=u.user_id
    ORDER BY st.student_no');

page_header('Manage Students');
?>
<div class="page-heading">
  <div><p class="eyebrow">ADMIN · STUDENT RECORDS</p><h1>Manage students</h1>
  <p class="muted">Add student accounts, search the directory and update student information.</p></div>
  <a class="text-link" href="admin_dashboard.php">← Dashboard</a>
</div>

<section class="panel" style="margin-bottom:18px">
  <h2><?= $edit ? 'Edit student information' : 'Add a new student' ?></h2>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
    <input type="hidden" name="student_id" value="<?=(int)($edit['student_id'] ?? 0)?>">
    <input type="hidden" name="user_id" value="<?=(int)($edit['user_id'] ?? 0)?>">
    <div class="form-grid">
      <label>Full name<input name="full_name" required value="<?=h($edit['full_name'] ?? '')?>"></label>
      <label>Email address<input type="email" name="email" required value="<?=h($edit['email'] ?? '')?>"></label>
      <label>Student ID / number<input name="student_no" required value="<?=h($edit['student_no'] ?? '')?>"></label>
      <label>Department<input name="department" required value="<?=h($edit['department'] ?? 'CSE')?>"></label>
      <label>Batch year<input type="number" name="batch_year" min="2000" max="2100" value="<?=h($edit['batch_year'] ?? '')?>"></label>
      <?php if (!$edit): ?>
      <label>Initial password (minimum 8 characters)<input type="password" name="password" minlength="8" required></label>
      <?php endif; ?>
    </div>
    <div style="margin-top:16px;display:flex;gap:12px;align-items:center">
      <button class="btn" type="submit"><?= $edit ? 'Update student' : 'Create student account' ?></button>
      <?php if ($edit): ?><a class="text-link" href="manage_students.php">Cancel</a><?php endif; ?>
    </div>
  </form>
</section>

<section class="panel">
  <h2>Student directory</h2>
  <label style="max-width:360px;margin-bottom:16px">Search students
    <input id="studentSearch" type="search" placeholder="Search by name, ID, email or department">
  </label>
  <div class="table-wrap">
    <table id="studentTable">
      <thead><tr><th>Student</th><th>Student ID</th><th>Department</th><th>Batch</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if ($rows->num_rows): while ($r = $rows->fetch_assoc()): ?>
        <tr>
          <td><b><?=h($r['full_name'])?></b><small><?=h($r['email'])?></small></td>
          <td><?=h($r['student_no'])?></td>
          <td><?=h($r['department'])?></td>
          <td><?=h($r['batch_year'] ?? '—')?></td>
          <td><div class="row-actions">
            <a href="manage_students.php?edit=<?=(int)$r['student_id']?>">Edit</a>
            <form method="post" onsubmit="return confirm('Delete this student account and its registrations? This cannot be undone.');">
              <input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="user_id" value="<?=(int)$r['user_id']?>">
              <button class="link danger-text" type="submit">Delete</button>
            </form>
          </div></td>
        </tr>
      <?php endwhile; else: ?>
        <tr><td colspan="5" class="empty">No student records found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<script>
document.getElementById('studentSearch').addEventListener('input', function () {
  const query = this.value.toLowerCase();
  document.querySelectorAll('#studentTable tbody tr').forEach(row => {
    row.hidden = !row.innerText.toLowerCase().includes(query);
  });
});
</script>
<?php page_footer(); ?>
