<?php
http_response_code(410);
header('Content-Type: text/plain; charset=UTF-8');
echo 'Fingerprint authentication has been discontinued. Please sign in using your email and password.';
exit;
