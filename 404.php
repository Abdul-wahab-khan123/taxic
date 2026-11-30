<?php
http_response_code(404);
$pageTitle = '404 Page Not Found | ' . ($brandName ?? 'Perth Vibe Taxis');
include 'includes/header.php';
?>

<!-- ==========================================================================
       404 ERROR PAGE SECTION
       ========================================================================== -->
<main class="error-404-wrap" style="
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 140px 24px 80px;
    background: radial-gradient(circle at 50% 30%, rgba(255, 107, 0, 0.08) 0%, rgba(18, 18, 18, 1) 70%);
    position: relative;
    overflow: hidden;
    text-align: center;
">
    <div style="
        max-width: 640px;
        width: 100%;
        background: rgba(26, 26, 26, 0.75);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 56px 36px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        margin: 0 auto;
    ">
        <!-- 404 Big Badge -->
        <div style="
            font-family: var(--font-heading);
            font-size: clamp(4.5rem, 12vw, 7rem);
            font-weight: 900;
            line-height: 1;
            letter-spacing: -2px;
            background: linear-gradient(135deg, var(--vibe-yellow) 0%, #ff6b00 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
            text-shadow: 0 10px 30px rgba(247, 199, 25, 0.2);
        ">
            404
        </div>

        <span style="
            display: inline-block;
            font-family: var(--font-heading);
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--vibe-yellow);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        ">Route Not Found</span>

        <h1 style="
            font-family: var(--font-heading);
            font-size: clamp(1.75rem, 3.5vw, 2.25rem);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
            margin-bottom: 16px;
        ">
            404 — Page Not Found
        </h1>

        <p style="
            font-family: var(--font-body);
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.6;
            margin-bottom: 36px;
            max-width: 480px;
            margin-left: auto;
            margin-right: auto;
        ">
            The page you are looking for might have been moved, renamed, or is temporarily unavailable. Let us get you back on schedule.
        </p>

        <!-- Actions -->
        <div style="
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        ">
            <a href="index.php" class="btn-book-ride" style="
                padding: 14px 28px;
                font-size: 0.95rem;
                border-radius: 8px;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            ">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                <span>Back to Home</span>
            </a>

            <a href="contact.php" style="
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 14px 24px;
                border-radius: 8px;
                background: rgba(255, 255, 255, 0.08);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: #ffffff;
                font-family: var(--font-heading);
                font-size: 0.95rem;
                font-weight: 600;
                text-decoration: none;
                transition: background 0.25s ease, border-color 0.25s ease;
            ">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <span>Contact Support</span>
            </a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
