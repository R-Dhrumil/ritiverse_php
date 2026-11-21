<?php
/**
 * RiTiVerse — Official Digital Company Profile & QR Business Card
 * Interactive vCard, Dynamic QR Code, Social Hub & PDF Profile Export
 */
$page_title = 'Connect & Share — Official Digital Business Card & Profile | RiTiVerse';
$page_description = 'Scan the RiTiVerse QR code to get official company details, direct developer contact lines, verified social channels, and download our company profile in PDF.';
$seo_keywords = 'RiTiVerse share, RiTiVerse QR code, RiTiVerse digital business card, RiTiVerse contact card, web development company vadodara contact, RiTiVerse social media';
$current_page = 'share';
$extra_css = ['css/share.css'];
$extra_js = ['js/qrcode.min.js', 'js/html2pdf.bundle.min.js', 'js/share.js'];

require_once __DIR__ . '/includes/header.php';

// Safe Social Links Fallback
$s_linkedin = get_setting('social_linkedin', defined('SOCIAL_LINKEDIN') ? SOCIAL_LINKEDIN : 'https://www.linkedin.com/company/ritiverse');
$s_instagram = get_setting('social_instagram', defined('SOCIAL_INSTAGRAM') ? SOCIAL_INSTAGRAM : 'https://www.instagram.com/ritiverse.in');
$s_github = get_setting('social_github', defined('SOCIAL_GITHUB') ? SOCIAL_GITHUB : 'https://github.com/RiTIVerse');
$s_x = get_setting('social_x', defined('SOCIAL_X') ? SOCIAL_X : 'https://x.com/RiTiVerseIn');
$s_facebook = get_setting('social_facebook', defined('SOCIAL_FACEBOOK') ? SOCIAL_FACEBOOK : 'https://www.facebook.com/profile.php?id=61595110330028');

$c_phone1 = defined('CONTACT_PHONE') ? CONTACT_PHONE : '+91 94267 82646';
$c_phone2 = defined('CONTACT_PHONE_ALT') ? CONTACT_PHONE_ALT : '+91 91042 53289';
$c_email1 = defined('CONTACT_EMAIL') ? CONTACT_EMAIL : 'info@ritiverse.in';
$c_email2 = defined('SUPPORT_EMAIL') ? SUPPORT_EMAIL : 'support@ritiverse.in';
?>

  <!-- Subpage Hero -->
  <main class="share-hero">
    <div class="share-hero-container">
      <div class="share-badge">
        <span class="share-badge-dot"></span>
        Official Verified Digital Profile
      </div>
      <h1 class="share-title">
        Connect with <span class="accent-text">RiTiVerse.</span>
      </h1>
      <p class="share-subtitle">
        Scan our interactive QR code to instantly access our verified company profile, direct developer contact lines, portfolio architectures, and download our profile as a PDF.
      </p>
    </div>
  </main>

  <!-- Main Showcase Section -->
  <section class="share-section">
    <div class="share-container">
      <div class="share-grid">

        <!-- Left Column: Interactive QR Code Card -->
        <div class="share-card share-qr-card">
          <div class="share-card-header">
            <div class="share-avatar-wrap">
              <img src="assets/favicon-48x48.png" alt="RiTiVerse Emblem" class="share-avatar-img" width="48" height="48">
            </div>
            <h2 class="share-card-name"><?= e(APP_NAME) ?></h2>
            <p class="share-card-tagline">Custom Web, CRM &amp; ERP Software Development • Vadodara, Gujarat</p>
          </div>

          <!-- QR Mode Switcher -->
          <div class="qr-tabs" role="tablist">
            <button type="button" class="qr-tab-btn active" id="tab-qr-url" onclick="switchQRMode('url')" role="tab" aria-selected="true">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
              <span>Web Profile</span>
            </button>
            <button type="button" class="qr-tab-btn" id="tab-qr-vcard" onclick="switchQRMode('vcard')" role="tab" aria-selected="false">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
              <span>Save Contact</span>
            </button>
          </div>

          <!-- Dynamic High-Res QR Code -->
          <div class="qr-code-frame">
            <div id="qrcode-container" title="RiTiVerse Digital Profile QR Code"></div>
          </div>

          <div class="qr-scan-hint" id="qr-scan-hint-text">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            <span>Point camera to open website &amp; live profile</span>
          </div>

          <!-- Action Buttons -->
          <div class="share-action-grid">
            <button type="button" class="share-action-btn share-btn-primary" id="btn-download-pdf" onclick="downloadProfilePDF()" title="Download as PDF">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
              <span>Download PDF</span>
            </button>

            <button type="button" class="share-action-btn share-btn-secondary" onclick="saveContactVCF()" title="Save to Mobile Contacts">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
              <span>Save Contact</span>
            </button>

            <button type="button" class="share-action-btn share-btn-secondary" onclick="downloadQRCode()" title="Download QR Code Image">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
              <span>Download QR</span>
            </button>

            <button type="button" class="share-action-btn share-btn-secondary" onclick="sharePageLink()" title="Share Link">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
              <span>Share Link</span>
            </button>

            <a href="https://wa.me/919426782646?text=Hi%20RiTiVerse%2C%20I%20scanned%20your%20company%20QR%20code%20and%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer" class="share-action-btn share-btn-secondary share-btn-full" style="background: rgba(37, 211, 102, 0.08); border-color: rgba(37, 211, 102, 0.3); color: #075E54 !important;">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086.159.058 1.011.477 1.184.564.173.086.289.13.332.202.043.072.043.419-.101.824z"/></svg>
              <span>Chat on WhatsApp Direct</span>
            </a>
          </div>
        </div>

        <!-- Right Column: Company Story, Contacts & Social Hub -->
        <div class="share-details-col">

          <!-- Block 1: About RiTiVerse -->
          <div class="share-block">
            <h3 class="share-block-title">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
              <span>About RiTiVerse Studio</span>
            </h3>
            <p class="share-about-text">
              RiTiVerse is a premier IT services and custom software engineering company based in <strong>Vadodara, Gujarat</strong>. We build high-performance business websites, bespoke CRM systems, multi-warehouse ERP platforms, and mobile applications with <strong>100% client source code ownership</strong> and zero recurring lock-in fees.
            </p>
            <div class="share-badges-strip">
              <span class="share-mini-badge">✓ 100% Source Code Ownership</span>
              <span class="share-mini-badge">✓ Zero Monthly Retainer Lock-in</span>
              <span class="share-mini-badge">✓ Sub-2s Core Web Vitals Speed</span>
              <span class="share-mini-badge">✓ Vadodara, Gujarat (Global Delivery)</span>
              <span class="share-mini-badge">✓ Fixed Sprint Milestones</span>
            </div>
          </div>

          <!-- Block 2: Direct Contact Details -->
          <div class="share-block">
            <h3 class="share-block-title">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
              <span>Direct Contact Coordinates</span>
            </h3>

            <div class="share-contact-list">
              <!-- Phone 1 -->
              <a href="tel:<?= preg_replace('/\s+/', '', $c_phone1) ?>" class="share-contact-item">
                <div class="share-contact-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </div>
                <div class="share-contact-meta">
                  <span class="share-contact-lbl">Primary Direct Line</span>
                  <span class="share-contact-val"><?= e($c_phone1) ?></span>
                </div>
              </a>

              <!-- Phone 2 -->
              <a href="tel:<?= preg_replace('/\s+/', '', $c_phone2) ?>" class="share-contact-item">
                <div class="share-contact-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                </div>
                <div class="share-contact-meta">
                  <span class="share-contact-lbl">Secondary Line</span>
                  <span class="share-contact-val"><?= e($c_phone2) ?></span>
                </div>
              </a>

              <!-- Email 1 -->
              <a href="mailto:<?= e($c_email1) ?>" class="share-contact-item">
                <div class="share-contact-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </div>
                <div class="share-contact-meta">
                  <span class="share-contact-lbl">General Inquiries</span>
                  <span class="share-contact-val"><?= e($c_email1) ?></span>
                </div>
              </a>

              <!-- Email 2 -->
              <a href="mailto:<?= e($c_email2) ?>" class="share-contact-item">
                <div class="share-contact-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                </div>
                <div class="share-contact-meta">
                  <span class="share-contact-lbl">Engineering Support</span>
                  <span class="share-contact-val"><?= e($c_email2) ?></span>
                </div>
              </a>

              <!-- Location -->
              <div class="share-contact-item">
                <div class="share-contact-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <div class="share-contact-meta">
                  <span class="share-contact-lbl">Headquarters</span>
                  <span class="share-contact-val">Vadodara, Gujarat, India</span>
                </div>
              </div>

              <!-- Official Website -->
              <a href="https://ritiverse.in" target="_blank" rel="noopener noreferrer" class="share-contact-item">
                <div class="share-contact-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                </div>
                <div class="share-contact-meta">
                  <span class="share-contact-lbl">Official Portal</span>
                  <span class="share-contact-val">ritiverse.in</span>
                </div>
              </a>
            </div>
          </div>

          <!-- Block 3: Official Social Channels -->
          <div class="share-block">
            <h3 class="share-block-title">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
              <span>Verified Social Media Hub</span>
            </h3>

            <div class="share-social-grid">
              <!-- LinkedIn -->
              <a href="<?= e($s_linkedin) ?>" target="_blank" rel="noopener noreferrer" class="share-social-card">
                <div class="share-social-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 10.9v8.37H9.2V10.9H6.46M7.83 6.2a1.62 1.62 0 1 0 0 3.24 1.62 1.62 0 0 0 0-3.24z"/></svg>
                </div>
                <div class="share-social-info">
                  <span class="share-social-name">LinkedIn</span>
                  <span class="share-social-handle">@ritiverse</span>
                </div>
              </a>

              <!-- Instagram -->
              <a href="<?= e($s_instagram) ?>" target="_blank" rel="noopener noreferrer" class="share-social-card">
                <div class="share-social-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                </div>
                <div class="share-social-info">
                  <span class="share-social-name">Instagram</span>
                  <span class="share-social-handle">@ritiverse.in</span>
                </div>
              </a>

              <!-- GitHub -->
              <a href="<?= e($s_github) ?>" target="_blank" rel="noopener noreferrer" class="share-social-card">
                <div class="share-social-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                </div>
                <div class="share-social-info">
                  <span class="share-social-name">GitHub</span>
                  <span class="share-social-handle">@RiTIVerse</span>
                </div>
              </a>

              <!-- X / Twitter -->
              <a href="<?= e($s_x) ?>" target="_blank" rel="noopener noreferrer" class="share-social-card">
                <div class="share-social-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </div>
                <div class="share-social-info">
                  <span class="share-social-name">X (Twitter)</span>
                  <span class="share-social-handle">@RiTiVerseIn</span>
                </div>
              </a>

              <!-- Facebook -->
              <a href="<?= e($s_facebook) ?>" target="_blank" rel="noopener noreferrer" class="share-social-card">
                <div class="share-social-icon">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </div>
                <div class="share-social-info">
                  <span class="share-social-name">Facebook</span>
                  <span class="share-social-handle">@RiTiVerse</span>
                </div>
              </a>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- ==============================================================================
       EXECUTIVE CORPORATE PROFILE CARD (RENDERED FOR PDF EXPORT & PRINT)
       ============================================================================== -->
  <div id="pdf-printable-card" style="display:none; background:#FFFFFF; padding:20mm 15mm; max-width:800px; margin:0 auto; font-family:'Outfit', sans-serif; color:#1A1209;">
    <!-- PDF Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid #F86800; padding-bottom:14px; margin-bottom:20px;">
      <div style="display:flex; align-items:center; gap:14px;">
        <img src="assets/favicon-48x48.png" alt="RiTiVerse" style="width:48px; height:48px;">
        <div>
          <h1 style="font-size:22pt; margin:0; font-weight:800; color:#1A1209; line-height:1.1;">RiTiVerse Studio</h1>
          <p style="margin:2px 0 0; font-size:10pt; color:#F86800; font-weight:600;">Custom Web, CRM, ERP &amp; Mobile Software Engineering</p>
        </div>
      </div>
      <div style="text-align:right;">
        <span style="font-size:8pt; text-transform:uppercase; color:#64748B; font-weight:700; letter-spacing:0.05em; display:block;">Corporate Profile</span>
        <span style="font-size:10pt; font-weight:700; color:#1A1209;">ritiverse.in</span>
      </div>
    </div>

    <!-- PDF Main Body: QR & Summary -->
    <div style="display:flex; gap:25px; margin-bottom:20px; align-items:start;">
      <!-- QR Frame -->
      <div style="width:140px; text-align:center; flex-shrink:0; background:#FAF7EE; border:1px solid #E2DACC; border-radius:10px; padding:10px;">
        <div id="pdf-qrcode-box" style="width:120px; height:120px; margin:0 auto 8px;"></div>
        <span style="font-size:7.5pt; font-weight:700; color:#5A5347; display:block;">Scan to Open Online</span>
      </div>

      <!-- About Section in PDF -->
      <div style="flex:1;">
        <h2 style="font-size:12pt; color:#F86800; font-weight:700; text-transform:uppercase; margin:0 0 6px; letter-spacing:0.03em;">About Our Company</h2>
        <p style="font-size:9.5pt; line-height:1.55; color:#333333; margin:0 0 10px;">
          RiTiVerse is an official IT services &amp; software engineering studio based in <strong>Vadodara, Gujarat</strong>. We architect bespoke high-performance websites, customized CRM sales pipelines, enterprise multi-warehouse ERP systems, and cross-platform mobile apps.
        </p>
        <p style="font-size:9pt; line-height:1.5; color:#555555; margin:0;">
          <strong>Guaranteed 100% Client Code Ownership:</strong> All repositories, schemas, and credentials belong entirely to the client from Day 1 with zero ongoing agency hostage retainers.
        </p>
      </div>
    </div>

    <!-- PDF Contact Coordinates Table -->
    <div style="margin-bottom:20px;">
      <h2 style="font-size:11pt; color:#F86800; font-weight:700; text-transform:uppercase; margin:0 0 8px; border-bottom:1px solid #E2DACC; padding-bottom:4px;">Direct Contact Coordinates</h2>
      <table style="width:100%; border-collapse:collapse; font-size:9pt;">
        <tr>
          <td style="padding:6px 0; width:50%; border-bottom:1px solid #F0ECE1;"><strong>Primary Phone:</strong> <?= e($c_phone1) ?></td>
          <td style="padding:6px 0; width:50%; border-bottom:1px solid #F0ECE1;"><strong>Secondary Phone:</strong> <?= e($c_phone2) ?></td>
        </tr>
        <tr>
          <td style="padding:6px 0; border-bottom:1px solid #F0ECE1;"><strong>General Inquiries:</strong> <?= e($c_email1) ?></td>
          <td style="padding:6px 0; border-bottom:1px solid #F0ECE1;"><strong>Technical Support:</strong> <?= e($c_email2) ?></td>
        </tr>
        <tr>
          <td style="padding:6px 0; border-bottom:1px solid #F0ECE1;"><strong>Headquarters:</strong> Vadodara, Gujarat, India</td>
          <td style="padding:6px 0; border-bottom:1px solid #F0ECE1;"><strong>Official Portal:</strong> https://ritiverse.in</td>
        </tr>
      </table>
    </div>

    <!-- PDF Social Channels Table -->
    <div style="margin-bottom:20px;">
      <h2 style="font-size:11pt; color:#F86800; font-weight:700; text-transform:uppercase; margin:0 0 8px; border-bottom:1px solid #E2DACC; padding-bottom:4px;">Official Social Profiles</h2>
      <div style="display:flex; flex-wrap:wrap; gap:16px; font-size:8.5pt;">
        <span><strong>LinkedIn:</strong> <?= e($s_linkedin) ?></span>
        <span><strong>Instagram:</strong> @ritiverse.in</span>
        <span><strong>GitHub:</strong> <?= e($s_github) ?></span>
        <span><strong>X:</strong> <?= e($s_x) ?></span>
        <span><strong>Facebook:</strong> <?= e($s_facebook) ?></span>
      </div>
    </div>

    <!-- PDF Footer Note -->
    <div style="border-top:1px solid #E2DACC; padding-top:10px; text-align:center; font-size:7.5pt; color:#888888;">
      © <?= date('Y') ?> RiTiVerse. IT Services &amp; Custom Software Engineering in Vadodara, Gujarat. Verified Corporate Document.
    </div>
  </div>

  <!-- Toast Notification -->
  <div class="share-toast" id="share-toast"></div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
