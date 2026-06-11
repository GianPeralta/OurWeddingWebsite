<?php
/**
 * Get RSVP Data
 * Retrieves existing RSVP response for the authenticated guest
 */

require_once 'includes/config.php';

header('Content-Type: application/json');

// Check if user is authenticated
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$guest_id = $_SESSION['guest_id'];

// Query to get the latest valid RSVP
$stmt = $conn->prepare("
    SELECT 
        confirm_id,
        attendee_id,
        is_coming,
        seats_confirmed,
        message,
        confirmed_at
    FROM att_confirm 
    WHERE attendee_id = ? AND is_valid = 1
    ORDER BY confirmed_at DESC
    LIMIT 1
");

$stmt->bind_param("i", $guest_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $rsvp = $result->fetch_assoc();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'exists' => true,
        'data' => [
            'confirm_id' => $rsvp['confirm_id'],
            'attendee_id' => $rsvp['attendee_id'],
            'is_coming' => $rsvp['is_coming'],
            'seats_confirmed' => $rsvp['seats_confirmed'],
            'message' => $rsvp['message'],
            'confirmed_at' => $rsvp['confirmed_at']
        ]
    ]);
} else {
    $stmt->close();
    echo json_encode([
        'success' => true,
        'exists' => false,
        'data' => null
    ]);
}

$conn->close();
?>
