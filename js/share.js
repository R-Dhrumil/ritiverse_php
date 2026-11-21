/**
 * RiTiVerse — Share Page Script
 * Generates dynamic QR codes, vCard downloads, and PDF exports
 */

(function () {
  'use strict';

  var shareUrl = window.location.origin + '/share';
  var vcardData = [
    'BEGIN:VCARD',
    'VERSION:3.0',
    'N:;RiTiVerse;;;',
    'FN:RiTiVerse',
    'ORG:RiTiVerse Studio',
    'TITLE:Custom Website, CRM & ERP Software Development',
    'TEL;TYPE=WORK,VOICE:+919426782646',
    'TEL;TYPE=CELL,VOICE:+919104253289',
    'EMAIL;TYPE=INTERNET,WORK:info@ritiverse.in',
    'URL:https://ritiverse.in',
    'ADR;TYPE=WORK:;;Vadodara;Gujarat;;;India',
    'NOTE:100% Client Source Code Ownership. Custom Web, CRM, ERP & Mobile Apps.',
    'END:VCARD'
  ].join('\r\n');

  var currentMode = 'url'; // 'url' or 'vcard'
  var qrCodeInstance = null;
  var logoImg = null;

  // Preload logo for QR code center composite
  logoImg = new Image();
  logoImg.src = 'assets/favicon-48x48.png';

  function initQRCode(text) {
    var container = document.getElementById('qrcode-container');
    if (!container) return;
    container.innerHTML = '';

    if (typeof QRCode === 'undefined') {
      console.warn('QRCode library not loaded yet.');
      return;
    }

    qrCodeInstance = new QRCode(container, {
      text: text,
      width: 210,
      height: 210,
      colorDark: '#1A1209',
      colorLight: '#FFFFFF',
      correctLevel: QRCode.CorrectLevel.H // High error correction for center logo badge
    });

    // Also draw into PDF printable container
    var pdfContainer = document.getElementById('pdf-qrcode-box');
    if (pdfContainer) {
      pdfContainer.innerHTML = '';
      new QRCode(pdfContainer, {
        text: text,
        width: 130,
        height: 130,
        colorDark: '#1A1209',
        colorLight: '#FFFFFF',
        correctLevel: QRCode.CorrectLevel.M
      });
    }

    // Wait for canvas to be generated then draw center logo
    setTimeout(function () {
      drawCenterLogo();
    }, 150);
  }

  function drawCenterLogo() {
    var canvas = document.querySelector('#qrcode-container canvas');
    if (!canvas || !logoImg.complete) return;

    var ctx = canvas.getContext('2d');
    var size = canvas.width;
    var logoSize = Math.floor(size * 0.22);
    var logoX = (size - logoSize) / 2;
    var logoY = (size - logoSize) / 2;

    // Draw white background circle for logo badge
    ctx.save();
    ctx.beginPath();
    ctx.arc(size / 2, size / 2, (logoSize / 2) + 4, 0, Math.PI * 2);
    ctx.fillStyle = '#FFFFFF';
    ctx.fill();
    ctx.lineWidth = 2;
    ctx.strokeStyle = '#F86800';
    ctx.stroke();

    // Draw logo inside
    ctx.drawImage(logoImg, logoX, logoY, logoSize, logoSize);
    ctx.restore();
  }

  // Toast Notification
  function showToast(message) {
    var toast = document.getElementById('share-toast');
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('show');
    setTimeout(function () {
      toast.classList.remove('show');
    }, 2800);
  }

  // Download QR Code Canvas as Image
  window.downloadQRCode = function () {
    var canvas = document.querySelector('#qrcode-container canvas');
    if (!canvas) {
      showToast('QR code is still loading...');
      return;
    }

    // Create a high-res branded frame
    var exportCanvas = document.createElement('canvas');
    var padding = 30;
    var headerH = 60;
    var footerH = 40;
    exportCanvas.width = canvas.width + (padding * 2);
    exportCanvas.height = canvas.height + padding + headerH + footerH;

    var ctx = exportCanvas.getContext('2d');
    // Background
    ctx.fillStyle = '#FAF7EE';
    ctx.fillRect(0, 0, exportCanvas.width, exportCanvas.height);

    // Border
    ctx.strokeStyle = '#E2DACC';
    ctx.lineWidth = 2;
    ctx.strokeRect(1, 1, exportCanvas.width - 2, exportCanvas.height - 2);

    // Header Text
    ctx.fillStyle = '#1A1209';
    ctx.font = 'bold 18px Outfit, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('RiTiVerse IT Services', exportCanvas.width / 2, 34);

    ctx.fillStyle = '#F86800';
    ctx.font = '12px "Plus Jakarta Sans", sans-serif';
    ctx.fillText('Scan to Connect • ritiverse.in', exportCanvas.width / 2, 52);

    // QR Image
    ctx.drawImage(canvas, padding, headerH);

    // Footer Text
    ctx.fillStyle = '#64748B';
    ctx.font = '11px "Plus Jakarta Sans", sans-serif';
    ctx.fillText('Vadodara, Gujarat, India', exportCanvas.width / 2, exportCanvas.height - 18);

    var link = document.createElement('a');
    link.download = 'RiTiVerse-QR-Code.png';
    link.href = exportCanvas.toDataURL('image/png');
    link.click();
    showToast('✓ QR Code image downloaded!');
  };

  // Save Contact as .vcf file
  window.saveContactVCF = function () {
    var blob = new Blob([vcardData], { type: 'text/vcard;charset=utf-8;' });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'RiTiVerse-Contact.vcf';
    link.click();
    showToast('✓ RiTiVerse contact card downloaded!');
  };

  // Download Profile as PDF
  window.downloadProfilePDF = function () {
    var btn = document.getElementById('btn-download-pdf');
    if (btn) {
      btn.innerHTML = '<span>Generating PDF...</span>';
      btn.style.opacity = '0.7';
      btn.style.pointerEvents = 'none';
    }

    var pdfElement = document.getElementById('pdf-printable-card');
    if (!pdfElement) {
      window.print();
      return;
    }

    if (typeof html2pdf !== 'undefined') {
      // Temporarily reveal the card for html2pdf rendering
      pdfElement.style.display = 'block';

      var opt = {
        margin: [10, 10, 10, 10],
        filename: 'RiTiVerse-Company-Profile.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, logging: false },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
      };

      html2pdf()
        .set(opt)
        .from(pdfElement)
        .save()
        .then(function () {
          pdfElement.style.display = '';
          if (btn) {
            btn.innerHTML = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg> Download PDF';
            btn.style.opacity = '';
            btn.style.pointerEvents = '';
          }
          showToast('✓ PDF profile downloaded successfully!');
        })
        .catch(function (err) {
          console.error('html2pdf failed, falling back to window.print():', err);
          pdfElement.style.display = '';
          if (btn) {
            btn.innerHTML = 'Download PDF';
            btn.style.opacity = '';
            btn.style.pointerEvents = '';
          }
          window.print();
        });
    } else {
      // Fallback to browser print dialog
      if (btn) {
        btn.innerHTML = 'Download PDF';
        btn.style.opacity = '';
        btn.style.pointerEvents = '';
      }
      window.print();
    }
  };

  // Share or Copy Link
  window.sharePageLink = function () {
    if (navigator.share) {
      navigator.share({
        title: 'RiTiVerse — IT Services & Custom Software Development',
        text: 'Connect with RiTiVerse: Web Development, CRM, ERP & Mobile Apps with 100% Code Ownership.',
        url: window.location.href
      }).catch(function () {
        copyUrlToClipboard();
      });
    } else {
      copyUrlToClipboard();
    }
  };

  function copyUrlToClipboard() {
    if (navigator.clipboard) {
      navigator.clipboard.writeText(window.location.href).then(function () {
        showToast('✓ Profile link copied to clipboard!');
      });
    } else {
      var inp = document.createElement('input');
      inp.value = window.location.href;
      document.body.appendChild(inp);
      inp.select();
      document.execCommand('copy');
      document.body.removeChild(inp);
      showToast('✓ Profile link copied to clipboard!');
    }
  }

  // Switch QR Mode (URL vs vCard)
  window.switchQRMode = function (mode) {
    if (mode === currentMode) return;
    currentMode = mode;

    var btnUrl = document.getElementById('tab-qr-url');
    var btnVcard = document.getElementById('tab-qr-vcard');
    var hint = document.getElementById('qr-scan-hint-text');

    if (mode === 'url') {
      if (btnUrl) btnUrl.classList.add('active');
      if (btnVcard) btnVcard.classList.remove('active');
      if (hint) hint.textContent = 'Point phone camera to open website & live profile';
      initQRCode(shareUrl);
    } else {
      if (btnUrl) btnUrl.classList.remove('active');
      if (btnVcard) btnVcard.classList.add('active');
      if (hint) hint.textContent = 'Point phone camera to add RiTiVerse to mobile contacts';
      initQRCode(vcardData);
    }
  };

  // Initialize on DOM load
  document.addEventListener('DOMContentLoaded', function () {
    initQRCode(shareUrl);
  });
})();
