<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <?php foreach($data_profil as $data_lembaga){ ?> <?php } ?>
    <title>Dashboard | <?php echo $data_lembaga->nama_lembaga ?></title>
    
    <link rel="icon" href="<?php echo base_url() ?>upload/<?php echo $data_lembaga->logo ?>" type="image/x-icon">
 
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
 
    <!-- Boxicons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" />
 
    <!-- Core CSS (Identik dengan Sneat Original) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
    
    <style>
        :root {
            --bs-primary: #696cff;
            --bs-primary-rgb: 105, 108, 255;
            --menu-bg: #ffffff;
            --body-bg: #f5f5f9;
        }
        body {
            font-family: 'Public Sans', sans-serif;
            background-color: var(--body-bg);
            margin: 0;
            overflow-x: hidden;
        }
        .layout-wrapper {
            display: flex;
            width: 100%;
        }
        .layout-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }
        .layout-menu {
            width: 260px;
            background: var(--menu-bg);
            height: calc(100vh - 64px);
            position: fixed;
            top: 64px;
            left: 0;
            box-shadow: 0 0.125rem 0.375rem 0 rgba(161, 172, 184, 0.12);
            z-index: 1000;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        /* Scrollable menu body */
        .menu-inner {
            list-style: none;
            padding: 0.5rem 1rem;
            margin: 0;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }
        /* Custom premium thin scrollbar */
        .menu-inner::-webkit-scrollbar {
            width: 4px;
        }
        .menu-inner::-webkit-scrollbar-track {
            background: transparent;
        }
        .menu-inner::-webkit-scrollbar-thumb {
            background: rgba(105, 108, 255, 0.15);
            border-radius: 10px;
        }
        .menu-inner::-webkit-scrollbar-thumb:hover {
            background: rgba(105, 108, 255, 0.35);
        }
        .layout-page {
            flex: 1;
            margin-left: 260px;
            margin-top: 64px;
            min-height: calc(100vh - 64px);
            display: flex;
            flex-direction: column;
            width: calc(100% - 260px);
        }
        .app-brand {
            height: 64px;
            min-height: 64px;
            flex-shrink: 0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(0,0,0,0.04);
        }
        .app-brand-link {
            display: flex;
            align-items: center;
            text-decoration: none !important;
        }
        .app-brand-link:hover {
            text-decoration: none !important;
        }
        .app-brand-text {
            font-size: 1.35rem;
            font-weight: 700;
            color: #566a7f !important;
            margin-left: 0.5rem;
            text-decoration: none !important;
        }
        .hide-arrow::after {
            display: none !important;
        }
        .menu-header {
            font-size: 0.75rem;
            color: #a1acb8;
            text-transform: uppercase;
            padding: 1.5rem 1rem 0.5rem 1rem;
            font-weight: 600;
        }
        .menu-item a {
            display: flex;
            align-items: center;
            padding: 0.625rem 1rem;
            color: #697a8d;
            text-decoration: none;
            border-radius: 0.375rem;
            margin-bottom: 0.125rem;
        }
        .menu-item.active > a {
            background-color: rgba(105, 108, 255, 0.1) !important;
            color: var(--bs-primary) !important;
            font-weight: 600;
        }
        .menu-inner > .menu-item.active > a::before {
            content: "";
            position: absolute;
            right: 0;
            width: 4px;
            height: 24px;
            background-color: var(--bs-primary);
            border-radius: 4px 0 0 4px;
        }
        /* ========== Accordion Toggle System ========== */
        /* Toggle arrow (chevron) on parent menu items */
        .menu-toggle {
            position: relative;
        }
        .menu-toggle::after {
            content: "";
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%) rotate(0deg);
            width: 7px;
            height: 7px;
            border-right: 1.5px solid #697a8d;
            border-bottom: 1.5px solid #697a8d;
            transition: transform 0.25s ease;
        }
        /* Rotate chevron when menu is open */
        .menu-item.open > .menu-toggle::after {
            transform: translateY(-50%) rotate(45deg);
        }
        /* Sub-menu: hidden by default, animated slide */
        .menu-sub {
            padding: 0 !important;
            margin: 0;
            list-style: none;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }
        /* Show sub-menu when parent has .open class */
        .menu-item.open > .menu-sub {
            max-height: 500px;
            padding: 0.25rem 0 0.5rem 0 !important;
        }
        /* Sub-menu item positioning */
        .menu-sub .menu-item {
            position: relative;
        }
        /* Sub-menu link styling with circle bullet */
        .menu-sub .menu-link {
            padding: 0.5rem 1rem 0.5rem 2.8rem !important;
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            color: #697a8d !important;
            text-decoration: none;
            position: relative;
            background: transparent !important;
            font-weight: normal;
            transition: color 0.15s ease, background 0.15s ease;
        }
        .menu-sub .menu-link:hover {
            background: rgba(105, 108, 255, 0.04) !important;
            color: #696cff !important;
        }
        /* Circle bullet indicator */
        .menu-sub .menu-link::before {
            content: "";
            position: absolute;
            left: 1.6rem;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #b4bdc6;
            transition: all 0.2s ease;
        }
        /* Active sub-menu item */
        .menu-sub .menu-item.active > .menu-link {
            color: #696cff !important;
            font-weight: 600 !important;
        }
        .menu-sub .menu-item.active > .menu-link::before {
            background-color: #696cff;
            transform: scale(1.3);
            box-shadow: 0 0 0 3px rgba(105, 108, 255, 0.15);
        }
        .menu-sub .menu-link:hover::before {
            background-color: #696cff;
        }
        /* ========== End Accordion ========== */
        .menu-icon {
            margin-right: 0.75rem;
            font-size: 1.25rem;
        }
        .navbar-sneat {
            height: 64px;
            margin: 1rem 1.5rem 0;
            padding: 0 1.5rem;
            background: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 0 0.375rem 0 rgba(161, 172, 184, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar-sneat-fixed {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            z-index: 1050;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
        }
        .card {
            border: none;
            box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
            border-radius: 0.5rem;
            background: #fff;
        }
        .card-header {
            background: transparent;
            border-bottom: none;
            padding: 1.5rem;
        }
        .btn-primary { background-color: var(--bs-primary); border-color: var(--bs-primary); box-shadow: 0 0.125rem 0.375rem 0 rgba(105, 108, 255, 0.4); }
        .bg-label-primary { background: #e7e7ff !important; color: #696cff !important; }
        .avatar { width: 38px; height: 38px; border-radius: 50%; }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        
        /* Custom Sneat Image Width Classes */
        .w-px-32 { width: 32px !important; height: 32px !important; object-fit: cover; }
        .w-px-40 { width: 40px !important; height: 40px !important; object-fit: cover; }
        .w-px-50 { width: 50px !important; height: 50px !important; object-fit: cover; }
        
        /* Utility */
        .text-primary { color: var(--bs-primary) !important; }
        
        .logo-wrapper {
            width: 236px;
            display: flex;
            align-items: center;
        }
        @media (max-width: 992px) {
            .logo-wrapper {
                width: auto !important;
            }
        }

        /* Navbar Layout Sections */
        .navbar-sneat-fixed {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 1.5rem !important;
        }
        .navbar-left-section {
            display: flex;
            align-items: center;
            flex: 1 1 0%;
        }
        .navbar-center-section {
            display: flex;
            align-items: center;
            flex-grow: 1;
            justify-content: flex-start;
        }
        .navbar-right-section {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex: 1 1 0%;
        }

        /* Mobile Adjustments (max-width: 992px) */
        @media (max-width: 992px) {
            .navbar-sneat-fixed {
                display: grid !important;
                grid-template-columns: 1fr auto 1fr !important;
                align-items: center !important;
                width: 100% !important;
                padding: 0 1rem !important;
            }
            .navbar-left-section {
                display: flex !important;
                justify-content: flex-start !important;
                flex: none !important;
            }
            .navbar-center-section {
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                flex-grow: 0 !important;
            }
            .navbar-right-section {
                display: flex !important;
                justify-content: flex-end !important;
                flex: none !important;
            }
        }

        /* Custom Modern Scrollbar for Responsive Tables */
        .table-responsive::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .table-responsive::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.03);
            border-radius: 4px;
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: rgba(105, 108, 255, 0.15);
            border-radius: 4px;
            transition: all 0.3s;
        }
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: rgba(105, 108, 255, 0.35);
        }

        /* Beautiful Stacked Card Headers & Buttons on Mobile */
        @media (max-width: 768px) {
            .card-header.d-flex.justify-content-between {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px !important;
                padding: 1.25rem !important;
            }
            .card-header.d-flex.justify-content-between > h5 {
                font-size: 1.1rem !important;
                font-weight: 700 !important;
                color: #566a7f !important;
            }
            .card-header.d-flex.justify-content-between .d-flex.gap-2,
            .card-header.d-flex.justify-content-between .d-flex.gap-3 {
                width: 100% !important;
                display: flex !important;
                flex-direction: row !important;
                gap: 8px !important;
            }
            .card-header.d-flex.justify-content-between .d-flex.gap-2 > *,
            .card-header.d-flex.justify-content-between .d-flex.gap-3 > * {
                flex: 1 1 auto !important;
                width: 100% !important;
                justify-content: center !important;
                display: flex !important;
            }
            .card-header.d-flex.justify-content-between .d-flex.gap-2 > * .btn,
            .card-header.d-flex.justify-content-between .d-flex.gap-3 > * .btn,
            .card-header.d-flex.justify-content-between .d-flex.gap-2 .btn,
            .card-header.d-flex.justify-content-between .d-flex.gap-3 .btn {
                width: 100% !important;
                white-space: nowrap !important;
                justify-content: center !important;
            }
        }
        
        .container-p-y {
            padding-top: 1.8rem !important;
            padding-bottom: 1.8rem !important;
        }
        
        @media (max-width: 992px) {
            .layout-menu { transform: translateX(-100%); }
            .layout-page { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
