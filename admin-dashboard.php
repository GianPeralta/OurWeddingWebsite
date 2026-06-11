<?php
/**
 * Admin Dashboard - RSVP Management
 * Comprehensive guest list and RSVP monitoring interface
 */

require_once 'includes/config.php';

// Check admin authentication
if (!isset($_SESSION['admin_authenticated']) || $_SESSION['admin_authenticated'] !== true) {
    header('Location: admin-login.php');
    exit;
}

$page_title = 'Admin Dashboard - RSVP Management';
$page_description = 'Wedding guest list and RSVP monitoring';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" type="image/png" href="circular-logo.png">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/animations.css">
    <style>
        body {
            background: linear-gradient(135deg, #FFF5F3 0%, #F5E8E4 100%);
            padding: 2rem 1rem;
        }
        
        .admin-dashboard {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .dashboard-header {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(23, 22, 4, 0.1);
            margin-bottom: 2rem;
            border: 2px solid #9C947D;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .dashboard-title-section {
            flex: 1;
            min-width: 250px;
        }
        
        .dashboard-title {
            font-family: var(--font-primary);
            font-size: clamp(2rem, 5vw, 3rem);
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            letter-spacing: 0.05em;
        }
        
        .dashboard-subtitle {
            font-family: var(--font-accent);
            font-size: 1.1rem;
            color: var(--secondary-color);
        }
        
        .dashboard-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .refresh-btn, .logout-btn {
            padding: 0.9rem 1.7rem;
            border: none;
            border-radius: 50px;
            font-family: var(--font-secondary);
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .refresh-btn {
            background: linear-gradient(135deg, #3F3B16 0%, #786D40 100%);
            color: #FFF5F3;
            box-shadow: 0 4px 15px rgba(63, 59, 22, 0.2);
        }
        
        .refresh-btn:hover {
            background: linear-gradient(135deg, #786D40 0%, #9C947D 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(63, 59, 22, 0.3);
        }
        
        .logout-btn {
            background: transparent;
            color: var(--secondary-color);
            border: 2px solid var(--secondary-color);
        }
        
        .logout-btn:hover {
            background: var(--secondary-color);
            color: white;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.75rem;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(23, 22, 4, 0.08);
            border-left: 5px solid;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(23, 22, 4, 0.15);
        }
        
        .stat-card.total {
            border-left-color: #3F3B16;
        }
        
        .stat-card.accepted {
            border-left-color: #4a7c59;
        }
        
        .stat-card.declined {
            border-left-color: #9c7d7d;
        }
        
        .stat-card.pending {
            border-left-color: #c9a961;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .stat-number {
            font-family: var(--font-heading);
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            font-family: var(--font-secondary);
            font-size: 0.95rem;
            color: var(--secondary-color);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 600;
        }
        
        .stat-sublabel {
            font-family: var(--font-accent);
            font-size: 0.95rem;
            color: var(--tertiary-color);
            margin-top: 0.25rem;
        }
        
        /* Filters */
        .filters-section {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(23, 22, 4, 0.08);
            margin-bottom: 2rem;
        }
        
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            align-items: end;
        }
        
        .filter-group label {
            display: block;
            font-family: var(--font-secondary);
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 0.85rem;
            border: 2px solid #e8e8e8;
            border-radius: 8px;
            font-family: var(--font-secondary);
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }
        
        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(120, 109, 64, 0.1);
        }
        
        /* Guest Table */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(23, 22, 4, 0.08);
            overflow: hidden;
        }
        
        .table-header {
            padding: 1.5rem;
            border-bottom: 2px solid #e8e8e8;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .table-title {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .export-btn {
            padding: 0.7rem 1.5rem;
            background: var(--gradient-warm);
            color: white;
            border: none;
            border-radius: 50px;
            font-family: var(--font-secondary);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(120, 109, 64, 0.3);
        }
        
        .guest-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .guest-table thead {
            background: var(--primary-color);
            color: var(--accent-color);
        }
        
        .guest-table th {
            padding: 1rem;
            text-align: left;
            font-family: var(--font-secondary);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            white-space: nowrap;
        }
        
        .guest-table td {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            font-family: var(--font-accent);
            font-size: 1.05rem;
        }
        
        .guest-table tbody tr {
            transition: all 0.2s ease;
        }
        
        .guest-table tbody tr:hover {
            background: #FFF5F3;
        }
        
        .status-badge {
            padding: 0.5rem 1.1rem;
            border-radius: 20px;
            font-family: var(--font-secondary);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-block;
            white-space: nowrap;
        }
        
        .status-badge.accepted {
            background: #e8f5ea;
            color: #2d5f3a;
            border: 1px solid #4a7c59;
        }
        
        .status-badge.declined {
            background: #f5e8e8;
            color: #7d4444;
            border: 1px solid #9c7d7d;
        }
        
        .status-badge.pending {
            background: #fff8e8;
            color: #7d6030;
            border: 1px solid #c9a961;
        }
        
        .seats-info {
            font-family: var(--font-secondary);
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .guest-message {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: var(--tertiary-color);
            font-style: italic;
            font-size: 0.95rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--tertiary-color);
            font-family: var(--font-accent);
            font-size: 1.1rem;
        }
        
        .loading-spinner {
            text-align: center;
            padding: 3rem;
            font-family: var(--font-accent);
            color: var(--secondary-color);
        }
        
        @media (max-width: 768px) {
            body {
                padding: 1rem 0.5rem;
            }
            
            .dashboard-header {
                padding: 1.5rem;
                text-align: center;
                flex-direction: column;
            }
            
            .dashboard-title {
                font-size: 2rem;
            }
            
            .dashboard-subtitle {
                font-size: 1rem;
            }
            
            .dashboard-title-section,
            .dashboard-actions {
                width: 100%;
                justify-content: center;
            }
            
            .dashboard-actions {
                flex-wrap: wrap;
            }
            
            .refresh-btn, .logout-btn {
                padding: 0.85rem 1.4rem;
                font-size: 0.95rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .stat-card {
                padding: 1.25rem;
            }
            
            .stat-number {
                font-size: 2.3rem;
            }
            
            .stat-label {
                font-size: 0.85rem;
            }
            
            .filters-section {
                padding: 1.25rem;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .table-container {
                overflow-x: auto;
                border-radius: 8px;
            }
            
            .table-header {
                padding: 1rem;
                flex-direction: column;
                align-items: flex-start;
            }
            
            .table-title {
                font-size: 1.25rem;
                margin-bottom: 0.75rem;
            }
            
            .export-btn {
                width: 100%;
                padding: 0.8rem;
            }
            
            .guest-table {
                min-width: 800px;
                font-size: 1rem;
            }
            
            .guest-table th,
            .guest-table td {
                padding: 0.75rem 0.5rem;
            }
            
            .status-badge {
                font-size: 0.85rem;
                padding: 0.4rem 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 0.5rem 0.25rem;
            }
            
            .dashboard-header {
                padding: 1rem;
            }
            
            .dashboard-title {
                font-size: 1.5rem;
            }
            
            .dashboard-subtitle {
                font-size: 0.9rem;
            }
            
            .dashboard-actions {
                gap: 0.5rem;
            }
            
            .refresh-btn, .logout-btn {
                padding: 0.75rem 1.2rem;
                font-size: 0.9rem;
                flex: 1;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-icon {
                font-size: 2rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .filters-section {
                padding: 1rem;
            }
            
            .filter-group label {
                font-size: 0.9rem;
            }
            
            .filter-group input,
            .filter-group select {
                padding: 0.75rem;
                font-size: 1rem;
            }
            
            .table-header {
                padding: 0.75rem;
            }
            
            .table-title {
                font-size: 1.1rem;
            }
            
            .guest-table {
                min-width: 700px;
                font-size: 0.95rem;
            }
        }
        
        @media (max-width: 1024px) and (min-width: 769px) {
            /* Tablet specific styles */
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .dashboard-header {
                padding: 1.75rem;
            }
            
            .filters-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="dashboard-title-section">
                <h1 class="dashboard-title">RSVP Dashboard</h1>
                <p class="dashboard-subtitle"><?php echo COUPLE_NAME_1 . ' & ' . COUPLE_NAME_2; ?> Wedding</p>
            </div>
            <div class="dashboard-actions">
                <a href="admin-gatekeeping.php" class="refresh-btn" style="text-decoration: none;">
                    <span>🚪</span> Check-In
                </a>
                <button class="refresh-btn" id="refreshBtn">
                    <span>🔄</span> Refresh
                </button>
                <a href="admin-logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card total">
                <div class="stat-icon">👥</div>
                <div class="stat-number" id="totalSeats">-</div>
                <div class="stat-label">Total Seats</div>
            </div>
            
            <div class="stat-card accepted">
                <div class="stat-icon">✅</div>
                <div class="stat-number" id="acceptedSeats">-</div>
                <div class="stat-label">Confirmed Seats</div>
            </div>
            
            <div class="stat-card declined">
                <div class="stat-icon">❌</div>
                <div class="stat-number" id="declinedSeats">-</div>
                <div class="stat-label">Can't Attend</div>
            </div>
            
            <div class="stat-card pending">
                <div class="stat-icon">⏳</div>
                <div class="stat-number" id="pendingSeats">-</div>
                <div class="stat-label">Awaiting Response</div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="filters-section">
            <div class="filters-grid">
                <div class="filter-group">
                    <label for="searchInput">Search Guest</label>
                    <input type="text" id="searchInput" placeholder="Search by name...">
                </div>
                
                <div class="filter-group">
                    <label for="statusFilter">Filter by Status</label>
                    <select id="statusFilter">
                        <option value="all">All Statuses</option>
                        <option value="accepted">Accepted</option>
                        <option value="declined">Declined</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="typeFilter">Filter by Type</label>
                    <select id="typeFilter">
                        <option value="all">All Types</option>
                        <option value="principal">Principal</option>
                        <option value="secondary">Secondary</option>
                        <option value="sponsor">Sponsor</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Guest Table -->
        <div class="table-container">
            <div class="table-header">
                <h2 class="table-title">Guest List</h2>
                <button class="export-btn" id="exportBtn">📥 Export to CSV</button>
            </div>
            
            <div id="tableContent">
                <div class="loading-spinner">
                    Loading guest list...
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let allGuests = [];
        let filteredGuests = [];
        
        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadDashboardData();
            
            // Setup event listeners
            document.getElementById('refreshBtn').addEventListener('click', loadDashboardData);
            document.getElementById('searchInput').addEventListener('input', applyFilters);
            document.getElementById('statusFilter').addEventListener('change', applyFilters);
            document.getElementById('typeFilter').addEventListener('change', applyFilters);
            document.getElementById('exportBtn').addEventListener('click', exportToCSV);
        });
        
        async function loadDashboardData() {
            try {
                // Load stats
                const statsResponse = await fetch('admin-api.php?action=stats');
                
                // Check if response is ok
                if (!statsResponse.ok) {
                    throw new Error(`HTTP error! status: ${statsResponse.status}`);
                }
                
                // Get response text first to debug
                const statsText = await statsResponse.text();
                console.log('Stats API response:', statsText);
                
                let statsData;
                try {
                    statsData = JSON.parse(statsText);
                } catch (parseError) {
                    console.error('Failed to parse stats JSON:', parseError);
                    throw new Error('Invalid JSON response from stats API: ' + statsText.substring(0, 100));
                }
                
                if (statsData.success) {
                    updateStats(statsData.stats);
                } else {
                    throw new Error(statsData.message || 'Failed to load stats');
                }
                
                // Load guests
                const guestsResponse = await fetch('admin-api.php?action=guests');
                
                if (!guestsResponse.ok) {
                    throw new Error(`HTTP error! status: ${guestsResponse.status}`);
                }
                
                const guestsText = await guestsResponse.text();
                console.log('Guests API response:', guestsText);
                
                let guestsData;
                try {
                    guestsData = JSON.parse(guestsText);
                } catch (parseError) {
                    console.error('Failed to parse guests JSON:', parseError);
                    throw new Error('Invalid JSON response from guests API: ' + guestsText.substring(0, 100));
                }
                
                if (guestsData.success) {
                    allGuests = guestsData.guests;
                    filteredGuests = allGuests;
                    renderGuestTable();
                } else {
                    throw new Error(guestsData.message || 'Failed to load guests');
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
                const errorMsg = error.message || 'Unknown error occurred';
                document.getElementById('tableContent').innerHTML = 
                    `<div class="empty-state">
                        <strong>Error loading data</strong><br>
                        ${errorMsg}<br><br>
                        <button onclick="loadDashboardData()" style="padding: 0.8rem 1.5rem; background: var(--primary-color); color: white; border: none; border-radius: 30px; cursor: pointer;">
                            Try Again
                        </button>
                    </div>`;
            }
        }
        
        function updateStats(stats) {
            // Main numbers show SEATS only (no subtitles with guest counts)
            document.getElementById('totalSeats').textContent = stats.total_seats;
            document.getElementById('acceptedSeats').textContent = stats.accepted_seats;
            document.getElementById('declinedSeats').textContent = stats.declined_seats;
            document.getElementById('pendingSeats').textContent = stats.pending_seats;
        }
        
        function renderGuestTable() {
            const tableContent = document.getElementById('tableContent');
            
            if (filteredGuests.length === 0) {
                tableContent.innerHTML = '<div class="empty-state">No guests found matching your filters.</div>';
                return;
            }
            
            let html = `
                <table class="guest-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Guest Name</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Seats</th>
                            <th>Message</th>
                            <th>Confirmed At</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            filteredGuests.forEach((guest, index) => {
                const seatsInfo = guest.status === 'accepted' 
                    ? `${guest.seats_confirmed}/${guest.seats_reserved}`
                    : `${guest.seats_reserved}`;
                    
                const message = guest.message 
                    ? `<div class="guest-message" title="${escapeHtml(guest.message)}">${escapeHtml(guest.message)}</div>`
                    : '<span style="color: #ccc;">-</span>';
                    
                const confirmedAt = guest.confirmed_at 
                    ? new Date(guest.confirmed_at).toLocaleDateString('en-US', { 
                        month: 'short', 
                        day: 'numeric', 
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })
                    : '<span style="color: #ccc;">-</span>';
                
                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td><strong>${escapeHtml(guest.name)}</strong></td>
                        <td>${guest.type}</td>
                        <td><span class="status-badge ${guest.status}">${guest.status}</span></td>
                        <td><span class="seats-info">${seatsInfo}</span></td>
                        <td>${message}</td>
                        <td>${confirmedAt}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            tableContent.innerHTML = html;
        }
        
        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const typeFilter = document.getElementById('typeFilter').value;
            
            filteredGuests = allGuests.filter(guest => {
                const matchesSearch = guest.name.toLowerCase().includes(searchTerm);
                const matchesStatus = statusFilter === 'all' || guest.status === statusFilter;
                const matchesType = typeFilter === 'all' || guest.type === typeFilter;
                
                return matchesSearch && matchesStatus && matchesType;
            });
            
            renderGuestTable();
        }
        
        function exportToCSV() {
            const headers = ['#', 'Guest Name', 'Type', 'Status', 'Seats Reserved', 'Seats Confirmed', 'Message', 'Confirmed At'];
            const rows = filteredGuests.map((guest, index) => [
                index + 1,
                guest.name,
                guest.type,
                guest.status,
                guest.seats_reserved,
                guest.seats_confirmed || '-',
                guest.message || '-',
                guest.confirmed_at || '-'
            ]);
            
            let csvContent = headers.join(',') + '\n';
            rows.forEach(row => {
                csvContent += row.map(cell => `"${cell}"`).join(',') + '\n';
            });
            
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', `wedding-rsvp-${new Date().toISOString().split('T')[0]}.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }
    </script>
</body>
</html>
