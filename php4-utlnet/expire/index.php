<?php
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
require_once dirname(dirname(__FILE__)) . '/site_titles_helper.php';
$site_titles = cs2_load_site_titles(dirname(dirname(__FILE__)));
$main_site_title = $site_titles['mainTitle'];
$default_logo_url = 'https://i.pinimg.com/1200x/aa/0f/2b/aa0f2bd873a441d87e92e4c408031307.jpg';
$logo_file_path = dirname(__FILE__) . '/../data/logo.php';
$logo_url = file_exists($logo_file_path) ? ('../api.php?action=logo&v=' . @filemtime($logo_file_path)) : $default_logo_url;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Expiring Certifications Check - <?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></title>
    <meta name="description" content="Read-only employee certification expiration check page (no login required)." />
    <link id="appFavicon" rel="icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" />
    <link id="appShortcutIcon" rel="shortcut icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" />
    <link rel="apple-touch-icon" href="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8fafc;
            color: #334155;
            line-height: 1.6;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.45rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            gap: 1rem;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 0;
        }

        .header h1 {
            color: white;
            font-size: 1.2rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            font-weight: 600;
            white-space: nowrap;
        }

        .header-subtitle {
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.82rem;
            font-weight: 500;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .btn {
            background: #ea580c;
            color: white;
            border: none;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6b7280;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.35);
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.78rem;
        }

        .nav-bar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 2rem;
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .nav-tab {
            padding: 0.9rem 0;
            border-bottom: 2px solid #3b82f6;
            color: #3b82f6;
            font-weight: 600;
            white-space: nowrap;
        }

        .nav-hint {
            font-size: 0.8rem;
            color: #64748b;
            white-space: nowrap;
        }

        .main-content {
            padding: 0;
            width: 100%;
            max-width: 100%;
            margin: 0;
        }

        #expire {
            background: linear-gradient(135deg, #fff3e0 0%, #ffcc80 50%, #ffb74d 100%);
            min-height: calc(100vh - 140px);
            position: relative;
            width: 100%;
            padding: 2rem;
        }

        #expire::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 25% 75%, rgba(255, 152, 0, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 75% 25%, rgba(255, 87, 34, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: visible;
            position: relative;
            z-index: 1;
        }

        .card-header {
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #ea580c;
            background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #ea580c;
        }

        .last-updated {
            font-size: 0.82rem;
            color: #64748b;
        }

        .card-content {
            padding: 1.5rem;
        }

        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .filter-group label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
        }

        .filter-group select,
        .filter-group input {
            padding: 0.4rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.8rem;
            min-width: 120px;
            background: white;
        }

        .filter-hint {
            font-size: 0.7rem;
            color: #6b7280;
            margin-top: 0.15rem;
        }

        .search-row {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .search-row input {
            flex: 1;
            min-width: 210px;
        }

        .count-banner {
            margin-bottom: 1rem;
            padding: 1rem 1.25rem;
            background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 50%, #fdba74 100%);
            border-radius: 12px;
            border-left: 4px solid #ea580c;
            font-weight: 500;
            color: #ea580c;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.15);
            position: relative;
            overflow: hidden;
        }

        .error-banner {
            display: none;
            margin-bottom: 1rem;
            padding: 0.9rem 1.2rem;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .table th {
            padding: 0.55rem 0.35rem;
            text-align: center;
            font-weight: 600;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
            font-size: 0.7rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            letter-spacing: 0.025em;
            text-transform: uppercase;
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 50%, #b91c1c 100%);
            border-bottom: 3px solid #991b1b;
        }

        .table th:last-child {
            border-right: none;
        }

        .table td {
            padding: 0.5rem 0.4rem;
            border-bottom: 1px solid #f1f5f9;
            text-align: center;
            font-size: 0.8rem;
            vertical-align: middle;
        }

        .table tr:hover {
            background: #f8fafc;
        }

        .urgent-expiry {
            background-color: #fef3c7 !important;
            color: #dc2626 !important;
            font-weight: 400;
        }

        .urgent-expiry td {
            color: #dc2626 !important;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-expiring-soon {
            background: #fef3c7;
            color: #92400e;
        }

        .status-expired {
            background: #fee2e2;
            color: #991b1b;
        }

        .recertify-auto {
            background-color: #dc2626 !important;
            color: white !important;
            padding: 0.2rem 0.45rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .recertify-year {
            background-color: #3b82f6 !important;
            color: white !important;
            padding: 0.2rem 0.45rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .recertify-secure {
            background-color: #fbbf24 !important;
            color: #1f2937 !important;
            padding: 0.2rem 0.45rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .recertify-ojt {
            background-color: #8b5cf6 !important;
            color: white !important;
            padding: 0.2rem 0.45rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .recertify-other {
            background-color: #6b7280 !important;
            color: white !important;
            padding: 0.2rem 0.45rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .employee-photo {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            cursor: pointer;
            transition: transform 0.2s;
            background: #e5e7eb;
        }

        .employee-photo:hover {
            transform: scale(1.1);
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .pagination button {
            padding: 0.5rem 1rem;
            border: 1px solid #d1d5db;
            background: white;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .pagination button:hover:not(:disabled) {
            background: #f3f4f6;
        }

        .pagination button.active {
            background: #ea580c;
            color: white;
            border-color: #ea580c;
        }

        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .photo-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .photo-modal.active {
            display: flex;
        }

        .photo-modal-content {
            position: relative;
            max-width: 90vw;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .photo-modal img {
            max-width: 100%;
            max-height: 70vh;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            background: white;
            display: block;
        }

        .photo-close {
            position: absolute;
            top: -40px;
            right: 0;
            background: white;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .employee-info {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 1rem auto 0;
            width: 100%;
        }

        .employee-info h3 {
            margin: 0 0 0.35rem 0;
            color: #1e293b;
            font-size: 1.05rem;
        }

        .employee-info p {
            margin: 0;
            color: #64748b;
            font-size: 0.88rem;
        }

        .empty-state {
            padding: 2rem;
            color: #64748b;
            font-size: 0.95rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            .header {
                padding: 0.45rem 0.9rem;
                flex-wrap: wrap;
            }

            .header h1 {
                font-size: 1.05rem;
            }

            .nav-bar {
                padding: 0 1rem;
            }

            .nav-hint {
                display: none;
            }

            #expire {
                padding: 1rem;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .search-row {
                flex-wrap: wrap;
            }
        }
        .multi-dropdown {
            position: relative;
            min-width: 170px;
        }
        .multi-dropdown.multi-dropdown-compact {
            min-width: 140px;
        }
        .multi-dropdown-toggle {
            width: 100%;
            height: 33px;
            padding: 0.4rem 0.6rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            font-size: 0.8rem;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            cursor: pointer;
            text-align: left;
        }
        .multi-dropdown-toggle:hover,
        .multi-dropdown.open .multi-dropdown-toggle {
            border-color: #ea580c;
        }
        .multi-dropdown.open .multi-dropdown-toggle {
            box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
        }
        .multi-dropdown-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
        }
        .multi-dropdown-label.has-selection {
            color: #c2410c;
            font-weight: 600;
        }
        .multi-dropdown-arrow {
            font-size: 0.7rem;
            color: #64748b;
            flex-shrink: 0;
        }
        .multi-dropdown.open .multi-dropdown-arrow {
            transform: rotate(180deg);
        }
        .multi-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            min-width: 220px;
            max-width: 300px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
            z-index: 600;
            overflow: hidden;
        }
        .multi-dropdown.open .multi-dropdown-menu {
            display: block;
        }
        .multi-dropdown-search-wrap {
            padding: 0.45rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .multi-dropdown-search-wrap input {
            width: 100%;
            min-width: 0;
            padding: 0.35rem 0.5rem;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 0.78rem;
        }
        .multi-dropdown-actions {
            display: flex;
            justify-content: space-between;
            padding: 0.3rem 0.6rem;
            background: #fff7ed;
            border-bottom: 1px solid #fed7aa;
        }
        .multi-dropdown-action {
            border: none;
            background: transparent;
            color: #c2410c;
            font-size: 0.73rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0.15rem 0.25rem;
        }
        .multi-dropdown-action:hover {
            text-decoration: underline;
        }
        .multi-dropdown-list {
            max-height: 230px;
            overflow-y: auto;
            padding: 0.25rem 0;
        }
        .filter-group label.multi-dropdown-item {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.65rem;
            font-size: 0.8rem;
            font-weight: 400;
            color: #334155;
            cursor: pointer;
            margin: 0;
        }
        .filter-group label.multi-dropdown-item:hover {
            background: #fff7ed;
        }
        .filter-group .multi-dropdown-item input[type="checkbox"] {
            width: 14px;
            height: 14px;
            min-width: 14px;
            margin: 0;
            padding: 0;
            accent-color: #ea580c;
            cursor: pointer;
        }
        .multi-dropdown-item span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .multi-dropdown-empty {
            padding: 0.6rem 0.75rem;
            font-size: 0.78rem;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-left">
            <img src="<?php echo htmlspecialchars($logo_url, ENT_QUOTES); ?>"
                 alt="Logo"
                 style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 6px rgba(0,0,0,0.2);">
            <div>
                <h1><?php echo htmlspecialchars($main_site_title, ENT_QUOTES); ?></h1>
                <div class="header-subtitle">Employee Expiration Check (ดูข้อมูลอย่างเดียว)</div>
            </div>
        </div>
        <div class="header-right">
            <button type="button" id="refreshBtn" class="btn btn-glass">🔄 Refresh</button>
            <a href="../index.php" class="btn btn-glass">🔐 Admin Login</a>
        </div>
    </header>

    <nav class="nav-bar">
        <div class="nav-tab">Expire</div>
        <div class="nav-hint">ไม่ต้องเข้าสู่ระบบ (Read Only)</div>
    </nav>

    <main class="main-content">
        <div id="expire">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Expiring Certifications</h2>
                    <div id="lastUpdated" class="last-updated">กำลังโหลดข้อมูล...</div>
                </div>
                <div class="card-content">
                    <div id="loadError" class="error-banner"></div>

                    <div class="filters">
                        <div class="filter-group">
                            <label for="expireSearchInput">Search</label>
                            <div class="search-row">
                                <input type="text" id="expireSearchInput" placeholder="Search by name, EN, supervisor...">
                                <button type="button" id="searchBtn" class="btn btn-sm">🔍 Search</button>
                                <button type="button" id="clearBtn" class="btn btn-secondary btn-sm">Clear All</button>
                            </div>
                        </div>
                        <div class="filter-group">
                            <label for="expireRangeFilter">Days Range</label>
                            <select id="expireRangeFilter">
                                <option value="all">All</option>
                                <option value="30">Next 30 days</option>
                                <option value="60">Next 60 days</option>
                                <option value="90">Next 90 days</option>
                                <option value="-1">Expired</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Supervisor</label>
                            <div class="multi-dropdown" data-multi-id="expireSupervisorFilter" data-placeholder="All Supervisors">
                                <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                    <span class="multi-dropdown-label">All Supervisors</span>
                                    <span class="multi-dropdown-arrow">&#9662;</span>
                                </button>
                                <div class="multi-dropdown-menu">
                                    <div class="multi-dropdown-search-wrap">
                                        <input type="text" class="multi-dropdown-search" placeholder="Search supervisor...">
                                    </div>
                                    <div class="multi-dropdown-actions">
                                        <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                        <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                    </div>
                                    <div class="multi-dropdown-list"></div>
                                </div>
                                <select id="expireSupervisorFilter" multiple style="display: none;"></select>
                            </div>
                        </div>
                        <div class="filter-group">
                            <label for="expireExpireYearFilter">Expire Year</label>
                            <select id="expireExpireYearFilter">
                                <option value="">All Years</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="expireExpireMonthFilter">Expire Month</label>
                            <select id="expireExpireMonthFilter">
                                <option value="">All Months</option>
                                <option value="1">Jan</option>
                                <option value="2">Feb</option>
                                <option value="3">Mar</option>
                                <option value="4">Apr</option>
                                <option value="5">May</option>
                                <option value="6">Jun</option>
                                <option value="7">Jul</option>
                                <option value="8">Aug</option>
                                <option value="9">Sep</option>
                                <option value="10">Oct</option>
                                <option value="11">Nov</option>
                                <option value="12">Dec</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="expireLineFilter">Line</label>
                            <select id="expireLineFilter">
                                <option value="">All Lines</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="expireSiteFilter">Site</label>
                            <select id="expireSiteFilter">
                                <option value="">All Sites</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Recertify</label>
                            <div class="multi-dropdown multi-dropdown-compact" data-multi-id="expireRecertifyFilter" data-placeholder="All Types">
                                <button type="button" class="multi-dropdown-toggle" aria-expanded="false">
                                    <span class="multi-dropdown-label">All Types</span>
                                    <span class="multi-dropdown-arrow">&#9662;</span>
                                </button>
                                <div class="multi-dropdown-menu">
                                    <div class="multi-dropdown-actions">
                                        <button type="button" class="multi-dropdown-action" data-md-action="all">เลือกทั้งหมด</button>
                                        <button type="button" class="multi-dropdown-action" data-md-action="clear">ล้าง</button>
                                    </div>
                                    <div class="multi-dropdown-list"></div>
                                </div>
                                <select id="expireRecertifyFilter" multiple style="display: none;"></select>
                            </div>
                        </div>
                        <div class="filter-group">
                            <label for="expirePositionFilter">Position</label>
                            <select id="expirePositionFilter">
                                <option value="">All Positions</option>
                            </select>
                        </div>
                    </div>

                    <div id="expireCount" class="count-banner">กำลังโหลดข้อมูลพนักงาน...</div>

                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Picture</th>
                                    <th>EN</th>
                                    <th>Name</th>
                                    <th>Group</th>
                                    <th>Position</th>
                                    <th>Supervisor</th>
                                    <th>Line</th>
                                    <th>Site</th>
                                    <th>Certify</th>
                                    <th>Expire</th>
                                    <th>Days Left</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="expireTable">
                                <tr>
                                    <td colspan="12" class="empty-state">กำลังโหลดข้อมูล...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="expirePagination" class="pagination"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- Photo Zoom Modal -->
    <div id="photoModal" class="photo-modal">
        <div class="photo-modal-content">
            <button type="button" id="photoCloseBtn" class="photo-close">&times;</button>
            <img id="photoModalImage" referrerpolicy="no-referrer" src="" alt="Employee Photo">
            <div class="employee-info">
                <h3 id="photoModalName"></h3>
                <p id="photoModalDetails"></p>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var API_URL = '../api.php?action=public_expire';
        var ITEMS_PER_PAGE = 45;
        var DEFAULT_AVATAR_SM = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNFNUU3RUIiLz4KPHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4PSI4IiB5PSI4Ij4KPHBhdGggZD0iTTEyIDEyQzE0LjIwOTEgMTIgMTYgMTAuMjA5MSAxNiA4QzE2IDUuNzkwODYgMTQuMjA5MSA0IDEyIDRDOS43OTA4NiA0IDggNS43OTA4NiA4IDhDOCAxMC4yMDkxIDkuNzkwODYgMTIgMTIgMTJaIiBmaWxsPSIjOUI5QkEwIi8+CjxwYXRoIGQ9Ik0xMiAxNEM5LjMzIDEzLjk5IDcuMDEgMTUuNzQgNiAxOC4yNFYyMEgxOFYxOC4yNEMxNi45OSAxNS43NCAxNC42NyAxMy45OSAxMiAxNFoiIGZpbGw9IiM5QjlCQTAiLz4KPC9zdmc+Cjwvc3ZnPgo=';
        var DEFAULT_AVATAR_LG = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjNGNEY2Ii8+Cjxzdmcgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjQgMjQiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeD0iNjAiIHk9IjYwIj4KPHBhdGggZD0iTTEyIDEyQzE0LjIwOTEgMTIgMTYgMTAuMjA5MSAxNiA4QzE2IDUuNzkwODYgMTQuMjA5MSA0IDEyIDRDOS43OTA4NiA0IDggNS43OTA4NiA4IDhDOCAxMC4yMDkxIDkuNzkwODYgMTIgMTIgMTJaIiBmaWxsPSIjOUI5QkEwIi8+CjxwYXRoIGQ9Ik0xMiAxNEM5LjMzIDEzLjk5IDcuMDEgMTUuNzQgNiAxOC4yNFYyMEgxOFYxOC4yNEMxNi45OSAxNS43NCAxNC42NyAxMy45OSAxMiAxNFoiIGZpbGw9IiM5QjlCQTAiLz4KPC9zdmc+Cjwvc3ZnPgo=';

        var employees = [];
        var currentPage = 1;
        var isLoading = false;

        function el(id) {
            return document.getElementById(id);
        }

        function escapeHtml(val) {
            return String(val === null || val === undefined ? '' : val)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function sanitizeImageUrl(url, fallback) {
            var fb = fallback || DEFAULT_AVATAR_SM;
            if (typeof url !== 'string') return fb;
            var trimmed = url.trim();
            if (!trimmed) return fb;
            if (trimmed.indexOf('data:image/svg+xml;base64,') === 0) return trimmed;
            if (/^data:image\/(png|jpeg|jpg|gif|webp);base64,/i.test(trimmed)) return trimmed;
            try {
                var parsed = new URL(trimmed);
                if (parsed.protocol === 'http:' || parsed.protocol === 'https:') {
                    return parsed.toString();
                }
                return fb;
            } catch (e) {
                return fb;
            }
        }

        function calculateDaysLeft(expireDate) {
            if (!expireDate) return NaN;
            var now = new Date();
            var todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            var str = String(expireDate).replace(/^\s+|\s+$/g, '');
            var isoMatch = /^(\d{4})-(\d{2})-(\d{2})/.exec(str);
            var expireStart;
            if (isoMatch) {
                expireStart = new Date(parseInt(isoMatch[1], 10), parseInt(isoMatch[2], 10) - 1, parseInt(isoMatch[3], 10));
            } else {
                var parsed = new Date(str);
                expireStart = new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate());
            }
            return Math.round((expireStart.getTime() - todayStart.getTime()) / (1000 * 60 * 60 * 24));
        }

        function getStatus(daysLeft) {
            if (daysLeft < 0) return 'Expired';
            if (daysLeft <= 30) return 'Expiring Soon';
            return 'Active';
        }

        function getRecertifyClass(recertify) {
            var type = String(recertify || '').toUpperCase();
            if (type === 'AUTO') return 'recertify-auto';
            if (type === 'YEAR') return 'recertify-year';
            if (type === 'SECURE') return 'recertify-secure';
            if (type === 'OJT') return 'recertify-ojt';
            return 'recertify-other';
        }

        function formatDate(dateString) {
            if (!dateString) return '-';
            var d = new Date(dateString);
            if (isNaN(d.getTime())) return String(dateString);
            return d.toLocaleDateString();
        }

        function uniqueSorted(arr) {
            var seen = {};
            var out = [];
            for (var i = 0; i < arr.length; i++) {
                var v = arr[i];
                if (v && !seen[v]) {
                    seen[v] = true;
                    out.push(v);
                }
            }
            out.sort();
            return out;
        }

        function getSelectedValues(selectEl) {
            var vals = [];
            if (!selectEl) return vals;
            for (var i = 0; i < selectEl.options.length; i++) {
                if (selectEl.options[i].selected && selectEl.options[i].value !== '') {
                    vals.push(selectEl.options[i].value);
                }
            }
            return vals;
        }

        function fillSelect(id, options, label) {
            var select = el(id);
            if (!select) return;
            var currentValues = select.multiple ? getSelectedValues(select) : [select.value];
            var selectedMap = {};
            for (var k = 0; k < currentValues.length; k++) {
                selectedMap[currentValues[k]] = true;
            }

            select.innerHTML = '';
            if (!select.multiple) {
                var allOpt = document.createElement('option');
                allOpt.value = '';
                allOpt.textContent = 'All ' + label;
                select.appendChild(allOpt);
            }
            for (var i = 0; i < options.length; i++) {
                var opt = document.createElement('option');
                opt.value = options[i];
                opt.textContent = options[i];
                if (selectedMap[options[i]]) {
                    opt.selected = true;
                }
                select.appendChild(opt);
            }
            syncMultiDropdown(id);
        }

        function updateMultiDropdownLabel(wrapper) {
            var selectId = wrapper.getAttribute('data-multi-id');
            var select = el(selectId);
            var labelEl = wrapper.querySelector('.multi-dropdown-label');
            if (!select || !labelEl) return;
            var placeholder = wrapper.getAttribute('data-placeholder') || 'All';
            var selected = [];
            for (var i = 0; i < select.options.length; i++) {
                if (select.options[i].selected && select.options[i].value !== '') {
                    selected.push(select.options[i].textContent || select.options[i].value);
                }
            }
            if (selected.length === 0) {
                labelEl.textContent = placeholder;
                labelEl.className = 'multi-dropdown-label';
            } else if (selected.length === 1) {
                labelEl.textContent = selected[0];
                labelEl.className = 'multi-dropdown-label has-selection';
            } else {
                labelEl.textContent = 'เลือก ' + selected.length + ' รายการ';
                labelEl.className = 'multi-dropdown-label has-selection';
            }
        }

        function syncMultiDropdown(id) {
            var wrapper = document.querySelector('.multi-dropdown[data-multi-id="' + id + '"]');
            var select = el(id);
            if (!wrapper || !select) return;
            var listEl = wrapper.querySelector('.multi-dropdown-list');
            var searchInput = wrapper.querySelector('.multi-dropdown-search');
            var keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
            if (!listEl) return;
            listEl.innerHTML = '';
            var shown = 0;
            for (var i = 0; i < select.options.length; i++) {
                (function (opt) {
                    if (!opt.value) return;
                    var text = opt.textContent || opt.value;
                    if (keyword && text.toLowerCase().indexOf(keyword) === -1) return;
                    shown++;
                    var item = document.createElement('label');
                    item.className = 'multi-dropdown-item';
                    var cb = document.createElement('input');
                    cb.type = 'checkbox';
                    cb.checked = opt.selected;
                    cb.addEventListener('change', function () {
                        opt.selected = cb.checked;
                        updateMultiDropdownLabel(wrapper);
                        onFilterChange();
                    });
                    var span = document.createElement('span');
                    span.textContent = text;
                    span.title = text;
                    item.appendChild(cb);
                    item.appendChild(span);
                    listEl.appendChild(item);
                })(select.options[i]);
            }
            if (shown === 0) {
                var empty = document.createElement('div');
                empty.className = 'multi-dropdown-empty';
                empty.textContent = 'ไม่พบรายการ';
                listEl.appendChild(empty);
            }
            updateMultiDropdownLabel(wrapper);
        }

        function initMultiDropdowns() {
            var wrappers = document.querySelectorAll('.multi-dropdown');
            for (var i = 0; i < wrappers.length; i++) {
                (function (wrapper) {
                    var toggle = wrapper.querySelector('.multi-dropdown-toggle');
                    var menu = wrapper.querySelector('.multi-dropdown-menu');
                    var searchInput = wrapper.querySelector('.multi-dropdown-search');
                    var actionBtns = wrapper.querySelectorAll('.multi-dropdown-action');
                    var selectId = wrapper.getAttribute('data-multi-id');
                    var select = el(selectId);

                    if (toggle) {
                        toggle.addEventListener('click', function (e) {
                            e.stopPropagation();
                            var isOpen = wrapper.classList.contains('open');
                            var all = document.querySelectorAll('.multi-dropdown.open');
                            for (var a = 0; a < all.length; a++) {
                                all[a].classList.remove('open');
                                var bt = all[a].querySelector('.multi-dropdown-toggle');
                                if (bt) bt.setAttribute('aria-expanded', 'false');
                            }
                            if (!isOpen) {
                                wrapper.classList.add('open');
                                toggle.setAttribute('aria-expanded', 'true');
                                if (searchInput) searchInput.focus();
                            }
                        });
                    }
                    if (menu) {
                        menu.addEventListener('click', function (e) { e.stopPropagation(); });
                    }
                    if (searchInput) {
                        searchInput.addEventListener('input', function () {
                            syncMultiDropdown(selectId);
                        });
                    }
                    for (var b = 0; b < actionBtns.length; b++) {
                        (function (btn) {
                            btn.addEventListener('click', function () {
                                if (!select) return;
                                var act = btn.getAttribute('data-md-action');
                                var kw = searchInput ? searchInput.value.trim().toLowerCase() : '';
                                for (var o = 0; o < select.options.length; o++) {
                                    var opt = select.options[o];
                                    if (!opt.value) continue;
                                    if (act === 'all') {
                                        if (!kw || (opt.textContent || opt.value).toLowerCase().indexOf(kw) !== -1) {
                                            opt.selected = true;
                                        }
                                    } else {
                                        opt.selected = false;
                                    }
                                }
                                syncMultiDropdown(selectId);
                                onFilterChange();
                            });
                        })(actionBtns[b]);
                    }
                })(wrappers[i]);
            }
            document.addEventListener('click', function () {
                var all = document.querySelectorAll('.multi-dropdown.open');
                for (var a = 0; a < all.length; a++) {
                    all[a].classList.remove('open');
                    var bt = all[a].querySelector('.multi-dropdown-toggle');
                    if (bt) bt.setAttribute('aria-expanded', 'false');
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    var all = document.querySelectorAll('.multi-dropdown.open');
                    for (var a = 0; a < all.length; a++) {
                        all[a].classList.remove('open');
                        var bt = all[a].querySelector('.multi-dropdown-toggle');
                        if (bt) bt.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        }

        function populateDropdowns() {
            var supervisors = [];
            var lines = [];
            var sites = [];
            var recertifyTypes = [];
            var positions = [];
            var years = [];

            for (var i = 0; i < employees.length; i++) {
                var emp = employees[i];
                if (emp.supervisor) supervisors.push(emp.supervisor);
                if (emp.line) lines.push(emp.line);
                if (emp.site) sites.push(emp.site);
                if (emp.recertify) recertifyTypes.push(emp.recertify);
                if (emp.position) positions.push(emp.position);
                if (emp.expire) {
                    var y = new Date(emp.expire).getFullYear();
                    if (!isNaN(y)) years.push(String(y));
                }
            }

            var sortedYears = uniqueSorted(years).sort(function (a, b) {
                return Number(a) - Number(b);
            });

            fillSelect('expireSupervisorFilter', uniqueSorted(supervisors), 'Supervisors');
            fillSelect('expireLineFilter', uniqueSorted(lines), 'Lines');
            fillSelect('expireSiteFilter', uniqueSorted(sites), 'Sites');
            fillSelect('expireRecertifyFilter', uniqueSorted(recertifyTypes), 'Types');
            fillSelect('expirePositionFilter', uniqueSorted(positions), 'Positions');
            fillSelect('expireExpireYearFilter', sortedYears, 'Years');
        }

        function openPhotoModal(imageUrl, name, details) {
            var modal = el('photoModal');
            var img = el('photoModalImage');
            img.onerror = function () {
                if (img.src !== DEFAULT_AVATAR_LG) {
                    img.src = DEFAULT_AVATAR_LG;
                }
            };
            img.src = sanitizeImageUrl(imageUrl, DEFAULT_AVATAR_LG);
            el('photoModalName').textContent = name || '';
            el('photoModalDetails').textContent = details || '';
            modal.classList.add('active');
        }

        function closePhotoModal() {
            el('photoModal').classList.remove('active');
        }

        function renderPagination(current, totalPages) {
            var container = el('expirePagination');
            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }
            var html = '<button type="button" ' + (current === 1 ? 'disabled' : '') + ' data-page="' + (current - 1) + '">Previous</button>';
            for (var i = 1; i <= totalPages; i++) {
                if (i === current || i === 1 || i === totalPages || (i >= current - 2 && i <= current + 2)) {
                    html += '<button type="button" class="' + (i === current ? 'active' : '') + '" data-page="' + i + '">' + i + '</button>';
                } else if (i === current - 3 || i === current + 3) {
                    html += '<span>...</span>';
                }
            }
            html += '<button type="button" ' + (current === totalPages ? 'disabled' : '') + ' data-page="' + (current + 1) + '">Next</button>';
            container.innerHTML = html;

            var buttons = container.querySelectorAll('button[data-page]');
            for (var j = 0; j < buttons.length; j++) {
                buttons[j].addEventListener('click', function () {
                    var page = Number(this.getAttribute('data-page'));
                    if (page >= 1 && page <= totalPages) {
                        currentPage = page;
                        renderTable();
                    }
                });
            }
        }

        function renderTable() {
            var tbody = el('expireTable');
            var rangeFilter = el('expireRangeFilter').value;
            var searchTerm = el('expireSearchInput').value.trim().toLowerCase();
            var supervisorFilter = getSelectedValues(el('expireSupervisorFilter'));
            var expireYearFilter = el('expireExpireYearFilter').value;
            var expireMonthFilter = el('expireExpireMonthFilter').value;
            var lineFilter = el('expireLineFilter').value;
            var siteFilter = el('expireSiteFilter').value;
            var recertifyFilter = getSelectedValues(el('expireRecertifyFilter'));
            var positionFilter = el('expirePositionFilter').value;

            var supMap = {};
            for (var s = 0; s < supervisorFilter.length; s++) supMap[supervisorFilter[s]] = true;
            var recMap = {};
            for (var r = 0; r < recertifyFilter.length; r++) recMap[recertifyFilter[r]] = true;

            var filtered = [];
            for (var i = 0; i < employees.length; i++) {
                var emp = employees[i];
                var daysLeft = calculateDaysLeft(emp.expire);
                var expireDate = new Date(emp.expire);

                var matchesRange = true;
                if (rangeFilter !== 'all') {
                    var rangeVal = parseInt(rangeFilter, 10);
                    matchesRange = rangeVal === -1 ? daysLeft < 0 : (daysLeft >= 0 && daysLeft <= rangeVal);
                }

                var matchesSearch = !searchTerm ||
                    String(emp.name || '').toLowerCase().indexOf(searchTerm) !== -1 ||
                    String(emp.en || '').toLowerCase().indexOf(searchTerm) !== -1 ||
                    String(emp.supervisor || '').toLowerCase().indexOf(searchTerm) !== -1;

                if (
                    matchesRange &&
                    matchesSearch &&
                    (supervisorFilter.length === 0 || supMap[emp.supervisor || '']) &&
                    (!expireYearFilter || String(expireDate.getFullYear()) === expireYearFilter) &&
                    (!expireMonthFilter || String(expireDate.getMonth() + 1) === expireMonthFilter) &&
                    (!lineFilter || emp.line === lineFilter) &&
                    (!siteFilter || emp.site === siteFilter) &&
                    (recertifyFilter.length === 0 || recMap[emp.recertify || '']) &&
                    (!positionFilter || emp.position === positionFilter)
                ) {
                    filtered.push(emp);
                }
            }

            filtered.sort(function (a, b) {
                return calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire);
            });

            var countEl = el('expireCount');
            var monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            var hasFilter = searchTerm || rangeFilter !== 'all' || supervisorFilter.length > 0 ||
                expireYearFilter || expireMonthFilter || lineFilter || siteFilter ||
                recertifyFilter.length > 0 || positionFilter;

            if (hasFilter) {
                var detailsList = [];
                if (searchTerm) detailsList.push('Search: "' + escapeHtml(searchTerm) + '"');
                if (rangeFilter !== 'all') {
                    detailsList.push('Days Range: ' + (rangeFilter === '-1' ? 'Expired' : 'Next ' + escapeHtml(rangeFilter) + ' days'));
                }
                if (supervisorFilter.length > 0) detailsList.push('Supervisor: ' + escapeHtml(supervisorFilter.join(', ')));
                if (expireYearFilter) detailsList.push('Expire Year: ' + escapeHtml(expireYearFilter));
                if (expireMonthFilter) detailsList.push('Expire Month: ' + escapeHtml(monthNames[parseInt(expireMonthFilter, 10)]));
                if (lineFilter) detailsList.push('Line: ' + escapeHtml(lineFilter));
                if (siteFilter) detailsList.push('Site: ' + escapeHtml(siteFilter));
                if (recertifyFilter.length > 0) detailsList.push('Recertify: ' + escapeHtml(recertifyFilter.join(', ')));
                if (positionFilter) detailsList.push('Position: ' + escapeHtml(positionFilter));

                countEl.innerHTML =
                    '<div style="font-size: 1rem; margin-bottom: 0.4rem;">' +
                    'แสดงผลการค้นหา: <strong>' + filtered.length + '</strong> คน จากทั้งหมด <strong>' + employees.length + '</strong> คน' +
                    '</div>' +
                    '<div style="font-size: 0.85rem; color: #6b7280; line-height: 1.4;">' + detailsList.join(' | ') + '</div>';
            } else {
                countEl.textContent = 'จำนวนพนักงานทั้งหมด: ' + filtered.length + ' คน';
            }

            var totalPages = Math.ceil(filtered.length / ITEMS_PER_PAGE);
            if (totalPages > 0 && currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            var start = (currentPage - 1) * ITEMS_PER_PAGE;
            var pageItems = filtered.slice(start, start + ITEMS_PER_PAGE);

            if (pageItems.length === 0) {
                tbody.innerHTML = '<tr><td colspan="12" class="empty-state">ไม่พบข้อมูลพนักงานที่ตรงกับเงื่อนไข</td></tr>';
                renderPagination(1, 0);
                return;
            }

            var rows = '';
            for (var p = 0; p < pageItems.length; p++) {
                var item = pageItems[p];
                var dLeft = calculateDaysLeft(item.expire);
                var status = getStatus(dLeft);
                var statusClass = status.toLowerCase().replace(' ', '-');
                var isUrgent = dLeft <= 10;
                var photoUrl = sanitizeImageUrl(item.picture, DEFAULT_AVATAR_SM);
                var enVal = item.en || '-';
                var photoDetails = enVal + ' | ' + (item.position || '-') + ' | ' + (item.supervisor || '-');

                rows += '<tr class="' + (isUrgent ? 'urgent-expiry' : '') + '">' +
                    '<td><img src="' + escapeHtml(photoUrl) + '"' +
                    ' alt="' + escapeHtml(item.name) + '"' +
                    ' class="employee-photo"' +
                    ' referrerpolicy="no-referrer"' +
                    ' data-photo-url="' + escapeHtml(item.picture ? photoUrl : '') + '"' +
                    ' data-photo-name="' + escapeHtml(item.name) + '"' +
                    ' data-photo-details="' + escapeHtml(photoDetails) + '"></td>' +
                    '<td>' + escapeHtml(enVal) + '</td>' +
                    '<td>' + escapeHtml(item.name || '-') + '</td>' +
                    '<td>' + escapeHtml(item.group || '-') + '</td>' +
                    '<td>' + escapeHtml(item.position || '-') + '</td>' +
                    '<td>' + escapeHtml(item.supervisor || '-') + '</td>' +
                    '<td>' + escapeHtml(item.line || '-') + '</td>' +
                    '<td>' + escapeHtml(item.site || '-') + '</td>' +
                    '<td><span class="' + getRecertifyClass(item.recertify) + '">' + escapeHtml(item.recertify || '-') + '</span></td>' +
                    '<td>' + escapeHtml(formatDate(item.expire)) + '</td>' +
                    '<td>' + dLeft + '</td>' +
                    '<td><span class="status-badge status-' + statusClass + '">' + escapeHtml(status) + '</span></td>' +
                    '</tr>';
            }
            tbody.innerHTML = rows;

            var imgs = tbody.querySelectorAll('img[data-photo-name]');
            for (var m = 0; m < imgs.length; m++) {
                imgs[m].addEventListener('error', function () {
                    if (this.src !== DEFAULT_AVATAR_SM) {
                        this.src = DEFAULT_AVATAR_SM;
                    }
                });
                imgs[m].addEventListener('click', function () {
                    openPhotoModal(
                        this.getAttribute('data-photo-url') || '',
                        this.getAttribute('data-photo-name') || '',
                        this.getAttribute('data-photo-details') || ''
                    );
                });
            }

            renderPagination(currentPage, totalPages);
        }

        function showError(message) {
            var banner = el('loadError');
            banner.textContent = message;
            banner.style.display = 'block';
        }

        function hideError() {
            var banner = el('loadError');
            banner.textContent = '';
            banner.style.display = 'none';
        }

        function loadData() {
            if (isLoading) return;
            isLoading = true;
            var btn = el('refreshBtn');
            btn.disabled = true;
            btn.textContent = '⏳ Loading...';

            fetch(API_URL, { cache: 'no-store' })
                .then(function (res) {
                    return res.text().then(function (text) {
                        var data;
                        try {
                            data = text ? JSON.parse(text) : null;
                        } catch (e) {
                            throw new Error('ข้อมูลตอบกลับจากเซิร์ฟเวอร์ไม่ถูกต้อง');
                        }
                        if (!res.ok) {
                            throw new Error((data && data.error) ? data.error : ('Request failed (' + res.status + ')'));
                        }
                        if (!data || !Array.isArray(data.employees)) {
                            throw new Error('ไม่พบรายการข้อมูลพนักงาน');
                        }
                        return data;
                    });
                })
                .then(function (data) {
                    hideError();
                    employees = data.employees;
                    populateDropdowns();
                    renderTable();
                    el('lastUpdated').textContent = 'อัปเดตล่าสุด: ' + new Date().toLocaleString();
                })
                .catch(function (err) {
                    showError('ไม่สามารถโหลดข้อมูลได้: ' + (err && err.message ? err.message : 'Unknown error'));
                    el('lastUpdated').textContent = 'โหลดข้อมูลไม่สำเร็จ';
                })
                .then(function () {
                    isLoading = false;
                    btn.disabled = false;
                    btn.textContent = '🔄 Refresh';
                });
        }

        function clearFilters() {
            el('expireSearchInput').value = '';
            el('expireRangeFilter').value = 'all';
            el('expireExpireYearFilter').value = '';
            el('expireExpireMonthFilter').value = '';
            el('expireLineFilter').value = '';
            el('expireSiteFilter').value = '';
            el('expirePositionFilter').value = '';

            var sup = el('expireSupervisorFilter');
            for (var i = 0; i < sup.options.length; i++) sup.options[i].selected = false;
            syncMultiDropdown('expireSupervisorFilter');
            var rec = el('expireRecertifyFilter');
            for (var j = 0; j < rec.options.length; j++) rec.options[j].selected = false;
            syncMultiDropdown('expireRecertifyFilter');

            currentPage = 1;
            renderTable();
        }

        function onFilterChange() {
            currentPage = 1;
            renderTable();
        }

        el('searchBtn').addEventListener('click', onFilterChange);
        el('clearBtn').addEventListener('click', clearFilters);
        el('refreshBtn').addEventListener('click', loadData);
        var searchDebounceTimer = null;
        el('expireSearchInput').addEventListener('input', function () {
            if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(onFilterChange, 120);
        });
        el('expireSearchInput').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
                onFilterChange();
            }
        });

        var filterIds = [
            'expireRangeFilter',
            'expireSupervisorFilter',
            'expireExpireYearFilter',
            'expireExpireMonthFilter',
            'expireLineFilter',
            'expireSiteFilter',
            'expireRecertifyFilter',
            'expirePositionFilter'
        ];
        for (var f = 0; f < filterIds.length; f++) {
            el(filterIds[f]).addEventListener('change', onFilterChange);
        }

        el('photoCloseBtn').addEventListener('click', closePhotoModal);
        el('photoModal').addEventListener('click', function (e) {
            if (e.target === this) closePhotoModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closePhotoModal();
        });

        initMultiDropdowns();
        loadData();
        setInterval(loadData, 60000);
    })();
    </script>
</body>
</html>
