<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function clean_input(string $key): string
{
    return trim((string)($_POST[$key] ?? ''));
}
