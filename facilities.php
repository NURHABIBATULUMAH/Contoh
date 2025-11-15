<?php
// /facilities.php - Halaman Fasilitas Terpisah

include 'config/database.php';
include 'core/auth.php';
include 'includes/header.php';
?>

<div class="container">

    <section class="facilities">
        <h2>Fasilitas Kami</h2>
        <p>Nikmati kenyamanan terbaik selama Anda menginap.</p>
        
        <div class="facilities-grid">
            
            <div class="facility-card">
                <div class="facility-image-container">
                    <img src="assets/images/kolam.jpg" alt="Kolam Renang">
                </div>
                <h3>Kolam Renang</h3>
                <p>Kolam renang indoor & outdoor untuk bersantai.</p>
            </div>
            
            <div class="facility-card">
                <div class="facility-image-container">
                    <img src="assets/images/makanan berat.jpg" alt="Restoran">
                </div>
                <h3>Restoran</h3>
                <p>Sajian kuliner lezat dari chef profesional kami.</p>
            </div>
            
            <div class="facility-card">
                <div class="facility-image-container">
                    <img src="assets/images/air angat.jpg" alt="Air Hangat">
                </div>
                <h3>Air Hangat</h3>
                <p>Kamar mandi pribadi dengan shower air hangat.</p>
            </div>
            
             <div class="facility-card">
                <div class="facility-image-container">
                    <img src="assets/images/makanan ringan.jpg" alt="Breakfast">
                </div>
                <h3>Breakfast Gratis</h3>
                <p>Nikmati sarapan buffet gratis setiap pagi.</p>
            </div>
            
        </div>
    </section>

</div>

<?php
include 'includes/footer.php';
?>