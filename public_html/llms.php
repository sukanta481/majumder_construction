<?php
require_once __DIR__ . '/../private/lib/app.php';

// Plain text summary for AI tools. index.php also serves it as Markdown.
header('Content-Type: ' . (!empty($markdown) ? 'text/markdown' : 'text/plain') . '; charset=UTF-8');
$s = site();
$list = projects();

echo "# {$s['name']}\n\n> Real estate promoter and builder in {$s['area']}, led by {$s['owner']} since {$s['since']}.\n\n";
echo "The website shows the building stage of each project, with the date it was last updated. The five stages are: " . implode(', ', STAGES) . ".\n\n";
echo "## Contact\n\n- Owner: {$s['owner']}\n- Phone: {$s['phone_display']}\n- Email: {$s['email']}\n";
echo $s['whatsapp'] !== '' ? "- WhatsApp: {$s['whatsapp']}\n" : '';
echo $s['address'] !== '' ? "- Address: {$s['address']}\n" : '';
echo !empty($s['office_map']) ? "- Office on Google Maps: {$s['office_map']}\n" : '';
echo "\n## Projects\n\n";
foreach ($list as $p) {
    echo "- [{$p['name']}](" . url('projects/' . $p['slug']) . "): {$p['location']}. " . STATUSES[$p['status']] . '. ' . implode(', ', building_facts($p)) . (!empty($p['sold_out']) ? '. All flats sold' : '') . ".\n";
}
echo $list ? '' : "No projects are published yet. Call to ask about current projects.\n";
echo "\n## Pages\n\n";
foreach (['' => ['Home', 'Overview and the five building stages'], 'projects' => ['Projects', 'Ongoing, completed and upcoming projects'], 'about' => ['About', 'Who runs the company'], 'contact' => ['Contact', 'Phone and email to plan a site visit'], 'rera-disclaimer' => ['RERA disclaimer', 'Project registration information'], 'privacy' => ['Privacy', 'How visitor details are handled']] as $path => [$name, $text]) {
    echo "- [$name](" . url($path) . "): $text\n";
}
