<?php
require 'functions.php';
pageHeader('Home');
?>
<section class="hero-section p-4 p-md-5 mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="eyebrow">Food inventory made simple</span>
            <h1 class="display-4 fw-bold mt-2">Know what you have. Use it before it spoils.</h1>
            <p class="lead mt-3">FoodShare helps you keep track of food at home, notice upcoming expiry dates, and pass useful surplus food to people in your community.</p>
            <div class="d-flex gap-2 flex-wrap mt-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-primary btn-lg">Open Dashboard</a>
                    <a href="add_food.php" class="btn btn-outline-light btn-lg">Add Food</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary btn-lg">Create Account</a>
                    <a href="community.php" class="btn btn-outline-light btn-lg">See Shared Food</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="hero-card">
                <div class="hero-icon">🥦</div>
                <h3>Less waste, more sharing.</h3>
                <p class="mb-0">Add expiry dates once and FoodShare turns them into simple, readable status labels.</p>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="text-center mb-4">
        <span class="eyebrow text-success">What you can do</span>
        <h2 class="fw-bold">Everything in one small dashboard</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-4"><div class="feature-card h-100"><div class="feature-icon">📦</div><h4>Manage inventory</h4><p>Add, edit, view and delete your food items with quantity, category and expiry details.</p></div></div>
        <div class="col-md-4"><div class="feature-card h-100"><div class="feature-icon">⏰</div><h4>Catch expiry dates</h4><p>Food is automatically labelled as fresh, expiring soon or expired based on today's date.</p></div></div>
        <div class="col-md-4"><div class="feature-card h-100"><div class="feature-icon">🤝</div><h4>Share surplus</h4><p>List food you do not need anymore so another person can request it before it goes to waste.</p></div></div>
    </div>
</section>

<section class="info-strip p-4 rounded-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-8"><h3 class="fw-bold mb-2">Built around responsible web development</h3><p class="mb-0">Passwords are hashed, database queries use prepared statements, forms use CSRF protection, and user-entered content is escaped before display.</p></div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0"><a href="community.php" class="btn btn-success">Explore Community</a></div>
    </div>
</section>
<?php pageFooter(); ?>
