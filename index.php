<?php

function readData()
{
    $file = "inventory.json";
    if(!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $data = file_get_contents($file);
    return json_decode($data, true);
}

function saveData ($data)
{
    file_put_contents(
        "inventory.json",
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
}

$errors = [];

if (isset($_POST["tambah"])) {
    $judul = $_POST["judul"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $deskripsi = $_POST["deskripsi"];

    if ($judul == "") {
        $errors[]= "judul artikel wajib diisi.";
    }

    if ($foto == "") {
        $errors[] = "URL foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    } else {
        $allowedExtensions = ["jpg"];
        $ext = strtolower(
            pathinfo(parse_url($foto, PHP_URL_PATH),
            PATHINFO_EXTENSION
            )
        );

        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg";
        }
    }

    if(empty($errors)) {
        $data = readData();

        $data[] = [
            "id" => time(),
            "judul" => $judul,
            "foto" => $foto,
            "kategori" => $kategori,
            "deskripsi" => $deskripsi
        ];

        saveData($data);
        header("Location: index.php");
        exit;
    }
}

    if (isset($_GET["hapus"])) {
        $id = $_GET["hapus"];
        $data = readData();

        $data = array_filter($data, function ($item) use ($id) {
            return $item["id"] != $id;
        });
        saveData(array_values($data));
        header("Location: index.php");
        exit;
    }

    $data = readData();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        .hero {
        min-height: 90vh;
        background: linear-gradient(135deg, #2c3e50, #4e8cff);
        background-size: cover;
        background-position: center;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px;
        }   

        body {
            margin: 0;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Recent Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">My Blog</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="navbar-nav">
                <a class="nav-link active" href="#hero">Home</a>
                <a class="nav-link" href="#blog">Blog Posts</a>
                <a class="nav-link" href="#admin">Admin Panel</a>
            </div>
            </div>
        </div>
    </nav>

    <section class="hero d-flex align-items-center text-center text-white">
        <div class="container">
            
            <!-- Lingkaran foto -->
            <img src="profil.jpg" class="rounded-circle mb-4" style="width:120px; height:120px; object-fit:cover; border:4px solid #4e8cff;">

            <h1 class="fw-bold">Halo, Saya Elsa Surya Saputri</h1>
            <p class="mb-1">Penulis Blog | SMKN 2 Banjarmasin</p>
            <p class="fst-italic">
            "Berbagi pengalaman dan wawasan melalui tulisan gernformatif dan inspiratif."
            </p>

        </div>
    </section>

    <div class="container py-5" id="blog">
        <h1 class="mb-4 text-center fw-bold">My Recent Posts</h1>

        <div class="mb-4 text-center">
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Semua">All Posts</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Teknologi">Teknologi</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Edukasi">Edukasi</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Lifestyle">Lifestyle</button>
        </div>

        <div class="row">
        <?php foreach ($data as $item) : ?>
            <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

            <div class="card h-100 border-0 shadow-sm" style="border-radius:15px; overflow:hidden;">
                <img src="<?= $item["foto"] ?>" class="card-img-top" style="height:200px; object-fit:cover;">

                <span class="badge bg-light text-primary mb-2" style="border-radius:10px;"><?= $item["kategori"] ?></span>

                <div class="card-body">
                <h5 class="card-title fw-semibold"><?= $item["judul"] ?></h5>
                <p class="text-muted small"><?= $item["deskripsi"] ?></p>

                <a href="?hapus=<?= $item['id'] ?>"
                    class="text-danger small text-decoration-none"
                    onclick="return confirm('Yakin ingin menghapus?')">
                    Hapus Artikel
                </a>
                </div>
            </div>

            </div>
        <?php endforeach; ?>
        </div> 
    </div>

    <div class="d-flex justify-content-center align-items-center" style="min-height:100vh; background:#eef1f7;" id="admin">
        <div class="card shadow border-0 p-4" style="max-width:400px; width:100%; border-radius:15px;">
            <div class="card-body">
                <h4 class="fw-bold mb-2 text-center">Manage Posts</h4>
                    <p class="text-muted text-center small mb-4">Tambahkan artikel baru untuk dipublikasikan di blog.</p>
                <?php if (!empty($errors)) : ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                    <?php foreach ($errors as $error) : ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <input
                            type="text" 
                            name="judul"
                            class="form-control"
                            placeholder="Judul Artikel" />
                        </div>

                        <div class="mb-3">
                            <input
                            type="text"
                            name="foto"
                            class="form-control"
                            placeholder="Link Gambar .jpg" />
                        </div>

                        <div class="mb-3">
                            <select name="kategori" class="form-select">
                            <option value="Teknologi">Teknologi</option>
                            <option value="Edukasi">Edukasi</option>
                            <option value="Lifestyle">Lifestyle</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <textarea name="deskripsi" class="form-control shadow-sm" style="border-radius:10px;" rows="3" placeholder="Ringkasan Singkat Artikel ..."></textarea>
                        </div>

                        <button
                            type="submit"
                            name="tambah"
                            class="btn w-100 text-white" style="background:linear-gradient(90deg,#4e8cff,#3a6df0); border:none;">
                            Publish Artikel
                        </button>

                    </form>
            </div>
            </div>
        </div>
    </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
      document.querySelectorAll(".filter-btn").forEach((button) => {
        button.addEventListener("click", function() {
          let kategori = this.dataset.filter;

          document.querySelectorAll(".card-item").forEach((card) => {

            if (kategori === "Semua" || card.dataset.kategori === kategori) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }

          });
        });
      });
    </script>
</body>
</html>