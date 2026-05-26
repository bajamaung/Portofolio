<?php
/**
 * Portofolio BIK BUMM KEBUM — Contact Handler
 * Fullstack Developer Portfolio
 * 
 * Handles contact form submissions and WhatsApp redirect
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

// ─────────────────────────────────────
// Configuration
// ─────────────────────────────────────
define('WHATSAPP_NUMBER', '6283103945519');
define('INSTAGRAM_URL',   'https://www.instagram.com/aslisikma');
define('SITE_NAME',       'Portofolio BIK BUMM KEBUM');

// ─────────────────────────────────────
// Sanitize input
// ─────────────────────────────────────
function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// ─────────────────────────────────────
// Generate WhatsApp deep link
// ─────────────────────────────────────
function whatsappLink(string $message): string {
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . urlencode($message);
}

// ─────────────────────────────────────
// Route handler
// ─────────────────────────────────────
$action = $_GET['action'] ?? $_POST['action'] ?? 'info';

switch ($action) {

    case 'contact':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }

        $name    = sanitize($_POST['name']    ?? '');
        $message = sanitize($_POST['message'] ?? '');
        $project = sanitize($_POST['project'] ?? '');

        if (empty($name) || empty($message)) {
            http_response_code(400);
            echo json_encode(['error' => 'Name and message are required']);
            exit;
        }

        $waMessage = "Halo! Saya *{$name}* ingin menghubungi Anda melalui {SITE_NAME}.\n\n";
        if ($project) $waMessage .= "📁 *Project:* {$project}\n\n";
        $waMessage .= "💬 *Pesan:* {$message}";

        echo json_encode([
            'success'       => true,
            'whatsapp_url'  => whatsappLink($waMessage),
            'message'       => 'Redirect ke WhatsApp...'
        ]);
        break;

    case 'project':
        $projects = [
            ['id' => 1, 'name' => 'Sistem Nestlé Hub',       'tech' => ['PHP','MySQL','HTML/CSS'],         'status' => 'completed'],
            ['id' => 2, 'name' => 'Sistem Database Kafe',    'tech' => ['PHP','MySQL','JavaScript'],        'status' => 'completed'],
            ['id' => 3, 'name' => 'Landing Page WA Integration','tech' => ['HTML','CSS','WhatsApp API'],    'status' => 'completed'],
            ['id' => 4, 'name' => 'AI Automation N8N',       'tech' => ['N8N','AI/ML','REST API'],          'status' => 'completed'],
            ['id' => 5, 'name' => 'Spreadsheet Automation',  'tech' => ['JavaScript','Google Apps Script'], 'status' => 'completed'],
            ['id' => 6, 'name' => 'Search & Auth System PHP','tech' => ['PHP','MySQL','Session'],            'status' => 'completed'],
            ['id' => 7, 'name' => 'Dashboard Monitoring',    'tech' => ['JavaScript','Chart.js','Tailwind'],'status' => 'completed'],
            ['id' => 8, 'name' => 'Advanced Flutter Project','tech' => ['Flutter','Dart','Firebase'],        'status' => 'completed'],
        ];
        echo json_encode(['success' => true, 'projects' => $projects, 'total' => count($projects)]);
        break;

    case 'info':
    default:
        echo json_encode([
            'site'       => SITE_NAME,
            'developer'  => 'Portofolio BIK BUMM KEBUM',
            'role'       => 'Fullstack Web Developer',
            'whatsapp'   => WHATSAPP_NUMBER,
            'instagram'  => INSTAGRAM_URL,
            'tech_stack' => ['PHP', 'HTML', 'CSS', 'JavaScript', 'C++', 'MySQL', 'Flutter', 'N8N', 'TailwindCSS', 'GitHub'],
            'version'    => '1.0.0',
        ]);
        break;
}
