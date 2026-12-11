<?php
namespace App\Validators;

class FormValidator
{
    public static function register(array $input): array
    {
        $errors   = [];
        $username = trim($input['username'] ?? '');
        $email    = trim($input['email'] ?? '');
        $password = (string)($input['password'] ?? '');
        $role     = $input['role'] ?? 'parent';

        if (strlen($username) < 3) {
            $errors[] = 'Username must be at least 3 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }
        if (!in_array($role, ['parent', 'sitter'], true)) {
            $errors[] = 'Role must be parent or sitter.';
        }

        return $errors;
    }

    public static function sitter(array $input): array
    {
        $errors = [];
        $name   = trim($input['full_name'] ?? '');
        $phone  = trim($input['phone'] ?? '');
        $rate   = filter_var($input['hourly_rate'] ?? null, FILTER_VALIDATE_FLOAT);
        $exp    = filter_var($input['experience_years'] ?? null, FILTER_VALIDATE_INT);

        if ($name === '') {
            $errors[] = 'Full name is required.';
        }
        if ($phone === '') {
            $errors[] = 'Phone number is required.';
        }
        if ($rate === false || $rate <= 0) {
            $errors[] = 'Hourly rate must be positive.';
        }
        if ($exp === false || $exp < 0) {
            $errors[] = 'Experience cannot be negative.';
        }

        return $errors;
    }

    public static function booking(array $input): array
    {
        $errors   = [];
        $sitterId = filter_var($input['sitter_id'] ?? null, FILTER_VALIDATE_INT);
        $start    = trim($input['start_time'] ?? '');
        $end      = trim($input['end_time'] ?? '');

        if (!$sitterId || $sitterId <= 0) {
            $errors[] = 'Please choose a babysitter.';
        }

        $startTs = strtotime($start);
        $endTs   = strtotime($end);

        if ($start === '' || $startTs === false || $end === '' || $endTs === false) {
            $errors[] = 'Start time and end time are required.';
        } elseif ($endTs <= $startTs) {
            $errors[] = 'End time must be after start time.';
        }

        return $errors;
    }
}