<?php
/**
 * RSVP Submission Handler
 * Processes RSVP form submissions and stores responses in the database
 */

require_once 'includes/config.php';

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Check if user is authenticated
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please login first.']);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($input['attending'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required field: attending']);
    exit;
}

// Extract and sanitize data
$attendee_id = $_SESSION['guest_id'];
$is_coming = $input['attending'] === 'yes' ? 1 : 0;
$seats_confirmed = 0;
$message = isset($input['message']) ? trim($input['message']) : '';

// Only get seats_confirmed if they are coming
if ($is_coming === 1 && isset($input['guestCount'])) {
    $seats_confirmed = intval($input['guestCount']);
    
    // Validate seats_confirmed doesn't exceed reserved seats
    $max_seats = $_SESSION['guest_seats'];
    if ($seats_confirmed > $max_seats) {
        echo json_encode([
            'success' => false, 
            'message' => "You can only confirm up to $max_seats seat(s)."
        ]);
        exit;
    }
}

// Check if guest already has any RSVP (to determine if update or first submission)
$check_stmt = $conn->prepare("
    SELECT confirm_id, is_coming, seats_confirmed, message 
    FROM att_confirm 
    WHERE attendee_id = ? AND is_valid = 1
    ORDER BY confirmed_at DESC 
    LIMIT 1
");
$check_stmt->bind_param("i", $attendee_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    // Guest has existing valid RSVP - mark old one as invalid and insert new one
    $old_rsvp = $check_result->fetch_assoc();
    $old_confirm_id = $old_rsvp['confirm_id'];
    $check_stmt->close();
    
    // Check if the new RSVP is actually different from the current one
    $is_different = (
        $old_rsvp['is_coming'] != $is_coming || 
        $old_rsvp['seats_confirmed'] != $seats_confirmed ||
        $old_rsvp['message'] != $message
    );
    
    if (!$is_different) {
        // No changes detected - just return success
        echo json_encode([
            'success' => true,
            'message' => 'Your attendance confirmation is already up to date!',
            'action' => 'unchanged'
        ]);
        $conn->close();
        exit;
    }
    
    // Invalidate the old RSVP record
    $invalidate_stmt = $conn->prepare("UPDATE att_confirm SET is_valid = 0 WHERE confirm_id = ?");
    $invalidate_stmt->bind_param("i", $old_confirm_id);
    
    if (!$invalidate_stmt->execute()) {
        $invalidate_stmt->close();
        echo json_encode([
            'success' => false,
            'message' => 'Error updating previous confirmation: ' . $conn->error
        ]);
        $conn->close();
        exit;
    }
    $invalidate_stmt->close();
    
    // Insert new RSVP with confirmed_at timestamp
    $insert_stmt = $conn->prepare("
        INSERT INTO att_confirm (
            attendee_id,
            is_coming,
            seats_confirmed,
            message,
            confirmed_at,
            is_valid
        ) VALUES (?, ?, ?, ?, NOW(), 1)
    ");
    
    $insert_stmt->bind_param(
        "iiis",
        $attendee_id,
        $is_coming,
        $seats_confirmed,
        $message
    );
    
    if ($insert_stmt->execute()) {
        $insert_stmt->close();
        echo json_encode([
            'success' => true,
            'message' => 'Your attendance confirmation has been updated successfully!',
            'action' => 'updated'
        ]);
    } else {
        $insert_stmt->close();
        echo json_encode([
            'success' => false,
            'message' => 'Error saving updated confirmation: ' . $conn->error
        ]);
    }
    
} else {
    // Insert first RSVP with confirmed_at timestamp
    $check_stmt->close();
    
    $insert_stmt = $conn->prepare("
        INSERT INTO att_confirm (
            attendee_id,
            is_coming,
            seats_confirmed,
            message,
            confirmed_at,
            is_valid
        ) VALUES (?, ?, ?, ?, NOW(), 1)
    ");
    
    $insert_stmt->bind_param(
        "iiis",
        $attendee_id,
        $is_coming,
        $seats_confirmed,
        $message
    );
    
    if ($insert_stmt->execute()) {
        $insert_stmt->close();
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for confirming! We can\'t wait to celebrate with you!',
            'action' => 'created'
        ]);
    } else {
        $insert_stmt->close();
        echo json_encode([
            'success' => false,
            'message' => 'Error saving confirmation: ' . $conn->error
        ]);
    }
}

$conn->close();
?>
