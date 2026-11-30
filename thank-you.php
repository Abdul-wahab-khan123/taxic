<?php 
$pageTitle = 'Thank You | ' . ($brandName ?? 'Perth Vibe Taxis');
include 'includes/header.php'; 
?>

<!-- ==========================================================================
       THANK YOU CONFIRMATION SECTION
       ========================================================================== -->
<main class="thank-you-wrap" style="
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 140px 24px 80px;
    background: radial-gradient(circle at 50% 30%, rgba(247, 199, 25, 0.08) 0%, rgba(18, 18, 18, 1) 70%);
    position: relative;
    overflow: hidden;
    text-align: center;
">
    <div style="
        max-width: 680px;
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
        <!-- Success Icon -->
        <div style="
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--vibe-yellow) 0%, #ff6b00 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px auto;
            box-shadow: 0 0 30px rgba(247, 199, 25, 0.4);
        ">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                stroke="#111111" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>

        <span style="
            display: block;
            font-family: var(--font-heading);
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--vibe-yellow);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 14px;
        ">Confirmation Received</span>

        <h1 style="
            font-family: var(--font-heading);
            font-size: clamp(2rem, 4vw, 2.75rem);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
            margin-bottom: 18px;
        ">
            Thank You for Choosing <br><span style="color: var(--vibe-yellow);"><?php echo htmlspecialchars($brandName); ?></span>
        </h1>

        <p style="
            font-family: var(--font-body);
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.6;
            margin-bottom: 36px;
            max-width: 520px;
            margin-left: auto;
            margin-right: auto;
        ">
            We have received your message. Our team is committed to providing prompt, comfortable, and reliable taxi services across Perth. We will be in touch shortly.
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
                <span>Return to Home</span>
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
                <span>Contact Us</span>
            </a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
