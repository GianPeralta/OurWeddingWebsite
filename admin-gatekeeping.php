<?php
/**
 * Admin Gatekeeping Page - Mobile-Friendly Check-In System
 * For marking guest arrivals at the wedding venue
 */

require_once 'includes/config.php';

// Check admin authentication
if (!isset($_SESSION['admin_authenticated']) || $_SESSION['admin_authenticated'] !== true) {
    header('Location: admin-login.php');
    exit;
}

$page_title = 'Guest Check-In - Gatekeeping';
$page_description = 'Check in guests as they arrive at the venue';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" type="image/png" href="circular-logo.png">
    <link rel="stylesheet" href="styles/main.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #FFF5F3 0%, #F5E8E4 100%);
            font-family: var(--font-secondary);
            padding: 0;
            min-height: 100vh;
        }
        
        /* Notification animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }
        
        @keyframes slideUp {
            from {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
            to {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
        }
        
        /* Header */
        .gatekeeping-header {
            background: linear-gradient(135deg, #3F3B16 0%, #786D40 100%);
            color: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        
        .header-title {
            font-family: var(--font-primary);
            font-size: clamp(1.2rem, 4vw, 1.8rem);
            font-weight: 600;
            letter-spacing: 0.05em;
        }
        
        .header-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .header-btn {
            padding: 0.7rem 1.1rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            font-family: var(--font-secondary);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .header-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        /* Quick Stats */
        .quick-stats {
            max-width: 1200px;
            margin: 1rem auto;
            padding: 0 1rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 0.75rem;
        }
        
        .quick-stat {
            background: white;
            padding: 1rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .quick-stat-number {
            font-size: clamp(1.8rem, 5vw, 2.3rem);
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }
        
        .quick-stat-label {
            font-size: 0.85rem;
            color: var(--secondary-color);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }
        
        /* Search Bar */
        .search-section {
            max-width: 1200px;
            margin: 0 auto 1rem;
            padding: 0 1rem;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 1.1rem 1.1rem 1.1rem 3.2rem;
            border: 2px solid #e8e8e8;
            border-radius: 12px;
            font-size: 1.1rem;
            font-family: var(--font-secondary);
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 4px 20px rgba(120, 109, 64, 0.2);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            color: var(--secondary-color);
        }
        
        /* Filter Pills */
        .filter-pills {
            max-width: 1200px;
            margin: 0 auto 1rem;
            padding: 0 1rem;
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .filter-pill {
            padding: 0.7rem 1.3rem;
            background: white;
            border: 2px solid #e8e8e8;
            border-radius: 25px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }
        
        .filter-pill.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        /* Guest Cards */
        .guests-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem 2rem;
        }
        
        .guest-card {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 5px solid transparent;
        }
        
        .guest-card.checked-in {
            background: #f8fdf9;
            border-left-color: #4a7c59;
        }
        
        .guest-card.declined {
            opacity: 0.6;
            border-left-color: #9c7d7d;
        }
        
        .guest-card.pending-rsvp {
            border-left-color: #c9a961;
            background: #fffef8;
        }
        
        .guest-card-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 0.75rem;
            gap: 1rem;
        }
        
        .guest-info {
            flex: 1;
        }
        
        .guest-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }
        
        .guest-type {
            font-size: 1rem;
            color: var(--secondary-color);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }
        
        .status-indicator {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            flex-shrink: 0;
        }
        
        .status-indicator.coming {
            background: linear-gradient(135deg, #4a7c59 0%, #6b9d7a 100%);
            color: white;
        }
        
        .status-indicator.not-coming {
            background: linear-gradient(135deg, #9c7d7d 0%, #b89d9d 100%);
            color: white;
        }
        
        .status-indicator.pending {
            background: linear-gradient(135deg, #c9a961 0%, #d4b876 100%);
            color: white;
        }
        
        .guest-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }
        
        .detail-item {
            background: #f9f9f9;
            padding: 0.5rem;
            border-radius: 8px;
            text-align: center;
        }
        
        .detail-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .detail-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .detail-value.seats {
            font-size: 1.6rem;
        }
        
        .guest-message {
            background: #fff8e8;
            padding: 0.9rem;
            border-radius: 8px;
            font-size: 1.15rem;
            color: var(--tertiary-color);
            font-style: italic;
            margin-bottom: 0.75rem;
            border-left: 3px solid #c9a961;
        }
        
        .guest-message:empty {
            display: none;
        }
        
        /* Check-in Actions */
        .checkin-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .checkin-btn {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            font-family: var(--font-secondary);
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .checkin-btn.check-in {
            background: linear-gradient(135deg, #4a7c59 0%, #6b9d7a 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(74, 124, 89, 0.3);
        }
        
        .checkin-btn.check-in:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 124, 89, 0.4);
        }
        
        .checkin-btn.undo {
            background: linear-gradient(135deg, #c9a961 0%, #d4b876 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(201, 169, 97, 0.3);
        }
        
        .checkin-btn.undo:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(201, 169, 97, 0.4);
        }
        
        .checkin-btn.edit {
            background: linear-gradient(135deg, #3F3B16 0%, #786D40 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(63, 59, 22, 0.3);
        }
        
        .checkin-btn.edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(63, 59, 22, 0.4);
        }
        
        .checkin-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }
        
        .checked-in-info {
            text-align: center;
            padding: 0.85rem;
            background: linear-gradient(135deg, #e8f5ea 0%, #d4e8d8 100%);
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            color: #2d5f3a;
        }
        
        .checked-in-time {
            font-size: 1rem;
            margin-top: 0.25rem;
            color: #4a7c59;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--tertiary-color);
        }
        
        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .empty-state-text {
            font-size: 1.1rem;
            font-family: var(--font-accent);
        }
        
        /* Loading */
        .loading {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--secondary-color);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-title {
                font-size: 1.35rem;
            }
            
            .header-btn {
                padding: 0.6rem 0.9rem;
                font-size: 0.85rem;
            }
            
            .header-btn span {
                display: inline;
            }
            
            .quick-stats {
                grid-template-columns: repeat(3, 1fr);
                gap: 0.5rem;
                margin: 0.75rem auto;
                padding: 0 0.75rem;
            }
            
            .quick-stat {
                padding: 0.85rem 0.5rem;
            }
            
            .quick-stat-number {
                font-size: 1.7rem;
            }
            
            .quick-stat-label {
                font-size: 0.75rem;
            }
            
            .search-section {
                padding: 0 0.75rem;
            }
            
            .search-input {
                padding: 0.95rem 0.95rem 0.95rem 2.7rem;
                font-size: 1.05rem;
            }
            
            .search-icon {
                font-size: 1.1rem;
                left: 0.9rem;
            }
            
            .filter-pills {
                padding: 0 0.75rem;
                gap: 0.4rem;
            }
            
            .filter-pill {
                padding: 0.6rem 1.1rem;
                font-size: 0.9rem;
            }
            
            .guests-container {
                padding: 0 0.75rem 1.5rem;
            }
            
            .guest-card {
                padding: 0.9rem;
            }
            
            .guest-name {
                font-size: 1.3rem;
            }
            
            .guest-type {
                font-size: 0.95rem;
            }
            
            .status-indicator {
                width: 55px;
                height: 55px;
                font-size: 1.6rem;
            }
            
            .guest-details {
                gap: 0.5rem;
            }
            
            .detail-item {
                padding: 0.5rem;
            }
            
            .detail-label {
                font-size: 0.85rem;
            }
            
            .detail-value {
                font-size: 1.3rem;
            }
            
            .detail-value.seats {
                font-size: 1.5rem;
            }
            
            .guest-message {
                padding: 0.7rem;
                font-size: 0.95rem;
            }
            
            .checkin-actions {
                gap: 0.5rem;
            }
            
            .checkin-btn {
                padding: 0.9rem;
                font-size: 1rem;
            }
            
            .checked-in-info {
                padding: 0.7rem;
                font-size: 0.95rem;
            }
            
            .checked-in-time {
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 480px) {
            .header-content {
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .header-title {
                font-size: 1.1rem;
                text-align: center;
            }
            
            .header-actions {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 0.4rem;
            }
            
            .header-btn {
                flex: 1 1 auto;
                min-width: 90px;
                max-width: 110px;
                padding: 0.6rem 0.5rem;
                font-size: 0.8rem;
                white-space: nowrap;
            }
            
            .header-btn span {
                display: inline;
            }
            
            .quick-stats {
                grid-template-columns: 1fr 1fr 1fr;
                padding: 0 0.5rem;
            }
            
            .quick-stat {
                padding: 0.8rem 0.3rem;
            }
            
            .quick-stat-number {
                font-size: 1.5rem;
            }
            
            .quick-stat-label {
                font-size: 0.7rem;
            }
            
            .search-section {
                padding: 0 0.5rem;
            }
            
            .search-input {
                padding: 0.85rem 0.85rem 0.85rem 2.5rem;
                font-size: 1rem;
            }
            
            .filter-pills {
                padding: 0 0.5rem;
            }
            
            .filter-pill {
                padding: 0.55rem 1rem;
                font-size: 0.85rem;
            }
            
            .guests-container {
                padding: 0 0.5rem 1rem;
            }
            
            .guest-card {
                padding: 0.8rem;
            }
            
            .guest-card-header {
                gap: 0.75rem;
            }
            
            .guest-name {
                font-size: 1.25rem;
            }
            
            .guest-type {
                font-size: 0.9rem;
            }
            
            .status-indicator {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
            
            .guest-details {
                grid-template-columns: 1fr 1fr;
                gap: 0.5rem;
            }
            
            .detail-item {
                padding: 0.5rem 0.4rem;
            }
            
            .detail-label {
                font-size: 0.8rem;
            }
            
            .detail-value {
                font-size: 1.2rem;
            }
            
            .detail-value.seats {
                font-size: 1.4rem;
            }
            
            .guest-message {
                padding: 0.6rem;
                font-size: 0.9rem;
                margin-bottom: 0.5rem;
            }
            
            .checkin-actions {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .checkin-btn {
                padding: 0.85rem;
                font-size: 0.95rem;
            }
            
            .checked-in-info {
                padding: 0.7rem;
                font-size: 0.95rem;
            }
            
            .checked-in-time {
                font-size: 0.8rem;
            }
            
            .empty-state {
                padding: 2rem 1rem;
            }
            
            .empty-state-icon {
                font-size: 3rem;
            }
            
            .empty-state-text {
                font-size: 1rem;
            }
        }
        
        @media (max-width: 360px) {
            .header-btn {
                min-width: 85px;
                max-width: 100px;
                padding: 0.55rem 0.45rem;
                font-size: 0.75rem;
            }
            
            .header-btn span {
                display: inline;
            }
            
            .guest-details {
                grid-template-columns: 1fr;
            }
            
            .quick-stat-number {
                font-size: 1.35rem;
            }
            
            .quick-stat-label {
                font-size: 0.65rem;
            }
        }
        
        @media (max-width: 1024px) and (min-width: 769px) {
            /* Tablet specific optimizations */
            .quick-stats {
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
            }
            
            .guest-card {
                padding: 1.25rem;
            }
            
            .guest-details {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="gatekeeping-header">
        <div class="header-content">
            <div>
                <h1 class="header-title">🚪 Guest Check-In</h1>
                <div style="font-size: 0.75rem; color: rgba(255,255,255,0.7); margin-top: 0.2rem;">
                    🔄 Auto-updating every 3 seconds
                </div>
            </div>
            <div class="header-actions">
                <button class="header-btn" id="refreshBtn">
                    🔄 <span>Refresh</span>
                </button>
                <a href="admin-dashboard.php" class="header-btn">
                    📊 <span>Dashboard</span>
                </a>
                <a href="admin-logout.php" class="header-btn">
                    🚪 <span>Logout</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="quick-stats">
        <div class="quick-stat">
            <div class="quick-stat-number" id="checkedInCount">-</div>
            <div class="quick-stat-label">Checked In</div>
        </div>
        <div class="quick-stat">
            <div class="quick-stat-number" id="expectedCount">-</div>
            <div class="quick-stat-label">Total Reserved</div>
        </div>
        <div class="quick-stat">
            <div class="quick-stat-number" id="remainingCount">-</div>
            <div class="quick-stat-label">Not Checked In</div>
        </div>
    </div>
    
    <!-- Search Bar -->
    <div class="search-section">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" class="search-input" id="searchInput" placeholder="Search guest name...">
        </div>
    </div>
    
    <!-- Filter Pills -->
    <div class="filter-pills">
        <button class="filter-pill active" data-filter="all">All Guests</button>
        <button class="filter-pill" data-filter="not-checked-in">Not Checked In</button>
        <button class="filter-pill" data-filter="checked-in">Checked In</button>
        <button class="filter-pill" data-filter="coming">Coming</button>
        <button class="filter-pill" data-filter="declined">Declined</button>
    </div>
    
    <!-- Guest Cards Container -->
    <div class="guests-container" id="guestsContainer">
        <div class="loading">Loading guests...</div>
    </div>
    
    <script>
        let allGuests = [];
        let currentFilter = 'all';
        let searchQuery = '';
        let autoRefreshInterval = null;
        let lastDataHash = '';
        let operationInProgress = false; // Flag to pause auto-refresh during operations
        
        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadGuests();
            startAutoRefresh();
            
            // Setup event listeners
            document.getElementById('refreshBtn').addEventListener('click', () => loadGuests(true));
            document.getElementById('searchInput').addEventListener('input', handleSearch);
            
            // Filter pills
            document.querySelectorAll('.filter-pill').forEach(pill => {
                pill.addEventListener('click', function() {
                    document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    currentFilter = this.getAttribute('data-filter');
                    renderGuests();
                });
            });
        });
        
        function handleSearch(e) {
            searchQuery = e.target.value.toLowerCase().trim();
            renderGuests();
        }
        
        /**
         * Start auto-refresh polling
         * Checks for updates every 3 seconds
         */
        function startAutoRefresh() {
            // Clear any existing interval
            if (autoRefreshInterval) {
                clearInterval(autoRefreshInterval);
            }
            
            // Poll every 3 seconds
            autoRefreshInterval = setInterval(() => {
                // Don't refresh if an operation is in progress
                if (!operationInProgress) {
                    loadGuests(false); // false = silent refresh
                }
            }, 3000);
            
            console.log('Auto-refresh started (every 3 seconds)');
        }
        
        /**
         * Stop auto-refresh (useful for debugging or manual control)
         */
        function stopAutoRefresh() {
            if (autoRefreshInterval) {
                clearInterval(autoRefreshInterval);
                autoRefreshInterval = null;
                console.log('Auto-refresh stopped');
            }
        }
        
        /**
         * Generate a simple hash of the guest data for change detection
         */
        function hashGuestData(guests) {
            const relevantData = guests.map(g => ({
                id: g.id,
                checked_in: g.checked_in,
                checked_in_count: g.checked_in_count
            }));
            return JSON.stringify(relevantData);
        }
        
        async function loadGuests(showNotification = false) {
            try {
                const response = await fetch('admin-gatekeeping-api.php?action=guests');
                const data = await response.json();
                
                if (data.success) {
                    const newDataHash = hashGuestData(data.guests);
                    
                    // Only update if data has changed
                    if (newDataHash !== lastDataHash) {
                        const scrollPosition = window.scrollY;
                        
                        allGuests = data.guests;
                        lastDataHash = newDataHash;
                        
                        console.log('Data updated - Loaded guests:', allGuests.length, 'total');
                        updateStats();
                        renderGuests();
                        
                        // Restore scroll position
                        window.scrollTo(0, scrollPosition);
                        
                        // Show brief notification if requested
                        if (showNotification) {
                            showBriefNotification('✓ Updated');
                        }
                    } else if (showNotification) {
                        showBriefNotification('✓ Already up to date');
                    }
                } else {
                    showError('Failed to load guests: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error loading guests:', error);
                if (showNotification) {
                    showError('Error loading guests. Please try again.');
                }
            }
        }
        
        /**
         * Show a brief notification message
         */
        function showBriefNotification(message) {
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.style.cssText = `
                position: fixed;
                top: 80px;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(63, 59, 22, 0.95);
                color: white;
                padding: 0.8rem 1.5rem;
                border-radius: 8px;
                font-weight: 600;
                z-index: 1000;
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                animation: slideDown 0.3s ease;
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideUp 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        }
        
        function updateStats() {
            // Count SEATS, not people - ALL guests regardless of RSVP status
            let checkedInSeats = 0;
            let totalReservedSeats = 0;
            
            console.log('All guests:', allGuests);
            
            allGuests.forEach(guest => {
                // Count ALL reserved seats (regardless of RSVP status)
                totalReservedSeats += guest.seats_reserved || 0;
                
                // Count checked-in seats
                if (guest.checked_in) {
                    let actualCheckedIn;
                    if (typeof guest.checked_in_count === 'number' && guest.checked_in_count > 0) {
                        actualCheckedIn = guest.checked_in_count;
                    } else if (guest.seats_confirmed > 0) {
                        actualCheckedIn = guest.seats_confirmed;
                    } else {
                        actualCheckedIn = guest.seats_reserved || 1;
                    }
                    checkedInSeats += actualCheckedIn;
                    console.log('Guest checked in:', guest.name, 'counted seats:', actualCheckedIn);
                }
            });
            
            const remainingSeats = totalReservedSeats - checkedInSeats;
            
            console.log('Final stats:', {checkedInSeats, totalReservedSeats, remainingSeats});
            
            document.getElementById('checkedInCount').textContent = checkedInSeats;
            document.getElementById('expectedCount').textContent = totalReservedSeats;
            document.getElementById('remainingCount').textContent = Math.max(0, remainingSeats);
        }
        
        function renderGuests() {
            const container = document.getElementById('guestsContainer');
            
            // Filter guests
            let filtered = allGuests.filter(guest => {
                // Search filter
                if (searchQuery && !guest.name.toLowerCase().includes(searchQuery)) {
                    return false;
                }
                
                // Status filter
                if (currentFilter === 'checked-in' && !guest.checked_in) return false;
                if (currentFilter === 'not-checked-in' && guest.checked_in) return false;
                if (currentFilter === 'coming' && guest.is_coming !== 1) return false;
                if (currentFilter === 'declined' && guest.is_coming !== 0) return false;
                
                return true;
            });
            
            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">🔍</div>
                        <div class="empty-state-text">No guests found</div>
                    </div>
                `;
                return;
            }
            
            // Sort: not checked in first, then by name
            filtered.sort((a, b) => {
                if (a.checked_in !== b.checked_in) {
                    return a.checked_in ? 1 : -1;
                }
                return a.name.localeCompare(b.name);
            });
            
            container.innerHTML = filtered.map(guest => renderGuestCard(guest)).join('');
            
            // Add event listeners to check-in buttons
            document.querySelectorAll('.checkin-btn').forEach(btn => {
                btn.addEventListener('click', handleCheckIn);
            });
        }
        
        function renderGuestCard(guest) {
            const isCheckedIn = guest.checked_in;
            const isComing = guest.is_coming === 1;
            const isDeclined = guest.is_coming === 0;
            const isPending = guest.is_coming === null;
            
            let statusIcon = '❓';
            let statusClass = 'pending';
            let statusText = 'No RSVP';
            
            if (isComing) {
                statusIcon = '✅';
                statusClass = 'coming';
                statusText = 'Confirmed';
            } else if (isDeclined) {
                statusIcon = '❌';
                statusClass = 'not-coming';
                statusText = 'Declined';
            }
            
            const cardClass = isCheckedIn ? 'checked-in' : (isDeclined ? 'declined' : isPending ? 'pending-rsvp' : '');
            
            return `
                <div class="guest-card ${cardClass}" data-guest-id="${guest.id}">
                    <div class="guest-card-header">
                        <div class="guest-info">
                            <div class="guest-name">${escapeHtml(guest.name)}</div>
                            <div class="guest-type">${escapeHtml(guest.type || 'Guest')}</div>
                        </div>
                        <div class="status-indicator ${statusClass}">${statusIcon}</div>
                    </div>
                    
                    <div class="guest-details">
                        <div class="detail-item">
                            <div class="detail-label">Reserved</div>
                            <div class="detail-value seats">${guest.seats_reserved}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">${isComing ? 'Confirmed' : 'Reserved'}</div>
                            <div class="detail-value seats">${isComing ? guest.seats_confirmed : guest.seats_reserved}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">RSVP Status</div>
                            <div class="detail-value" style="font-size: 1.15rem;">${statusText}</div>
                        </div>
                    </div>
                    
                    ${guest.message ? `<div class="guest-message">"${escapeHtml(guest.message)}"</div>` : ''}
                    
                    <div class="checkin-actions">
                        ${isCheckedIn ? `
                            <div class="checked-in-info">
                                ✅ Checked In (${guest.checked_in_count || guest.seats_confirmed} ${(guest.checked_in_count || guest.seats_confirmed) === 1 ? 'seat' : 'seats'})
                                <div class="checked-in-time">${formatDateTime(guest.checked_in_at)}</div>
                            </div>
                            <button class="checkin-btn edit" data-action="edit" data-guest-id="${guest.id}" data-current-count="${guest.checked_in_count || guest.seats_confirmed}" data-max-seats="${isComing ? guest.seats_confirmed : guest.seats_reserved}" data-guest-name="${escapeHtml(guest.name)}">
                                ✏️ Edit
                            </button>
                            <button class="checkin-btn undo" data-action="undo" data-guest-id="${guest.id}">
                                ↶ Undo
                            </button>
                        ` : `
                            <button class="checkin-btn check-in" data-action="checkin" data-guest-id="${guest.id}" data-seats-reserved="${guest.seats_reserved}" data-seats-confirmed="${guest.seats_confirmed}" data-guest-name="${escapeHtml(guest.name)}" ${isDeclined ? 'disabled' : ''}>
                                ✓ Check In
                            </button>
                        `}
                    </div>
                </div>
            `;
        }
        
        async function handleCheckIn(e) {
            const btn = e.currentTarget;
            const guestId = btn.getAttribute('data-guest-id');
            const action = btn.getAttribute('data-action');
            
            // If editing checked-in count
            if (action === 'edit') {
                const currentCount = parseInt(btn.getAttribute('data-current-count')) || 1;
                const maxSeats = parseInt(btn.getAttribute('data-max-seats')) || 1;
                const guestName = btn.getAttribute('data-guest-name');
                
                operationInProgress = true; // Pause auto-refresh while showing prompt
                const newCount = prompt(`Update check-in count for ${guestName}\nCurrent: ${currentCount}\nMax seats: ${maxSeats}\n\nEnter new count:`, currentCount);
                
                if (newCount === null) {
                    operationInProgress = false; // Resume auto-refresh if cancelled
                    return; // User cancelled
                }
                
                const count = parseInt(newCount);
                if (isNaN(count) || count < 1 || count > maxSeats) {
                    operationInProgress = false; // Resume auto-refresh on validation error
                    alert('Please enter a valid number between 1 and ' + maxSeats);
                    return;
                }
                
                // Keep operationInProgress true - performUpdateCount will handle it
                await performUpdateCount(guestId, count, btn);
                return;
            }
            
            // If checking in and seats confirmed > 1, ask how many are actually checking in
            if (action === 'checkin') {
                const seatsConfirmed = parseInt(btn.getAttribute('data-seats-confirmed')) || 0;
                const seatsReserved = parseInt(btn.getAttribute('data-seats-reserved')) || 1;
                const guestName = btn.getAttribute('data-guest-name');
                
                // Use seats_confirmed if available and > 0, otherwise use seats_reserved
                const totalSeats = seatsConfirmed > 0 ? seatsConfirmed : seatsReserved;
                
                console.log('Check-in:', {seatsConfirmed, seatsReserved, totalSeats, guestName});
                
                if (totalSeats > 1) {
                    operationInProgress = true; // Pause auto-refresh while showing prompt
                    const count = prompt(`How many guests are checking in for ${guestName}?\n(Total seats: ${totalSeats})`, totalSeats);
                    
                    if (count === null) {
                        operationInProgress = false; // Resume auto-refresh if cancelled
                        return; // User cancelled
                    }
                    
                    const checkinCount = parseInt(count);
                    if (isNaN(checkinCount) || checkinCount < 1 || checkinCount > totalSeats) {
                        operationInProgress = false; // Resume auto-refresh on validation error
                        alert('Please enter a valid number between 1 and ' + totalSeats);
                        return;
                    }
                    
                    // Keep operationInProgress true - performCheckIn will handle it
                    await performCheckIn(guestId, checkinCount, btn);
                } else {
                    await performCheckIn(guestId, totalSeats, btn);
                }
            } else {
                // Undo action
                await performUndo(guestId, btn);
            }
        }
        
        async function performCheckIn(guestId, count, btn) {
            if (!operationInProgress) {
                operationInProgress = true; // Pause auto-refresh
            }
            btn.disabled = true;
            const originalText = btn.innerHTML;
            btn.innerHTML = '⏳ Checking In...';
            
            try {
                const response = await fetch('admin-gatekeeping-api.php?action=checkin', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ 
                        guest_id: guestId,
                        checked_in_count: count
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    await loadGuests();
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error processing request. Please try again.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            } finally {
                operationInProgress = false; // Resume auto-refresh
            }
        }
        
        async function performUndo(guestId, btn) {
            operationInProgress = true; // Pause auto-refresh
            btn.disabled = true;
            const originalText = btn.innerHTML;
            btn.innerHTML = '⏳ Undoing...';
            
            try {
                const response = await fetch('admin-gatekeeping-api.php?action=undo', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ guest_id: guestId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    await loadGuests();
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error processing request. Please try again.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            } finally {
                operationInProgress = false; // Resume auto-refresh
            }
        }
        
        async function performUpdateCount(guestId, count, btn) {
            if (!operationInProgress) {
                operationInProgress = true; // Pause auto-refresh
            }
            btn.disabled = true;
            const originalText = btn.innerHTML;
            btn.innerHTML = '⏳ Updating...';
            
            console.log('performUpdateCount called:', { guestId, count });
            
            try {
                const url = 'admin-gatekeeping-api.php?action=update-count';
                const payload = { 
                    guest_id: guestId,
                    checked_in_count: count
                };
                
                console.log('Fetching URL:', url);
                console.log('Payload:', payload);
                
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                
                const data = await response.json();
                console.log('Response data:', data);
                
                if (data.success) {
                    await loadGuests();
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error processing request. Please try again.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            } finally {
                operationInProgress = false; // Resume auto-refresh
            }
        }
        
        function formatDateTime(datetime) {
            if (!datetime) return '';
            const date = new Date(datetime);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            
            if (diffMins < 1) return 'Just now';
            if (diffMins < 60) return `${diffMins} min ago`;
            
            const diffHours = Math.floor(diffMins / 60);
            if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
            
            return date.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function showError(message) {
            document.getElementById('guestsContainer').innerHTML = `
                <div class="empty-state">
                    <div class="empty-state-icon">⚠️</div>
                    <div class="empty-state-text">${escapeHtml(message)}</div>
                </div>
            `;
        }
    </script>
</body>
</html>
