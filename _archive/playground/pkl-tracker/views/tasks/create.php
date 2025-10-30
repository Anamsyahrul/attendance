<div class="card">
   <div class="card-header"><h3 class="card-title">Buat Task</h3></div>
   <div class="card-body">
     <form method="post" action="?route=task.store">
       <?php csrf_field(); ?>
       <div class="form-group">
         <label>Project</label>
         <select name="project_id" class="form-control" required>
           <?php foreach($projects as $p): ?>
             <option value="<?=$p['id']?>"><?=$p['name']?></option>
           <?php endforeach; ?>
         </select>
       </div>
       <div class="form-group"><label>Judul</label><input name="title" class="form-control" required></div>
       <div class="form-group"><label>Deskripsi</label><textarea name="description" class="form-control"></textarea></div>
       <div class="form-group"><label>Assign ke</label>
         <select name="assignee_id" class="form-control">
           <option value="">-- pilih --</option>
           <?php foreach($users as $u): ?>
             <option value="<?=$u['id']?>"><?=$u['name']?></option>
           <?php endforeach; ?>
         </select>
       </div>
       <div class="form-group"><label>Prioritas</label>
         <select name="priority" class="form-control">
           <option>low</option><option selected>med</option><option>high</option>
         </select></div>
       <div class="form-group"><label>Due Date</label><input type="date" name="due_date" class="form-control"></div>
       <button class="btn btn-primary">Simpan</button>
     </form>
   </div>
 </div>