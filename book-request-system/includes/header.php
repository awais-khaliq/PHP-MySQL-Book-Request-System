<?php
// =============================================
// Common Header - shared across pages
// Awais bin Abdul Khaliq | 22P-9384 | Sec A
// =============================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Book Request System'; ?></title>
    <style>
        /* ---- reset & base ---- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
            min-height: 100vh;
        }

        /* ---- navbar ---- */
        .navbar {
            background: #2c3e50;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .navbar .brand {
            color: #ecf0f1;
            font-size: 1.2em;
            font-weight: 600;
            text-decoration: none;
        }

        .navbar .nav-links {
            display: flex;
            gap: 18px;
            align-items: center;
        }

        .navbar .nav-links a {
            color: #bdc3c7;
            text-decoration: none;
            font-size: 0.95em;
            transition: color 0.2s;
        }

        .navbar .nav-links a:hover {
            color: #fff;
        }

        .navbar .nav-links .user-badge {
            background: #3498db;
            color: #fff;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.85em;
        }

        /* ---- main container ---- */
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .container-wide {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* ---- cards ---- */
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 28px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .card h2 {
            margin-bottom: 18px;
            color: #2c3e50;
            font-size: 1.3em;
        }

        /* ---- forms ---- */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
            font-size: 0.9em;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #ddd;
            border-radius: 6px;
            font-size: 0.95em;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
        }

        .form-group input[readonly] {
            background: #f5f5f5;
            color: #888;
        }

        /* ---- buttons ---- */
        .btn {
            padding: 10px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.95em;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .btn-primary {
            background: #3498db;
            color: #fff;
        }

        .btn-success {
            background: #27ae60;
            color: #fff;
        }

        .btn-danger {
            background: #e74c3c;
            color: #fff;
        }

        .btn-warning {
            background: #f39c12;
            color: #fff;
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 0.85em;
        }

        /* ---- tables ---- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th, table td {
            padding: 11px 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 0.92em;
        }

        table th {
            background: #f8f9fa;
            color: #555;
            font-weight: 600;
        }

        table tr:hover {
            background: #fafbfc;
        }

        /* ---- status badges ---- */
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 500;
        }

        .badge-pending {
            background: #ffeaa7;
            color: #856404;
        }

        .badge-progress {
            background: #74b9ff;
            color: #0c5460;
        }

        .badge-completed {
            background: #55efc4;
            color: #155724;
        }

        /* ---- alerts / messages ---- */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 0.9em;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        /* ---- stat cards (admin dashboard) ---- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-top: 10px;
        }

        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 22px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        }

        .stat-card .stat-number {
            font-size: 2em;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-card .stat-label {
            color: #7f8c8d;
            font-size: 0.9em;
            margin-top: 4px;
        }

        .stat-card.blue { border-top: 3px solid #3498db; }
        .stat-card.green { border-top: 3px solid #27ae60; }
        .stat-card.orange { border-top: 3px solid #f39c12; }
        .stat-card.purple { border-top: 3px solid #9b59b6; }

        /* ---- auth pages (login/register) ---- */
        .auth-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 85vh;
        }

        .auth-box {
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        .auth-box h2 {
            text-align: center;
            margin-bottom: 22px;
            color: #2c3e50;
        }

        .auth-box .sub-link {
            text-align: center;
            margin-top: 14px;
            font-size: 0.88em;
        }

        .auth-box .sub-link a {
            color: #3498db;
            text-decoration: none;
        }

        /* ---- misc ---- */
        .text-center { text-align: center; }
        .mt-10 { margin-top: 10px; }
        .mt-20 { margin-top: 20px; }
        .mb-10 { margin-bottom: 10px; }

        .page-title {
            font-size: 1.4em;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        /* simple notification box */
        .notification {
            background: #eaf4fe;
            border-left: 4px solid #3498db;
            padding: 10px 14px;
            margin-bottom: 14px;
            border-radius: 4px;
            font-size: 0.9em;
            color: #2c3e50;
        }
    </style>
</head>
<body>
