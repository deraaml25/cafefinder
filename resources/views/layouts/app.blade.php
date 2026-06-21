<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CafeFinder')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #4A342A;
            --primary-light: #6B4E3D;
            --primary-dark: #2D1F18;
            --secondary: #F5F1EA;
            --white: #FFFFFF;
            --gray-50: #FAFAF9;
            --gray-100: #F5F5F4;
            --gray-200: #E7E5E3;
            --gray-300: #D6D3D1;
            --gray-400: #A8A29E;
            --gray-500: #78716C;
            --gray-600: #57534E;
            --gray-700: #44403C;
            --gray-800: #292524;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--gray-50);
            color: var(--gray-700);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            color: var(--gray-800);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            box-shadow: 0 4px 14px 0 rgba(74, 52, 42, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px 0 rgba(74, 52, 42, 0.5);
        }

        .btn-secondary {
            background: var(--white);
            color: var(--primary);
            border: 1.5px solid var(--gray-200);
        }

        .btn-secondary:hover {
            border-color: var(--primary);
            background: var(--secondary);
        }

        .btn-ghost {
            background: transparent;
            color: var(--gray-600);
        }

        .btn-ghost:hover {
            background: var(--gray-100);
            color: var(--gray-800);
        }

        .btn-danger {
            background: var(--danger);
            color: var(--white);
        }

        .btn-danger:hover {
            background: #DC2626;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
        }

        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1rem;
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 12px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card:hover {
            border-color: var(--gray-200);
        }

        .card-body {
            padding: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--gray-700);
            font-size: 0.875rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9375rem;
            transition: all 0.2s;
            background: var(--white);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
        }

        .form-control::placeholder {
            color: var(--gray-400);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            accent-color: var(--primary);
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: 14px;
            margin-bottom: 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            color: #DC2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.375rem 0.875rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.12);
            color: #D97706;
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.12);
            color: #DC2626;
        }

        .badge-primary {
            background: rgba(74, 52, 42, 0.1);
            color: var(--primary);
        }

        .badge-neutral {
            background: var(--gray-100);
            color: var(--gray-600);
        }

        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table th {
            padding: 1rem 1.25rem;
            text-align: left;
            background: var(--gray-50);
            font-weight: 600;
            color: var(--gray-600);
            font-size: 0.8125rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--gray-100);
        }

        .table th:first-child {
            border-radius: 14px 0 0 14px;
        }

        .table th:last-child {
            border-radius: 0 14px 14px 0;
        }

        .table td {
            padding: 1.25rem;
            border-bottom: 1px solid var(--gray-100);
        }

        .table tbody tr {
            transition: background 0.2s;
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Pagination Styles (Clean Version) */
        .pagination-container {
            margin-top: 3rem;
            text-align: center;
        }

        .pagination-info {
            font-size: 0.8125rem;
            color: var(--gray-500);
            margin-bottom: 1.25rem;
            font-weight: 500;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 0.875rem;
            border-radius: 12px !important;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--gray-600);
            background: var(--white);
            border: 1px solid var(--gray-200);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .page-link:hover {
            background: var(--gray-50);
            color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(74, 52, 42, 0.2);
        }

        .page-item.disabled .page-link {
            background: var(--gray-50);
            color: var(--gray-300);
            border-color: var(--gray-200);
            pointer-events: none;
        }

        .section {
            padding: 5rem 0;
        }

        .section-sm {
            padding: 3rem 0;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: var(--gray-500);
        }

        .mb-1 { margin-bottom: 0.5rem; }
        .mb-2 { margin-bottom: 1rem; }
        .mb-3 { margin-bottom: 1.5rem; }
        .mb-4 { margin-bottom: 2rem; }

        .d-flex {
            display: flex;
        }

        .align-center {
            align-items: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .gap-1 { gap: 0.5rem; }
        .gap-2 { gap: 1rem; }
        .gap-3 { gap: 1.5rem; }

        .fade-in {
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('layouts.partials.navbar')

    <main class="fade-in">
        @if(session('success'))
            <div class="container" style="margin-top: 1.5rem;">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container" style="margin-top: 1.5rem;">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer style="background: var(--gray-800); padding: 3rem 0; margin-top: 4rem;">
        <div class="container">
            <div class="d-flex align-center justify-between">
                <div class="d-flex align-center gap-2">
                    <i class="fas fa-mug-hot" style="font-size: 1.5rem; color: var(--secondary);"></i>
                    <span style="font-weight: 700; font-size: 1.25rem; color: var(--white);">CafeFinder</span>
                </div>
                <p style="color: var(--gray-400); font-size: 0.875rem;">&copy; {{ date('Y') }} CafeFinder. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    alert.style.transition = 'all 0.3s ease';
                    setTimeout(function() { alert.remove(); }, 300);
                }, 5000);
            });
        });

        function confirmDelete(message) {
            return confirm(message || 'Apakah Anda yakin ingin menghapus data ini?');
        }
    </script>
    @stack('scripts')
</body>
</html>