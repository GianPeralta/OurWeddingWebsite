<?php
/**
 * Admin Gatekeeping API
 * Handles guest check-in operations and data retrieval
 */

require_once 'includes/config.php';

header('Content-Type: application/json');

// Check admin authentication
if (!isset($_SESSION['admin_authenticated']) || $_SESSION['admin_authenticated'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please login first.']);
    exit;
}

/**
 * Get all guests with check-in status
 */
function getAllGuestsWithCheckIn() {
    global $conn;
    
    try {
        $query = "
            SELECT 
                a.id,
                a.name,
                a.type,
                a.no_of_seats,
                a.gender,
                a.checked_in,
                a.checked_in_at,
                a.checked_in_count,
                c.confirm_id,
                c.is_coming,
                c.seats_confirmed,
                c.message,
                c.confirmed_at
            FROM attendees a
            LEFT JOIN att_confirm c ON a.id = c.attendee_id AND c.is_valid = 1
            ORDER BY 
                a.checked_in ASC,
                CASE
                    WHEN c.is_coming = 1 THEN 0
                    WHEN c.is_coming = 0 THEN 2
                    ELSE 1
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
                'is_coming' => $row['is_coming'] !== null ? (int)$row['is_coming'] : null,
                'message' => $row['message'] ?? '',
                'confirmed_at' => $row['confirmed_at'] ?? null,
                'checked_in' => (int)$row['checked_in'] === 1,
                'checked_in_at' => $row['checked_in_at'] ?? null,
                'checked_in_count' => $row['checked_in_count'] ? (int)$row['checked_in_count'] : 0
            ];
        }
        
        return ['success' => true, 'guests' => $guests];
    } catch (Exception $e) {
        error_log("Error in getAllGuestsWithCheckIn: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error fetching guests: ' . $e->getMessage()];
    }
}

/**
 * Check in a guest
 */
function checkInGuest($guest_id, $checked_in_count = null) {
    global $conn;
    
    try {
        // Validate guest exists
        $check_query = "SELECT id, name, checked_in FROM attendees WHERE id = ?";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("i", $guest_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows === 0) {
            $check_stmt->close();
            return ['success' => false, 'message' => 'Guest not found'];
        }
        
        $guest = $result->fetch_assoc();
        $check_stmt->close();
        
        if ((int)$guest['checked_in'] === 1) {
            return ['success' => false, 'message' => 'Guest already checked in'];
        }
        
        // Update check-in status with count
        $update_query = "UPDATE attendees SET checked_in = 1, checked_in_at = NOW(), checked_in_count = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("ii", $checked_in_count, $guest_id);
        
        if ($update_stmt->execute()) {
            $update_stmt->close();
            return [
                'success' => true, 
                'message' => $guest['name'] . ' has been checked in successfully (' . $checked_in_count . ' seat' . ($checked_in_count > 1 ? 's' : '') . ')',
                'guest_name' => $guest['name']
            ];
        } else {
            $update_stmt->close();
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
    } catch (Exception $e) {
        error_log("Error in checkInGuest: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error checking in guest: ' . $e->getMessage()];
    }
}

/**
 * Undo guest check-in
 */
function undoCheckIn($guest_id) {
    global $conn;
    
    try {
        // Validate guest exists
        $check_query = "SELECT id, name, checked_in FROM attendees WHERE id = ?";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("i", $guest_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows === 0) {
            $check_stmt->close();
            return ['success' => false, 'message' => 'Guest not found'];
        }
        
        $guest = $result->fetch_assoc();
        $check_stmt->close();
        
        if ((int)$guest['checked_in'] === 0) {
            return ['success' => false, 'message' => 'Guest is not checked in'];
        }
        
        // Update check-in status
        $update_query = "UPDATE attendees SET checked_in = 0, checked_in_at = NULL, checked_in_count = 0 WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("i", $guest_id);
        
        if ($update_stmt->execute()) {
            $update_stmt->close();
            return [
                'success' => true, 
                'message' => 'Check-in undone for ' . $guest['name'],
                'guest_name' => $guest['name']
            ];
        } else {
            $update_stmt->close();
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
    } catch (Exception $e) {
        error_log("Error in undoCheckIn: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error undoing check-in: ' . $e->getMessage()];
    }
}

/**
 * Update checked-in count for an already checked-in guest
 */
function updateCheckInCount($guest_id, $new_count) {
    global $conn;
    
    try {
        // Get guest details
        $query = "SELECT a.id, a.name, a.checked_in, a.no_of_seats, c.seats_confirmed 
                  FROM attendees a
                  LEFT JOIN att_confirm c ON a.id = c.attendee_id AND c.is_valid = 1
                  WHERE a.id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $guest_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            return ['success' => false, 'message' => 'Guest not found'];
        }
        
        $guest = $result->fetch_assoc();
        $stmt->close();
        
        if ((int)$guest['checked_in'] === 0) {
            return ['success' => false, 'message' => 'Guest is not checked in'];
        }
        
        // Validate new count
        $max_seats = $guest['seats_confirmed'] > 0 ? (int)$guest['seats_confirmed'] : (int)$guest['no_of_seats'];
        
        if ($new_count < 1) {
            return ['success' => false, 'message' => 'Count must be at least 1'];
        }
        
        if ($new_count > $max_seats) {
            return ['success' => false, 'message' => "Count cannot exceed {$max_seats} seats"];
        }
        
        // Update the count
        $update_query = "UPDATE attendees SET checked_in_count = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("ii", $new_count, $guest_id);
        
        if ($update_stmt->execute()) {
            $update_stmt->close();
            return [
                'success' => true,
                'message' => "Updated check-in count to {$new_count} for {$guest['name']}",
                'guest_name' => $guest['name'],
                'new_count' => $new_count
            ];
        } else {
            $update_stmt->close();
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
    } catch (Exception $e) {
        error_log("Error in updateCheckInCount: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error updating count: ' . $e->getMessage()];
    }
}

// Handle different actions
$action = $_GET['action'] ?? 'guests';

// Debug logging
error_log("API Action received: " . $action);
error_log("Request method: " . $_SERVER['REQUEST_METHOD']);

try {
    switch ($action) {
        case 'guests':
            $response = getAllGuestsWithCheckIn();
            break;
            
        case 'checkin':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $response = ['success' => false, 'message' => 'Method not allowed'];
                break;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $guest_id = isset($input['guest_id']) ? intval($input['guest_id']) : 0;
            $checked_in_count = isset($input['checked_in_count']) ? intval($input['checked_in_count']) : 1;
            
            if ($guest_id <= 0) {
                $response = ['success' => false, 'message' => 'Invalid guest ID'];
                break;
            }
            
            if ($checked_in_count < 1) {
                $response = ['success' => false, 'message' => 'Invalid check-in count'];
                break;
            }
            
            $response = checkInGuest($guest_id, $checked_in_count);
            break;
            
        case 'undo':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $response = ['success' => false, 'message' => 'Method not allowed'];
                break;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $guest_id = isset($input['guest_id']) ? intval($input['guest_id']) : 0;
            
            if ($guest_id <= 0) {
                $response = ['success' => false, 'message' => 'Invalid guest ID'];
                break;
            }
            
            $response = undoCheckIn($guest_id);
            break;
            
        case 'update-count':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $response = ['success' => false, 'message' => 'Method not allowed'];
                break;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $guest_id = isset($input['guest_id']) ? intval($input['guest_id']) : 0;
            $new_count = isset($input['checked_in_count']) ? intval($input['checked_in_count']) : 0;
            
            if ($guest_id <= 0) {
                $response = ['success' => false, 'message' => 'Invalid guest ID'];
                break;
            }
            
            if ($new_count < 1) {
                $response = ['success' => false, 'message' => 'Invalid count'];
                break;
            }
            
            $response = updateCheckInCount($guest_id, $new_count);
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
