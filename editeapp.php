


<?php 
require './config/database.php';
if($_SERVER['REQUEST_METHOD']==='GET'){
$id = (int)$_GET['id'];
$stmt=$conection->prepare('select id,nom,pernom,email from apprenants where id = ?;');
$stmt->execute([$id]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);
var_dump($app);
}
elseif($_SERVER['REQUEST_METHOD']==='POST'){
$id =(int)$_POST['id'];
$nmerr = null;
$prerr = null;
$emerr = null;
$name=$_POST['nom'];
$email = $_POST['email'];
$prenom = $_POST['prenom'];
if(strlen($name??'')<3){
    $nmerr='nom invalide ';
}elseif(strlen($prenom??'')<3){
    $prerr='prenom invalide';
}elseif(strlen($email??'')<7){
    $emerr='etrer une email valide';
 }else{
$nmerr=null;
 $prerr=null;
 $emerr=null;
 $stmcre=$conection->prepare('update  apprenants set nom=?, pernom=? ,email=? where id =? ; ');
 $stmcre->execute([$name,$prenom,$email,$id]);
header('location: sucsses.php');
 exit;


}
}


?>
<?php require './includes/head.php' ?>
 <body class="bg-background text-on-background font-body antialiased">

    <div class="min-h-screen flex bg-background">

        <?php require 'includes/aside.php'; ?>

        <div class="flex-1 flex flex-col min-w-0">

            <?php require 'includes/header.php'; ?>

            <article id="add-learner-card" class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
      <header class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-900">modifier  un apprenant</h2>
      </header>
      <form class="p-6 flex flex-col gap-4" method="POST">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-900">Nom</span>
            <input type="text" value=<?= $app['nom'] ?> name="nom" placeholder="Ex : Garnier" aria-invalid="true" class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
            <span role="alert" class="text-xs text-red-600 flex items-center gap-1">
              
              <span><?= $nmerr??'' ?></span>
            </span>
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-900">Prénom</span>
            <input type="text" value=<?= $app['pernom'] ?> name="prenom" class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
            <span role="alert" class="text-xs text-red-600 flex items-center gap-1">
         
            <span><?= $prerr??'' ?></span>
          </span>
        </label>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="text-sm font-medium text-slate-900">Email</span>
          <input type="email" value=<?= $app['email'] ?> aria-invalid="true" name="email" class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
          <span role="alert" class="text-xs text-red-600 flex items-center gap-1">
         
            <span><?= $emerr??'' ?></span>
          </span>
        </label>

         <input type="hidden" name="id" value=<?= $app['id'] ?>>
        <footer class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
          <button type="reset" class="px-4 py-2 rounded-lg bg-white text-slate-900 border border-slate-200 hover:bg-slate-50 text-sm font-medium cursor-pointer">
            Annuler
          </button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-sm font-medium cursor-pointer">
            modifier 
          </button>
        </footer>
      </form>
    </article>


        </div>

    </div>
    <?php require 'includes/footer.php'; ?>

</body>
</html>





















