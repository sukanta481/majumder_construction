<?php
require_once __DIR__ . '/../private/lib/app.php';
require_once __DIR__ . '/../private/lib/enquiry.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ' . url('contact'), true, 303);
    exit;
}
// Form posts must come from this website.
$base = parse_url(config('base_url'));
$own = $base['scheme'] . '://' . $base['host'] . (isset($base['port']) ? ':' . $base['port'] : '');
if (isset($_SERVER['HTTP_ORIGIN']) && $_SERVER['HTTP_ORIGIN'] !== $own) {
    http_response_code(403);
    exit('This request was not allowed.');
}
// Real visitors never see this field.
if (field($_POST, 'website') !== '') {
    header('Location: ' . url('contact'), true, 303);
    exit;
}
[$values, $errors] = check_enquiry($_POST);
$code = 422;
if (!$errors) {
    if (!under_limit($_SERVER['REMOTE_ADDR'] ?? '')) {
        $errors['form'] = 'We could not take another request right now.';
        $code = 429;
    } elseif (send_enquiry($values)) {
        header('Location: ' . url('thank-you'), true, 303);
        exit;
    } else {
        $errors['form'] = 'Your request was not sent.';
        $code = 503;
    }
}
http_response_code($code);
view('header', ['title' => 'Contact Majumder Construction', 'description' => '', 'page' => 'contact', 'noindex' => true]);
view('contact', ['main' => true, 'values' => $values, 'errors' => $errors]);
view('footer');
