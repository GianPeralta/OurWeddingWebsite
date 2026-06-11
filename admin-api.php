<?php
/**
 * Admin API - Get Guest List with RSVP Status
 * Returns comprehensive guest and RSVP data for admin dashboard
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in output
ini_set('log_errors', 1);

require_once 'includes/config.php';

header('Content-Type: application/json');

// Catch any errors and return as JSON
try {
    // Check admin authentication
    if (!isset($_SESSION['admin_authenticated']) || $_SESSION['admin_authenticated'] !== true) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized. Please login first.']);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Authentication error: ' . $e->getMessage()]);
    exit;
}

/**
 * Get all guests with their RSVP status
 */
function getAllGuestsWithRSVP() {
    global $conn;
    
    try {
        $query = "
            SELECT 
                a.id,
                a.name,
                a.type,
                a.no_of_seats,
                a.gender,
                c.confirm_id,
                c.is_coming,
                c.seats_confirmed,
                c.message,
                c.confirmed_at,
                CASE
                    WHEN c.confirm_id IS NULL THEN 'pending'
                    WHEN c.is_coming = 1 THEN 'accepted'
                    WHEN c.is_coming = 0 THEN 'declined'
                    ELSE 'pending'
                END as status
            FROM attendees a
            LEFT JOIN att_confirm c ON a.id = c.attendee_id AND c.is_valid = 1
            ORDER BY 
                CASE
                    WHEN c.confirm_id IS NULL THEN 2
                    WHEN c.is_coming = 1 THEN 0
                    WHEN c.is_coming = 0 THEN 1
                END,
                a.name ASC
        ";
        
        $result = $conn->query($query);
        
        if (!$result) {
            error_log("Database query failed: " . $conn->error);
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
        
        $guests = [];
        while ($row = $result->fetch_assoc()) {
            $guests[] = [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'type' => $row['type'] ?? 'guest',
                'seats_reserved' => (int)$row['no_of_seats'],
                'seats_confirmed' => $row['seats_confirmed'] ? (int)$row['seats_confirmed'] : 0,
                'gender' => $row['gender'] ?? '',
                'status' => $row['status'],
                'is_coming' => $row['is_coming'],
                'message' => $row['message'] ?? '',
                'confirmed_at' => $row['confirmed_at'] ?? null
            ];
        }
        
        return ['success' => true, 'guests' => $guests];
    } catch (Exception $e) {
        error_log("Error in getAllGuestsWithRSVP: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error fetching guests: ' . $e->getMessage()];
    }
}

/**
 * Get RSVP statistics
 */
function getRSVPStats() {
    global $conn;
    
    try {
        // Total guests and seats
        $total_query = "
            SELECT 
                COUNT(*) as total_guests,
                SUM(no_of_seats) as total_seats
            FROM attendees
        ";
        $total_result = $conn->query($total_query);
        
        if (!$total_result) {
            error_log("Stats query failed: " . $conn->error);
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
        
        $totals = $total_result->fetch_assoc();
        
        // RSVP breakdown - Updated to match rsvp_stats.php logic
        $stats_query = "
            SELECT 
                COUNT(CASE WHEN c.is_coming = 1 THEN 1 END) as accepted_count,
                SUM(CASE WHEN c.is_coming = 1 THEN c.seats_confirmed ELSE 0 END) as accepted_seats,
                COUNT(CASE WHEN c.is_coming = 0 THEN 1 END) as declined_count,
                SUM(
                    CASE 
                        WHEN c.is_coming = 0 THEN a.no_of_seats
                        WHEN c.is_coming = 1 THEN (a.no_of_seats - c.seats_confirmed)
                        ELSE 0
                    END
                ) as declined_seats,
                COUNT(CASE WHEN c.confirm_id IS NULL THEN 1 END) as pending_count,
                SUM(CASE WHEN c.confirm_id IS NULL THEN a.no_of_seats ELSE 0 END) as pending_seats
            FROM attendees a
            LEFT JOIN att_confirm c ON a.id = c.attendee_id AND c.is_valid = 1
        ";
        $stats_result = $conn->query($stats_query);
        
        if (!$stats_result) {
            error_log("Stats breakdown query failed: " . $conn->error);
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
        
        $stats = $stats_result->fetch_assoc();
        
        return [
            'success' => true,
            'stats' => [
                'total_guests' => (int)$totals['total_guests'],
                'total_seats' => (int)($totals['total_seats'] ?? 0),
                'accepted_count' => (int)($stats['accepted_count'] ?? 0),
                'accepted_seats' => (int)($stats['accepted_seats'] ?? 0),
                'declined_count' => (int)($stats['declined_count'] ?? 0),
                'declined_seats' => (int)($stats['declined_seats'] ?? 0),
                'pending_count' => (int)($stats['pending_count'] ?? 0),
                'pending_seats' => (int)($stats['pending_seats'] ?? 0),
                'response_rate' => $totals['total_guests'] > 0 
                    ? round((((int)$stats['accepted_count'] + (int)$stats['declined_count']) / $totals['total_guests']) * 100, 1)
                    : 0
            ]
        ];
    } catch (Exception $e) {
        error_log("Error in getRSVPStats: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error fetching stats: ' . $e->getMessage()];
    }
}

// Handle different actions
$action = $_GET['action'] ?? 'guests';

try {
    switch ($action) {
        case 'guests':
            $response = getAllGuestsWithRSVP();
            break;
            
        case 'stats':
            $response = getRSVPStats();
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Invalid action'];
    }
    
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}

if (isset($conn) && $conn) {
    $conn->close();
}
?>
