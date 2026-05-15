<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About - IT Asset Management System</title>
    <link rel="icon" type="image/png" href="assets/images/digital-asset-management.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e22ce 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated grid background */
        .grid-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 0;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        /* Floating orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.4;
            z-index: 0;
            animation: float 15s infinite ease-in-out;
        }

        .orb-1 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, #00d4ff, transparent);
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, #a855f7, transparent);
            bottom: 15%;
            right: 10%;
            animation-delay: 3s;
        }

        .orb-3 {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, #3b82f6, transparent);
            top: 50%;
            right: 20%;
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        .container {
            position: relative;
            z-index: 1;
        }

        /* Page title */
        .page-title {
            text-align: center;
            color: white;
            margin-bottom: 3rem;
            animation: fadeIn 0.8s ease-out;
        }

        .page-title h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .page-title .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            display: inline-block;
            animation: pulse 2s infinite ease-in-out;
            filter: drop-shadow(0 5px 15px rgba(59, 130, 246, 0.5));
        }

        .page-title p {
            font-size: 1.2rem;
            opacity: 0.95;
        }

        /* Card base */
        .info-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 2rem;
            animation: fadeInUp 0.6s ease-out backwards;
        }

        .info-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }

        /* Stagger animation */
        .info-card:nth-child(1) { animation-delay: 0.1s; }
        .info-card:nth-child(2) { animation-delay: 0.2s; }
        .info-card:nth-child(3) { animation-delay: 0.3s; }
        .info-card:nth-child(4) { animation-delay: 0.4s; }
        .info-card:nth-child(5) { animation-delay: 0.5s; }
        .info-card:nth-child(6) { animation-delay: 0.6s; }

        /* Card header */
        .card-header-custom {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border: none;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .card-icon i {
            color: white;
            font-size: 1.5rem;
        }

        .card-header-custom h3 {
            color: white;
            font-weight: 700;
            margin: 0;
            font-size: 1.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Card body */
        .card-body-custom {
            padding: 2rem;
        }

        .card-description {
            color: #4b5563;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            font-size: 1rem;
        }

        /* Section title */
        .section-title {
            color: #1e40af;
            font-weight: 600;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title:first-child {
            margin-top: 0;
        }

        /* Feature tags */
        .feature-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .feature-tag {
            background: linear-gradient(135deg, #dbeafe, #e0e7ff);
            padding: 0.5rem 1rem;
            border-radius: 10px;
            color: #1e40af;
            font-size: 0.9rem;
            font-weight: 500;
            border: 1px solid rgba(59, 130, 246, 0.2);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .feature-tag i {
            font-size: 0.85rem;
        }

        .feature-tag:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
            background: linear-gradient(135deg, #bfdbfe, #c7d2fe);
        }

        /* System info card */
        .system-info-card {
            background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%);
            border-left: 5px solid #3b82f6;
        }

        .info-row {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(59, 130, 246, 0.15);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-icon-box {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.25rem;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(59, 130, 246, 0.3);
        }

        .info-icon-box i {
            color: white;
            font-size: 1.2rem;
        }

        .info-details {
            flex: 1;
        }

        .info-label {
            font-size: 0.8rem;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: #1f2937;
            font-weight: 600;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            position: relative;
            z-index: 1;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-title h1 {
                font-size: 2.2rem;
            }

            .page-title .icon {
                font-size: 3rem;
            }

            .card-body-custom {
                padding: 1.5rem;
            }

            .feature-tags {
                gap: 0.5rem;
            }

            .feature-tag {
                font-size: 0.85rem;
                padding: 0.4rem 0.8rem;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 1rem 0;
            }

            .page-title h1 {
                font-size: 1.8rem;
            }

            .card-header-custom {
                padding: 1.25rem 1.5rem;
                flex-direction: column;
                text-align: center;
            }

            .card-header-custom h3 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    <!-- Background elements -->
    <div class="grid-background"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="container">
        <!-- Page Title -->
        <div class="page-title">
            <div class="icon">📦</div>
            <h1>IT Asset Management System</h1>
            <p>Comprehensive Asset Tracking & Management Solution</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- System Information Card -->
                <div class="info-card system-info-card">
                    <div class="card-body-custom">
                        <div class="info-row">
                            <div class="info-icon-box">
                                <i class="bi bi-code-square"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">System Version</div>
                                <div class="info-value">1.0.0.0</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon-box">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Developed By</div>
                                <div class="info-value">Joshua G. Rolloque</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon-box">
                                <i class="bi bi-award-fill"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Position</div>
                                <div class="info-value">System Support / Programmer Associate</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon-box">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Release Year</div>
                                <div class="info-value">2026</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon-box">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="info-details">
                                <div class="info-label">Organization</div>
                                <div class="info-value">CBK IT Department</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Card -->
                <div class="info-card">
                    <div class="card-header-custom">
                        <div class="card-icon">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                        <h3>Dashboard Overview</h3>
                    </div>
                    <div class="card-body-custom">
                        <p class="card-description">
                            Get instant insights into your IT assets with real-time monitoring and quick access to critical information.
                        </p>
                        <div class="feature-tags">
                            <span class="feature-tag"><i class="bi bi-laptop"></i> Software Installed</span>
                            <span class="feature-tag"><i class="bi bi-key-fill"></i> Active Licenses</span>
                            <span class="feature-tag"><i class="bi bi-exclamation-triangle"></i> Warranty Alerts</span>
                            <span class="feature-tag"><i class="bi bi-building"></i> Vendors</span>
                            <span class="feature-tag"><i class="bi bi-shield-check"></i> Registered Warranties</span>
                            <span class="feature-tag"><i class="bi bi-arrow-left-right"></i> Borrowed Assets</span>
                        </div>
                    </div>
                </div>

                <!-- Inventory Card -->
                <div class="info-card">
                    <div class="card-header-custom">
                        <div class="card-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h3>Asset Inventory</h3>
                    </div>
                    <div class="card-body-custom">
                        <p class="card-description">
                            Complete inventory management with detailed categorization and comprehensive asset tracking.
                        </p>
                        
                        <div class="section-title">
                            <i class="bi bi-collection"></i> Asset Categories
                        </div>
                        <div class="feature-tags">
                            <span class="feature-tag"><i class="bi bi-list-ul"></i> All Assets</span>
                            <span class="feature-tag"><i class="bi bi-pc-display"></i> Hardware</span>
                            <span class="feature-tag"><i class="bi bi-code-square"></i> Software</span>
                            <span class="feature-tag"><i class="bi bi-mouse"></i> Peripherals</span>
                        </div>

                        <div class="section-title">
                            <i class="bi bi-pie-chart"></i> Asset Status Distribution
                        </div>
                        <div class="feature-tags">
                            <span class="feature-tag"><i class="bi bi-check-circle"></i> Deployed</span>
                            <span class="feature-tag"><i class="bi bi-box"></i> Spare</span>
                            <span class="feature-tag"><i class="bi bi-arrow-repeat"></i> Borrowed</span>
                            <span class="feature-tag"><i class="bi bi-trash"></i> Retired</span>
                            <span class="feature-tag"><i class="bi bi-bookmark"></i> Reserved</span>
                        </div>

                        <div class="section-title">
                            <i class="bi bi-grid-3x3-gap"></i> Asset Types Tracked
                        </div>
                        <div class="feature-tags">
                            <span class="feature-tag"><i class="bi bi-pc-display-horizontal"></i> All-in-One (AIO)</span>
                            <span class="feature-tag"><i class="bi bi-laptop"></i> Laptops</span>
                            <span class="feature-tag"><i class="bi bi-pc"></i> Desktops</span>
                            <span class="feature-tag"><i class="bi bi-tablet"></i> Tablets</span>
                            <span class="feature-tag"><i class="bi bi-mouse2"></i> Optical Mouse</span>
                            <span class="feature-tag"><i class="bi bi-keyboard"></i> Keyboards</span>
                            <span class="feature-tag"><i class="bi bi-battery-charging"></i> UPS</span>
                            <span class="feature-tag"><i class="bi bi-file-earmark-pdf"></i> Adobe Products</span>
                        </div>
                    </div>
                </div>

                <!-- Reports Card -->
                <div class="info-card">
                    <div class="card-header-custom">
                        <div class="card-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <h3>Reports & Documentation</h3>
                    </div>
                    <div class="card-body-custom">
                        <p class="card-description">
                            Generate comprehensive reports for accountability tracking and asset listings.
                        </p>
                        <div class="feature-tags">
                            <span class="feature-tag"><i class="bi bi-person-check"></i> Accountability Report</span>
                            <span class="feature-tag"><i class="bi bi-list-check"></i> Asset List Report</span>
                        </div>
                    </div>
                </div>

                <!-- Analytics Card -->
                <div class="info-card">
                    <div class="card-header-custom">
                        <div class="card-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h3>Analytics & Insights</h3>
                    </div>
                    <div class="card-body-custom">
                        <p class="card-description">
                            Powerful analytics tools to monitor asset performance, trends, and utilization across your organization.
                        </p>
                        <div class="feature-tags">
                            <span class="feature-tag"><i class="bi bi-percent"></i> Utilization Rate</span>
                            <span class="feature-tag"><i class="bi bi-activity"></i> Active Assets</span>
                            <span class="feature-tag"><i class="bi bi-bar-chart"></i> Asset Categories</span>
                            <span class="feature-tag"><i class="bi bi-graph-up-arrow"></i> Growth Rate</span>
                            <span class="feature-tag"><i class="bi bi-currency-dollar"></i> Asset Value Trends (Monthly)</span>
                            <span class="feature-tag"><i class="bi bi-geo-alt"></i> Top Locations</span>
                            <!-- <span class="feature-tag"><i class="bi bi-heart-pulse"></i> Asset Condition</span> -->
                            <span class="feature-tag"><i class="bi bi-person-lines-fill"></i> Per Employee Asset Overview</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <i class="bi bi-c-circle"></i> 2025 CBK IT Asset Management System. All Rights Reserved.
    </footer>
</body>

</html>