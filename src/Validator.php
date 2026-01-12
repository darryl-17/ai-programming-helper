<?php

class Validator
{
    public static function validate($code, $language)
    {
        if (!isset($code) || trim($code) === '') {
            throw new Exception("Source code cannot be empty.");
        }

        if (!isset($language) || trim($language) === '') {
            throw new Exception("Please select a programming language.");
        }

        if (strlen($code) < 15) {
            throw new Exception("Code is too short to analyze.");
        }

        return true;
    }
}
