<?php

use PHPMailer\PHPMailer\PHPMailer;

function smtp_ready(): bool
{
    $s = config('smtp') ?? [];
    return !empty($s['host']) && !empty($s['from']) && !empty($s['to']);
}

function field(array $in, string $key): string
{
    return isset($in[$key]) && is_string($in[$key]) ? trim($in[$key]) : '';
}

/** Indian mobile number as +91XXXXXXXXXX, or '' if it is not valid. */
function clean_phone(string $raw): string
{
    if (!preg_match('/^[\d\s+()\-]+$/', $raw)) {
        return '';
    }
    $n = preg_replace('/\D/', '', $raw);
    if (strlen($n) === 12 && strpos($n, '91') === 0) {
        $n = substr($n, 2);
    } elseif (strlen($n) === 11 && $n[0] === '0') {
        $n = substr($n, 1);
    }
    return preg_match('/^[6-9]\d{9}$/', $n) ? '+91' . $n : '';
}

/** Returns [clean values, errors by field]. */
function check_enquiry(array $in): array
{
    $v = ['name' => field($in, 'name'), 'phone' => field($in, 'phone'), 'project' => field($in, 'project'), 'consent' => field($in, 'consent')];
    $errors = [];
    if (!preg_match('/^[^\x00-\x1F\x7F]{2,80}$/u', $v['name'])) {
        $errors['name'] = 'Enter your name.';
    }
    if (clean_phone($v['phone']) === '') {
        $errors['phone'] = 'Enter a 10-digit mobile number.';
    }
    if ($v['project'] !== '' && !find_project($v['project'])) {
        $errors['project'] = 'Choose a project from the list.';
    }
    if ($v['consent'] !== '1') {
        $errors['consent'] = 'Tick this box so we may call you.';
    }
    return [$v, $errors];
}

/** At most 5 tries per visitor per hour and 80 in all per day. */
function under_limit(string $ip): bool
{
    $f = @fopen(__DIR__ . '/../storage/limits.json', 'c+');
    if (!$f) {
        return false;
    }
    flock($f, LOCK_EX);
    $now = time();
    $hits = json_decode(stream_get_contents($f) ?: '[]', true) ?: [];
    $hits = array_values(array_filter($hits, fn($h) => $h[0] > $now - 86400));
    $id = hash('sha256', date('Y-m-d') . config('base_url') . $ip);
    $mine = array_filter($hits, fn($h) => $h[1] === $id && $h[0] > $now - 3600);
    $ok = count($mine) < 5 && count($hits) < 80;
    if ($ok) {
        $hits[] = [$now, $id];
    }
    ftruncate($f, 0);
    rewind($f);
    $saved = fwrite($f, json_encode($hits)) !== false;
    fclose($f);
    return $ok && $saved;
}

function send_enquiry(array $v): bool
{
    if (!smtp_ready()) {
        return false;
    }
    foreach (['Exception', 'PHPMailer', 'SMTP'] as $c) {
        require_once __DIR__ . "/phpmailer/$c.php";
    }
    $s = config('smtp');
    $project = $v['project'] !== '' ? find_project($v['project'])['name'] : 'Not chosen yet';
    try {
        $m = new PHPMailer(true);
        $m->isSMTP();
        $m->CharSet = 'UTF-8';
        $m->Timeout = 15;
        $m->Host = $s['host'];
        $m->Port = (int) $s['port'];
        $m->SMTPSecure = $s['secure'] ?? 'ssl';
        $m->SMTPAuth = !empty($s['username']);
        $m->Username = $s['username'];
        $m->Password = $s['password'];
        $m->setFrom($s['from'], site()['name'] . ' website');
        $m->addAddress($s['to']);
        $m->Subject = 'Site visit request: ' . $v['name'];
        $m->Body = "Name: {$v['name']}\nPhone: " . clean_phone($v['phone']) . "\nProject: $project\nConsent to call: Yes\nTime: "
            . (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('j F Y, g:i a') . "\n";
        return $m->send();
    } catch (Throwable $e) {
        error_log('Enquiry email failed: ' . $e->getMessage());
        return false;
    }
}
