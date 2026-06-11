<?php
/**
 * Public RSVP Statistics API
 * Returns attendance stats for the wedding dashboard on the RSVP page
 */

require_once 'includes/config.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

try {
    // Total invited seats (sum of all no_of_seats in attendees table)
    $total_query = "SELECT SUM(no_of_seats) as total_seats FROM attendees";
    $total_result = $conn->query($total_query);
    
    if (!$total_result) {
        throw new Exception("Error fetching total seats: " . $conn->error);
    }
    
    $totals = $total_result->fetch_assoc();
    $total_seats = (int)($totals['total_seats'] ?? 0);
    
    // Get confirmed seats (is_coming = 1, is_valid = 1)
    $confirmed_query = "
        SELECT SUM(seats_confirmed) as confirmed_seats 
        FROM att_confirm 
        WHERE is_coming = 1 AND is_valid = 1
    ";
    $confirmed_result = $conn->query($confirmed_query);
    
    if (!$confirmed_result) {
        throw new Exception("Error fetching confirmed seats: " . $conn->error);
    }
    
    $confirmed = $confirmed_result->fetch_assoc();
    $confirmed_seats = (int)($confirmed['confirmed_seats'] ?? 0);
    
    // Get declined seats - includes:
    // 1. Full no_of_seats when is_coming = 0 (complete decline)
    // 2. (no_of_seats - seats_confirmed) when is_coming = 1 (partial confirmation)
    $declined_query = "
        SELECT 
            SUM(
                CASE 
                    WHEN c.is_coming = 0 THEN a.no_of_seats
                    WHEN c.is_coming = 1 THEN (a.no_of_seats - c.seats_confirmed)
                    ELSE 0
                END
            ) as declined_seats 
        FROM att_confirm c
        JOIN attendees a ON c.attendee_id = a.id
        WHERE c.is_valid = 1
    ";
    $declined_result = $conn->query($declined_query);
    
    if (!$declined_result) {
        throw new Exception("Error fetching declined seats: " . $conn->error);
    }
    
    $declined = $declined_result->fetch_assoc();
    $declined_seats = (int)($declined['declined_seats'] ?? 0);
    
    // Calculate pending seats (total - confirmed - declined)
    $pending_seats = $total_seats - $confirmed_seats - $declined_seats;
    if ($pending_seats < 0) $pending_seats = 0;
    
    // Calculate percentages
    $confirmed_pct = $total_seats > 0 ? round(($confirmed_seats / $total_seats) * 100) : 0;
    $declined_pct = $total_seats > 0 ? round(($declined_seats / $total_seats) * 100) : 0;
    $pending_pct = $total_seats > 0 ? round(($pending_seats / $total_seats) * 100) : 0;
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_seats' => $total_seats,
            'confirmed_seats' => $confirmed_seats,
            'confirmed_pct' => $confirmed_pct,
            'declined_seats' => $declined_seats,
            'declined_pct' => $declined_pct,
            'pending_seats' => $pending_seats,
            'pending_pct' => $pending_pct
        ]
    ]);
    
} catch (Exception $e) {
    error_log("RSVP Stats Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching stats'
    ]);
}

$conn->close();
?>
