<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Bootstrap + PHP PDO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php
// ================= DATABASE =================
$dbname = "tuu-lms";
$dbuser = "root";
$dbpass = "";
$servername = "localhost";

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8",
        $dbuser,
        $dbpass
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed!");
}

// Lấy danh sách users
$stmt = $conn->prepare("SELECT email, full_name FROM users");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- HEADER -->
<div class="p-5 bg-primary text-white text-center">
    <h1>Welcome to my Bootstrap GUI</h1>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">MySite</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Link</a></li>
            </ul>

            <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Search">
                <button class="btn btn-outline-success">Search</button>
            </form>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container-fluid mt-3">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-sm-2">
            <nav class="nav flex-column shadow-sm rounded p-2">
                <a class="nav-link active" href="#">Item</a>
                <a class="nav-link" href="#">Item 1</a>
                <a class="nav-link" href="#">Item 2</a>
                <a class="nav-link" href="#">Item 3</a>
            </nav>
        </div>

        <!-- MAIN -->
        <div class="col-sm-10">

            <!-- CAROUSEL -->
            <div id="carouselExampleIndicators" class="carousel slide w-50 mx-auto mb-4" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/1.jpg" class="d-block w-100">
                    </div>
                    <div class="carousel-item">
                        <img src="img/2.jpg" class="d-block w-100">
                    </div>
                    <div class="carousel-item">
                        <img src="img/3.jpg" class="d-block w-100">
                    </div>
                    <div class="carousel-item">
                        <img src="img/4.jpg" class="d-block w-100">
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>

            <!-- CARDS -->
            <div class="row mb-4">
                <?php for($i=1; $i<=4; $i++){ ?>
                    <div class="col-md-3">
                        <div class="card h-100">
                            <div class="card-header">Test Card</div>
                            <div class="card-body">
                                <p>Bootstrap card demo content.</p>
                            </div>
                            <div class="card-footer text-end">
                                <a href="#" class="btn btn-primary btn-sm">Chi tiết</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <!-- TABLE -->
            <div class="row">
                <div class="col">
                    <table class="table table-bordered table-hover">
                        <thead class="table-warning">
                            <tr>
                                <th>Email</th>
                                <th>Full name</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($users as $user){ ?>
                            <tr>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['full_name']) ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-4">
    <p class="mb-1">&copy; 2025 MyWebsite</p>
    <a href="#" class="text-white me-2">Facebook</a>
    <a href="#" class="text-white me-2">Twitter</a>
    <a href="#" class="text-white">Instagram</a>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
