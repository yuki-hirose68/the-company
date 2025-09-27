<?php
  session_start();

  require '../classes/User.php';

  $user_obj = new User;
  $user = $user_obj->getUser();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- CSS -->
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand navbar-dark bg-dark" style="margin-bottom: 80px;">
    <div class="container">
      <a href="dashboard.php" class="navbar-brand">
          <h3>The Company</h3>
      </a>
      <div class="navbar-nav">
          <span class="navbar-text"><?= $_SESSION['full_name'] ?></span>
          <form action="../actions/logout.php" method="post" class="d-flex ms-2">
              <button type="submit" class="text-danger bg-transparent border-0">Log out</button>
          </form>
      </div>
    </div>
  </nav>

  <main class="row justify-content-center gx-0">
    <div class="col-4">
      <h2 class="text-center mb-4">EDIT USER</h2>

      <form action="../actions/edit-user.php" method="post" enctype="multipart/form-data">
          <div class="row justify-content-center">
              <div class="col-6">
                <?php
                  if($user['photo']){
                ?>
                <img src="../assets/images/<?= $user['photo'] ?>" alt="<?= $user['photo']?>" class="d-block mx-auto edit-photo">
                <?php
                  } else {
                ?>
                  <i class="fas fa-user text-decondary d-block text-center mx-auto edit-icon"></i>
                <?php
                  }
                ?>
                <input type="file" name="photo" id="photo" accept="image!s/*" class="form-control mt-2">
              </div>
          </div>
          

          <div class="mb-3">
                  <label for="first-name" class="form-label first-name">First Name</label>
                  <input type="text" name="first_name" id="first-name" value="<?= $user['first_name']?>" class="form-control" required autofocus>
          </div>
          <div class="mb-2">
                  <label for="last-name" class="form-label last-name">Last Name</label>
                  <input type="text" name="last_name" id="last-name" value="<?= $user['last_name']?>" class="form-control" required autofocus>
          </div>
          <div class="mb-4">
                  <label for="username" class="form-label username">Username</label>
                  <input type="text" name="username" id="username" maxlength="15" value="<?= $user['username']?>" class="form-control fw-bold" required>
          </div>
          <div class="text-end">
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Cancel</a>
            <button type="submit" class="btn btn-warning btn-sm px-5">Save</button>
          </div>
      </form>
    </div>
  </main>
  
</body>
</html>