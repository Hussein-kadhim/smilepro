<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Inloggen - SmilePro' }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    <div class="overlay"></div>

    <!-- Header & Navbar -->
    <header class="bg-navy text-white py-2">
        <div class="container-xxl d-flex align-items-center justify-content-between gap-3">
            <a href="{{ url('/') }}" class="text-white text-decoration-none fw-bold fs-4 d-inline-flex align-items-center gap-2 text-nowrap">
                <i class="fa-solid fa-tooth brand-accent"></i>
                <span>Smile<span class="brand-accent">Pro</span></span>
            </a>

            <button type="button" class="hamburger" aria-label="Menu openen">&#9776;</button>

            <nav class="navbar d-flex align-items-center justify-content-between flex-grow-1 gap-3 py-0">
                <button type="button" class="close-menu align-self-end mb-2" aria-label="Menu sluiten">
                    <i class="fa-solid fa-xmark"></i> Sluiten
                </button>

                <ul class="navbar-links list-unstyled d-flex align-items-center gap-2 gap-xl-3 mb-0 mx-auto">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('agenda.index') }}">Agendaoverzicht</a></li>
                    <li><a href="{{ route('dossier.index') }}">Dossieroverzicht</a></li>
                    <li><a href="{{ route('patient.index') }}">Patiënten</a></li>
                    <li><a href="{{ route('behandeling.index') }}">Behandelingen</a></li>
                    <li><a href="{{ route('factuur.index') }}">Facturen</a></li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn btn-register">
                        <i class="fa-solid fa-circle-user"></i> Inloggen
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container py-4 flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-lg-7">
                <div class="text-center mb-4">
                    <h1 class="fw-bold mb-1">Inloggen bij SmilePro</h1>
                    <p class="text-muted">Kies uw rol en log in met uw SmilePro-account.</p>
                </div>

                <!-- 4 Rol-knoppen volgens het blokkenschema: Patiënt | Tandarts / Mondhygiënist | Tandartsassistent | Praktijkmanager -->
                <div class="row g-2 mb-4" id="roleCards">
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn w-100 h-100 py-3 border-navy role-card-btn btn-soft-blue" data-rol="Patiënt" data-email="jan.devries@gmail.com">
                            <i class="fa-solid fa-user d-block fs-4 mb-1"></i>
                            <span class="small fw-bold">Patiënt</span>
                        </button>
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn w-100 h-100 py-3 border-navy role-card-btn btn-soft-blue" data-rol="Tandarts / Mondhygiënist" data-email="p.jansen@smilepro.nl">
                            <i class="fa-solid fa-user-doctor d-block fs-4 mb-1"></i>
                            <span class="small fw-bold">Tandarts /<br>Mondhygiënist</span>
                        </button>
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn w-100 h-100 py-3 border-navy role-card-btn btn-soft-blue" data-rol="Tandartsassistent" data-email="f.elamrani@smilepro.nl">
                            <i class="fa-solid fa-user-nurse d-block fs-4 mb-1"></i>
                            <span class="small fw-bold">Tandartsassistent</span>
                        </button>
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn w-100 h-100 py-3 border-navy role-card-btn btn-soft-blue" data-rol="Praktijkmanager" data-email="m.vermeer@smilepro.nl">
                            <i class="fa-solid fa-chart-line d-block fs-4 mb-1"></i>
                            <span class="small fw-bold">Praktijkmanager</span>
                        </button>
                    </div>
                </div>

                @if(session('foutmelding'))
                    <div class="unhappy-box rounded p-3 mb-4" role="alert">
                        <div class="fw-bold text-danger mb-1">
                            <i class="fa-solid fa-triangle-exclamation"></i> Foutmelding:
                        </div>
                        <p class="mb-0">{{ session('foutmelding') }}</p>
                    </div>
                @endif

                @if(session('succesmelding'))
                    <div class="alert alert-success border-navy fw-semibold mb-4" role="status">
                        <i class="fa-solid fa-circle-check me-1"></i> {{ session('succesmelding') }}
                    </div>
                @endif

                <!-- Inlogformulier -->
                <div class="card border-navy shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="rol_groep" class="form-label fw-bold">Rol</label>
                                <select name="rol_groep" id="rol_groep" class="form-select border-navy py-2">
                                    <option value="">Alle rollen (automatisch herkennen)</option>
                                    <option value="Patiënt" @selected(old('rol_groep', $gekozenRol) === 'Patiënt')>Patiënt</option>
                                    <option value="Tandarts / Mondhygiënist" @selected(old('rol_groep', $gekozenRol) === 'Tandarts / Mondhygiënist')>Tandarts / Mondhygiënist</option>
                                    <option value="Tandartsassistent" @selected(old('rol_groep', $gekozenRol) === 'Tandartsassistent')>Tandartsassistent</option>
                                    <option value="Praktijkmanager" @selected(old('rol_groep', $gekozenRol) === 'Praktijkmanager')>Praktijkmanager</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">E-mailadres</label>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    class="form-control border-navy py-2"
                                    placeholder="naam@smilepro.nl"
                                    required
                                >
                            </div>

                            <div class="mb-4">
                                <label for="wachtwoord" class="form-label fw-bold">Wachtwoord</label>
                                <input
                                    type="password"
                                    name="wachtwoord"
                                    id="wachtwoord"
                                    class="form-control border-navy py-2"
                                    placeholder="Voer uw wachtwoord in..."
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-navy w-100 py-2">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Inloggen
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top border-navy py-3 mt-auto">
        <div class="container text-center small fw-medium">
            &copy; 2026 Tandartspraktijk SmilePro &ndash; Alle rechten voorbehouden
        </div>
    </footer>

    <script>
        const hamburger = document.querySelector(".hamburger");
        const navMenu = document.querySelector(".navbar");
        const closeBtn = document.querySelector(".close-menu");
        const overlay = document.querySelector(".overlay");

        function openMenu() {
            navMenu.classList.add("active");
            overlay.style.display = "block";
        }

        function closeMenu() {
            navMenu.classList.remove("active");
            overlay.style.display = "none";
        }

        hamburger.addEventListener("click", openMenu);
        closeBtn.addEventListener("click", closeMenu);
        overlay.addEventListener("click", closeMenu);

        // Klik op een van de 4 rol-kaarten om de rol en een voorbeeldaccount direct in te vullen
        const roleButtons = document.querySelectorAll(".role-card-btn");
        const rolSelect = document.getElementById("rol_groep");
        const emailInput = document.getElementById("email");
        const wachtwoordInput = document.getElementById("wachtwoord");

        roleButtons.forEach((btn) => {
            btn.addEventListener("click", function () {
                roleButtons.forEach((b) => b.classList.replace("btn-navy", "btn-soft-blue"));
                this.classList.replace("btn-soft-blue", "btn-navy");

                if (rolSelect) rolSelect.value = this.dataset.rol;
                if (emailInput) emailInput.value = this.dataset.email;
                if (wachtwoordInput && !wachtwoordInput.value) {
                    wachtwoordInput.value = "password";
                }
            });
        });
    </script>
</body>
</html>
