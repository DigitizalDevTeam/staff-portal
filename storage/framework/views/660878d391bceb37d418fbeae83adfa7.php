/* ===== TOP BAR - Tabs ===== */
.top-bar {
    background: #1e40af;
    display: flex;
}

.top-tab {
    padding: 12px 28px;
    font-size: 14px;
    font-weight: 600;
    color: white;
    cursor: pointer;
    transition: background 0.2s;
}

.top-tab.active {
    background: #1e3a8a;
}

.top-tab:hover {
    background: #1e3a8a;
}

/* ===== HEADER ===== */
.header {
    background: #1e3a8a;
    padding: 18px 0;
}

.header-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 50px;
}

.logo {
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-icon {
    width: 50px;
    height: 50px;
    background: #1e40af;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid #3b82f6;
}

.logo-icon span {
    font-size: 28px;
    font-weight: 800;
    color: white;
}

.logo-text {
    display: flex;
    flex-direction: column;
}

.logo-name {
    font-size: 28px;
    font-weight: 800;
    color: white;
    letter-spacing: 1px;
}

.logo-tagline {
    font-size: 10px;
    color: rgba(255,255,255,0.7);
    letter-spacing: 3px;
    text-transform: uppercase;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 10px 16px;
    font-size: 14px;
    font-weight: 500;
    color: white;
    border-radius: 6px;
    transition: all 0.2s;
}

.nav-link:hover {
    background: rgba(255,255,255,0.1);
}

.nav-link svg {
    width: 12px;
    height: 12px;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-btn {
    padding: 12px 28px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s;
}

.btn-signin {
    background: #3b82f6;
    color: white;
}

.btn-signin:hover {
    background: #1e40af;
}

.btn-register {
    background: #2563eb;
    color: white;
}

.btn-register:hover {
    background: #1d4ed8;
}

/* ===== FOOTER ===== */
.footer {
    background: #0f172a;
    color: white;
    padding: 70px 0 40px;
}

.footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
    gap: 50px;
    margin-bottom: 50px;
}

.footer-brand {
    max-width: 280px;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.footer-logo-icon {
    width: 45px;
    height: 45px;
    background: #1e40af;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #3b82f6;
}

.footer-logo-icon span {
    font-size: 22px;
    font-weight: 800;
    color: white;
}

.footer-logo-text {
    font-size: 22px;
    font-weight: 800;
}

.footer-brand p {
    font-size: 14px;
    color: #94a3b8;
    line-height: 1.7;
}

.footer-col h4 {
    font-size: 13px;
    font-weight: 700;
    color: white;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.footer-col ul {
    list-style: none;
}

.footer-col li {
    margin-bottom: 12px;
}

.footer-col a {
    font-size: 14px;
    color: #94a3b8;
    transition: color 0.2s;
}

.footer-col a:hover {
    color: white;
}

.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 30px;
    border-top: 1px solid #1e293b;
}

.footer-bottom p {
    font-size: 14px;
    color: #64748b;
}

.footer-bottom-links {
    display: flex;
    gap: 30px;
}

.footer-bottom-links a {
    font-size: 14px;
    color: #64748b;
    transition: color 0.2s;
}

.footer-bottom-links a:hover {
    color: white;
}

/* ===== RESPONSIVE - Header/Footer ===== */
@media (max-width: 1200px) {
    .header-inner {
        padding: 0 30px;
    }
    
    .nav-links {
        display: none;
    }
    
    .footer-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .top-bar {
        justify-content: center;
    }
    
    .top-tab {
        padding: 10px 20px;
        font-size: 13px;
    }
    
    .header-inner {
        padding: 0 20px;
    }
    
    .header-left {
        gap: 20px;
    }
    
    .logo-icon {
        width: 40px;
        height: 40px;
    }
    
    .logo-icon span {
        font-size: 22px;
    }
    
    .logo-name {
        font-size: 22px;
    }
    
    .header-right {
        gap: 10px;
    }
    
    .header-btn {
        padding: 10px 18px;
        font-size: 13px;
    }
    
    .footer-grid {
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }
    
    .footer-bottom {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .footer-bottom-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }
}

@media (max-width: 480px) {
    .footer-grid {
        grid-template-columns: 1fr;
    }
    
    .footer-brand {
        max-width: 100%;
    }
}

<?php /**PATH C:\xampp\htdocs\staff_portal\resources\views/partials/_header_footer_styles.blade.php ENDPATH**/ ?>