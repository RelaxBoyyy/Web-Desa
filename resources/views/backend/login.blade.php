<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Login Router</title>
    <link href="https://fonts.googleapis.com/css?family=Karla:400,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/4.8.95/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('/css') }}/style.css">
</head>
<body class="bg-gradient-to-tr from-sky-600 to-red-500">
    <main class="d-flex align-items-center min-vh-100 py-3 py-md-0">
        <div class="container">
            <div class="card login-card" style="backdrop-filter: blur(20px); background-color: rgba(255, 255, 255, 0.5)">
                <div class="row no-gutters">
                    <div class="col-md-5">
                        <img src="{{ asset('/assets/img/logodesa.png') }}" alt="login" class="login-card-img ">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body" style="">
                            <p class="login-card-description">Selamat Datang di Web Desa Cilamaya Hilir</p>
                            <form id="login-admin" action="{{ route('login.post') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="email" class="sr-only">Email</label>
                                    <input type="text" name="email" id="email" class="form-control" value="" placeholder="Email">
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group mb-4">
                                    <label for="password" class="sr-only">Password</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <button class="btn btn-block login-btn mb-4" type="submit" style="background: rgba(13, 176, 242,1);">Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('failed'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Login!',
            text: '{{ session('failed') }}',
            showConfirmButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Coba Lagi',
            timer: 4000,
            timerProgressBar: true
        });
    </script>
    @endif
    
</body>
</html>
