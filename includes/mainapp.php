
<?php 
$nmerr = null;
$prerr = null;
$emerr = null;
require './config/database.php';
$stmt = $conection->query("select id , nom, pernom,email from apprenants;")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){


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
 $stmcre=$conection->prepare('insert into apprenants (nom,pernom,email) values (? ,? ,?); ');
 $stmcre->execute([$name,$prenom,$email]);
header('location: sucsses.php');
 exit;


 
 }
 


}

?>


<main class="flex-1 p-6 max-w-7xl w-full mx-auto flex flex-col gap-6">
  <!-- Barre d'outils : Recherche + Ajouter un apprenant -->
  <section class="flex flex-wrap items-center justify-between gap-4">
    <div class="relative flex items-center w-full sm:w-80">
      <span aria-hidden="true" class="absolute left-3.5 text-slate-600 pointer-events-none flex items-center">
        <i data-lucide="search" class="w-4 h-4"></i>
      </span>
      <input id="learner-search" type="search" placeholder="Rechercher par nom..." aria-label="Rechercher par nom" class="w-full pl-10 pr-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
    </div>

    <a href="#add-learner-card" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition-colors duration-150 ease-out shadow-sm">
      <i data-lucide="user-plus" class="w-4 h-4" aria-hidden="true"></i>
      <span class="text-sm font-medium">Ajouter un apprenant</span>
    </a>
  </section>

  <!-- Tableau des apprenants -->
  <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-slate-100 border-b border-slate-200">
        <tr>
          <th scope="col" class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-slate-600">ID</th>
          <th scope="col" class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-slate-600">Nom complet</th>
          <th scope="col" class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-slate-600">Email</th>
          <th scope="col" class="px-6 py-3.5 text-right text-xs font-medium uppercase tracking-wider text-slate-600">Actions</th>
        </tr>
      </thead>
      <tbody id="learners-tbody" class="divide-y divide-slate-200 overflow-auto max-h-150">
        <?php  foreach($stmt as $app):?>
        <tr data-name="camille dupont" class="hover:bg-slate-50">
          <td class="px-6 py-4 text-sm text-slate-600 tabular-nums">#<?= $app['id'] ?></td>
          <td class="px-6 py-4 text-sm font-semibold text-slate-900"><?= $app['nom'] .' '.$app['pernom']?></td>
          <td class="px-6 py-4 text-sm text-slate-600"><?= $app['email'] ?></td>
          <td class="px-6 py-4 text-right">
            <div class="inline-flex items-center gap-1">
              <form method="get"  action="../editeapp.php"><button type="submit" aria-label="Modifier" class="p-2 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 cursor-pointer">
                <input type="hidden" name="id" value=<?= $app['id'] ?>/>
                 <i  type='submit' data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
              </button></form>
             
             
              <form action="../deleteapp.php"  method="POST"> <button type='submit'  aria-label="Supprimer" class="p-2 rounded-lg text-slate-600 hover:text-red-600 hover:bg-red-100 cursor-pointer">
            <input type="hidden" name="id" value=<?= $app['id'] ?>/>
              <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
              </button></form>
            </div>
          </td>
        </tr>
        <?php  endforeach ?>
        
      </tbody>
    </table>
  </section>


    <!-- Formulaire Ajouter -->
    <article id="add-learner-card" class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
      <header class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-900">Ajouter un apprenant</h2>
      </header>
      <form class="p-6 flex flex-col gap-4" method="post">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-900">Nom</span>
            <input type="text" value="" name="nom" placeholder="Ex : Garnier" aria-invalid="true" class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
            <span role="alert" class="text-xs text-red-600 flex items-center gap-1">
              
              <span><?= $nmerr??'' ?></span>
            </span>
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="text-sm font-medium text-slate-900">Prénom</span>
            <input type="text" value="" name="prenom" class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
            <span role="alert" class="text-xs text-red-600 flex items-center gap-1">
         
            <span><?= $prerr??'' ?></span>
          </span>
        </label>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="text-sm font-medium text-slate-900">Email</span>
          <input type="email" value="" aria-invalid="true" name="email" class="w-full px-3.5 py-2 rounded-lg bg-white border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">
          <span role="alert" class="text-xs text-red-600 flex items-center gap-1">
         
            <span><?= $emerr??'' ?></span>
          </span>
        </label>

        <footer class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
          <button type="reset" class="px-4 py-2 rounded-lg bg-white text-slate-900 border border-slate-200 hover:bg-slate-50 text-sm font-medium cursor-pointer">
            Annuler
          </button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-sm font-medium cursor-pointer">
            Enregistrer
          </button>
        </footer>
      </form>
    </article>


</main>
