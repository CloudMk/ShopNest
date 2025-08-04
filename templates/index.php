<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShopNest - Smart Shopping Lists</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="../static/css/style.css">
</head>
<body>

    <!-- Carrousel -->
    <div id="shopNestCarousel" class="carousel slide" data-bs-ride="true" data-bs-interval="3000">
        <!-- Indicateurs -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#shopNestCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#shopNestCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#shopNestCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#shopNestCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active" style="background-image: url('../static/images/slide1.jpg');">
                <div class="carousel-caption">
                    <h5>Create & Organize</h5>
                    <p>Build your personal shopping lists in seconds and keep everything tidy.</p>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item" style="background-image: url('../static/images/slide2.jpg');">
                <div class="carousel-caption">
                    <h5>Smart Suggestions</h5>
                    <p>ShopNest learns your habits and suggests what you might need next.</p>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item" style="background-image: url('../static/images/slide3.jpg');">
                <div class="carousel-caption">
                    <h5>Share & Sync</h5>
                    <p>Share lists with family or friends and stay synced on any device.</p>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="carousel-item" style="background-image: url('../static/images/slide4.jpg');">
                <div class="carousel-caption">
                    <h5>Never Miss a Deal</h5>
                    <p>Get reminders and price alerts so you always buy at the best moment.</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <button class="carousel-control-prev" type="button" data-bs-target="#shopNestCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon fas fa-chevron-left" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#shopNestCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon fas fa-chevron-right" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Conteneur central avec titre, descriptions et boutons -->
    <div class="container welcome-container position-fixed">
        <h1>Welcome to <span class="brand">ShopNest</span></h1>
        <div class="demo1">
            <p>
                Create and manage your shopping lists effortlessly. Receive smart suggestions based on your shopping 
                habits.Sync and share lists across devices with ease.
            </p>
            <p>
                Plan your shopping with ease and stay organized. Met l'accent sur la simplicité de planification et l'organisation, 
                similaire à "Create and manage your shopping lists effortlessly."
            </p>
            <p>
                Discover tailored recommendations for your next purchase. Évoque les suggestions personnalisées, comme "Receive
                smart suggestions based on your shopping habits."
            </p>
            <p>
                Access your lists anywhere, anytime, on any device. Met en avant la synchronisation et l'accessibilité multi-appareils, 
                comme "Sync and share lists across devices with ease."
            </p>
            
            
        </div>

        <!-- Deux boutons principaux -->
        <div class="button-group d-flex align-items-center justify-content-center flex-wrap">
            <a href="login.php" class="btn"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="register.php" class="btn"><i class="fas fa-user-plus"></i> Create Account</a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../static/js/textualizer.min.js"></script>
    <script type="text/javascript"> 
        $(function() {
        var txt = $('.demo1'); 
        var options = {
        duration: 3000,          // Time (ms) each blurb will remain on screen
        rearrangeDuration: 1000, // Time (ms) a character takes to reach its position
        effect: 'random',        // <a href="https://www.jqueryscript.net/animation/">Animation</a> effect the characters use to appear
        centered: true           // Centers the text relative to its container
        }
        txt.textualizer();
        txt.textualizer('start');
        })
</script>
</body>
</html>