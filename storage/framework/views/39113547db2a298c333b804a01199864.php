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
    text-decoration: none;
    display: inline-block;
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

/* ===== MOBILE MENU ===== */
.mobile-menu-toggle {
    display: none;
    background: transparent;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    padding: 8px;
    line-height: 1;
}

.mobile-menu {
    display: block;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9998;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
    pointer-events: none;
}

.mobile-menu.active {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}

.mobile-menu-content {
    position: fixed;
    top: 0;
    right: -100%;
    width: 300px;
    max-width: 85vw;
    height: 100vh;
    background: #1e3a8a;
    padding: 20px;
    overflow-y: auto;
    transition: right 0.3s;
    z-index: 9999;
    pointer-events: auto;
}

.mobile-menu.active .mobile-menu-content {
    right: 0;
}

.mobile-menu-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.mobile-menu-close {
    background: transparent;
    border: none;
    color: white;
    font-size: 28px;
    cursor: pointer;
    padding: 0;
    line-height: 1;
}

.mobile-nav-links {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.mobile-nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    color: white;
    border-radius: 8px;
    transition: all 0.2s;
    font-size: 15px;
    font-weight: 500;
}

.mobile-nav-link:hover {
    background: rgba(255,255,255,0.1);
}

.mobile-nav-link svg {
    width: 18px;
    height: 18px;
}

.mobile-header-btns {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.mobile-header-btn {
    width: 100%;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-align: center;
    transition: all 0.2s;
}

/* ===== RESPONSIVE - Header/Footer ===== */
@media (min-width: 769px) {
    .mobile-menu {
        display: none !important;
    }
}

@media (max-width: 1200px) {
    .header-inner {
        padding: 0 30px;
    }
    
    .header-left {
        gap: 30px;
    }
    
    .nav-links {
        display: none;
    }
    
    .header-right .nav-link {
        display: none;
    }
    
    .mobile-menu-toggle {
        display: block;
    }
    
    .footer-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 992px) {
    .top-bar {
        flex-wrap: wrap;
    }
    
    .top-tab {
        padding: 10px 20px;
        font-size: 13px;
        flex: 1;
        min-width: 120px;
        text-align: center;
    }
    
    .header {
        padding: 14px 0;
    }
    
    .header-inner {
        padding: 0 20px;
    }
    
    .header-left {
        gap: 20px;
        flex: 1;
        min-width: 0;
    }
    
    .logo {
        flex-shrink: 0;
    }
    
    .logo-text {
        display: none;
    }
    
    .header-right {
        gap: 10px;
        flex-shrink: 0;
    }
    
    .header-right .nav-link {
        display: none;
    }
    
    .header-btn {
        padding: 10px 18px;
        font-size: 13px;
    }
    
    .mobile-menu-toggle {
        display: block;
    }
}

@media (max-width: 768px) {
    .top-bar {
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .top-tab {
        padding: 10px 16px;
        font-size: 12px;
        flex: 1;
        text-align: center;
        min-width: 0;
    }
    
    .header {
        padding: 12px 0;
    }
    
    .header-inner {
        padding: 0 15px;
        flex-wrap: nowrap;
    }
    
    .header-left {
        gap: 12px;
        flex: 1;
        min-width: 0;
        overflow: hidden;
    }
    
    .logo {
        flex-shrink: 0;
    }
    
    .logo-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
    }
    
    .logo-icon span {
        font-size: 20px;
    }
    
    .logo-text {
        display: none;
    }
    
    .logo-name {
        font-size: 20px;
    }
    
    .logo-tagline {
        font-size: 8px;
    }
    
    .mobile-menu-toggle {
        display: block;
        flex-shrink: 0;
    }
    
    .header-right {
        gap: 8px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
    }
    
    .header-btn {
        padding: 8px 14px;
        font-size: 12px;
        white-space: nowrap;
    }
    
    .btn-register {
        display: none;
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

@media (max-width: 576px) {
    .top-bar {
        padding: 0;
    }
    
    .top-tab {
        padding: 8px 12px;
        font-size: 11px;
        flex: 1;
    }
    
    .header {
        padding: 10px 0;
    }
    
    .header-inner {
        padding: 0 12px;
        flex-wrap: nowrap;
    }
    
    .header-left {
        gap: 10px;
        min-width: 0;
    }
    
    .logo-icon {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
    }
    
    .logo-icon span {
        font-size: 18px;
    }
    
    .logo-text {
        display: none;
    }
    
    .logo-name {
        font-size: 18px;
    }
    
    .header-right {
        gap: 6px;
    }
    
    .header-btn {
        padding: 8px 12px;
        font-size: 11px;
    }
    
    .mobile-menu-toggle {
        padding: 6px;
    }
    
    .mobile-menu-toggle svg {
        width: 20px;
        height: 20px;
    }
    
    .mobile-menu-content {
        width: 280px;
        max-width: 85vw;
    }
    
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    .footer {
        padding: 50px 0 30px;
    }
}

@media (max-width: 480px) {
    .top-bar {
        padding: 0;
    }
    
    .top-tab {
        padding: 8px 10px;
        font-size: 10px;
        flex: 1;
    }
    
    .header {
        padding: 8px 0;
    }
    
    .header-inner {
        padding: 0 10px;
    }
    
    .header-left {
        gap: 8px;
    }
    
    .logo-icon {
        width: 32px;
        height: 32px;
    }
    
    .logo-icon span {
        font-size: 16px;
    }
    
    .logo-text {
        display: none;
    }
    
    .logo-name {
        font-size: 16px;
    }
    
    .header-right {
        gap: 4px;
    }
    
    .header-btn {
        padding: 7px 10px;
        font-size: 10px;
    }
    
    .mobile-menu-toggle {
        padding: 5px;
    }
    
    .mobile-menu-toggle svg {
        width: 18px;
        height: 18px;
    }
    
    .mobile-menu-content {
        width: 100%;
        max-width: 100vw;
    }
    
    .footer-brand {
        max-width: 100%;
    }
}

<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/partials/_header_footer_styles.blade.php ENDPATH**/ ?>