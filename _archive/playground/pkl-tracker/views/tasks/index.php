<div class="card">
   <div class="card-header d-flex justify-content-between align-items-center">
     <h3 class="card-title">Daftar Tugas</h3>
     <a href="?route=task.create" class="btn btn-primary btn-sm">+ Task</a>
   </div>
   <div class="card-body">
     <table class="table table-bordered" data-dt>
       <thead><tr><th>Project</th><th>Title</th><th>Priority</th><th>Status</th><th>Due</th></tr></thead>
       <tbody>
         <?php foreach($rows as $r): ?>
           <tr>
             <td><?=htmlspecialchars($r['project_name'])?></td>
             <td><?=htmlspecialchars($r['title'])?></td>
             <td><?=htmlspecialchars($r['priority'])?></td>
             <td><?=htmlspecialchars($r['status'])?></td>
             <td><?=htmlspecialchars($r['due_date'])?></td>
           </tr>
         <?php endforeach; ?>
       </tbody>
     </table>
   </div>
 </div>