<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Speclitic</title>
    <link rel="stylesheet" href="../front/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <div class="navbar-expand-lg navbar navbar-dark fixed-top">
        <div class="container archivo-black-regular">
            <a class="navbar-brand" href="index.php">
                Speclitic
            </a>
            <div class="navbar-collapse collapse ">
                <ul class="navbar-nav ms-auto flex-baris">
                    <li class="nav-item">
                        <a class="nav-link active" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="form.php">Analyse</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#faq">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#how">How it works?</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <section id="hero" class="hero pb-0 mt-5 col-12 ">
        <div class="container-fluid ">
            <div class="col-lg-10 text-start  ">
                <div class="">
                    <h1 style="color: white;" class="mb-2 hero-title archivo-black-regular">Know your laptop's <br>
                        <span style="color: purple;">true performance</span> <br>in seconds
                    </h1>
                    <hr style="color: honeydew;">
                    <p style="color: white;" class="hero-subtitle montserrat">Enter your specs — CPU, GPU, RAM, storage
                        — and get an instant score, tier classification, and
                        usage recommendations.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-center ">
            <div class="hero-image">
                <img src="../assets/adhoy.gif" class="img-fluid" alt="Laptop Analysis"
                    style="max-height: 450px; max-width: 450px;">

            </div>
        </div>
    </section>






    <section id="how" class="how-simple pt-3 pb-5 archivo-black-regular">
        <div class="container">

            <div class="text-center mb-5">
                <h2 style="color: var(--purple-light); font-size: 2.5rem;">
                    <i class="fas fa-magic me-2"></i>How It Works
                </h2>
                <p class="lead montserrat" style="max-width: 500px; margin: 0 auto; color: azure;">
                    3 steps to know your
                    laptop's true class
                </p>
            </div>


            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="step-box">
                        <div class="step-number">1</div>
                        <i class="fas fa-keyboard step-icon"></i>
                        <h5>Fill Specs</h5>
                        <p>Enter your laptop specs: CPU model, RAM capacity, GPU, and storage type.</p>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6">
                    <div class="step-box">
                        <div class="step-number">2</div>
                        <i class="fas fa-brain step-icon"></i>
                        <h5>Matching Database</h5>
                        <p>Database retrieved from internet sources</p>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6">
                    <div class="step-box">
                        <div class="step-number">3</div>
                        <i class="fas fa-trophy step-icon"></i>
                        <h5>Get Result</h5>
                        <p>Receive your tier — Low, Mid, or High-End — with a full score breakdown and usage tips.</p>
                    </div>
                </div>
            </div>


            <div class="text-center mt-5">
                <a href="form.php" class="btn btn-purple btn-lg px-5 py-3">
                    Start Now
                </a>
            </div>
        </div>
    </section>

    <section id="faq" class="faq-section pt-5 pb-5 archivo-black-regular">
        <div class="container">

            <div class="text-center mb-5">
                <h2 style="color: var(--purple-light); font-size: 2.5rem;">
                    <i class="fas fa-question-circle me-2"></i>Frequently Asked Questions
                </h2>
                <p class="lead montserrat" style="max-width: 500px; margin: 0 auto; color: azure;">
                    Everything you need to know.
                </p>
            </div>

          
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7">
                    
                    <div class="faq-item mb-4">
                        <div class="faq-question">
                            <span class="faq-number">01</span>
                            <h5>What is Low/Mid/High-end classification?</h5>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p><strong>Low-end:</strong> Office, browsing (i3, 8GB RAM)<br>
                                <strong>Mid-range:</strong> Gaming light (i5, 16GB RAM)<br>
                                <strong>High-end:</strong> Pro gaming (i7+, 32GB RAM)
                            </p>
                        </div>
                    </div>

                    
                    <div class="faq-item mb-4">
                        <div class="faq-question">
                            <span class="faq-number">02</span>
                            <h5>Is the analysis accurate?</h5>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes! 80%+ accuracy based on 10K+ laptop benchmarks and industry standards 2025.</p>
                        </div>
                    </div>

                    
                    <div class="faq-item mb-4">
                        <div class="faq-question">
                            <span class="faq-number">03</span>
                            <h5>How long does it take?</h5>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Total <strong>13 seconds</strong>: 10s fill form + 3s analysis = instant results!</p>
                        </div>
                    </div>

                    
                    <div class="faq-item mb-4">
                        <div class="faq-question">
                            <span class="faq-number">04</span>
                            <h5>Is it free?</h5>
                            <i class="fas fa-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            <p><strong>100% FREE</strong> forever. No hidden fees.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>