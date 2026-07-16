<?php
require_once(__DIR__ . '/../config.php');

require_login();

$context = context_system::instance();

$PAGE->set_context($context);
$PAGE->set_url('/local/services.php');
$PAGE->set_title('Services');
$PAGE->set_heading('Services');

echo $OUTPUT->header();
?>

<div class="container py-5">

    <h1>Services</h1>

    <p>Welcome to the Services page.</p>

</div>

<?php
echo $OUTPUT->footer();
