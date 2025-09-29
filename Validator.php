<?php


class Validator
{
    public static function string($value, $min = 1, $max = INF)
    {
        $value = trim($value);


        return strlen($value) > $min && strlen($value) < $max;
    }

    
    public static function email($value)
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL);
        // Validator::email('kate@example.com') returns true
        // Validator::email('aaasdssadsa') returns false
    }

    
    public static function phone($value)
    {
        $value = trim($value);

        // Remove common formatting characters
        $digitsOnly = preg_replace('/[^\d]/', '', $value);

        // Check if the number has a reasonable length (e.g., 10–15 digits)
        if (strlen($digitsOnly) < 10 || strlen($digitsOnly) > 15) {
            return false;
        }

        // Optional: Validate against a general international format
        $pattern = '/^\+?[0-9\s\-\(\)]{10,20}$/';

        return preg_match($pattern, $value);
    }
}