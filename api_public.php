<?php
ob_start();
ini_set('display_errors', 0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

try {
    require_once __DIR__ . '/db_connect.php';

    $action = $_GET['action'] ?? '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'send_message') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $firstName = $input['firstName'] ?? '';
        $lastName = $input['lastName'] ?? '';
        $email = $input['email'] ?? '';
        $phone = $input['phone'] ?? '';
        $subject = $input['subject'] ?? 'New Message';
        $message = $input['message'] ?? '';

        // Add Notification
        $name = trim("$firstName $lastName");
        if (empty($name)) $name = 'Guest';
        
        $conn->prepare("INSERT INTO notifications (type, message, is_read) VALUES ('message', ?, 0)")->execute(["New message from $name: $subject"]);
        
        // Send Email
        // Fetch admin email from settings
        $stmt = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'contact_email'");
        $adminEmail = $stmt->fetchColumn() ?: 'admin@homfit.com';

        $to = $adminEmail;
        $emailSubject = "Contact Form: $subject";
        $emailBody = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
        $headers = "From: no-reply@homfit.com\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        @mail($to, $emailSubject, $emailBody, $headers);

        echo json_encode(['success' => true]);
        exit;
    }
    elseif ($action === 'about') {
        $settings = [];
        $stmt = $conn->query("SELECT * FROM settings WHERE setting_key LIKE 'about_%' OR setting_key LIKE 'stat_%'");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        echo json_encode([
            'heroTitle' => $settings['about_hero_title'] ?? 'We Are HomFit',
            'heroDesc' => $settings['about_hero_desc'] ?? '',
            'storyTitle' => $settings['about_story_title'] ?? 'Our Story',
            'storyContent' => $settings['about_story_content'] ?? '',
            'storyImage' => $settings['about_story_image'] ?? '',
            'stat_founded' => $settings['stat_founded'] ?? '2010',
            'stat_artisans' => $settings['stat_artisans'] ?? '50+',
            'stat_products' => $settings['stat_products'] ?? '200+',
            'stat_satisfaction' => $settings['stat_satisfaction'] ?? '99%'
        ]);
    } 
    elseif ($action === 'contact') {
        $settings = [];
        $stmt = $conn->query("SELECT * FROM settings WHERE setting_key LIKE 'contact_%'");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        echo json_encode([
            'email' => $settings['contact_email'] ?? '',
            'phone' => $settings['contact_phone'] ?? '',
            'address' => $settings['contact_address'] ?? '',
            'mapUrl' => $settings['contact_map'] ?? ''
        ]);
    }
    elseif ($action === 'team') {
        $stmt = $conn->query("SELECT * FROM team_members");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    elseif ($action === 'categories') {
        $stmt = $conn->query("SELECT * FROM categories ORDER BY name");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    elseif ($action === 'promotions') {
        $stmt = $conn->query("SELECT * FROM promotions ORDER BY id DESC LIMIT 1");
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    }
    elseif ($action === 'vote_faq') {
        $input = json_decode(file_get_contents('php://input'), true);
        $faqId = $input['faq_id'] ?? '';
        $vote = $input['vote'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'];

        if ($faqId && ($vote === 'yes' || $vote === 'no')) {
            $stmt = $conn->prepare("INSERT INTO faq_votes (faq_id, vote, user_ip) VALUES (?, ?, ?)");
            $stmt->execute([$faqId, $vote, $ip]);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
        }
    }
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>