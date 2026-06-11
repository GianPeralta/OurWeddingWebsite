<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest List - Admin View</title>
    <link rel="stylesheet" href="styles/main.css">
    <style>
        .admin-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(23, 22, 4, 0.1);
        }
        .admin-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #3F3B16;
        }
        .admin-header h1 {
            color: #3F3B16;
            margin-bottom: 0.5rem;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: linear-gradient(135deg, #FFF5F3, #f5ebe9);
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            border: 2px solid #9C947D;
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 700;
            color: #3F3B16;
            font-family: 'Playfair Display', serif;
        }
        .stat-label {
            color: #786D40;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0.5rem;
        }
        .guest-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        .guest-table th {
            background: #3F3B16;
            color: #FFF5F3;
            padding: 1rem;
            text-align: left;
            font-family: 'Montserrat', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1rem;
        }
        .guest-table td {
            padding: 1rem;
            border-bottom: 1px solid #e8e8e8;
            font-size: 1.05rem;
        }
        .guest-table tr:hover {
            background: #FFF5F3;
        }
        .seat-badge {
            background: #786D40;
            color: white;
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1rem;
        }
        .search-box {
            width: 100%;
            padding: 1.1rem;
            border: 2px solid #e8e8e8;
            border-radius: 8px;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            font-family: 'Montserrat', sans-serif;
        }
        .search-box:focus {
            outline: none;
            border-color: #786D40;
        }
        .back-link {
            display: inline-block;
            margin-top: 2rem;
            padding: 1.1rem 2.2rem;
            background: #3F3B16;
            color: #FFF5F3;
            text-decoration: none;
            border-radius: 30px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .back-link:hover {
            background: #786D40;
            transform: translateY(-2px);
        }
        
        /* Responsive Design for Mobile and Tablet */
        @media (max-width: 1024px) {
            .admin-container {
                margin: 30px auto;
                padding: 1.5rem;
            }
            
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .admin-container {
                margin: 20px auto;
                padding: 1.25rem;
                width: 95%;
            }
            
            .admin-header h1 {
                font-size: 1.75rem;
            }
            
            .admin-header p {
                font-size: 0.9rem;
            }
            
            .stats {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }
            
            .stat-card {
                padding: 1.25rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .stat-label {
                font-size: 0.9rem;
            }
            
            .search-box {
                padding: 1rem;
                font-size: 1.05rem;
            }
            
            .guest-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .guest-table thead,
            .guest-table tbody,
            .guest-table th,
            .guest-table td,
            .guest-table tr {
                display: block;
            }
            
            .guest-table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            
            .guest-table tr {
                border: 2px solid #e8e8e8;
                margin-bottom: 1rem;
                border-radius: 8px;
                overflow: hidden;
            }
            
            .guest-table td {
                border: none;
                position: relative;
                padding-left: 40%;
                text-align: right;
                white-space: normal;
                font-size: 1rem;
            }
            
            .guest-table td:before {
                content: attr(data-label);
                position: absolute;
                left: 1rem;
                width: calc(40% - 2rem);
                text-align: left;
                font-weight: 700;
                color: #3F3B16;
                font-size: 0.95rem;
            }
            
            .back-link {
                width: 100%;
                text-align: center;
                padding: 0.9rem 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .admin-container {
                margin: 10px;
                padding: 1rem;
                width: calc(100% - 20px);
            }
            
            .admin-header h1 {
                font-size: 1.5rem;
            }
            
            .admin-header p {
                font-size: 0.8rem;
            }
            
            .stat-number {
                font-size: 1.9rem;
            }
            
            .stat-label {
                font-size: 0.85rem;
            }
            
            .search-box {
                padding: 0.9rem;
                font-size: 1rem;
            }
            
            .seat-badge {
                padding: 0.3rem 0.7rem;
                font-size: 0.95rem;
            }
            
            .guest-table td {
                padding: 0.75rem 0.75rem 0.75rem 35%;
                font-size: 0.95rem;
            }
            
            .guest-table td:before {
                width: calc(35% - 1.5rem);
                font-size: 0.85rem;
            }
            
            .back-link {
                padding: 1rem 1.8rem;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <?php
    require_once 'guests.php';
    
    $totalGuests = getTotalGuests();
    $totalSeats = getTotalSeats();
    ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Wedding Guest List</h1>
            <p style="color: #786D40;">Administrative View - Gian & Arnemie Wedding</p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalGuests; ?></div>
                <div class="stat-label">Total Guests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalSeats; ?></div>
                <div class="stat-label">Total Seats</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($totalSeats / $totalGuests, 1); ?></div>
                <div class="stat-label">Avg Seats/Guest</div>
            </div>
        </div>
        
        <input type="text" id="searchInput" class="search-box" placeholder="Search guests by name...">
        
        <table class="guest-table" id="guestTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Guest Name</th>
                    <th>Seats Reserved</th>
                </tr>
            </thead>
            <tbody>
                <?php
                global $guestList;
                $index = 1;
                foreach ($guestList as $name => $seats) {
                    echo "<tr>";
                    echo "<td data-label='#'>{$index}</td>";
                    echo "<td data-label='Guest Name'>{$name}</td>";
                    echo "<td data-label='Seats Reserved'><span class='seat-badge'>{$seats} " . ($seats == 1 ? 'seat' : 'seats') . "</span></td>";
                    echo "</tr>";
                    $index++;
                }
                ?>
            </tbody>
        </table>
        
        <a href="index.php" class="back-link">← Back to Website</a>
    </div>
    
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#guestTable tbody tr');
            
            tableRows.forEach(row => {
                const guestName = row.cells[1].textContent.toLowerCase();
                if (guestName.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
