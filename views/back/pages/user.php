<?php
// Inclure la configuration et le contrôleur
require_once __DIR__ . "/../../../config.php";
require_once __DIR__ . "/../../../controllers/UserController.php";

// Créer une instance du contrôleur
$userController = new UserController(config::getConnexion());

// Récupérer tous les utilisateurs
$users = $userController->getAllUsers();

// Fonction pour générer une image de profil unique basée sur l'ID
function getUserProfileImage($userId, $userPicture) {
    if (!empty($userPicture) && $userPicture !== 'NULL') {
        return $userPicture;
    }
    
    // Images disponibles dans le dossier assets
    $availableImages = [
        'team-1.jpg', 'team-2.jpg', 'team-3.jpg', 'team-4.jpg',
        'bruce-mars.jpg', 'ivana-square.jpg', 'kal-visuals-square.jpg', 'marie.jpg',
        'ivancik.jpg', 'kal-visuals-square.jpg'
    ];
    
    // Utiliser l'ID pour sélectionner une image de manière déterministe
    $imageIndex = $userId % count($availableImages);
    return '../assets/img/' . $availableImages[$imageIndex];
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    Gestion des Utilisateurs - Cinema
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- CSS Files -->
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
  
  <!-- Styles personnalisés pour la recherche -->
  <style>
    /* Animations de recherche */
    .user-row {
      transition: all 0.3s ease;
    }
    
    .user-row.highlight {
      background-color: rgba(94, 114, 228, 0.1) !important;
      box-shadow: 0 0 10px rgba(94, 114, 228, 0.3);
    }
    
    /* Animation de l'indicateur de chargement */
    .spinner-border {
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    /* Animation des statistiques de recherche */
    .search-stats {
      transition: all 0.3s ease;
    }
    
    /* Animation du message de recherche */
    .search-animation {
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    
    /* Styles pour les résultats de recherche */
    .search-highlight {
      background-color: #fff3cd;
      padding: 2px 4px;
      border-radius: 3px;
      font-weight: bold;
    }
    
    /* Animation de transition pour le tableau */
    #usersTableBody {
      transition: opacity 0.3s ease;
    }
    
    /* Responsive pour la barre de recherche */
    @media (max-width: 768px) {
    }
  </style>
</head>

<body class="g-sidenav-show   bg-gray-100">
  <div class="min-height-300 bg-dark position-absolute w-100"></div>
  <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
              <a class="navbar-brand m-0" href="../pages/dashboard.php">
          <img src="../assets/img/logo-ct-dark.png" width="26px" height="26px" class="navbar-brand-img h-100" alt="main_logo">
          <span class="ms-1 font-weight-bold">Cinema</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link " href="../pages/dashboard.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="../pages/user.php">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
      <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
    </div>
            <span class="nav-link-text ms-1">Utilisateur</span>
          </a>
        </li>
<li class="nav-item">
  <a class="nav-link" href="../pages/event.php">
    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
      <i class="fa-solid fa-calendar-days text-dark text-sm opacity-10"></i>
    </div>
    <span class="nav-link-text ms-1">Evenement</span>
  </a>
</li>

        <li class="nav-item">
          <a class="nav-link " href="../pages/billing.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-credit-card text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Billing</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/virtual-reality.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-app text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Virtual Reality</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/rtl.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-world-2 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">RTL</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/profile.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Profile</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/sign-in.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-copy-04 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Sign In</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/sign-up.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-collection text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Sign Up</span>
          </a>
        </li>
      </ul>
    </div>
    <div class="sidenav-footer mx-3 ">
      <div class="card card-plain shadow-none" id="sidenavCard">
        <img class="w-50 mx-auto" src="../assets/img/illustrations/icon-documentation.svg" alt="sidebar_illustration">
        <div class="card-body text-center p-3 w-100 pt-0">
          <div class="docs-info">
            <h6 class="mb-0">Need help?</h6>
            <p class="text-xs font-weight-bold mb-0">Please check our docs</p>
          </div>
        </div>
      </div>
      <a href="https://www.creative-tim.com/learning-lab/bootstrap/license/argon-dashboard" target="_blank" class="btn btn-dark btn-sm w-100 mb-3">Documentation</a>
      <a class="btn btn-primary btn-sm mb-0 w-100" href="https://www.creative-tim.com/product/argon-dashboard-pro?ref=sidebarfree" type="button">Upgrade to pro</a>
    </div>
  </aside>
  <main class="main-content position-relative border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl " id="navbarBlur" data-scroll="false">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-white active" aria-current="page">Tables</li>
          </ol>
          <h6 class="font-weight-bolder text-white mb-0">Tables</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <div class="input-group">
              <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
              <input type="text" class="form-control" id="searchInput" placeholder="Type here..." onkeyup="searchUsers()">
            </div>
          </div>
          <ul class="navbar-nav  justify-content-end">
            <li class="nav-item d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white font-weight-bold px-0">
                <i class="fa fa-user me-sm-1"></i>
                <span class="d-sm-inline d-none">Sign In</span>
              </a>
            </li>
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line bg-white"></i>
                  <i class="sidenav-toggler-line bg-white"></i>
                  <i class="sidenav-toggler-line bg-white"></i>
                </div>
              </a>
            </li>
            <li class="nav-item px-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0">
                <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
              </a>
            </li>
            <li class="nav-item dropdown pe-2 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-bell cursor-pointer"></i>
              </a>
              <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="my-auto">
                        <img src="../assets/img/team-2.jpg" class="avatar avatar-sm  me-3 ">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold">New message</span> from Laur
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          13 minutes ago
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="my-auto">
                        <img src="../assets/img/small-logos/logo-spotify.svg" class="avatar avatar-sm bg-gradient-dark  me-3 ">
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold">New album</span> by Travis Scott
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          1 day
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="avatar avatar-sm bg-gradient-secondary  me-3  my-auto">
                        <svg width="12px" height="12px" viewBox="0 0 43 36" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                          <title>credit-card</title>
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-2169.000000, -745.000000)" fill="#FFFFFF" fill-rule="nonzero">
                              <g transform="translate(1716.000000, 291.000000)">
                                <g transform="translate(453.000000, 454.000000)">
                                  <path class="color-background" d="M43,10.7482083 L43,3.58333333 C43,1.60354167 41.3964583,0 39.4166667,0 L3.58333333,0 C1.60354167,0 0,1.60354167 0,3.58333333 L0,10.7482083 L43,10.7482083 Z" opacity="0.593633743"></path>
                                  <path class="color-background" d="M0,16.125 L0,32.25 C0,34.2297917 1.60354167,35.8333333 3.58333333,35.8333333 L39.4166667,35.8333333 C41.3964583,35.8333333 43,34.2297917 43,32.25 L43,16.125 L0,16.125 Z M19.7083333,26.875 L7.16666667,26.875 L7.16666667,23.2916667 L19.7083333,23.2916667 L19.7083333,26.875 Z M35.8333333,26.875 L28.6666667,26.875 L28.6666667,23.2916667 L35.8333333,23.2916667 L35.8333333,26.875 Z"></path>
                                </g>
                              </g>
                            </g>
                          </g>
                        </svg>
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          Payment successfully completed
                        </h6>
                        <p class="text-xs text-secondary mb-0">
                          <i class="fa fa-clock me-1"></i>
                          2 days
                        </p>
                      </div>
                    </div>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6>Liste des Utilisateurs</h6>
                  <p class="text-sm text-secondary mb-0">
                    Gestion des utilisateurs du système Cinema 
                    <span class="badge bg-primary ms-2" id="totalUsers"><?= $users ? count($users) : 0 ?> utilisateur(s)</span>
                  </p>
                </div>
                <div class="text-end">
                  <div class="search-stats" id="searchStats" style="display: none;">
                    <small class="text-info">
                      <i class="fas fa-search me-1"></i>
                      <span id="searchResultsCount">0</span> résultat(s) trouvé(s)
                    </small>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Debug info (à supprimer en production) -->
            <?php if (isset($users) && is_array($users)): ?>
              <div class="alert alert-info m-3">
                <strong>Debug:</strong> <?= count($users) ?> utilisateur(s) trouvé(s)
                <?php if (count($users) > 0): ?>
                  <br><small>Premier utilisateur: <?= htmlspecialchars($users[0]['nom'] ?? 'N/A') ?> (<?= htmlspecialchars($users[0]['email'] ?? 'N/A') ?>)</small>
                  <br><small>Structure: <?= htmlspecialchars(json_encode(array_keys($users[0]))) ?></small>
                <?php endif; ?>
              </div>
            <?php else: ?>
              <div class="alert alert-warning m-3">
                <strong>Debug:</strong> Aucun utilisateur récupéré ou erreur dans la requête
                <br><small>Type de \$users: <?= gettype($users) ?></small>
                <?php if (is_string($users)): ?>
                  <br><small>Valeur: <?= htmlspecialchars($users) ?></small>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <div class="card-body px-0 pt-0 pb-2">
              <!-- Indicateur de chargement -->
              <div id="searchLoading" class="text-center py-4" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Recherche en cours...</span>
                </div>
                <p class="mt-2 text-muted">Recherche en cours...</p>
              </div>
              
              <!-- Message de recherche -->
              <div id="searchMessage" class="text-center py-4" style="display: none;">
                <div class="search-animation">
                  <i class="fas fa-search fa-3x text-muted mb-3"></i>
                  <h6 class="text-muted">Aucun utilisateur trouvé</h6>
                  <p class="text-sm text-muted">Essayez de modifier vos critères de recherche</p>
                </div>
              </div>
              
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0" id="usersTable">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Utilisateur</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Informations</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Numéro</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Rôle</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date d'inscription</th>
                      <th class="text-secondary opacity-7">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="usersTableBody">
                    <?php if ($users && count($users) > 0): ?>
                      <?php foreach ($users as $user): ?>
                        <tr class="user-row" data-search="<?= strtolower(htmlspecialchars($user['nom'] . ' ' . ($user['prenom'] ?? '') . ' ' . $user['email'] . ' ' . $user['number'] . ' ' . ($user['role'] ?? ''))) ?>" data-email="<?= strtolower(htmlspecialchars($user['email'] ?? '')) ?>">
                          <td>
                            <div class="d-flex px-2 py-1">
                              <div>
                                <img src="<?= getUserProfileImage($user['id'], $user['picture']) ?>" class="avatar avatar-sm me-3" alt="user<?= $user['id'] ?>">
                              </div>
                              <div class="d-flex flex-column justify-content-center">
                                <h6 class="mb-0 text-sm"><?= htmlspecialchars($user['nom'] ?? 'N/A') ?></h6>
                                <p class="text-xs text-secondary mb-0"><?= htmlspecialchars($user['email'] ?? 'N/A') ?></p>
                              </div>
                            </div>
                          </td>
                          <td>
                            <p class="text-xs font-weight-bold mb-0"><?= htmlspecialchars($user['prenom'] ?? 'N/A') ?></p>
                            <p class="text-xs text-secondary mb-0">ID: <?= htmlspecialchars($user['id'] ?? 'N/A') ?></p>
                          </td>
                          <td class="align-middle text-center">
                            <span class="text-secondary text-xs font-weight-bold">
                              <?= htmlspecialchars($user['number'] ?? 'N/A') ?>
                            </span>
                          </td>
                          <td class="align-middle text-center text-sm">
                            <?php 
                              $role = isset($user['role']) ? $user['role'] : 'participant';
                              $roleClass = $role === 'admin' ? 'bg-gradient-danger' : 
                                          ($role === 'moderator' ? 'bg-gradient-warning' : 'bg-gradient-success');
                              $roleText = ucfirst($role);
                            ?>
                            <span class="badge badge-sm <?= $roleClass ?>"><?= $roleText ?></span>
                            
                            <?php if (isset($user['banni']) && $user['banni']): ?>
                              <br><span class="badge badge-sm bg-gradient-dark mt-1">🚫 Banni</span>
                            <?php endif; ?>
                          </td>
                          <td class="align-middle text-center">
                            <span class="text-secondary text-xs font-weight-bold">
                              <?= isset($user['created_at']) ? date('d/m/Y H:i', strtotime($user['created_at'])) : 'N/A' ?>
                            </span>
                            <?php if (isset($user['date_ban']) && $user['date_ban']): ?>
                              <br><small class="text-danger">Banni le: <?= date('d/m/Y H:i', strtotime($user['date_ban'])) ?></small>
                            <?php endif; ?>
                          </td>
                          <td class="align-middle">
                            <a href="javascript:;" class="text-secondary font-weight-bold text-xs me-3" onclick="editUser(<?= $user['id'] ?>)" data-toggle="tooltip" data-original-title="Modifier l'utilisateur">
                              <i class="fas fa-edit"></i> Modifier
                            </a>
                            
                            <?php if (isset($user['banni']) && $user['banni']): ?>
                              <a href="javascript:;" class="text-info font-weight-bold text-xs me-3" onclick="viewBanReason(<?= $user['id'] ?>)" data-toggle="tooltip" data-original-title="Voir la raison du bannissement">
                                <i class="fas fa-eye"></i> Voir la raison
                              </a>
                              <a href="javascript:;" class="text-success font-weight-bold text-xs me-3" onclick="unbanUser(<?= $user['id'] ?>)" data-toggle="tooltip" data-original-title="Débannir l'utilisateur">
                                <i class="fas fa-user-check"></i> Débannir
                              </a>
                            <?php else: ?>
                              <a href="javascript:;" class="text-warning font-weight-bold text-xs me-3" onclick="banUser(<?= $user['id'] ?>)" data-toggle="tooltip" data-original-title="Bannir l'utilisateur">
                                <i class="fas fa-user-slash"></i> Bannir
                              </a>
                            <?php endif; ?>
                            
                            <a href="javascript:;" class="text-danger font-weight-bold text-xs" onclick="deleteUser(<?= $user['id'] ?>)" data-toggle="tooltip" data-original-title="Supprimer l'utilisateur">
                              <i class="fas fa-trash"></i> Supprimer
                            </a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="6" class="text-center py-4">
                          <div class="text-secondary">
                            <i class="fas fa-users fa-2x mb-3"></i>
                            <p>Aucun utilisateur trouvé</p>
                          </div>
                        </td>
                      </tr>
                    <?php endif; ?>

                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <footer class="footer pt-3  ">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
              <div class="copyright text-center text-sm text-muted text-lg-start">
                © <script>
                  document.write(new Date().getFullYear())
                </script>,
                made with <i class="fa fa-heart"></i> by
                <a href="https://www.creative-tim.com" class="font-weight-bold" target="_blank">Creative Tim</a>
                for a better web.
              </div>
            </div>
            <div class="col-lg-6">
              <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                  <a href="https://www.creative-tim.com" class="nav-link text-muted" target="_blank">Creative Tim</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/presentation" class="nav-link text-muted" target="_blank">About Us</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/blog" class="nav-link text-muted" target="_blank">Blog</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/license" class="nav-link pe-0 text-muted" target="_blank">License</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </main>
  <div class="fixed-plugin">
<!-- رابط Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<a class="fixed-plugin-button text-dark position-fixed px-3 py-2" href="#">
<i class="fa-solid fa-gear fa-sm"></i>
</a>
    <div class="card shadow-lg">
      <div class="card-header pb-0 pt-3 ">
        <div class="float-start">
          <h5 class="mt-3 mb-0">Argon Configurator</h5>
          <p>See our dashboard options.</p>
        </div>
        <div class="float-end mt-4">
          <button class="btn btn-link text-dark p-0 fixed-plugin-close-button">
            <i class="fa fa-close"></i>
          </button>
        </div>
        <!-- End Toggle Button -->
      </div>
      <hr class="horizontal dark my-1">
      <div class="card-body pt-sm-3 pt-0 overflow-auto">
        <!-- Sidebar Backgrounds -->
        <div>
          <h6 class="mb-0">Sidebar Colors</h6>
        </div>
        <a href="javascript:void(0)" class="switch-trigger background-color">
          <div class="badge-colors my-2 text-start">
            <span class="badge filter bg-gradient-primary active" data-color="primary" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-dark" data-color="dark" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-info" data-color="info" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-success" data-color="success" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-warning" data-color="warning" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-danger" data-color="danger" onclick="sidebarColor(this)"></span>
          </div>
        </a>
        <!-- Sidenav Type -->
        <div class="mt-3">
          <h6 class="mb-0">Sidenav Type</h6>
          <p class="text-sm">Choose between 2 different sidenav types.</p>
        </div>
        <div class="d-flex">
          <button class="btn bg-gradient-primary w-100 px-3 mb-2 active me-2" data-class="bg-white" onclick="sidebarType(this)">White</button>
          <button class="btn bg-gradient-primary w-100 px-3 mb-2" data-class="bg-default" onclick="sidebarType(this)">Dark</button>
        </div>
        <p class="text-sm d-xl-none d-block mt-2">You can change the sidenav type just on desktop view.</p>
        <!-- Navbar Fixed -->
        <div class="d-flex my-3">
          <h6 class="mb-0">Navbar Fixed</h6>
          <div class="form-check form-switch ps-0 ms-auto my-auto">
            <input class="form-check-input mt-1 ms-auto" type="checkbox" id="navbarFixed" onclick="navbarFixed(this)">
          </div>
        </div>
        <hr class="horizontal dark my-sm-4">
        <div class="mt-2 mb-5 d-flex">
          <h6 class="mb-0">Light / Dark</h6>
          <div class="form-check form-switch ps-0 ms-auto my-auto">
            <input class="form-check-input mt-1 ms-auto" type="checkbox" id="dark-version" onclick="darkMode(this)">
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--   Core JS Files   -->
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>
  
  <!-- Custom JavaScript for User Management -->
  <script>
    function addNewUser() {
      // Rediriger vers la page d'inscription ou ouvrir un modal
      alert('Fonctionnalité d\'ajout d\'utilisateur à implémenter');
      // window.location.href = '../login/index.php?page=signup';
    }

    function editUser(userId) {
      // Récupérer les informations de l'utilisateur
      const userRow = event.target.closest('tr');
      const userName = userRow.querySelector('h6').textContent;
      const userEmail = userRow.querySelector('p').textContent;
      const currentRole = userRow.querySelector('.badge').textContent.toLowerCase();
      
      // Remplir le modal avec les informations actuelles
      document.getElementById('editUserName').textContent = userName;
      document.getElementById('editUserEmail').textContent = userEmail;
      document.getElementById('editUserId').value = userId;
      document.getElementById('editUserRole').value = currentRole;
      
      // Afficher le modal
      const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
      editModal.show();
    }

    function deleteUser(userId) {
      // Récupérer le nom de l'utilisateur
      const userRow = event.target.closest('tr');
      const userName = userRow.querySelector('h6').textContent;
      
      // Remplir le modal de confirmation
      document.getElementById('deleteUserName').textContent = userName;
      document.getElementById('deleteUserId').value = userId;
      
      // Afficher le modal de confirmation
      const deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
      deleteModal.show();
    }

    function confirmUpdateUser() {
      const userId = document.getElementById('editUserId').value;
      const newRole = document.getElementById('editUserRole').value;
      
      // Appel AJAX pour modifier l'utilisateur
      fetch('update_user.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          user_id: userId,
          role: newRole
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Fermer le modal d'édition
          const editModal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
          editModal.hide();
          
          // Afficher le modal de succès
          const successModal = new bootstrap.Modal(document.getElementById('updateSuccessModal'));
          successModal.show();
          
          // Recharger la page après 2 secondes
          setTimeout(() => {
            location.reload();
          }, 2000);
        } else {
          alert('Erreur lors de la modification: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la modification de l\'utilisateur');
      });
    }

    function confirmDeleteUser() {
      const userId = document.getElementById('deleteUserId').value;
      
      // Appel AJAX pour supprimer l'utilisateur
      fetch('delete_user.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          user_id: userId
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Fermer le modal de confirmation
          const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteUserModal'));
          deleteModal.hide();
          
          // Afficher le modal de succès
          const successModal = new bootstrap.Modal(document.getElementById('deleteSuccessModal'));
          successModal.show();
          
          // Recharger la page après 2 secondes
          setTimeout(() => {
            location.reload();
          }, 2000);
        } else {
          alert('Erreur lors de la suppression: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression de l\'utilisateur');
      });
    }

    function banUser(userId) {
      // Récupérer le nom de l'utilisateur
      const userRow = event.target.closest('tr');
      const userName = userRow.querySelector('h6').textContent;
      
      // Remplir le modal de bannissement
      document.getElementById('banUserName').textContent = userName;
      document.getElementById('banUserId').value = userId;
      document.getElementById('banRaison').value = '';
      
      // Afficher le modal de bannissement
      const banModal = new bootstrap.Modal(document.getElementById('banUserModal'));
      banModal.show();
    }

    function unbanUser(userId) {
      // Récupérer le nom de l'utilisateur
      const userRow = event.target.closest('tr');
      const userName = userRow.querySelector('h6').textContent;
      
      // Remplir le modal de débannissement
      document.getElementById('unbanUserName').textContent = userName;
      document.getElementById('unbanUserId').value = userId;
      
      // Afficher le modal de débannissement
      const unbanModal = new bootstrap.Modal(document.getElementById('unbanUserModal'));
      unbanModal.show();
    }

    function confirmBanUser() {
      const userId = document.getElementById('banUserId').value;
      const raison = document.getElementById('banRaison').value.trim();
      
      if (raison.length < 5) {
        alert('La raison du bannissement doit contenir au moins 5 caractères');
        return;
      }
      
      // Appel AJAX pour bannir l'utilisateur
      fetch('ban_user.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          user_id: userId,
          raison: raison
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Fermer le modal de bannissement
          const banModal = bootstrap.Modal.getInstance(document.getElementById('banUserModal'));
          banModal.hide();
          
          // Afficher le modal de succès
          const successModal = new bootstrap.Modal(document.getElementById('banSuccessModal'));
          successModal.show();
          
          // Recharger la page après 2 secondes
          setTimeout(() => {
            location.reload();
          }, 2000);
        } else {
          alert('Erreur lors du bannissement: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors du bannissement de l\'utilisateur');
      });
    }

    function confirmUnbanUser() {
      const userId = document.getElementById('unbanUserId').value;
      
      // Appel AJAX pour débannir l'utilisateur
      fetch('unban_user.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          user_id: userId
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Fermer le modal de débannissement
          const unbanModal = bootstrap.Modal.getInstance(document.getElementById('unbanUserModal'));
          unbanModal.hide();
          
          // Afficher le modal de succès
          const successModal = new bootstrap.Modal(document.getElementById('unbanSuccessModal'));
          successModal.show();
          
          // Recharger la page après 2 secondes
          setTimeout(() => {
            location.reload();
          }, 2000);
        } else {
          alert('Erreur lors du débannissement: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors du débannissement de l\'utilisateur');
      });
    }

    function viewBanReason(userId) {
      // Récupérer les informations de l'utilisateur depuis la ligne du tableau
      const userRow = event.target.closest('tr');
      const userName = userRow.querySelector('h6').textContent;
      
      // Récupérer la raison du bannissement via AJAX
      fetch('get_ban_reason.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          user_id: userId
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Remplir le modal avec les informations
          document.getElementById('viewBanUserName').textContent = userName;
          document.getElementById('banReasonText').textContent = data.raison_ban || 'Aucune raison spécifiée';
          document.getElementById('banDateText').textContent = data.date_ban || 'Date non disponible';
          
          // Afficher le modal
          const viewBanReasonModal = new bootstrap.Modal(document.getElementById('viewBanReasonModal'));
          viewBanReasonModal.show();
        } else {
          alert('Erreur lors de la récupération de la raison: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la récupération de la raison du bannissement');
      });
    }

    // Auto-refresh de la page toutes les 30 secondes pour les mises à jour
    setInterval(function() {
      // Optionnel: recharger automatiquement la page
      // location.reload();
    }, 30000);

    // Variables globales pour la recherche
    let allUsers = [];
    let searchTimeout = null;
    let isSearching = false;

    // Initialiser la liste des utilisateurs au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
      initializeUsersList();
    });

    function initializeUsersList() {
      // Récupérer tous les utilisateurs de la table
      const userRows = document.querySelectorAll('.user-row');
      allUsers = Array.from(userRows).map(row => ({
        element: row,
        searchData: row.getAttribute('data-search') || '',
        visible: true
      }));
      
      console.log(`Initialisé ${allUsers.length} utilisateurs pour la recherche`);
    }

    function searchUsers() {
      const searchInput = document.getElementById('searchInput');
      const searchTermRaw = searchInput.value.trim();
      const searchTerm = searchTermRaw.toLowerCase();
      
      if (searchTimeout) {
        clearTimeout(searchTimeout);
      }
      
      searchTimeout = setTimeout(() => {
        performSearch(searchTerm);
      }, 250);
    }

    function performSearch(searchTerm) {
      if (isSearching) return;
      isSearching = true;
      showSearchLoading();
      
      setTimeout(() => {
        let results;
        const isEmailMode = searchTerm.includes('@');
        
        if (isEmailMode) {
          // Exact match on email when '@' present
          results = allUsers.map(user => {
            const email = (user.element.getAttribute('data-email') || '').toLowerCase();
            const visible = email === searchTerm && email.length > 0;
            return { ...user, visible };
          });
        } else {
          results = filterUsers(searchTerm);
        }
        
        displaySearchResults(results, searchTerm);
        isSearching = false;
        hideSearchLoading();
        
        if (searchTerm) {
          highlightSearchTerms(searchTerm);
        }
      }, 150);
    }

    function highlightSearchTerms(searchTerm) {
      const userRows = document.querySelectorAll('.user-row:not([style*="display: none"])');
      
      userRows.forEach(row => {
        // Retirer les surbrillances précédentes
        row.querySelectorAll('.search-highlight').forEach(el => {
          const parent = el.parentNode;
          parent.replaceChild(document.createTextNode(el.textContent), el);
          parent.normalize();
        });
        
        // Mettre en surbrillance les termes trouvés
        highlightTextInElement(row, searchTerm);
      });
    }

    function highlightTextInElement(element, searchTerm) {
      const walker = document.createTreeWalker(
        element,
        NodeFilter.SHOW_TEXT,
        null,
        false
      );
      
      const textNodes = [];
      let node;
      
      while (node = walker.nextNode()) {
        textNodes.push(node);
      }
      
      textNodes.forEach(textNode => {
        const text = textNode.textContent;
        const lowerText = text.toLowerCase();
        const lowerSearchTerm = searchTerm.toLowerCase();
        
        if (lowerText.includes(lowerSearchTerm)) {
          const regex = new RegExp(`(${searchTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
          const highlightedText = text.replace(regex, '<span class="search-highlight">$1</span>');
          
          if (highlightedText !== text) {
            const span = document.createElement('span');
            span.innerHTML = highlightedText;
            textNode.parentNode.replaceChild(span, textNode);
          }
        }
      });
    }

    function filterUsers(searchTerm) {
      if (!searchTerm) {
        return allUsers.map(user => ({ ...user, visible: true }));
      }
      
      const searchTerms = searchTerm.toLowerCase().split(' ').filter(term => term.length > 0);
      
      return allUsers.map(user => {
        const searchData = user.searchData.toLowerCase();
        const visible = searchTerms.every(term => searchData.includes(term));
        
        return {
          ...user,
          visible: visible
        };
      });
    }

    function displaySearchResults(results, searchTerm) {
      const tableBody = document.getElementById('usersTableBody');
      const searchStats = document.getElementById('searchStats');
      const searchMessage = document.getElementById('searchMessage');
      const totalUsers = document.getElementById('totalUsers');
      
      let visibleCount = 0;
      
      // Animer l'affichage/masquage des lignes
      results.forEach((user, index) => {
        const row = user.element;
        
        if (user.visible) {
          visibleCount++;
          showUserRow(row, index);
        } else {
          hideUserRow(row);
        }
      });
      
      // Mettre à jour les statistiques
      updateSearchStats(visibleCount, searchTerm);
      
      // Afficher le message si aucun résultat
      if (visibleCount === 0 && searchTerm) {
        showNoResultsMessage();
      } else {
        hideNoResultsMessage();
      }
      
      // Mettre à jour le compteur total
      totalUsers.textContent = `${visibleCount} utilisateur(s)`;
    }

    function showUserRow(row, index) {
      // If already visible, do nothing
      if (row.style.display !== 'none' && row.style.opacity === '1') return;
      
      row.style.display = '';
      row.style.opacity = '0';
      row.style.transform = 'translateY(12px)';
      
      setTimeout(() => {
        row.style.transition = 'all 220ms ease';
        row.style.opacity = '1';
        row.style.transform = 'translateY(0)';
      }, index * 40);
    }

    function hideUserRow(row) {
      if (row.style.display === 'none') return;
      row.style.transition = 'all 200ms ease';
      row.style.opacity = '0';
      row.style.transform = 'translateY(-10px)';
      
      setTimeout(() => {
        row.style.display = 'none';
      }, 200);
    }

    function updateSearchStats(visibleCount, searchTerm) {
      const searchStats = document.getElementById('searchStats');
      const searchResultsCount = document.getElementById('searchResultsCount');
      
      if (searchTerm) {
        searchResultsCount.textContent = visibleCount;
        searchStats.style.display = 'block';
        
        // Animation d'apparition des stats
        searchStats.style.opacity = '0';
        searchStats.style.transform = 'scale(0.9)';
        
        setTimeout(() => {
          searchStats.style.transition = 'all 0.3s ease';
          searchStats.style.opacity = '1';
          searchStats.style.transform = 'scale(1)';
        }, 100);
      } else {
        searchStats.style.display = 'none';
      }
    }

    function showSearchLoading() {
      const loading = document.getElementById('searchLoading');
      loading.style.display = 'block';
      loading.style.opacity = '0';
      
      setTimeout(() => {
        loading.style.transition = 'opacity 0.3s ease';
        loading.style.opacity = '1';
      }, 100);
    }

    function hideSearchLoading() {
      const loading = document.getElementById('searchLoading');
      loading.style.transition = 'opacity 0.3s ease';
      loading.style.opacity = '0';
      
      setTimeout(() => {
        loading.style.display = 'none';
      }, 300);
    }

    function showNoResultsMessage() {
      const message = document.getElementById('searchMessage');
      message.style.display = 'block';
      message.style.opacity = '0';
      message.style.transform = 'scale(0.9)';
      
      setTimeout(() => {
        message.style.transition = 'all 0.3s ease';
        message.style.opacity = '1';
        message.style.transform = 'scale(1)';
      }, 100);
    }

    function hideNoResultsMessage() {
      const message = document.getElementById('searchMessage');
      message.style.transition = 'all 0.3s ease';
      message.style.opacity = '0';
      message.style.transform = 'scale(0.9)';
      
      setTimeout(() => {
        message.style.display = 'none';
      }, 300);
    }

    function clearSearch() {
      const searchInput = document.getElementById('searchInput');
      searchInput.value = '';
      searchInput.focus();
      
      // Réinitialiser l'affichage
      performSearch('');
      
      // Animation de réinitialisation
      const tableBody = document.getElementById('usersTableBody');
      tableBody.style.opacity = '0.7';
      
      setTimeout(() => {
        tableBody.style.transition = 'opacity 0.3s ease';
        tableBody.style.opacity = '1';
      }, 100);
    }
  </script>

  <!-- Modal d'édition d'utilisateur -->
  <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">
            <i class="fas fa-edit me-2"></i>Modifier l'utilisateur
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="editUserForm">
            <input type="hidden" id="editUserId" name="user_id">
            
            <div class="mb-3">
              <label class="form-label text-sm font-weight-bold">Nom de l'utilisateur</label>
              <div class="form-control-plaintext" id="editUserName"></div>
            </div>
            
            <div class="mb-3">
              <label class="form-label text-sm font-weight-bold">Email</label>
              <div class="form-control-plaintext" id="editUserEmail"></div>
            </div>
            
            <div class="mb-3">
              <label for="editUserRole" class="form-label text-sm font-weight-bold">Rôle</label>
              <select class="form-select" id="editUserRole" name="role" required>
                <option value="participant">Participant</option>
                <option value="moderator">Modérateur</option>
                <option value="admin">Administrateur</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>Annuler
          </button>
          <button type="button" class="btn btn-primary" onclick="confirmUpdateUser()">
            <i class="fas fa-save me-1"></i>Enregistrer
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de confirmation de suppression -->
  <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">
            <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <div class="mb-3">
            <i class="fas fa-user-times fa-3x text-danger mb-3"></i>
          </div>
          <p class="mb-0">Êtes-vous sûr de vouloir supprimer l'utilisateur <strong id="deleteUserName"></strong> ?</p>
          <p class="text-sm text-muted mt-2">Cette action est irréversible et supprimera définitivement l'utilisateur du système.</p>
          <input type="hidden" id="deleteUserId" name="user_id">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>Annuler
          </button>
          <button type="button" class="btn btn-danger" onclick="confirmDeleteUser()">
            <i class="fas fa-trash me-1"></i>Supprimer définitivement
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de succès - Modification -->
  <div class="modal fade" id="updateSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">
            <i class="fas fa-check-circle me-2"></i>Succès
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <div class="mb-3">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
          </div>
          <p class="mb-0">✅ L'utilisateur a été modifié avec succès !</p>
          <p class="text-sm text-muted mt-2">La page va se recharger automatiquement...</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success" data-bs-dismiss="modal">Fermer</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de succès - Suppression -->
  <div class="modal fade" id="deleteSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">
            <i class="fas fa-check-circle me-2"></i>Succès
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <div class="mb-3">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
          </div>
          <p class="mb-0">✅ L'utilisateur a été supprimé avec succès !</p>
          <p class="text-sm text-muted mt-2">La page va se recharger automatiquement...</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success" data-bs-dismiss="modal">Fermer</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de bannissement -->
  <div class="modal fade" id="banUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">
            <i class="fas fa-user-slash me-2"></i>Bannir l'utilisateur
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="banUserForm">
            <input type="hidden" id="banUserId" name="user_id">
            <div class="mb-3">
              <label for="banUserName" class="form-label text-sm font-weight-bold">Utilisateur à bannir</label>
              <div class="form-control-plaintext" id="banUserName"></div>
            </div>
            <div class="mb-3">
              <label for="banRaison" class="form-label text-sm font-weight-bold">Raison du bannissement</label>
              <textarea class="form-control" id="banRaison" name="raison" rows="3" required></textarea>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>Annuler
          </button>
          <button type="button" class="btn btn-danger" onclick="confirmBanUser()">
            <i class="fas fa-user-slash me-1"></i>Bannir
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de débannissement -->
  <div class="modal fade" id="unbanUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">
            <i class="fas fa-user-check me-2"></i>Débannir l'utilisateur
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <div class="mb-3">
            <i class="fas fa-user-check fa-3x text-success mb-3"></i>
          </div>
          <p class="mb-0">Êtes-vous sûr de vouloir débannir l'utilisateur <strong id="unbanUserName"></strong> ?</p>
          <p class="text-sm text-muted mt-2">Cette action est irréversible et permettra à l'utilisateur de se reconnecter.</p>
          <input type="hidden" id="unbanUserId" name="user_id">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>Annuler
          </button>
          <button type="button" class="btn btn-success" onclick="confirmUnbanUser()">
            <i class="fas fa-user-check me-1"></i>Débannir
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de succès - Bannissement -->
  <div class="modal fade" id="banSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">
            <i class="fas fa-check-circle me-2"></i>Succès
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <div class="mb-3">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
          </div>
          <p class="mb-0">✅ L'utilisateur a été banni avec succès !</p>
          <p class="text-sm text-muted mt-2">La page va se recharger automatiquement...</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success" data-bs-dismiss="modal">Fermer</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de succès - Débannissement -->
  <div class="modal fade" id="unbanSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">
            <i class="fas fa-check-circle me-2"></i>Succès
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <div class="mb-3">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
          </div>
          <p class="mb-0">✅ L'utilisateur a été débanni avec succès !</p>
          <p class="text-sm text-muted mt-2">La page va se recharger automatiquement...</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success" data-bs-dismiss="modal">Fermer</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal pour afficher la raison du bannissement -->
  <div class="modal fade" id="viewBanReasonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 12px;">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title">
            <i class="fas fa-info-circle me-2"></i>Détails du bannissement
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label text-sm font-weight-bold">Utilisateur banni</label>
            <div class="form-control-plaintext" id="viewBanUserName"></div>
          </div>
          
          <div class="mb-3">
            <label class="form-label text-sm font-weight-bold">Date du bannissement</label>
            <div class="form-control-plaintext" id="banDateText"></div>
          </div>
          
          <div class="mb-3">
            <label class="form-label text-sm font-weight-bold">Raison du bannissement</label>
            <div class="form-control-plaintext" id="banReasonText" style="font-size: 1rem; font-weight: bold; color: #dc3545;"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-info" data-bs-dismiss="modal">
            <i class="fas fa-check me-1"></i>Compris
          </button>
        </div>
      </div>
    </div>
  </div>
</body>

</html>