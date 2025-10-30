<section class="content">
   <div class="container-fluid">
     <div class="row">
       <div class="col-lg-3 col-6"><div class="small-box bg-info"><div class="inner"><h3><?=$users?></h3><p>Users</p></div></div></div>
       <div class="col-lg-3 col-6"><div class="small-box bg-success"><div class="inner"><h3><?=$projects?></h3><p>Active Projects</p></div></div></div>
       <div class="col-lg-3 col-6"><div class="small-box bg-warning"><div class="inner"><h3><?=$tasksTodo?></h3><p>Todo Tasks</p></div></div></div>
       <div class="col-lg-3 col-6"><div class="small-box bg-danger"><div class="inner"><h3><?=$hoursMonth?></h3><p>Hours (This Month)</p></div></div></div>
     </div>
     <div class="card"><div class="card-body">
       <canvas id="chartHours"></canvas>
     </div></div>
   </div>
 </section>
 <script> fetch('api-hours.php').then(r=>r.json()).then(d=>{
   new Chart(document.getElementById('chartHours'), {type:'line', data:{labels:d.labels, datasets:[{label:'Jam', data:d.data}]}});
 }); </script>