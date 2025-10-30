<!doctype html><html lang="id"><head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
 <title>Login - PKL Tracker</title>
 <link rel="stylesheet" href="assets/adminlte/css/adminlte.min.css">
 </head><body class="login-page">
 <div class="login-box">
   <div class="login-logo"><b>PKL</b>Tracker</div>
   <div class="card"><div class="card-body login-card-body">
     <?php if (!empty($error)): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
     <form method="post" action="?route=login">
       <?php csrf_field(); ?>
       <div class="input-group mb-3"><input name="email" class="form-control" placeholder="Email" required></div>
       <div class="input-group mb-3"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
       <div class="row"><div class="col-12"><button class="btn btn-primary btn-block">Masuk</button></div></div>
     </form>
   </div></div>
 </div>
 </body></html>