<!DOCTYPE html>
<html>
<head>
    <title>Tampilan User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row">

        <!-- Card User -->
        <div class="col-md-4">
            <div class="card">
                <img src="https://via.placeholder.com/150" class="card-img-top" alt="User">
                <div class="card-body">
                    <h5 class="card-title">{{ $nama ?? 'Nama User' }}</h5>
                    <p class="card-text">{{ $deskripsi ?? 'Deskripsi user' }}</p>
                    <a href="#" class="btn btn-primary">Lihat Profil</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>