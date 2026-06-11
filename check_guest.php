<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

/**
 * Function to find guest in database
 * Handles both single names and couples (separated by &)
 */
function findGuestInDatabase($guestName) {
    global $conn;
    
    // Normalize the input name
    $normalizedInput = trim($guestName);
    
    // First, try exact match (case-insensitive)
    $stmt = $conn->prepare("SELECT id, name, type, no_of_seats, gender FROM attendees WHERE LOWER(name) = LOWER(?) LIMIT 1");
    $stmt->bind_param("s", $normalizedInput);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $guest = $result->fetch_assoc();
        $stmt->close();
        return array(
            'found' => true,
            'id' => $guest['id'],
            'name' => $guest['name'],
            'seats' => $guest['no_of_seats'],
            'type' => $guest['type'],
            'gender' => $guest['gender'] ?? ''
        );
    }
    $stmt->close();
    
    // If not found, search for couples with & symbol
    // Get all guest names from database
    $stmt = $conn->prepare("SELECT id, name, type, no_of_seats, gender FROM attendees WHERE name LIKE '%&%'");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fullName = $row['name'];
            
            // Split by & to get individual names
            $nameParts = array_map('trim', explode('&', $fullName));
            
            // Check if input matches either name (case-insensitive)
            foreach ($nameParts as $partialName) {
                if (strcasecmp($partialName, $normalizedInput) === 0) {
                    // Match found! Return the full couple name
                    $stmt->close();
                    return array(
                        'found' => true,
                        'id' => $row['id'],
                        'name' => $row['name'], // Return full couple name
                        'seats' => $row['no_of_seats'],
                        'type' => $row['type'],
                        'gender' => $row['gender'] ?? ''
                    );
                }
            }
        }
    }
    
    $stmt->close();
    return array('found' => false);
}

// Handle POST request for guest verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $guestName = isset($input['name']) ? $input['name'] : '';
    
    if (empty($guestName)) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Please enter your name.'
        ));
        exit;
    }
    
    $result = findGuestInDatabase($guestName);
    
    if ($result['found']) {
        // Store guest info in session
        $_SESSION['authenticated'] = true;
        $_SESSION['guest_id'] = $result['id'];
        $_SESSION['guest_name'] = $result['name'];
        $_SESSION['guest_seats'] = $result['seats'];
        $_SESSION['guest_type'] = $result['type'];
        $_SESSION['guest_gender'] = $result['gender'] ?? '';
        
        echo json_encode(array(
            'success' => true,
            'name' => $result['name'],
            'seats' => $result['seats'],
            'type' => $result['type'],
            'gender' => $result['gender'] ?? '',
            'message' => 'Welcome to our wedding website!'
        ));
    } else {
        echo json_encode(array(
            'success' => false,
            'message' => 'We couldn\'t find your name on our guest list. Please check the spelling or contact us directly.'
        ));
    }
    exit;
}

// Handle GET request to check if user is authenticated
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
        echo json_encode(array(
            'authenticated' => true,
            'guest_id' => $_SESSION['guest_id'],
            'name' => $_SESSION['guest_name'],
            'seats' => $_SESSION['guest_seats'],
            'type' => $_SESSION['guest_type'],
            'gender' => $_SESSION['guest_gender'] ?? ''
        ));
    } else {
        echo json_encode(array(
            'authenticated' => false
        ));
    }
    exit;
}
?>
