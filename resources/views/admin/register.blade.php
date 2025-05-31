<x-app-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>

    <link rel="stylesheet" href="{{url('assets/css/bootstrap.css')}}">

    <link rel="stylesheet" href="{{url('assets/vendors/chartjs/Chart.min.css')}}">

    <link rel="stylesheet" href="{{url('assets/vendors/perfect-scrollbar/perfect-scrollbar.css')}}">
    <link rel="stylesheet" href="{{url('assets/css/app.css')}}">
    <link rel="shortcut icon" href="{{url('assets/images/favicon.svg')}}" type="image/x-icon">
</head>
<body>


    <div id="app">
        <div id="sidebar" class='active'>
            <div class="sidebar-wrapper active">
    <div class="sidebar-header">
        <img src="{{url('assets/images/logo.svg')}}" alt="" srcset="">
    </div>
    <div class="sidebar-menu">
        <ul class="menu">


                <li class='sidebar-title'>Main Menu</li>



                <li class="sidebar-item active ">
                    <a href="index.html" class='sidebar-link'>
                        <i data-feather="home" width="20"></i>
                        <span>Tableau de bord</span>
                    </a>

                </li>




                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="triangle" width="20"></i>
                        <span>Formation et evaluation en ligne</span>
                    </a>

                    <ul class="submenu ">

                        <li>
                            <a href="component-alert.html">Alert</a>
                        </li>

                        <li>
                            <a href="component-badge.html">Badge</a>
                        </li>

                        <li>
                            <a href="component-breadcrumb.html">Breadcrumb</a>
                        </li>

                        <li>
                            <a href="component-buttons.html">Buttons</a>
                        </li>

                        <li>
                            <a href="component-card.html">Card</a>
                        </li>

                        <li>
                            <a href="component-carousel.html">Carousel</a>
                        </li>

                        <li>
                            <a href="component-dropdowns.html">Dropdowns</a>
                        </li>

                        <li>
                            <a href="component-list-group.html">List Group</a>
                        </li>

                        <li>
                            <a href="component-modal.html">Modal</a>
                        </li>

                        <li>
                            <a href="component-navs.html">Navs</a>
                        </li>

                        <li>
                            <a href="component-pagination.html">Pagination</a>
                        </li>

                        <li>
                            <a href="component-progress.html">Progress</a>
                        </li>

                        <li>
                            <a href="component-spinners.html">Spinners</a>
                        </li>

                        <li>
                            <a href="component-tooltips.html">Tooltips</a>
                        </li>

                    </ul>

                </li>




                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="briefcase" width="20"></i>
                        <span>Lecture de procédure en ligne</span>
                    </a>

                    <ul class="submenu ">

                        <li>
                            <a href="component-extra-avatar.html">Avatar</a>
                        </li>

                        <li>
                            <a href="component-extra-divider.html">Divider</a>
                        </li>

                    </ul>

                </li>




                <li class='sidebar-title'>Forms &amp; Tables</li>



                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="file-text" width="20"></i>
                        <span>Form Elements</span>
                    </a>

                    <ul class="submenu ">

                        <li>
                            <a href="form-element-input.html">Input</a>
                        </li>

                        <li>
                            <a href="form-element-input-group.html">Input Group</a>
                        </li>

                        <li>
                            <a href="form-element-select.html">Select</a>
                        </li>

                        <li>
                            <a href="form-element-radio.html">Radio</a>
                        </li>

                        <li>
                            <a href="form-element-checkbox.html">Checkbox</a>
                        </li>

                        <li>
                            <a href="form-element-textarea.html">Textarea</a>
                        </li>

                    </ul>

                </li>




                <li class="sidebar-item  ">
                    <a href="form-layout.html" class='sidebar-link'>
                        <i data-feather="layout" width="20"></i>
                        <span>Form Layout</span>
                    </a>

                </li>




                <li class="sidebar-item  ">
                    <a href="form-editor.html" class='sidebar-link'>
                        <i data-feather="layers" width="20"></i>
                        <span>Form Editor</span>
                    </a>

                </li>




                <li class="sidebar-item  ">
                    <a href="table.html" class='sidebar-link'>
                        <i data-feather="grid" width="20"></i>
                        <span>Table</span>
                    </a>

                </li>




                <li class="sidebar-item  ">
                    <a href="table-datatable.html" class='sidebar-link'>
                        <i data-feather="file-plus" width="20"></i>
                        <span>Datatable</span>
                    </a>

                </li>




                <li class='sidebar-title'>Extra UI</li>



                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="user" width="20"></i>
                        <span>Widgets</span>
                    </a>

                    <ul class="submenu ">

                        <li>
                            <a href="ui-chatbox.html">Chatbox</a>
                        </li>

                        <li>
                            <a href="ui-pricing.html">Pricing</a>
                        </li>

                        <li>
                            <a href="ui-todolist.html">To-do List</a>
                        </li>

                    </ul>

                </li>




                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="trending-up" width="20"></i>
                        <span>Charts</span>
                    </a>

                    <ul class="submenu ">

                        <li>
                            <a href="ui-chart-chartjs.html">ChartJS</a>
                        </li>

                        <li>
                            <a href="ui-chart-apexchart.html">Apexchart</a>
                        </li>

                    </ul>

                </li>




                <li class='sidebar-title'>Pages</li>



                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="user" width="20"></i>
                        <span>Authentication</span>
                    </a>

                    <ul class="submenu ">

                        <li>
                            <a href="auth-login.html">Login</a>
                        </li>

                        <li>
                            <a href="auth-register.html">Register</a>
                        </li>

                        <li>
                            <a href="auth-forgot-password.html">Forgot Password</a>
                        </li>

                    </ul>

                </li>




                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="alert-circle" width="20"></i>
                        <span>Errors</span>
                    </a>

                    <ul class="submenu ">

                        <li>
                            <a href="error-403.html">403</a>
                        </li>

                        <li>
                            <a href="error-404.html">404</a>
                        </li>

                        <li>
                            <a href="error-500.html">500</a>
                        </li>

                    </ul>

                </li>




        </ul>
    </div>
    <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
</div>
        </div>
        <div id="main">
            <nav class="navbar navbar-header navbar-expand navbar-light">
                <a class="sidebar-toggler" href="#"><span class="navbar-toggler-icon"></span></a>
                <button class="btn navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex align-items-center navbar-light ml-auto">
                        <li class="dropdown nav-icon">
                            <a href="#" data-toggle="dropdown" class="nav-link  dropdown-toggle nav-link-lg nav-link-user">
                                <div class="d-lg-inline-block">
                                    <i data-feather="bell"></i>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-large">
                                <h6 class='py-2 px-4'>Notifications</h6>
                                <ul class="list-group rounded-none">
                                    <li class="list-group-item border-0 align-items-start">
                                        <div class="avatar bg-success mr-3">
                                            <span class="avatar-content"><i data-feather="shopping-cart"></i></span>
                                        </div>
                                        <div>
                                            <h6 class='text-bold'>New Order</h6>
                                            <p class='text-xs'>
                                                An order made by Ahmad Saugi for product Samsung Galaxy S69
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="dropdown nav-icon mr-2">
                            <a href="#" data-toggle="dropdown" class="nav-link  dropdown-toggle nav-link-lg nav-link-user">
                                <div class="d-lg-inline-block">
                                    <i data-feather="mail"></i>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#"><i data-feather="user"></i> Account</a>
                                <a class="dropdown-item active" href="#"><i data-feather="mail"></i> Messages</a>
                                <a class="dropdown-item" href="#"><i data-feather="settings"></i> Settings</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#"><i data-feather="log-out"></i> Logout</a>
                            </div>
                        </li>
                        <li class="dropdown">
                            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                <div class="avatar mr-1">
                                    <img src="assets/images/avatar/avatar-s-1.png" alt="" srcset="">
                                </div>
                                <div class="d-none d-md-block d-lg-inline-block">Hi, Saugi</div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#"><i data-feather="user"></i> Account</a>
                                <a class="dropdown-item active" href="#"><i data-feather="mail"></i> Messages</a>
                                <a class="dropdown-item" href="#"><i data-feather="settings"></i> Settings</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#"><i data-feather="log-out"></i> Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

<div class="main-content container-fluid">
    <div class="page-title">
        <h3>Tableau de bord</h3>
        <p class="text-subtitle text-muted">A good dashboard to display your statistics</p>
    </div>
<!-- Modal -->
<div class="modal fade " id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header" style="background-color:orange;">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Attention: Role Confirmation</h4>
        </div>
        <div class="modal-body">
          <p id="error">
          Attention, il s'agit du profil du responsable chez le contracteur et non des simples travailleurs.          </p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Ok</button>
        </div>
      </div>
      
    </div>
  </div>


<div class="users-form">

        <div class="row" style="margin-bottom:20px;">
        <div class="col-lg-12 text-center">
            <button type="button" id="btn-test" class="btn btn-success" name="" value="" style="margin: 5px" onClick="generate()">Générer nom d'utilisateur, mot de passe et matricule</button>        </div>
    </div>

    <div class="row">
        
        <div class="col-lg-4">
            <div class="form-group field-id_field required">
<label class="control-label" for="id_field">ID (Matricule Num)</label>
<input type="text" id="id_field" class="form-control input-lg" name="Users[id]" readonly maxlength="64" aria-required="true">

<p class="help-block help-block-error"></p>
</div><div class="form-group field-already-has-matricule">
<div class="checkbox">
<label for="already-has-matricule">
<input type="hidden" name="Users[useAutomaticMatricule]" value="0"><input type="checkbox" id="already-has-matricule" name="Users[useAutomaticMatricule]" value="1" onchange="matriculeExists(this);">
Entrer manuellement le numéro matricule
</label>
<p class="help-block help-block-error"></p>

</div>
</div>        </div>
        <div class="col-lg-4">
            <input type=hidden id=company value="DÉMO PAÉLO" />
            <input type=hidden id=matricule value="146" />
            <div class="form-group field-username_field required">
<label class="control-label" for="username_field">Nom utilisateur</label>
<input type="text" id="username_field" class="form-control input-lg" name="Users[username]" maxlength="64" aria-required="true">

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-personID_field">
<label class="control-label" for="personID_field">Personne ID</label>
<input type="text" id="personID_field" class="form-control input-lg" name="Users[personID]" maxlength="64">

<p class="help-block help-block-error"></p>
</div>        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="form-group field-fname_field">
<label class="control-label" for="fname_field">Prénom</label>
<input type="text" id="fname_field" class="form-control input-lg" name="Users[fname]" maxlength="60">

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-lname_field required">
<label class="control-label" for="lname_field">Nom de famille</label>
<input type="text" id="lname_field" class="form-control input-lg" name="Users[lname]" maxlength="60" aria-required="true">

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
                <div class="form-group field-users-sex">
<label class="control-label" for="users-sex">Sexe</label>
<select id="users-sex" class="form-control input-lg" name="Users[sex]">
<option value="">Selectionner...</option>
<option value="0">Homme</option>
<option value="1">Femme</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        
    </div>


    <div class="row">        
        <div class="col-lg-4">
            <div class="form-group field-dateofbirth_field">
<label class="control-label" for="dateofbirth_field">Date de naissance</label>
<input type="date" id="dateofbirth_field" class="form-control input-lg" name="Users[dateofbirth]">

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-place_of_birth">
<label class="control-label" for="users-place_of_birth">Lieu de naissance</label>
<select id="users-place_of_birth" class="form-control input-lg" name="Users[place_of_birth]">
<option value="">Selectionner...</option>
<option value="2">Canada - Quebec</option>
<option value="9">lieu de naissance test 27 mars malala</option>
<option value="1">Madagascar - Antananarivo</option>
<option value="11">naissance aout</option>
</select>

<p class="help-block help-block-error"></p>
</div>                    
        </div>  
        <div class="col-lg-4">
            <div class="form-group field-users-nas">
<label class="control-label" for="users-nas">NAP</label>
<input type="text" id="users-nas" class="form-control input-lg" name="Users[nas]">

<p class="help-block help-block-error"></p>
</div>        </div>
        
    </div>


    <div class="row">
        
        <div class="col-lg-4">
            <div class="form-group field-users-email">
<label class="control-label" for="users-email">e-mail d&#039;entreprise</label>
<input type="text" id="users-email" class="form-control input-lg" name="Users[email]" maxlength="50">

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-email2">
<label class="control-label" for="users-email2">e-mail personnel</label>
<input type="text" id="users-email2" class="form-control input-lg" name="Users[email2]" maxlength="50">

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-minority">
<label class="control-label" for="users-minority">Minorité visible</label>
<select id="users-minority" class="form-control input-lg" name="Users[minority]">
<option value="">Selectionner...</option>
<option value="0">Non</option>
<option value="1">Oui</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="form-group field-users-lang">
<label class="control-label" for="users-lang">Langue</label>
<select id="users-lang" class="form-control input-lg" name="Users[lang]">
<option value="">Selectionner...</option>
<option value="en">English</option>
<option value="fr">Français</option>
<option value="es">Español</option>
<option value="pt">Portugais</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-datestart">
<label class="control-label" for="users-datestart">Date de début</label>
<input type="date" id="users-datestart" class="form-control input-lg" name="Users[datestart]">

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-datestop">
<label class="control-label" for="users-datestop">Date de fin</label>
<input type="date" id="users-datestop" class="form-control input-lg" name="Users[datestop]">

<p class="help-block help-block-error"></p>
</div>        </div>
    </div>
    <br>
    <hr>
    <br>
    <div class="row">
           
        <div class="col-lg-4">
            <div class="form-group field-users-department">
<label class="control-label" for="users-department">Département</label>
<select id="users-department" class="form-control input-lg" name="Users[department]">
<option value="">Selectionner...</option>
<option value="612">Bureau/ administration</option>
<option value="455">departement test 27 mars  malala</option>
<option value="614">Direction</option>
<option value="49">Entrepôt</option>
<option value="50">Environnement</option>
<option value="51">Human Resources (HR)</option>
<option value="657">MADA</option>
<option value="659">MADA12</option>
<option value="46">Maintenance </option>
<option value="69">Maintenance  2</option>
<option value="613">Mécaniciens</option>
<option value="45">Mine</option>
<option value="611">Production</option>
<option value="44">Ressources Humaines</option>
<option value="43">Santé-Sécurité</option>
<option value="48">Services Surface</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-subdepartment">
<label class="control-label" for="users-subdepartment">Sous département</label>
<select id="users-subdepartment" class="form-control input-lg" name="Users[subdepartment]">
<option value="">Selectionner...</option>
<option value="204">administration</option>
<option value="205">aide-mécanicien</option>
<option value="206">Électromécanicien</option>
<option value="254">FANA</option>
<option value="8">Maintenance garage</option>
<option value="11">Maintenance mécanique</option>
<option value="9">Maintenance usine</option>
<option value="35">Mine development</option>
<option value="36">Mine production</option>
<option value="203">Opérateur</option>
<option value="202">Préposé à la production</option>
<option value="130">sous departementt test 27 mars malala</option>
<option value="253">TANA</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-location">
<label class="control-label" for="users-location">Lieu-Division</label>
<select id="users-location" class="form-control input-lg" name="Users[location]">
<option value="">Selectionner...</option>
<option value="26">Baie-James</option>
<option value="24">France</option>
<option value="51">lieu test 27 mars malala</option>
<option value="20">Madagascar</option>
<option value="109">Madagascar Sud</option>
<option value="21">Maurice</option>
<option value="17">Mine Éléonore</option>
<option value="25">Montréal</option>
<option value="103">Saint-Joseph-de-Kamouraska (usine de sciage)</option>
<option value="30">Usine Ste-Claire</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>     
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="form-group field-users-job_status">
<label class="control-label" for="users-job_status">Statut du travail</label>
<select id="users-job_status" class="form-control input-lg" name="Users[job_status]">
<option value="">Selectionner...</option>
<option value="1">Permanent</option>
<option value="2">Permanent temps partiel</option>
<option value="3">Temporaire temps plein</option>
<option value="4">Temporaire temps partiel</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-employer">
<label class="control-label" for="users-employer">Employeur/Contracteur</label>
<select id="users-employer" class="form-control input-lg" name="Users[employer]" oninvalid="this.setCustomValidity(&quot;An employer/contractor must be selected for a Contractor Responsible User&quot;)" oninput="this.setCustomValidity(&quot;&quot;)">
<option value="">Selectionner...</option>
<option value="32">Béton Barette</option>
<option value="43">Eldorado</option>
<option value="721">Employeur test 27 mars malala</option>
<option value="44">Galaxy Lithium (Canada) Inc</option>
<option value="29">Global Formation Inc.</option>
<option value="911">Groupe Lebel</option>
<option value="879">NOVEMBRE</option>
<option value="30">NSC Formation Développement</option>
<option value="880">ou</option>
<option value="31">PCM</option>
<option value="912">Textivor</option>
</select>

<p class="help-block help-block-error"></p>
</div>                    </div>
        <div class="col-lg-4">
            <div class="form-group field-users-sectionid">
<label class="control-label" for="users-sectionid">Section</label>
<select id="users-sectionid" class="form-control input-lg" name="Users[sectionID]">
<option value="">Selectionner...</option>
<option value="116">Droite</option>
<option value="115">Gauche</option>
<option value="73">section aout</option>
<option value="51">section test 27 mars malala</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        
    </div>
    <div class="row">
        <div class="col-lg-4">
            <div class="form-group field-users-teamid">
<label class="control-label" for="users-teamid">Equipe</label>
<select id="users-teamid" class="form-control input-lg" name="Users[teamID]">
<option value="">Selectionner...</option>
<option value="1">Equipe 1</option>
<option value="4">Equipe 2</option>
<option value="3">Equipe 3</option>
<option value="5">Equipe 5</option>
<option value="65">Équipe A</option>
<option value="64">Équipe B</option>
<option value="26">Equipe test 27 mars malala</option>
<option value="6">Team Paelo</option>
<option value="7">Team Test</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-employecategoryid">
<label class="control-label" for="users-employecategoryid">Catégories d'employées</label>
<select id="users-employecategoryid" class="form-control input-lg" name="Users[employeCategoryID]">
<option value="">Selectionner...</option>
<option value="29">categorie test 27 mars malala</option>
<option value="1">Category 1</option>
<option value="2">Category 2</option>
<option value="52">Groupe lebel test</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4">
            <div class="form-group field-users-jobid">
<label class="control-label" for="users-jobid">Poste</label>
<select id="users-jobid" class="form-control input-lg" name="Users[jobID]">
<option value="">Selectionner...</option>
<option value="2788">Administration</option>
<option value="108">Contremaitre</option>
<option value="107">Coordonnateur-trice</option>
<option value="2789">Directeur(trice)</option>
<option value="2908">Électricien</option>
<option value="113">Formateur</option>
<option value="2787">Journalier</option>
<option value="2907">Mécanicien</option>
<option value="112">Mécanicien machinerie mobile</option>
<option value="529">Opérateur</option>
<option value="110">Opérateur Usine</option>
<option value="2670">Poste Mai</option>
<option value="2519">poste test 27 mars malala</option>
<option value="109">Surintendant(e)</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
    </div>

    <div class="row">        
        <div class="col-lg-4">
            <div class="form-group field-users-status required">
<label class="control-label" for="users-status">Actif / Inactif</label>
<select id="users-status" class="form-control input-lg" name="Users[status]" aria-required="true">
<option value="">Selectionner...</option>
<option value="-1">Temporaire</option>
<option value="0">Inactif</option>
<option value="1" selected="selected">Actif</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-4"></div>
        <div class="col-lg-4">
            <div class="form-group field-users-companyid">
<label class="control-label" for="users-companyid">Société</label>
<select id="users-companyid" class="form-control input-lg" name="Users[companyID]" disabled>
<option value="">Selectionner...</option>
<option value="9">Administration</option>
<option value="47">AIREX Énergie</option>
<option value="37">Alliance Magnésium</option>
<option value="66">Alstom</option>
<option value="55">APSM</option>
<option value="24">Arcadium Lithium | Galaxy Lithium (Canada) Inc.</option>
<option value="45">Aspasie</option>
<option value="14">Axiome Génie Conseil</option>
<option value="50">Aya Gold &amp; Silver</option>
<option value="18">Béton Barrette</option>
<option value="41">Cascades</option>
<option value="56">Cepsa Chimie Bécancour Inc</option>
<option value="19" selected>DÉMO PAÉLO</option>
<option value="59">Doucet Machineries</option>
<option value="21">Eldorado Gold Québec</option>
<option value="54">Endeavour Mining</option>
<option value="58">Equinox Gold</option>
<option value="31">For Better Community</option>
<option value="52">Forage Nordik Drilling</option>
<option value="60">Giant Tire Repair</option>
<option value="20">Global Formation</option>
<option value="48">Groupe Bellemare</option>
<option value="38">Groupe Lebel - Kamouraska</option>
<option value="75">Groupe Lebel - Pohénégamook</option>
<option value="67">Groupe Mecanitec</option>
<option value="65">Groupe Minier Windfall</option>
<option value="53">IAMGOLD</option>
<option value="86">INFASCO</option>
<option value="76">LAVO</option>
<option value="51">LVL Global Inc.</option>
<option value="10">Machineries Pronovost</option>
<option value="78">MARCO Formation</option>
<option value="13">MC Industriel</option>
<option value="15">Mine Canadian Malartic et Mine Odyssey | Agnico Eagle</option>
<option value="23">Monarch Mining Corporation</option>
<option value="64">Niobec</option>
<option value="49">Nouveau Monde Graphite</option>
<option value="12">NSC-FD</option>
<option value="62">PH Tech</option>
<option value="79">Projet Minier Wasamac | Agnico Eagle</option>
<option value="22">PROMET</option>
<option value="61">QMM Rio Tinto</option>
<option value="40">Richard</option>
<option value="77">Sayona</option>
<option value="57">Sel Windsor | Mines Seleine</option>
<option value="11">Sherpa&amp;Co</option>
<option value="36">Soniplastics</option>
<option value="32">VersaProfiles</option>
<option value="68">Winsome Resources</option>
</select>

<p class="help-block help-block-error"></p>
</div><div class="form-group field-users-companyid">

<input type="hidden" id="users-companyid" class="form-control" name="Users[companyID]" value="19">

<p class="help-block help-block-error"></p>
</div>        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="form-group field-users-password required">
<label class="control-label" for="users-password">Mot de passe</label>
<input type="password" id="users-password" class="form-control input-lg" name="Users[password]" maxlength="64" autocomplete="new-password" aria-required="true">

<p class="help-block help-block-error"></p>
</div>            <input type="checkbox" id="reveal-password" name="reveal-password" value="1" style="margin-right: 10px; margin-left: 10px; margin-top: 0px; left: 100px;"><label for="reveal-password">Montrer le mot de passe</label>        </div>
        <div class="col-lg-4">
                    </div>
        <div class="col-lg-4">
            <div class="form-group field-authassignment-item_name required">
<label class="control-label" for="authassignment-item_name">Rôle</label>
<select id="authassignment-item_name" class="form-control input-lg" name="AuthAssignment[item_name]" onchange="test();" aria-required="true">
<option value="">Selectionner...</option>
<option value="Contractor responsible">Contracteur responsable</option>
<option value="Instructor">Instructeur</option>
<option value="Super Trainer">Super formateur</option>
<option value="Supervisor">Superviseur</option>
<option value="Trainee" selected>Apprenti</option>
<option value="Trainer">Formateur</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
    </div>

    <div class="row">      
        <div class="col-lg-4">
                       
        </div>  
        <div class="col-lg-4">
                    
        </div>  
        <div class="col-lg-4">
            <div class="form-group field-users-islockoutresp">
<div class="checkbox">
<label class="checkbox-label" for="users-islockoutresp">
<input type="hidden" name="Users[isLockoutResp]" value="0"><input type="checkbox" id="users-islockoutresp" name="Users[isLockoutResp]" value="1">
Responsable de la gestion de cadenassage
</label>
<p class="help-block help-block-error"></p>

</div>
</div>           
        </div>   
    </div>
    
    <div class="row">      
        <div class="col-lg-4">
            <div class="form-group field-users-isadminreq">
<div class="checkbox">
<label class="checkbox-label" for="users-isadminreq">
<input type="hidden" name="Users[isAdminreq]" value="0"><input type="checkbox" id="users-isadminreq" name="Users[isAdminreq]" value="1">
Admin of the requisition
</label>
<p class="help-block help-block-error"></p>

</div>
</div>       
        </div>  
        <div class="col-lg-4">
                  
     
        </div>  
        <div class="col-lg-4">
            <div class="form-group field-users-isprocedureresp">
<div class="checkbox">
<label class="checkbox-label" for="users-isprocedureresp">
<input type="hidden" name="Users[isProcedureResp]" value="0"><input type="checkbox" id="users-isprocedureresp" name="Users[isProcedureResp]" value="1">
Responsable de la procédure
</label>
<p class="help-block help-block-error"></p>

</div>
</div>       
        </div>   
    </div>

    <div class="row">      
        <div class="col-lg-4">
                       
        </div>  
        <div class="col-lg-4">
                    
        </div>  
        <div class="col-lg-4">
                       
        </div>   
    </div>


    <div class="row">      
        <!-- <div class="col-lg-4">
                       
        </div>   -->           

        
        <div class="col-lg-4">
                                   
        </div>   
    </div>

    <div class='row'  style='display: flex; align-items: center; justify-content: center;'>
            </div>

    <div class="row">
        <div class="form-group" style="display: flex; align-items: center; justify-content: center;">
            <a href="https://integrationrh.nsc-fd.com/" class="btn btn-info">
                <span class="glyphicon glyphicon-circle-arrow-left"></span> Retour            </a>
            &nbsp;
            <button type="submit" class="btn btn-success">Sauvegarder</button>        </div>
    </div>

    </form>
</div>
    </section>
</div>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-left">
                        <p>2024 &copy; Paelo</p>
                    </div>

                </div>
            </footer>
        </div>
    </div>
    <script src="{{url('assets/js/feather-icons/feather.min.js')}}"></script>
    <script src="{{url('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js')}}"></script>
    <script src="{{url('assets/js/app.js')}}"></script>

    <script src="{{url('assets/vendors/chartjs/Chart.min.js')}}"></script>
    <script src="{{url('assets/vendors/apexcharts/apexcharts.min.js')}}"></script>
    <script src="{{url('assets/js/pages/dashboard.js')}}"></script>

    <script src="{{url('assets/js/main.js')}}"></script>
</body>
</html>

</x-app-layout>
