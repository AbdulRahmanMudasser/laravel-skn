<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #E0E5EC;
        }

        .main-container {
            display: flex;
            background-color: #E0E5EC;
            padding: 1rem;
        }

        .sidebar {
            width: 80px;
            background-color: #1a1a1a;
            border-radius: 1.5rem;
            padding: 1.5rem 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 48px;
            /* or your desired height */
            width: 48px;
            /* optional, if you want square buttons */
            cursor: pointer;
            /* transition: background-color 0.3s; */
            color: #ffffff;
                transition: all 0.3s ease; /* Smooth transition */
        }

        .sidebar-icon span.material-icons {
            font-size: 24px;
        }


        .sidebar-icon:hover,
        .sidebar-icon.active {
            height: 52px;
            width: 52px;
            font-size: 52px;
        }

        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        .dashboard-content {
            flex-grow: 1;
            margin-left: 1rem;
            background-color: #F0F3F6;
            border-radius: 1.5rem;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* Cards */
        .card {
            background-color: #ffffff;
            border-radius: 1.5rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .header-title h1 {
            font-size: 3rem;
            font-weight: 700;
            color: #1a1a1a;
        }

        .header-title p {
            color: #8A8A8A;
            display: flex;
            align-items: center;
        }

        .header-stats {
            display: flex;
            gap: 2rem;
        }

        .stat-item {
            text-align: right;
        }

        .stat-item .value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
        }

        .stat-item .value .badge {
            font-size: 0.875rem;
            font-weight: 500;
            background-color: #E0E5EC;
            color: #8A8A8A;
            padding: 0.25rem 0.5rem;
            border-radius: 0.5rem;
            margin-left: 0.5rem;
        }

        .stat-item .label {
            color: #8A8A8A;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-title {
            font-weight: 600;
            color: #1a1a1a;
        }

        .card-menu {
            color: #8A8A8A;
            cursor: pointer;
        }

        .main-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        /* Doughnut Chart */
        .chart-container {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .doughnut-chart {
            position: relative;
            width: 180px;
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .doughnut-chart svg {
            position: absolute;
            top: 0;
            left: 0;
            transform: rotate(-90deg);
        }

        .doughnut-chart-text {
            text-align: center;
        }

        .doughnut-chart-text .amount {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a1a;
        }

        .doughnut-chart-text .label {
            color: #8A8A8A;
            font-size: 0.875rem;
        }

        /* Legend */
        .legend {
            flex-grow: 1;
        }

        .legend-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #E0E5EC;
        }

        .legend-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .legend-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        /* Map */
        .map-container {
            position: relative;
            height: 100%;
        }

        .map-image {
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .map-tooltip {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #1a1a1a;
            color: white;
            padding: 0.75rem 1.25rem;
            border-radius: 1rem;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .map-tooltip .amount {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .map-tooltip .location {
            font-size: 0.875rem;
            opacity: 0.8;
        }

        .map-controls {
            position: absolute;
            left: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            background-color: #ffffff;
            padding: 0.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .map-legend {
            position: absolute;
            right: 1.5rem;
            bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .map-legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            color: #8A8A8A;
        }

        /* Details Section */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            text-align: center;
        }

        .details-item {
            border-right: 1px solid #E0E5EC;
        }

        .details-item:last-child {
            border-right: none;
        }

        .details-value {
            font-size: 1.75rem;
            font-weight: 600;
            color: #1a1a1a;
        }

        .details-label {
            color: #8A8A8A;
            font-size: 0.875rem;
        }

        /* Funnel Chart */
        .funnel-chart-container {
            position: relative;
            height: 150px;
            margin-top: 2rem;
        }

        .funnel-chart {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .funnel-labels {
            display: flex;
            justify-content: space-between;
            position: absolute;
            width: 100%;
            top: -20px;
        }

        .funnel-label {
            text-align: center;
        }

        .funnel-label .percent {
            font-weight: 600;
        }

        .funnel-label .value {
            font-size: 0.75rem;
            color: #8A8A8A;
        }

        /* New Request Trend */
        .new-request-trend-chart {
            height: 250px;
            position: relative;
        }

        .new-request-trend-chart-tooltip {
            position: absolute;
            left: 35%;
            top: 50%;
            transform: translateY(-50%);
            background-color: #1a1a1a;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
        }
    </style>
</head>

<body class="bg-gray-200">
    <div class="main-container">
        {{-- Sidebar --}}
        @include('partials._adminsidebar')

        {{-- Main Content --}}
        <main class="dashboard-content ml-28">
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>


</html>
sdsdsd
sds
