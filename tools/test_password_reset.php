<?php
// CLI regression test. Does not read or write school records and does not send email.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function passwordResetCheck($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

try {
    require dirname(__DIR__) . '/application/libraries/Enc_lib.php';
    $enc = new Enc_lib();

    $token = $enc->createPasswordResetToken();
    passwordResetCheck((bool) preg_match('/^\d{10}\.[a-f0-9]{64}$/', $token), 'Token format is not URL-safe.');
    passwordResetCheck($enc->isPasswordResetTokenValid($token), 'Fresh token should be valid.');
    passwordResetCheck($enc->createPasswordResetToken() !== $token, 'Reset tokens must be unique.');

    $token_hash = $enc->passwordResetTokenHash($token);
    passwordResetCheck(strlen($token_hash) === 64, 'Token hash must fit the existing verification_code column.');
    passwordResetCheck($token_hash !== $token, 'Raw token must not be stored.');

    $expired = (time() - 3601) . '.' . str_repeat('a', 64);
    $future  = (time() + 1) . '.' . str_repeat('b', 64);
    passwordResetCheck(!$enc->isPasswordResetTokenValid($expired), 'Expired token should be rejected.');
    passwordResetCheck(!$enc->isPasswordResetTokenValid($future), 'Future token should be rejected.');
    passwordResetCheck(!$enc->isPasswordResetTokenValid('invalid-token'), 'Malformed token should be rejected.');

    foreach (array('1', 'abc', 'plain password') as $password) {
        $hash = $enc->passHashEnc($password);
        passwordResetCheck($enc->passHashDyc($password, $hash), 'Simple password should remain accepted.');
    }

    echo "PASS: admin reset tokens are URL-safe, unique, hashed, single-hour and reject malformed values.\n";
    echo "PASS: no password strength rule was added; simple entered passwords remain accepted.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
