<?php
require_once 'config.php'; require_role('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_csrf(); $action=$_POST['action']??''; $id=(int)($_POST['course_id']??0);
 try {
  if($action==='delete'){ $s=$conn->prepare('DELETE FROM courses WHERE course_id=?'); $s->bind_param('i',$id); $s->execute(); flash('Course deleted.'); }
  else { $code=strtoupper(trim($_POST['course_code']??'')); $title=trim($_POST['course_title']??''); $credit=(float)($_POST['credit']??0); $dept=trim($_POST['department']??'CSE');
   if(!preg_match('/^[A-Z0-9-]{2,20}$/',$code)||$title===''||$credit<=0||$credit>6) throw new Exception('Please provide valid course details.');
   if($action==='update'){ $s=$conn->prepare('UPDATE courses SET course_code=?,course_title=?,credit=?,department=? WHERE course_id=?'); $s->bind_param('ssdsi',$code,$title,$credit,$dept,$id); }
   else { $s=$conn->prepare('INSERT INTO courses(course_code,course_title,credit,department) VALUES(?,?,?,?)'); $s->bind_param('ssds',$code,$title,$credit,$dept); }
   $s->execute(); flash('Course saved.');
  }
 }catch(Throwable $e){ flash($e instanceof mysqli_sql_exception?'Could not save. The course code may already exist or be in use.':$e->getMessage(),'error'); }
 header('Location: manage_courses.php'); exit;
}
$edit=null; if(isset($_GET['edit'])){$s=$conn->prepare('SELECT * FROM courses WHERE course_id=?');$id=(int)$_GET['edit'];$s->bind_param('i',$id);$s->execute();$edit=$s->get_result()->fetch_assoc();}
$rows=$conn->query('SELECT * FROM courses ORDER BY course_code'); page_header('Manage Courses');
?>
<div class="page-heading"><div><p class="eyebrow">ADMIN · CATALOG</p><h1>Manage courses</h1></div><a class="text-link" href="admin_dashboard.php">← Dashboard</a></div>
<div class="two-col"><section class="panel"><h2><?=$edit?'Edit course':'Add course'?></h2><form method="post"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="<?=$edit?'update':'add'?>"><input type="hidden" name="course_id" value="<?=(int)($edit['course_id']??0)?>">
<label>Course code<input name="course_code" required maxlength="20" value="<?=h($edit['course_code']??'')?>"></label><label>Course title<input name="course_title" required value="<?=h($edit['course_title']??'')?>"></label><label>Credit<input type="number" name="credit" min="0.5" max="6" step="0.5" required value="<?=h($edit['credit']??'3')?>"></label><label>Department<input name="department" value="<?=h($edit['department']??'CSE')?>"></label><button class="btn" type="submit">Save course</button></form></section>
<section class="panel"><h2>Course catalog</h2><div class="compact-list"><?php while($r=$rows->fetch_assoc()): ?><div class="list-row"><div><b><?=h($r['course_code'])?></b><small><?=h($r['course_title'])?> · <?=h($r['credit'])?> credits</small></div><div class="row-actions"><a href="?edit=<?=(int)$r['course_id']?>">Edit</a><form method="post" onsubmit="return confirm('Delete this course?');"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="course_id" value="<?=(int)$r['course_id']?>"><button class="link danger-text">Delete</button></form></div></div><?php endwhile; ?></div></section></div>
<?php page_footer(); ?>
