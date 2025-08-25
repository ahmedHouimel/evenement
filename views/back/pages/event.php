<?php
require_once __DIR__ . '/../../../Controllers/EventController.php';

$controller = new EventController();
$events = $controller->listEvents();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    Argon Dashboard 3 by Creative Tim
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

  <!-- Mapbox CSS -->
  <link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet">
  <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
  <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css">
  <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.1/mapbox-gl-geocoder.css">
  <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.1/mapbox-gl-geocoder.min.js"></script>

  <!-- Flatpickr CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <!-- Flatpickr JS -->
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>




</head>

<body class="g-sidenav-show   bg-gray-100">
  <div class="min-height-300 bg-dark position-absolute w-100"></div>
  <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href=" https://demos.creative-tim.com/argon-dashboard/pages/dashboard.html " target="_blank">
        <img src="../assets/img/logo-ct-dark.png" width="26px" height="26px" class="navbar-brand-img h-100" alt="main_logo">
        <span class="ms-1 font-weight-bold">Creative Tim</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link " href="../pages/dashboard.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../pages/user.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>            </div>
            <span class="nav-link-text ms-1">Utilisateur</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="../pages/tables.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-calendar-grid-58 text-dark text-sm opacity-10"></i>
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

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <div class="input-group">
              <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
              <input type="text" class="form-control" placeholder="Type here...">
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
              <h6>Authors table</h6>


              <!-- Contenu des sections -->
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal">
                + Ajouter un événement
              </button>

              <style>
                #map {
                  height: 300px;
                  width: 100%;
                }
              </style>

              <!-- Modal Ajouter un événement -->
              <div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="addEventModalLabel">Ajouter un événement</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">

                      <form method="post" id="eventForm">
                        <div class="mb-3">
                          <label for="category" class="form-label">Catégorie :</label>
                          <select id="category" name="category" class="form-control" required>
                            <option value="">Sélectionnez...</option>
                            <option value="sportif">Événements sportifs</option>
                            <option value="culturel">Festivals culturels</option>
                            <option value="culinaire">Festivals culinaires</option>
                            <option value="musique">Festivals de musique</option>
                            <option value="charite">Galas de charité</option>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label for="name" class="form-label">Nom :</label>
                          <input type="text" name="name" id="name" class="form-control" required minlength="3">
                        </div>

                        <div class="mb-3">
                          <label for="description" class="form-label">Description :</label>
                          <textarea name="description" id="description" class="form-control" required maxlength="3000"></textarea>
                        </div>

                        <div class="mb-3">
                          <label for="price" class="form-label">Prix :</label>
                          <input type="number" step="0.01" name="price" id="price" class="form-control" required min="0">
                        </div>

                        <div class="mb-3">
                          <label for="duration" class="form-label">Durée (heures) :</label>
                          <input type="number" name="duration" id="duration" class="form-control" required min="1" max="8">
                        </div>

                        <div class="mb-3">
                          <label for="date" class="form-label">Date et heure :</label>
                          <input type="text" name="date" id="date" class="form-control" placeholder="Sélectionner une date et heure" required>
                        </div>

                        <script>
                          document.addEventListener("DOMContentLoaded", function() {
                            flatpickr("#date", {
                              enableTime: true, // ajoute l'heure
                              time_24hr: true, // format 24h
                              dateFormat: "Y-m-d H:i", // format MySQL compatible
                              minDate: "today",
                              locale: "fr"
                            });
                          });
                        </script>


                        <div class="mb-3">
                          <label class="form-label">Lieu :</label>
                          <div id="map" style="height: 300px;"></div>
                          <div id="geocoder" style="margin-top:10px;"></div>

                          <!-- Champ visible pour nom du lieu -->
                          <label class="form-label">Nom du lieu :</label>
                          <input type="text" id="place_name_display" class="form-control" placeholder="Nom du lieu" style="margin-top:10px;" readonly>

                          <!-- Champs cachés -->
                          <input type="hidden" name="longitude" id="longitude">
                          <input type="hidden" name="latitude" id="latitude">
                          <input type="hidden" name="place_name" id="place_name">
                        </div>

                        <!-- Mapbox -->
                        <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
                        <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v4.7.2/mapbox-gl-geocoder.min.js"></script>
                        <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" />
                        <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v4.7.2/mapbox-gl-geocoder.css" />

                        <script>
                          mapboxgl.accessToken = 'pk.eyJ1IjoiaGFvYXVzMDEiLCJhIjoiY21hOHhqcGttMWJ5NjJtczg3eGJxazM0MiJ9.lm0YeqM7TkpDT4r6_Pf6aw';

                          document.getElementById('addEventModal').addEventListener('shown.bs.modal', function() {
                            const map = new mapboxgl.Map({
                              container: 'map',
                              style: 'mapbox://styles/mapbox/streets-v12',
                              center: [10.16579, 36.81897],
                              zoom: 10
                            });

                            const marker = new mapboxgl.Marker({
                                draggable: true
                              })
                              .setLngLat([10.16579, 36.81897])
                              .addTo(map);

                            const geocoder = new MapboxGeocoder({
                              accessToken: mapboxgl.accessToken,
                              mapboxgl: mapboxgl,
                              marker: false
                            });

                            document.getElementById('geocoder').appendChild(geocoder.onAdd(map));

                            // Quand on choisit un lieu
                            geocoder.on('result', function(e) {
                              const coords = e.result.center;
                              const place = e.result.place_name;

                              marker.setLngLat(coords);
                              document.getElementById('longitude').value = coords[0];
                              document.getElementById('latitude').value = coords[1];
                              document.getElementById('place_name').value = place;
                              document.getElementById('place_name_display').value = place;
                            });

                            // Quand on bouge le marker → on cherche le nom de la nouvelle position
                            marker.on('dragend', function() {
                              const lngLat = marker.getLngLat();
                              document.getElementById('longitude').value = lngLat.lng;
                              document.getElementById('latitude').value = lngLat.lat;

                              // Reverse geocoding pour trouver le nom du lieu
                              fetch(`https://api.mapbox.com/geocoding/v5/mapbox.places/${lngLat.lng},${lngLat.lat}.json?access_token=${mapboxgl.accessToken}`)
                                .then(response => response.json())
                                .then(data => {
                                  if (data.features.length > 0) {
                                    const place = data.features[0].place_name;
                                    document.getElementById('place_name').value = place;
                                    document.getElementById('place_name_display').value = place;
                                  }
                                });
                            });

                            // Quand on modifie manuellement le champ visible → mettre à jour le champ caché
                            document.getElementById('place_name_display').addEventListener('input', function() {
                              document.getElementById('place_name').value = this.value;
                            });
                          });
                        </script>


                        <div class="mb-3">
                          <label for="imageUrl" class="form-label">URL de l'image :</label>
                          <input type="text" name="imageUrl" id="imageUrl" class="form-control" minlength="3">
                          <div style="margin-top:10px;">
                            <img id="previewImage" src="" alt="Aperçu" style="max-width:100%; display:none; border:1px solid #ccc; padding:5px;">
                          </div>
                        </div>

                        <script>
                          const imageUrlInput = document.getElementById('imageUrl');
                          const previewImage = document.getElementById('previewImage');

                          imageUrlInput.addEventListener('input', function() {
                            const url = this.value.trim();

                            if (url.length > 0) {
                              previewImage.src = url;
                              previewImage.style.display = 'block';
                            } else {
                              previewImage.style.display = 'none';
                              previewImage.src = '';
                            }
                          });

                          // Masquer l'image si le lien est invalide
                          previewImage.addEventListener('error', function() {
                            previewImage.style.display = 'none';
                          });
                        </script>


                        <div class="mb-3">
                          <label for="capacity" class="form-label">Capacité :</label>
                          <input type="number" name="capacity" id="capacity" class="form-control" required min="20" max="2000">
                        </div>

                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                      </form>

                    </div>
                  </div>
                </div>
              </div>

              <!-- Success Modal - Add -->
              <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content" style="border-radius: 12px;">
                    <div class="modal-header bg-success text-white">
                      <h5 class="modal-title">Succès</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                      <p>✅ L'événement a été ajouté avec succès !</p>
                    </div>
                    <div class="modal-footer">
                      <button id="closeSuccessBtn" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    </div>
                  </div>
                </div>
              </div>

              <script>
                document.getElementById('eventForm').addEventListener('submit', function(e) {
                  e.preventDefault(); // منع إعادة تحميل الصفحة

                  const formData = new FormData(this);

                  fetch('../../../index.php?action=addEvent', {
                      method: 'POST',
                      body: formData
                    })
                    .then(res => res.text())
                    .then(data => {
                      // نغلق مودال الإضافة
                      var addModal = bootstrap.Modal.getInstance(document.getElementById('addEventModal'));
                      addModal.hide();

                      // نوري مودال النجاح
                      var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                      successModal.show();

                      // تنظيف الفورم
                      document.getElementById('eventForm').reset();
                    })
                    .catch(err => {
                      alert("❌ Erreur lors de l'ajout de l'événement !");
                      console.error(err);
                    });
                });

                // reload page kif tnzel "Fermer"
                document.getElementById('closeSuccessBtn').addEventListener('click', function() {
                  location.reload();
                });
              </script>


            </div>












            <div class="row">
              <?php foreach ($events as $ev): ?>
                <div class="col-md-4 mb-4">
                  <div class="card shadow-lg border-radius-xl event-card h-100">

                    <!-- Image -->
                    <?php if (!empty($ev['image_url'])): ?>
                      <div class="position-relative">
                        <img src="<?= $ev['image_url'] ?>"
                          class="card-img-top border-radius-xl"
                          alt="Event Image"
                          style="height:200px; object-fit:cover;">
                        <span class="badge bg-gradient-info position-absolute top-0 start-0 m-2">
                          <?= htmlspecialchars($ev['category']) ?>
                        </span>
                      </div>
                    <?php else: ?>
                      <div class="bg-gray-100 d-flex align-items-center justify-content-center border-radius-xl" style="height:200px;">
                        <span class="text-muted">Pas d'image</span>
                      </div>
                    <?php endif; ?>

                    <!-- Body -->
                    <div class="card-body p-3">
                      <h6 class="mb-1 text-dark font-weight-bold"><?= htmlspecialchars($ev['name']) ?></h6>
                      <p class="text-xs text-secondary mb-2">📍 <?= htmlspecialchars($ev['place_name']) ?></p>
                      <p class="text-sm text-secondary mb-3" style="min-height:50px;"><?= htmlspecialchars($ev['description']) ?></p>

                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-gradient-success"><?= htmlspecialchars($ev['price']) ?> TND</span>
                        <span class="text-xs text-muted">⏱ <?= htmlspecialchars($ev['duration']) ?> heures</span>
                      </div>

                      <p class="text-xs text-muted mb-2">📅 <?= htmlspecialchars($ev['date']) ?></p>

                      <?php if ($ev['capacity'] > 0): ?>
                        <span class="badge bg-gradient-success">✔ Libre (<?= htmlspecialchars($ev['capacity']) ?> places)</span>
                      <?php else: ?>
                        <span class="badge bg-gradient-danger">❌ Complet / Réservé</span>
                      <?php endif; ?>
                    </div>

                    <!-- Footer -->
                    <div class="card-footer d-flex justify-content-between pt-0">
                      <button class="btn btn-modifier btn-sm px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#editEventModal"
                        data-id="<?= $ev['id'] ?>"
                        data-name="<?= htmlspecialchars($ev['name']) ?>"
                        data-category="<?= htmlspecialchars($ev['category']) ?>"
                        data-description="<?= htmlspecialchars($ev['description']) ?>"
                        data-price="<?= htmlspecialchars($ev['price']) ?>"
                        data-duration="<?= htmlspecialchars($ev['duration']) ?>"
                        data-date="<?= htmlspecialchars($ev['date']) ?>"
                        data-capacity="<?= htmlspecialchars($ev['capacity']) ?>"
                        data-place="<?= htmlspecialchars($ev['place_name']) ?>"
                        data-image="<?= htmlspecialchars($ev['image_url']) ?>"
                        data-latitude="<?= htmlspecialchars($ev['latitude']) ?>"
                        data-longitude="<?= htmlspecialchars($ev['longitude']) ?>">
                        <i class="fas fa-edit me-1"></i> Modifier
                      </button>


                      <a href="#"
                        class="btn btn-supprimer btn-sm px-3 deleteBtn"
                        data-id="<?= $ev['id'] ?>"
                        data-name="<?= htmlspecialchars($ev['name']) ?>"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal">
                        <i class="fas fa-trash me-1"></i> Supprimer
                      </a>
                      <script>
                        document.addEventListener("DOMContentLoaded", function() {
                          const deleteButtons = document.querySelectorAll(".deleteBtn");
                          const confirmDeleteBtn = document.getElementById("confirmDeleteBtn");
                          const deleteEventName = document.getElementById("deleteEventName");

                          deleteButtons.forEach(btn => {
                            btn.addEventListener("click", function() {
                              let eventId = this.getAttribute("data-id");
                              let eventName = this.getAttribute("data-name");

                              // Affiche le nom de l’événement dans le modal
                              deleteEventName.textContent = eventName;

                              // Change le lien du bouton "Supprimer définitivement"
                              confirmDeleteBtn.setAttribute("href", "deleteEvent.php?id=" + eventId);
                            });
                          });
                        });
                      </script>

                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>




            <!-- Modal Modifier un événement -->
            <div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header modal-header-blue">
                    <h5 class="modal-title" id="editEventModalLabel">Modifier un événement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">

                    <form id="editEventForm">
                      <input type="hidden" name="id" id="edit_id">

                      <!-- Catégorie -->
                      <div class="mb-3">
                        <label for="edit_category" class="form-label">Catégorie :</label>
                        <select id="edit_category" name="category" class="form-control" required>
                          <option value="">Sélectionnez...</option>
                          <option value="sportif">Événements sportifs</option>
                          <option value="culturel">Festivals culturels</option>
                          <option value="culinaire">Festivals culinaires</option>
                          <option value="musique">Festivals de musique</option>
                          <option value="charite">Galas de charité</option>
                        </select>
                      </div>

                      <!-- Nom -->
                      <div class="mb-3">
                        <label for="edit_name" class="form-label">Nom :</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required minlength="3">
                      </div>

                      <!-- Description -->
                      <div class="mb-3">
                        <label for="edit_description" class="form-label">Description :</label>
                        <textarea name="description" id="edit_description" class="form-control" required maxlength="3000"></textarea>
                      </div>

                      <!-- Prix -->
                      <div class="mb-3">
                        <label for="edit_price" class="form-label">Prix :</label>
                        <input type="number" step="0.01" name="price" id="edit_price" class="form-control" required min="0">
                      </div>

                      <!-- Durée -->
                      <div class="mb-3">
                        <label for="edit_duration" class="form-label">Durée (heures) :</label>
                        <input type="number" name="duration" id="edit_duration" class="form-control" required min="1" max="8">
                      </div>

                      <!-- Date -->
                      <div class="mb-3">
                        <label for="edit_date" class="form-label">Date et heure :</label>
                        <input type="text" name="date" id="edit_date" class="form-control" placeholder="Sélectionner une date et heure" required>
                      </div>

                      <script>
                        document.addEventListener("DOMContentLoaded", function() {
                          flatpickr("#edit_date", {
                            enableTime: true,
                            time_24hr: true,
                            dateFormat: "Y-m-d H:i",
                            minDate: "today",
                            locale: "fr"
                          });
                        });
                      </script>

                      <!-- Lieu avec Mapbox -->
                      <div class="mb-3">
                        <label class="form-label">Lieu :</label>
                        <div id="edit_map" style="height: 300px;"></div>
                        <div id="edit_geocoder" style="margin-top:10px;"></div>

                        <label class="form-label">Nom du lieu :</label>
                        <input type="text" id="edit_place_name_display" class="form-control" placeholder="Nom du lieu" style="margin-top:10px;" readonly>

                        <input type="hidden" name="longitude" id="edit_longitude">
                        <input type="hidden" name="latitude" id="edit_latitude">
                        <input type="hidden" name="place_name" id="edit_place_name">
                      </div>

                      <!-- Image -->
                      <div class="mb-3">
                        <label for="edit_imageUrl" class="form-label">URL de l'image :</label>
                        <input type="text" name="imageUrl" id="edit_imageUrl" class="form-control" minlength="3">
                        <div style="margin-top:10px;">
                          <img id="edit_previewImage" src="" alt="Aperçu" style="max-width:100%; display:none; border:1px solid #ccc; padding:5px;">
                        </div>
                      </div>

                      <script>
                        function setupImagePreview(inputId, previewId) {
                          const input = document.getElementById(inputId);
                          const preview = document.getElementById(previewId);

                          if (!input || !preview) return;

                          input.addEventListener('input', function() {
                            const url = this.value.trim();
                            if (url.length > 0) {
                              preview.src = url;
                              preview.style.display = 'block';
                            } else {
                              preview.style.display = 'none';
                              preview.src = '';
                            }
                          });

                          preview.addEventListener('error', function() {
                            preview.style.display = 'none';
                          });
                        }

                        setupImagePreview('edit_imageUrl', 'edit_previewImage');
                      </script>

                      <!-- Capacité -->
                      <div class="mb-3">
                        <label for="edit_capacity" class="form-label">Capacité :</label>
                        <input type="number" name="capacity" id="edit_capacity" class="form-control" required min="20" max="2000">
                      </div>

                      <!-- Bouton -->
                      <button type="submit" class="btn btn-submit-blue">Enregistrer</button>
                    </form>

                  </div>
                </div>
              </div>
            </div>

            <!-- Success Modal - Update -->
            <div class="modal fade" id="updateSuccessModal" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 12px;">
                  <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Succès</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body text-center">
                    <p>✅ L'événement a été modifié avec succès !</p>
                  </div>
                  <div class="modal-footer">
                    <button id="closeUpdateSuccessBtn" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                  </div>
                </div>
              </div>
            </div>

            <script>
              // Pré-remplir modal Modifier
              var editModal = document.getElementById('editEventModal');
              editModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;

                document.getElementById('edit_id').value = button.getAttribute('data-id');
                document.getElementById('edit_name').value = button.getAttribute('data-name');
                document.getElementById('edit_category').value = button.getAttribute('data-category');
                document.getElementById('edit_description').value = button.getAttribute('data-description');
                document.getElementById('edit_price').value = button.getAttribute('data-price');
                document.getElementById('edit_duration').value = button.getAttribute('data-duration');
                document.getElementById('edit_date').value = button.getAttribute('data-date').replace(" ", "T");
                document.getElementById('edit_capacity').value = button.getAttribute('data-capacity');
                document.getElementById('edit_place_name').value = button.getAttribute('data-place');
                document.getElementById('edit_place_name_display').value = button.getAttribute('data-place');

                document.getElementById('edit_longitude').value = button.getAttribute('data-longitude');
                document.getElementById('edit_latitude').value = button.getAttribute('data-latitude');

                let imageUrl = button.getAttribute('data-image');
                let preview = document.getElementById('edit_previewImage');
                if (imageUrl) {
                  document.getElementById('edit_imageUrl').value = imageUrl;
                  preview.src = imageUrl;
                  preview.style.display = 'block';
                } else {
                  document.getElementById('edit_imageUrl').value = "";
                  preview.src = "";
                  preview.style.display = 'none';
                }
              });

              // Preview auto image
              document.getElementById('edit_imageUrl').addEventListener('input', function() {
                let preview = document.getElementById('edit_previewImage');
                if (this.value.trim() !== "") {
                  preview.src = this.value;
                  preview.style.display = 'block';
                } else {
                  preview.src = "";
                  preview.style.display = 'none';
                }
              });

              // Initialiser Mapbox
              document.addEventListener("DOMContentLoaded", function() {
                mapboxgl.accessToken = "pk.eyJ1IjoiaGFvYXVzMDEiLCJhIjoiY21hOHhqcGttMWJ5NjJtczg3eGJxazM0MiJ9.lm0YeqM7TkpDT4r6_Pf6aw";
                var map = new mapboxgl.Map({
                  container: 'edit_map',
                  style: 'mapbox://styles/mapbox/streets-v11',
                  center: [10.1815, 36.8065],
                  zoom: 10
                });

                var marker = new mapboxgl.Marker({
                    draggable: true
                  })
                  .setLngLat([10.1815, 36.8065])
                  .addTo(map);

                function updateAddress(lng, lat) {
                  fetch(`https://api.mapbox.com/geocoding/v5/mapbox.places/${lng},${lat}.json?access_token=${mapboxgl.accessToken}`)
                    .then(res => res.json())
                    .then(data => {
                      if (data.features && data.features.length > 0) {
                        let placeName = data.features[0].place_name;
                        document.getElementById("edit_place_name").value = placeName;
                        document.getElementById("edit_place_name_display").value = placeName;
                      }
                    })
                    .catch(err => console.error(err));
                }

                marker.on('dragend', function() {
                  var lngLat = marker.getLngLat();
                  document.getElementById("edit_longitude").value = lngLat.lng;
                  document.getElementById("edit_latitude").value = lngLat.lat;
                  updateAddress(lngLat.lng, lngLat.lat);
                });

                map.on('click', function(e) {
                  marker.setLngLat(e.lngLat);
                  document.getElementById("edit_longitude").value = e.lngLat.lng;
                  document.getElementById("edit_latitude").value = e.lngLat.lat;
                  updateAddress(e.lngLat.lng, e.lngLat.lat);
                });

                var geocoder = new MapboxGeocoder({
                  accessToken: mapboxgl.accessToken,
                  mapboxgl: mapboxgl
                });

                document.getElementById('edit_geocoder').appendChild(geocoder.onAdd(map));

                geocoder.on('result', function(e) {
                  var coords = e.result.center;
                  marker.setLngLat(coords);
                  document.getElementById("edit_longitude").value = coords[0];
                  document.getElementById("edit_latitude").value = coords[1];
                  document.getElementById("edit_place_name").value = e.result.place_name;
                  document.getElementById("edit_place_name_display").value = e.result.place_name;
                });
              });

              // Submit update
              document.getElementById('editEventForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                fetch('../../../index.php?action=updateEvent', {
                    method: 'POST',
                    body: formData
                  })
                  .then(res => res.text())
                  .then(data => {
                    var editModal = bootstrap.Modal.getInstance(document.getElementById('editEventModal'));
                    editModal.hide();

                    if (data.includes("succès")) {
                      var updateSuccessModal = new bootstrap.Modal(document.getElementById('updateSuccessModal'));
                      updateSuccessModal.show();
                      document.getElementById('editEventForm').reset();
                    } else {
                      alert("❌ Erreur de modification : " + data);
                    }
                  })
                  .catch(err => alert("❌ Erreur serveur : " + err));
              });

              // reload kif tnzel "Fermer"
              document.getElementById('closeUpdateSuccessBtn').addEventListener('click', function() {
                location.reload();
              });
            </script>



            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 12px; border: none;">
                  <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteConfirmModalLabel">
                      <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body text-center py-4">
                    <div class="mb-3">
                      <i class="fas fa-trash-alt text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="text-dark mb-2">Êtes-vous sûr ?</h5>
                    <p class="text-muted mb-0">
                      Vous êtes sur le point de supprimer l'événement <strong id="deleteEventName"></strong>.<br>
                      Cette action est <b>irréversible</b>.
                    </p>
                  </div>
                  <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                      <i class="fas fa-times me-1"></i>Annuler
                    </button>
                    <!-- Ce bouton sera rempli dynamiquement en JS -->
                    <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                      <i class="fas fa-trash me-1"></i> Supprimer définitivement
                    </a>
                  </div>
                </div>
              </div>
            </div>


            <!-- Style Cards + Buttons -->
            <style>
              .event-card {
                transition: transform 0.25s ease, box-shadow 0.25s ease;
              }

              .event-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
              }

              .btn-modifier {
                background-color: #6366f1;
                color: white;
                font-weight: bold;
                border-radius: 8px;
                transition: 0.3s;
              }

              .btn-modifier:hover {
                background-color: #4f46e5;
              }

              .btn-supprimer {
                background-color: #1e3a8a;
                color: white;
                font-weight: bold;
                border-radius: 8px;
                transition: 0.3s;
              }

              .btn-supprimer:hover {
                background-color: #172554;
              }

              .modal-header-blue {
                background-color: #6366f1;
                color: white;
              }

              .btn-submit-blue {
                background-color: #6366f1;
                color: white;
                font-weight: bold;
                border-radius: 8px;
                transition: 0.3s;
              }

              .btn-submit-blue:hover {
                background-color: #4f46e5;
              }
            </style>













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
    <a class="fixed-plugin-button text-dark position-fixed px-3 py-2">
      <i class="fa fa-cog py-2"> </i>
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
</body>

</html> 
</script>
<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
<script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>
</body>

</html>
</script>
<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
<script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>
</body>

</html></script>
<!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
<script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>
</body>

</html>