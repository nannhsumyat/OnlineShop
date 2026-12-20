<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Shop quality products at great prices." />
        <meta name="author" content="" />
        <title>Online Shop</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&display=swap" rel="stylesheet">
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{asset('front-assets/css/styles.css')}}" rel="stylesheet" />
        <style>
            :root {
                --shop-primary: #1f5c45;
                --shop-primary-dark: #184a38;
                --shop-primary-soft: #e8f1ed;
                --shop-accent: #e9b44c;
                --shop-text: #1f2937;
                --shop-muted: #6b7280;
                --shop-bg: #f7f8f6;
                --shop-surface: #ffffff;
                --shop-border: #e5e7eb;
                --shop-radius: 12px;
                --shop-radius-sm: 8px;
                --shop-shadow: 0 1px 2px rgba(0,0,0,0.04), 0 6px 16px rgba(0,0,0,0.04);
                --shop-shadow-lg: 0 10px 30px rgba(0,0,0,0.08);
                --shop-transition: 180ms cubic-bezier(0.2, 0.8, 0.2, 1);
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                font-family: 'DM Sans', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                color: var(--shop-text);
                background-color: var(--shop-bg);
                line-height: 1.6;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            main.site-main {
                flex: 1 0 auto;
            }

            /* Announcement bar */
            .announcement-bar {
                background-color: var(--shop-primary);
                color: #f0f7f4;
                font-size: 0.8125rem;
                letter-spacing: 0.01em;
                padding: 0.6rem 0;
            }
            .announcement-bar a {
                color: #fff;
                text-decoration: underline;
                text-underline-offset: 2px;
            }
            .announcement-bar .announcement-inner {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 1.5rem;
                flex-wrap: wrap;
                text-align: center;
            }
            .announcement-bar .announcement-item {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
            }
            .announcement-bar i {
                font-size: 0.9rem;
                opacity: 0.9;
            }

            /* Navbar */
            .site-header {
                background: var(--shop-surface);
                border-bottom: 1px solid var(--shop-border);
                position: sticky;
                top: 0;
                z-index: 1030;
                backdrop-filter: saturate(140%) blur(10px);
                background-color: rgba(255, 255, 255, 0.96);
            }
            .site-navbar {
                padding: 0.9rem 0;
            }
            .site-navbar .navbar-brand {
                font-weight: 700;
                font-size: 1.4rem;
                color: var(--shop-text);
                letter-spacing: -0.01em;
                display: inline-flex;
                align-items: center;
                gap: 0.55rem;
                padding: 0;
                margin-right: 2rem;
            }
            .site-navbar .navbar-brand:hover {
                color: var(--shop-primary);
            }
            .brand-mark {
                width: 38px;
                height: 38px;
                background: var(--shop-primary);
                color: #fff;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.1rem;
                flex-shrink: 0;
            }
            .brand-mark i {
                line-height: 1;
            }

            .site-navbar .nav-link {
                color: #4b5563;
                font-weight: 500;
                font-size: 0.9375rem;
                padding: 0.55rem 0.9rem;
                border-radius: 8px;
                transition: color var(--shop-transition), background-color var(--shop-transition);
            }
            .site-navbar .nav-link:hover,
            .site-navbar .nav-link:focus {
                color: var(--shop-primary);
                background-color: #f6f8f7;
            }
            .site-navbar .nav-link.active {
                color: var(--shop-primary);
                font-weight: 600;
                background-color: var(--shop-primary-soft);
            }
            .site-navbar .dropdown-menu {
                border: 1px solid var(--shop-border);
                border-radius: 12px;
                box-shadow: var(--shop-shadow-lg);
                padding: 0.5rem;
                margin-top: 0.6rem;
                min-width: 200px;
            }
            .site-navbar .dropdown-item {
                border-radius: 8px;
                padding: 0.6rem 0.85rem;
                font-size: 0.9375rem;
                color: #374151;
                transition: all var(--shop-transition);
            }
            .site-navbar .dropdown-item:hover,
            .site-navbar .dropdown-item:focus {
                background-color: var(--shop-primary-soft);
                color: var(--shop-primary);
            }
            .site-navbar .dropdown-divider {
                margin: 0.4rem 0.35rem;
                border-color: #edf0ee;
            }

            .navbar-toggler {
                border: 1px solid var(--shop-border);
                padding: 0.5rem 0.7rem;
                border-radius: 10px;
                box-shadow: none !important;
            }
            .navbar-toggler:focus {
                border-color: #cbd5d1;
                background-color: #f9faf9;
            }

            /* Nav actions */
            .nav-actions {
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }
            .btn-cart {
                display: inline-flex;
                align-items: center;
                gap: 0.55rem;
                padding: 0.6rem 1.1rem;
                border-radius: 10px;
                border: 1px solid #d7ddd9;
                background: #fff;
                color: var(--shop-text);
                font-weight: 600;
                font-size: 0.9375rem;
                text-decoration: none;
                transition: all var(--shop-transition);
                white-space: nowrap;
            }
            .btn-cart:hover {
                border-color: var(--shop-primary);
                color: var(--shop-primary);
                background: #fbfefd;
                transform: translateY(-1px);
                box-shadow: 0 4px 10px rgba(31, 92, 69, 0.08);
            }
            .btn-cart .cart-icon {
                font-size: 1.05rem;
                line-height: 1;
            }
            .cart-badge {
                min-width: 22px;
                height: 22px;
                padding: 0 0.4rem;
                border-radius: 999px;
                background: var(--shop-primary);
                color: #fff;
                font-size: 0.75rem;
                font-weight: 700;
                line-height: 22px;
                text-align: center;
                display: inline-block;
            }

            .auth-links {
                display: flex;
                align-items: center;
                gap: 0.4rem;
                margin-left: 0.25rem;
                padding-left: 1rem;
                border-left: 1px solid var(--shop-border);
            }
            .btn-login {
                padding: 0.6rem 0.9rem;
                font-weight: 600;
                font-size: 0.9375rem;
                color: #4b5563;
                text-decoration: none;
                border-radius: 10px;
                transition: all var(--shop-transition);
                white-space: nowrap;
            }
            .btn-login:hover {
                color: var(--shop-primary);
                background-color: #f6f8f7;
            }
            .btn-register {
                padding: 0.6rem 1.15rem;
                font-weight: 600;
                font-size: 0.9375rem;
                color: #fff;
                background-color: var(--shop-primary);
                border: 1px solid var(--shop-primary);
                text-decoration: none;
                border-radius: 10px;
                transition: all var(--shop-transition);
                white-space: nowrap;
            }
            .btn-register:hover {
                background-color: var(--shop-primary-dark);
                border-color: var(--shop-primary-dark);
                color: #fff;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(31, 92, 69, 0.18);
            }

            .user-menu-toggle {
                display: inline-flex;
                align-items: center;
                gap: 0.6rem;
                padding: 0.4rem 0.75rem 0.4rem 0.4rem;
                border-radius: 10px;
                color: var(--shop-text);
                text-decoration: none;
                font-weight: 600;
                font-size: 0.9375rem;
                transition: all var(--shop-transition);
                border: 1px solid transparent;
                white-space: nowrap;
            }
            .user-menu-toggle:hover,
            .user-menu-toggle:focus,
            .user-menu-toggle.show {
                background-color: #f6f8f7;
                color: var(--shop-primary);
            }
            .user-avatar {
                width: 34px;
                height: 34px;
                border-radius: 9px;
                background: var(--shop-primary-soft);
                color: var(--shop-primary);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.82rem;
                font-weight: 700;
                flex-shrink: 0;
            }
            .user-name {
                max-width: 140px;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Footer */
            .site-footer {
                background-color: #18211e;
                color: #d7ddd9;
                padding: 4rem 0 0;
                margin-top: auto;
            }
            .footer-brand {
                display: inline-flex;
                align-items: center;
                gap: 0.6rem;
                font-size: 1.35rem;
                font-weight: 700;
                color: #fff;
                text-decoration: none;
                margin-bottom: 1rem;
            }
            .footer-brand:hover {
                color: #fff;
            }
            .footer-brand .brand-mark {
                background: rgba(255,255,255,0.12);
                color: #fff;
            }
            .footer-about {
                color: #a8b5af;
                font-size: 0.9375rem;
                line-height: 1.75;
                max-width: 320px;
                margin-bottom: 1.25rem;
            }
            .footer-heading {
                color: #fff;
                font-size: 0.875rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                margin-bottom: 1.1rem;
            }
            .footer-links {
                list-style: none;
                padding: 0;
                margin: 0;
            }
            .footer-links li {
                margin-bottom: 0.7rem;
            }
            .footer-links a {
                color: #a8b5af;
                text-decoration: none;
                font-size: 0.9375rem;
                transition: color var(--shop-transition), padding-left var(--shop-transition);
                display: inline-block;
            }
            .footer-links a:hover {
                color: #fff;
                padding-left: 2px;
            }
            .footer-contact-item {
                display: flex;
                align-items: flex-start;
                gap: 0.75rem;
                color: #a8b5af;
                font-size: 0.9375rem;
                margin-bottom: 0.85rem;
                line-height: 1.6;
            }
            .footer-contact-item i {
                color: #8fb5a3;
                font-size: 1rem;
                margin-top: 0.15rem;
                flex-shrink: 0;
            }
            .footer-social {
                display: flex;
                align-items: center;
                gap: 0.6rem;
            }
            .footer-social a {
                width: 38px;
                height: 38px;
                border-radius: 10px;
                background: rgba(255,255,255,0.07);
                color: #d7ddd9;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                transition: all var(--shop-transition);
                font-size: 1rem;
            }
            .footer-social a:hover {
                background: var(--shop-primary);
                color: #fff;
                transform: translateY(-2px);
            }
            .footer-bottom {
                margin-top: 3rem;
                padding: 1.25rem 0;
                border-top: 1px solid rgba(255,255,255,0.1);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
            }
            .footer-copy {
                margin: 0;
                color: #8a9691;
                font-size: 0.875rem;
            }
            .footer-bottom-links {
                display: flex;
                align-items: center;
                gap: 1.25rem;
                flex-wrap: wrap;
            }
            .footer-bottom-links a {
                color: #8a9691;
                text-decoration: none;
                font-size: 0.875rem;
                transition: color var(--shop-transition);
            }
            .footer-bottom-links a:hover {
                color: #fff;
            }

            /* Responsive */
            @media (max-width: 991.98px) {
                .site-navbar .navbar-collapse {
                    margin-top: 1rem;
                    padding-top: 1rem;
                    border-top: 1px solid var(--shop-border);
                }
                .site-navbar .navbar-nav {
                    gap: 0.15rem;
                    margin-bottom: 1rem !important;
                }
                .site-navbar .nav-link {
                    padding: 0.7rem 0.85rem;
                }
                .nav-actions {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.75rem;
                    padding-top: 0.5rem;
                }
                .auth-links {
                    margin-left: 0;
                    padding-left: 0;
                    border-left: 0;
                    border-top: 1px solid var(--shop-border);
                    padding-top: 0.75rem;
                    flex-direction: column;
                    align-items: stretch;
                }
                .btn-cart,
                .btn-login,
                .btn-register,
                .user-menu-toggle {
                    width: 100%;
                    justify-content: center;
                }
                .user-menu-toggle {
                    justify-content: flex-start;
                }
                .user-menu-wrapper {
                    width: 100%;
                }
                .user-menu-wrapper .dropdown-menu {
                    width: 100%;
                }
                .site-navbar .dropdown-menu {
                    box-shadow: none;
                    border: 0;
                    border-left: 2px solid #e6ece9;
                    border-radius: 0;
                    padding: 0.25rem 0 0.25rem 0.5rem;
                    margin-top: 0.25rem;
                }
            }

            @media (max-width: 767.98px) {
                .announcement-bar .announcement-inner {
                    gap: 0.5rem 1rem;
                }
                .announcement-item.hide-mobile {
                    display: none;
                }
                .site-footer {
                    padding-top: 3rem;
                }
                .footer-bottom {
                    flex-direction: column;
                    align-items: flex-start;
                }
            }

            @media (max-width: 575.98px) {
                .site-navbar .navbar-brand {
                    font-size: 1.25rem;
                    margin-right: 1rem;
                }
                .brand-mark {
                    width: 34px;
                    height: 34px;
                }
            }
            /* Shared storefront styles */
            .page-hero {
                background: linear-gradient(135deg, #1b3f35 0%, #245847 55%, #2f6a57 100%);
                color: #fff;
                padding: 4.5rem 0;
                position: relative;
                overflow: hidden;
            }
            .page-hero::before {
                content: "";
                position: absolute;
                inset: 0;
                background-image: radial-gradient(rgba(255,255,255,0.12) 1px, transparent 1px);
                background-size: 22px 22px;
                opacity: 0.35;
                pointer-events: none;
            }
            .page-hero .container { position: relative; }
            .page-hero .hero-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                font-size: 0.8125rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #d6e7e0;
                margin-bottom: 1rem;
            }
            .page-hero .hero-title {
                font-size: clamp(2rem, 4.5vw, 3.25rem);
                font-weight: 700;
                line-height: 1.15;
                letter-spacing: -0.02em;
                margin-bottom: 1rem;
                color: #fff;
            }
            .page-hero .hero-text {
                font-size: 1.0625rem;
                color: #d8e6e0;
                max-width: 640px;
                margin: 0 auto;
                line-height: 1.75;
            }
            .page-hero .breadcrumb {
                margin: 0 0 1rem;
            }
            .page-hero .breadcrumb-item,
            .page-hero .breadcrumb-item a {
                color: #d2e3dc;
                font-size: 0.9rem;
                text-decoration: none;
            }
            .page-hero .breadcrumb-item a:hover { color: #fff; }
            .page-hero .breadcrumb-item.active { color: #fff; }
            .page-hero .breadcrumb-item + .breadcrumb-item::before { color: #9bb7ab; }

            .section-block { padding: 4rem 0; }
            .section-header {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 1rem;
                margin-bottom: 2rem;
                flex-wrap: wrap;
            }
            .section-eyebrow {
                display: inline-block;
                font-size: 0.78rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: var(--shop-primary);
                margin-bottom: 0.6rem;
            }
            .section-title {
                font-size: clamp(1.6rem, 3vw, 2.1rem);
                font-weight: 700;
                color: var(--shop-text);
                margin: 0;
                letter-spacing: -0.01em;
                line-height: 1.2;
            }
            .section-subtitle {
                color: var(--shop-muted);
                margin: 0.6rem 0 0;
                font-size: 1rem;
                max-width: 620px;
            }
            .section-count {
                color: var(--shop-muted);
                font-size: 0.9375rem;
                white-space: nowrap;
            }

            /* Product card */
            .product-card {
                background: var(--shop-surface);
                border: 1px solid var(--shop-border);
                border-radius: 16px;
                overflow: hidden;
                height: 100%;
                display: flex;
                flex-direction: column;
                transition: transform var(--shop-transition), box-shadow var(--shop-transition), border-color var(--shop-transition);
                box-shadow: 0 1px 2px rgba(0,0,0,0.03);
            }
            .product-card:hover {
                transform: translateY(-4px);
                box-shadow: var(--shop-shadow-lg);
                border-color: #d7e2dc;
            }
            .product-media {
                display: block;
                position: relative;
                aspect-ratio: 1 / 1;
                background: #f3f5f4;
                overflow: hidden;
            }
            .product-media img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: transform 300ms ease;
            }
            .product-card:hover .product-media img { transform: scale(1.03); }
            .product-badge {
                position: absolute;
                top: 0.9rem;
                left: 0.9rem;
                background: #fff;
                color: #b45309;
                font-size: 0.75rem;
                font-weight: 700;
                padding: 0.35rem 0.7rem;
                border-radius: 999px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.08);
                z-index: 1;
            }
            .product-body {
                padding: 1.15rem 1.15rem 0.5rem;
                display: flex;
                flex-direction: column;
                gap: 0.35rem;
                flex: 1 1 auto;
            }
            .product-category {
                font-size: 0.75rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                color: #7a8a84;
                margin: 0;
            }
            .product-name {
                font-size: 1rem;
                font-weight: 600;
                color: var(--shop-text);
                margin: 0;
                line-height: 1.4;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                min-height: 2.8em;
            }
            .product-name a {
                color: inherit;
                text-decoration: none;
            }
            .product-name a:hover { color: var(--shop-primary); }
            .product-price {
                display: flex;
                align-items: center;
                gap: 0.55rem;
                flex-wrap: wrap;
                margin-top: 0.25rem;
            }
            .price-current {
                font-size: 1.05rem;
                font-weight: 700;
                color: var(--shop-primary);
            }
            .price-original {
                font-size: 0.875rem;
                color: #9aa3a0;
                text-decoration: line-through;
            }
            .product-actions {
                padding: 0.9rem 1.15rem 1.15rem;
                display: grid;
                grid-template-columns: 1fr 1.2fr;
                gap: 0.65rem;
                margin-top: auto;
            }
            .btn-brand {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.45rem;
                padding: 0.7rem 1rem;
                border-radius: 10px;
                font-size: 0.9rem;
                font-weight: 600;
                border: 1px solid var(--shop-primary);
                background: var(--shop-primary);
                color: #fff;
                text-decoration: none;
                transition: all var(--shop-transition);
                white-space: nowrap;
                cursor: pointer;
            }
            .btn-brand:hover {
                background: var(--shop-primary-dark);
                border-color: var(--shop-primary-dark);
                color: #fff;
                transform: translateY(-1px);
            }
            .btn-brand-outline {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.45rem;
                padding: 0.7rem 1rem;
                border-radius: 10px;
                font-size: 0.9rem;
                font-weight: 600;
                border: 1px solid #d5ddd9;
                background: #fff;
                color: var(--shop-text);
                text-decoration: none;
                transition: all var(--shop-transition);
                white-space: nowrap;
                cursor: pointer;
            }
            .btn-brand-outline:hover {
                border-color: var(--shop-primary);
                color: var(--shop-primary);
                background: #fbfefd;
            }
            .btn-brand:focus-visible,
            .btn-brand-outline:focus-visible,
            .form-control:focus,
            .form-select:focus {
                outline: none;
                box-shadow: 0 0 0 4px rgba(31, 92, 69, 0.1);
                border-color: #8fb5a3;
            }

            /* Product detail */
            .product-detail-card {
                background: var(--shop-surface);
                border: 1px solid var(--shop-border);
                border-radius: 20px;
                box-shadow: var(--shop-shadow);
                overflow: hidden;
            }
            .product-detail-media {
                background: #f3f5f4;
                padding: 2rem;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100%;
            }
            .product-detail-media img {
                width: 100%;
                max-height: 560px;
                object-fit: contain;
                border-radius: 12px;
                mix-blend-mode: multiply;
            }
            .product-detail-body { padding: 2.5rem; }
            .product-meta {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                font-size: 0.82rem;
                font-weight: 600;
                color: #6b7c76;
                background: #f4f7f6;
                padding: 0.45rem 0.8rem;
                border-radius: 999px;
                margin-bottom: 1.25rem;
            }
            .product-detail-title {
                font-size: clamp(1.75rem, 3vw, 2.6rem);
                font-weight: 700;
                color: var(--shop-text);
                line-height: 1.2;
                letter-spacing: -0.02em;
                margin-bottom: 1rem;
            }
            .product-detail-price {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                flex-wrap: wrap;
                margin-bottom: 1.5rem;
                padding-bottom: 1.5rem;
                border-bottom: 1px solid var(--shop-border);
            }
            .product-detail-price .price-current { font-size: 1.75rem; }
            .product-detail-price .price-original { font-size: 1rem; }
            .discount-pill {
                background: #fff7e6;
                color: #b45309;
                font-size: 0.78rem;
                font-weight: 700;
                padding: 0.35rem 0.7rem;
                border-radius: 999px;
            }
            .product-description {
                color: #5f6b67;
                font-size: 1rem;
                line-height: 1.85;
                margin-bottom: 2rem;
            }
            .detail-purchase {
                display: flex;
                align-items: stretch;
                gap: 0.85rem;
                flex-wrap: wrap;
                margin-bottom: 1.75rem;
            }
            .qty-control {
                display: flex;
                align-items: center;
                border: 1px solid #d5ddd9;
                border-radius: 10px;
                overflow: hidden;
                background: #fff;
            }
            .qty-control .qty-label {
                padding: 0 0.9rem;
                font-size: 0.82rem;
                font-weight: 600;
                color: var(--shop-muted);
                border-right: 1px solid #e7ecea;
                align-self: stretch;
                display: inline-flex;
                align-items: center;
                background: #fafbfa;
            }
            .qty-control .qty-input {
                width: 72px;
                border: 0;
                text-align: center;
                font-weight: 600;
                color: var(--shop-text);
                padding: 0.75rem 0.5rem;
                background: transparent;
            }
            .qty-control .qty-input:focus { outline: none; }
            .detail-purchase .btn-brand { padding: 0.8rem 1.6rem; min-width: 180px; }
            .product-perks {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.85rem;
                padding-top: 1.5rem;
                border-top: 1px solid var(--shop-border);
            }
            .perk-item {
                display: flex;
                align-items: flex-start;
                gap: 0.7rem;
                font-size: 0.9rem;
                color: #5f6b67;
            }
            .perk-item i {
                color: var(--shop-primary);
                font-size: 1rem;
                margin-top: 0.1rem;
            }
            .perk-item strong { display: block; color: var(--shop-text); font-size: 0.88rem; margin-bottom: 0.1rem; }

            /* Cart */
            .cart-card {
                background: var(--shop-surface);
                border: 1px solid var(--shop-border);
                border-radius: 18px;
                box-shadow: var(--shop-shadow);
                overflow: hidden;
            }
            .cart-card-header {
                padding: 1.25rem 1.5rem;
                border-bottom: 1px solid var(--shop-border);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
                background: #fcfdfc;
            }
            .cart-card-header h2 {
                font-size: 1.1rem;
                font-weight: 700;
                margin: 0;
                color: var(--shop-text);
            }
            .cart-card-header p {
                margin: 0;
                color: var(--shop-muted);
                font-size: 0.875rem;
            }
            .cart-table {
                margin: 0;
                vertical-align: middle;
            }
            .cart-table thead th {
                background: #f7f9f8;
                color: #5f6b67;
                font-size: 0.78rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                padding: 1rem 1.25rem;
                border-bottom: 1px solid var(--shop-border);
                white-space: nowrap;
            }
            .cart-table tbody td {
                padding: 1.1rem 1.25rem;
                border-bottom: 1px solid #eff2f1;
                color: var(--shop-text);
                font-size: 0.9375rem;
                white-space: nowrap;
            }
            .cart-table tbody tr:hover { background: #fafcfb; }
            .cart-table .cart-item-name { font-weight: 600; color: var(--shop-text); }
            .cart-table .cart-item-img {
                width: 64px;
                height: 64px;
                object-fit: cover;
                border-radius: 10px;
                border: 1px solid var(--shop-border);
                background: #f6f7f6;
            }
            .cart-table .qty-wrap {
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
            }
            .cart-table .qty-btn {
                width: 30px;
                height: 30px;
                border-radius: 8px;
                border: 1px solid #d7ddd9;
                background: #fff;
                color: var(--shop-text);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-weight: 600;
                line-height: 1;
                cursor: pointer;
                transition: all var(--shop-transition);
            }
            .cart-table .qty-btn:hover {
                border-color: var(--shop-primary);
                color: var(--shop-primary);
                background: var(--shop-primary-soft);
            }
            .cart-table .qty-value { min-width: 1rem; text-align: center; font-weight: 600; }
            .cart-table .cart-amount { font-weight: 700; color: var(--shop-primary); }
            .cart-table tfoot td,
            .cart-table .cart-total-row td {
                padding: 1.1rem 1.25rem;
                background: #f7f9f8;
                border-bottom: 0;
                font-weight: 700;
                color: var(--shop-text);
            }
            .cart-table .cart-total-row td:last-child,
            .cart-table tfoot td:last-child,
            .cart-table tbody td[colspan] {
                font-weight: 700;
                color: var(--shop-text);
                background: #f7f9f8;
            }
            .cart-table .cart-total-row td:last-child,
            .cart-table tfoot td:last-child,
            .cart-table tbody tr:last-child td:last-child {
                color: var(--shop-primary);
                font-size: 1.05rem;
            }
            .cart-empty {
                padding: 3.5rem 1.5rem;
                text-align: center;
                color: var(--shop-muted);
            }
            .cart-empty i {
                font-size: 2.5rem;
                color: #b7c5bf;
                display: block;
                margin-bottom: 0.75rem;
            }
            .cart-empty p { margin: 0; }

            .checkout-card {
                background: var(--shop-surface);
                border: 1px solid var(--shop-border);
                border-radius: 18px;
                box-shadow: var(--shop-shadow);
                padding: 1.75rem;
                position: sticky;
                top: 90px;
            }
            .checkout-card h3 {
                font-size: 1.15rem;
                font-weight: 700;
                color: var(--shop-text);
                margin-bottom: 0.35rem;
            }
            .checkout-card .checkout-sub {
                color: var(--shop-muted);
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
                padding-bottom: 1.25rem;
                border-bottom: 1px solid var(--shop-border);
            }
            .form-label {
                font-size: 0.875rem;
                font-weight: 600;
                color: #374151;
                margin-bottom: 0.5rem;
            }
            .form-control, .form-select {
                border: 1px solid #d5ddd9;
                border-radius: 10px;
                padding: 0.75rem 0.95rem;
                font-size: 0.9375rem;
                color: var(--shop-text);
                background-color: #fff;
                transition: border-color var(--shop-transition), box-shadow var(--shop-transition);
            }
            .form-control::placeholder { color: #9aa3a0; }
            .checkout-note {
                display: flex;
                gap: 0.6rem;
                align-items: flex-start;
                font-size: 0.82rem;
                color: #6b7c76;
                background: #f6f8f7;
                padding: 0.85rem 1rem;
                border-radius: 10px;
                margin-top: 1rem;
            }
            .checkout-note i { color: var(--shop-primary); margin-top: 0.1rem; }

            .pagination { gap: 0.35rem; flex-wrap: wrap; }
            .page-link {
                border: 1px solid #dbe3df;
                color: #4b5a56;
                border-radius: 8px !important;
                padding: 0.55rem 0.85rem;
                font-weight: 500;
                font-size: 0.9rem;
            }
            .page-link:hover {
                background: var(--shop-primary-soft);
                color: var(--shop-primary);
                border-color: #c9d9d2;
            }
            .page-item.active .page-link {
                background: var(--shop-primary);
                border-color: var(--shop-primary);
                color: #fff;
            }
            .page-item.disabled .page-link { color: #a0aaa7; background: #f9faf9; }

            @media (max-width: 991.98px) {
                .page-hero { padding: 3.5rem 0; }
                .product-detail-body { padding: 1.75rem; }
                .product-detail-media { padding: 1.25rem; }
                .checkout-card { position: static; }
            }
            @media (max-width: 767.98px) {
                .section-block { padding: 3rem 0; }
                .product-actions { grid-template-columns: 1fr; }
                .product-detail-price .price-current { font-size: 1.5rem; }
                .product-perks { grid-template-columns: 1fr; }
                .cart-card-header { padding: 1rem 1.1rem; }
            }
            @media (max-width: 575.98px) {
                .page-hero { padding: 2.75rem 0; }
                .product-body { padding: 1rem 1rem 0.35rem; }
                .product-actions { padding: 0.75rem 1rem 1rem; }
                .detail-purchase { flex-direction: column; align-items: stretch; }
                .detail-purchase .btn-brand { width: 100%; }
                .qty-control { width: 100%; }
                .qty-control .qty-input { flex: 1; width: auto; }
            }

            /* Auth pages */
            .auth-shell {
                padding: 3.5rem 0 4rem;
            }
            .auth-card {
                background: var(--shop-surface);
                border: 1px solid var(--shop-border);
                border-radius: 20px;
                box-shadow: var(--shop-shadow-lg);
                overflow: hidden;
            }
            .auth-card-body {
                padding: 2.25rem 2rem;
            }
            .auth-brand {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 56px;
                height: 56px;
                border-radius: 16px;
                background: var(--shop-primary-soft);
                color: var(--shop-primary);
                font-size: 1.5rem;
                margin-bottom: 1.25rem;
            }
            .auth-header {
                margin-bottom: 1.75rem;
            }
            .auth-eyebrow {
                display: inline-block;
                font-size: 0.78rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: var(--shop-primary);
                margin-bottom: 0.5rem;
            }
            .auth-title {
                font-size: 1.75rem;
                font-weight: 700;
                color: var(--shop-text);
                margin: 0 0 0.5rem;
                letter-spacing: -0.01em;
                line-height: 1.2;
            }
            .auth-subtitle {
                color: var(--shop-muted);
                font-size: 0.95rem;
                margin: 0;
                line-height: 1.7;
            }
            .auth-form .form-label {
                font-size: 0.875rem;
                font-weight: 600;
                color: #374151;
                margin-bottom: 0.5rem;
            }
            .auth-form .form-control {
                padding: 0.8rem 1rem;
                border-radius: 10px;
                border: 1px solid #d5ddd9;
                font-size: 0.9375rem;
                min-height: 48px;
            }
            .auth-form .form-control:focus {
                border-color: #8fb5a3;
                box-shadow: 0 0 0 4px rgba(31, 92, 69, 0.1);
            }
            .auth-form .form-control.is-invalid {
                border-color: #dc3545;
            }
            .auth-form .form-control.is-invalid:focus {
                box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
            }
            .auth-password-wrap {
                position: relative;
            }
            .auth-password-wrap .form-control {
                padding-right: 3rem;
            }
            .auth-password-toggle {
                position: absolute;
                top: 50%;
                right: 0.75rem;
                transform: translateY(-50%);
                border: 0;
                background: transparent;
                color: #6b7280;
                padding: 0.25rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                line-height: 1;
                font-size: 1.05rem;
            }
            .auth-password-toggle:hover {
                color: var(--shop-primary);
            }
            .auth-password-toggle:focus-visible {
                outline: none;
                box-shadow: 0 0 0 4px rgba(31, 92, 69, 0.1);
                border-radius: 6px;
            }
            .auth-meta-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
                margin-bottom: 1.5rem;
            }
            .auth-meta-row .form-check {
                margin: 0;
                min-height: auto;
            }
            .auth-meta-row .form-check-label {
                color: #4b5563;
                font-size: 0.9rem;
            }
            .auth-meta-row .form-check-input {
                border-color: #cfd8d4;
            }
            .auth-meta-row .form-check-input:checked {
                background-color: var(--shop-primary);
                border-color: var(--shop-primary);
            }
            .auth-meta-row .form-check-input:focus {
                box-shadow: 0 0 0 4px rgba(31, 92, 69, 0.1);
                border-color: #8fb5a3;
            }
            .auth-link {
                color: var(--shop-primary);
                font-weight: 600;
                font-size: 0.9rem;
                text-decoration: none;
            }
            .auth-link:hover {
                color: var(--shop-primary-dark);
                text-decoration: underline;
                text-underline-offset: 2px;
            }
            .auth-submit {
                width: 100%;
                padding: 0.85rem 1.25rem;
                border-radius: 10px;
                border: 1px solid var(--shop-primary);
                background: var(--shop-primary);
                color: #fff;
                font-size: 0.95rem;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                transition: all var(--shop-transition);
                min-height: 48px;
            }
            .auth-submit:hover {
                background: var(--shop-primary-dark);
                border-color: var(--shop-primary-dark);
                color: #fff;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(31, 92, 69, 0.18);
            }
            .auth-submit:focus-visible {
                outline: none;
                box-shadow: 0 0 0 4px rgba(31, 92, 69, 0.12);
            }
            .auth-footer {
                margin-top: 1.5rem;
                padding-top: 1.25rem;
                border-top: 1px solid var(--shop-border);
                text-align: center;
                font-size: 0.9375rem;
                color: var(--shop-muted);
            }
            .auth-footer p {
                margin: 0;
            }
            .auth-side {
                background: linear-gradient(180deg, #f3f8f6 0%, #eef5f2 100%);
                border-left: 1px solid var(--shop-border);
                padding: 2.25rem 2rem;
                height: 100%;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            .auth-side-title {
                font-size: 1.1rem;
                font-weight: 700;
                color: var(--shop-text);
                margin-bottom: 0.75rem;
            }
            .auth-side-text {
                color: #5f6b67;
                font-size: 0.92rem;
                line-height: 1.75;
                margin-bottom: 1.25rem;
            }
            .auth-perks {
                list-style: none;
                padding: 0;
                margin: 0;
                display: flex;
                flex-direction: column;
                gap: 0.85rem;
            }
            .auth-perks li {
                display: flex;
                align-items: flex-start;
                gap: 0.75rem;
                color: #4b5a56;
                font-size: 0.9rem;
                line-height: 1.6;
            }
            .auth-perks i {
                color: var(--shop-primary);
                font-size: 1rem;
                margin-top: 0.15rem;
                flex-shrink: 0;
            }
            .auth-note {
                display: flex;
                gap: 0.6rem;
                align-items: flex-start;
                font-size: 0.82rem;
                color: #6b7c76;
                background: #f6f8f7;
                padding: 0.85rem 1rem;
                border-radius: 10px;
                margin-top: 1rem;
            }
            .auth-note i {
                color: var(--shop-primary);
                margin-top: 0.1rem;
            }
            .auth-file-hint {
                display: block;
                margin-top: 0.45rem;
                font-size: 0.8rem;
                color: var(--shop-muted);
            }
            @media (max-width: 991.98px) {
                .auth-side {
                    border-left: 0;
                    border-top: 1px solid var(--shop-border);
                    padding: 1.75rem 2rem;
                }
            }
            @media (max-width: 575.98px) {
                .auth-shell {
                    padding: 2rem 0 2.5rem;
                }
                .auth-card-body,
                .auth-side {
                    padding: 1.5rem;
                }
                .auth-title {
                    font-size: 1.55rem;
                }
                .auth-meta-row {
                    flex-direction: column;
                    align-items: flex-start;
                }
            }
        </style>
    </head>
    <body>
        <!-- Announcement Bar -->
        <div class="announcement-bar">
            <div class="container px-4 px-lg-5">
                <div class="announcement-inner">
                    <span class="announcement-item">
                        <i class="bi bi-truck"></i>
                        <span>Free delivery on orders over $50</span>
                    </span>
                    <span class="announcement-item hide-mobile">
                        <i class="bi bi-shield-check"></i>
                        <span>Secure checkout</span>
                    </span>
                    <span class="announcement-item hide-mobile">
                        <i class="bi bi-arrow-repeat"></i>
                        <span>Easy returns</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <header class="site-header">
            <nav class="navbar navbar-expand-lg site-navbar">
                <div class="container px-4 px-lg-5">
                    <a class="navbar-brand" href="{{ route('shop') }}">
                        <span class="brand-mark"><i class="bi bi-bag-heart-fill"></i></span>
                        <span>Online Shop</span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('shop') ? 'active' : '' }}" aria-current="page" href="{{ route('shop') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#!">About</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('item.categories') ? 'active' : '' }}" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    @php
                                        $categories = \App\Models\Category::all();
                                    @endphp
                                    @forelse($categories as $category)
                                        <li><a href="{{ route('item.categories', $category->id) }}" class="dropdown-item">{{ $category->name }}</a></li>
                                    @empty
                                        <li><span class="dropdown-item text-muted">No categories yet</span></li>
                                    @endforelse
                                </ul>
                            </li>
                        </ul>

                        <div class="nav-actions">
                            <a href="{{ route('item-carts.carts') }}" class="btn-cart" aria-label="View cart">
                                <i class="bi bi-bag cart-icon"></i>
                                <span>Cart</span>
                                <span class="cart-badge" id="count_item">0</span>
                            </a>

                            @guest
                                <div class="auth-links">
                                    <a href="/login" class="btn-login">Log in</a>
                                    <a href="/register" class="btn-register">Sign up</a>
                                </div>
                            @else
                                <div class="auth-links">
                                    <div class="dropdown user-menu-wrapper">
                                        <a href="#" class="user-menu-toggle dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <span class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                            <span class="user-name">{{ Auth::user()->name }}</span>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li class="px-3 py-2">
                                                <div class="fw-semibold text-dark small">{{ Auth::user()->name }}</div>
                                                <div class="text-muted small">Welcome back</div>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            @if(Auth::user()->role == 'User')
                                                <li>
                                                    <a href="" class="dropdown-item"><i class="bi bi-person me-2"></i>Profile</a>
                                                </li>
                                            @else
                                                <li>
                                                    <a href="/backend" class="dropdown-item"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a>
                                                </li>
                                            @endif
                                            <li>
                                                <a href="{{ route('logout') }}" class="dropdown-item text-danger"
                                                onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">
                                                    <i class="bi bi-box-arrow-right me-2"></i>{{ __('Logout') }}
                                                </a>
                                                <form action="{{ route('logout') }}" id="logout-form" method="POST" class="d-none">
                                                    @csrf
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <main class="site-main">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="site-footer">
            <div class="container px-4 px-lg-5">
                <div class="row g-4 g-lg-5">
                    <div class="col-12 col-md-6 col-lg-4">
                        <a class="footer-brand" href="{{ route('shop') }}">
                            <span class="brand-mark"><i class="bi bi-bag-heart-fill"></i></span>
                            <span>Online Shop</span>
                        </a>
                        <p class="footer-about">Your everyday destination for quality products. Simple shopping, reliable service, and a smooth experience from browse to checkout.</p>
                        <div class="footer-social">
                            <a href="#!" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#!" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#!" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 col-lg-2">
                        <h6 class="footer-heading">Shop</h6>
                        <ul class="footer-links">
                            <li><a href="{{ route('shop') }}">Home</a></li>
                            <li><a href="#!">About</a></li>
                            <li><a href="{{ route('item-carts.carts') }}">Cart</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-3 col-lg-2">
                        <h6 class="footer-heading">Account</h6>
                        <ul class="footer-links">
                            @guest
                                <li><a href="/login">Log in</a></li>
                                <li><a href="/register">Sign up</a></li>
                            @else
                                @if(Auth::user()->role == 'User')
                                    <li><a href="">Profile</a></li>
                                @else
                                    <li><a href="/backend">Admin Panel</a></li>
                                @endif
                                <li><a href="{{ route('item-carts.carts') }}">My Cart</a></li>
                            @endguest
                        </ul>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <h6 class="footer-heading">Get in touch</h6>
                        <div class="footer-contact-item">
                            <i class="bi bi-geo-alt"></i>
                            <span>123 Market Street, City, Country</span>
                        </div>
                        <div class="footer-contact-item">
                            <i class="bi bi-envelope"></i>
                            <span>support@onlineshop.com</span>
                        </div>
                        <div class="footer-contact-item">
                            <i class="bi bi-clock"></i>
                            <span>Mon &ndash; Sat: 9:00 AM &ndash; 6:00 PM</span>
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p class="footer-copy">Copyright &copy; Online Shop {{ date('Y') }}. All rights reserved.</p>
                    <div class="footer-bottom-links">
                        <a href="#!">Privacy Policy</a>
                        <a href="#!">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- JQuery -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="{{ asset('front-assets/js/scripts.js') }}"></script>
        <!-- Add to cart -->
        <script src="{{ asset('front-assets/js/add_to_cart.js') }}"></script>
        @yield('script')
    </body>
</html>
