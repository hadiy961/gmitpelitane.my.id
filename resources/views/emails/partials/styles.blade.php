{{-- Email CSS Styles untuk GMIT Pelita --}}
<style>
    /* Reset CSS untuk email */
    body, table, td, p, a, li, blockquote {
        -webkit-text-size-adjust: 100%;
        -ms-text-size-adjust: 100%;
    }
    table, td {
        mso-table-lspace: 0pt;
        mso-table-rspace: 0pt;
    }
    img {
        -ms-interpolation-mode: bicubic;
        border: 0;
        height: auto;
        line-height: 100%;
        outline: none;
        text-decoration: none;
    }

    /* Base styles */
    body {
        background-color: #f8f9fa;
        margin: 0 !important;
        padding: 0 !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 16px;
        line-height: 1.6;
        color: #333333;
    }

    /* Email container */
    .email-container {
        max-width: 600px;
        margin: 0 auto;
        background-color: #ffffff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Header styles */
    .email-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
        padding: 30px 20px;
        text-align: center;
        color: #ffffff;
    }

    .email-header .logo {
        max-width: 120px;
        height: auto;
        margin-bottom: 15px;
    }

    .email-header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .email-header .subtitle {
        margin: 5px 0 0 0;
        font-size: 14px;
        opacity: 0.9;
        font-weight: 300;
    }

    /* Content styles */
    .email-content {
        padding: 40px 30px;
    }

    .email-greeting {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0 0 20px 0;
    }

    .email-message {
        font-size: 16px;
        line-height: 1.6;
        color: #555555;
        margin: 0 0 25px 0;
    }

    /* Status badge */
    .status-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 10px 0;
    }

    .status-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-warning {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    .status-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .status-info {
        background-color: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    /* Info box */
    .info-box {
        background-color: #f8f9fa;
        border-left: 4px solid #0d6efd;
        padding: 20px;
        margin: 25px 0;
        border-radius: 0 8px 8px 0;
    }

    .info-box h3 {
        margin: 0 0 10px 0;
        font-size: 16px;
        color: #0d6efd;
        font-weight: 600;
    }

    .info-item {
        margin: 8px 0;
        padding: 0;
    }

    .info-label {
        font-weight: 600;
        color: #495057;
        display: inline-block;
        min-width: 120px;
    }

    .info-value {
        color: #333333;
    }

    /* Button styles */
    .btn-container {
        text-align: center;
        margin: 30px 0;
    }

    .btn {
        display: inline-block;
        padding: 14px 30px;
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
        color: #ffffff !important;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        transition: all 0.3s ease;
    }

    .btn:hover {
        background: linear-gradient(135deg, #0b5ed7 0%, #084298 100%);
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.4);
        transform: translateY(-2px);
    }

    /* Icon styles */
    .icon {
        width: 24px;
        height: 24px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 8px;
    }

    /* Footer styles */
    .email-footer {
        background-color: #f8f9fa;
        padding: 30px;
        text-align: center;
        border-top: 1px solid #e9ecef;
    }

    .email-footer .church-info {
        margin-bottom: 20px;
    }

    .email-footer .church-name {
        font-weight: 600;
        color: #2c3e50;
        font-size: 16px;
        margin: 0 0 5px 0;
    }

    .email-footer .church-address {
        color: #6c757d;
        font-size: 14px;
        margin: 0 0 10px 0;
    }

    .email-footer .contact-info {
        color: #6c757d;
        font-size: 14px;
        margin: 5px 0;
    }

    .email-footer .divider {
        border: none;
        border-top: 1px solid #dee2e6;
        margin: 20px 0;
    }

    .email-footer .disclaimer {
        font-size: 12px;
        color: #868e96;
        margin: 0;
        line-height: 1.4;
    }

    /* Alert/Note styles */
    .alert {
        padding: 15px 20px;
        margin: 20px 0;
        border-radius: 6px;
        font-size: 14px;
    }

    .alert-info {
        background-color: #e7f3ff;
        color: #0c5460;
        border: 1px solid #b8daff;
    }

    .alert-success {
        background-color: #e8f5e8;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-warning {
        background-color: #fff8e1;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    /* Responsive design */
    @media only screen and (max-width: 600px) {
        .email-container {
            width: 100% !important;
            margin: 0 !important;
            border-radius: 0 !important;
        }

        .email-content {
            padding: 30px 20px !important;
        }

        .email-header {
            padding: 25px 20px !important;
        }

        .email-footer {
            padding: 25px 20px !important;
        }

        .btn {
            padding: 12px 25px !important;
            font-size: 14px !important;
        }

        .info-label {
            display: block !important;
            min-width: auto !important;
            margin-bottom: 2px !important;
        }
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
        .email-container {
            background-color: #2d3748 !important;
        }

        .email-content {
            color: #e2e8f0 !important;
        }

        .email-greeting,
        .info-value {
            color: #f7fafc !important;
        }

        .email-message {
            color: #cbd5e0 !important;
        }

        .info-box {
            background-color: #4a5568 !important;
        }

        .email-footer {
            background-color: #2d3748 !important;
            border-top-color: #4a5568 !important;
        }

        .church-name {
            color: #f7fafc !important;
        }
    }
</style>
