<?php
    use Framework\Session;
?>

<header class="site-header">
    <div class="header-inner">
        <div class="brand-wrapper">
            <div class="brand">
                <a href="/WS03G/Public/">
                    <span class="brand-mark">J</span>
                    <span class="brand-text">JobSeek</span>
                </a>
            </div>
            <?php if (Session::has('user')) : ?>
                <span class="nav-welcome-badge">Welcome, <?= Session::get('user')['name'] ?></span>
            <?php endif; ?>
        </div>
        
        <nav class="main-nav">
            <a href="/WS03G/Public/listings" class="nav-link">Browse Jobs</a>
            
            <?php if (Session::has('user')) : ?>
                <a href="/WS03G/Public/listings/create" class="btn nav-cta">Post a Job</a>
                <form method="POST" action="/WS03G/Public/logout" class="inline-form">
                    <button type="submit" class="nav-link">Logout</button>
                </form>
            <?php else : ?>
                <a href="/WS03G/Public/login" class="nav-link">Login</a>
                <a href="/WS03G/Public/register" class="btn nav-cta">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-content">